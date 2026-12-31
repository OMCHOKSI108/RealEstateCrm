<?php

namespace App\Http\Controllers\Concerns\ActivityController;

trait SendEmail
{
    /**
     * Send an email to a lead and log it as an activity.
     */
    public function sendEmail(\Illuminate\Http\Request $request, \App\Models\Lead $lead)
    {
        $this->authorizeLead($lead);
        $request->validate(['subject' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], 'body' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_65535_809e8268']]);
        if (empty($lead->email)) {
            return redirect()->route('leads.show', $lead)->with('error', __('This lead does not have an email address.'));
        }
        // Check DNC restrictions
        $dncService = app(\App\Services\DncService::class);
        $check = $dncService->canContact($lead);
        if (!$check['allowed']) {
            return redirect()->route('leads.show', $lead)->with('error', $check['reason']);
        }
        $tenant = auth()->user()->tenant;
        $subject = $this->replaceMergeTags($request->subject, $lead, $tenant);
        $body = $this->replaceMergeTags($request->body, $lead, $tenant);
        try {
            // Mail transport is already configured by TenantMiddleware.
            // Here we only handle per-agent identity (From name + Reply-To).
            $agent = auth()->user();
            $fromName = $agent->email_mode === \App\Support\Constants::ENUM_PERSONAL ? $agent->email_from_name ?: $agent->name : config('mail.from.name');
            $replyTo = $agent->email_mode === \App\Support\Constants::ENUM_PERSONAL ? $agent->email_reply_to ?: $agent->email : null;
            \Illuminate\Support\Facades\Mail::html(nl2br(e($body)), function ($message) use ($lead, $subject, $fromName, $replyTo) {
                $message->to($lead->email, $lead->full_name)->subject($subject);
                if ($fromName) {
                    $message->from(config('mail.from.address'), $fromName);
                }
                if ($replyTo) {
                    $message->replyTo($replyTo);
                }
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Email send failed', ['lead_id' => $lead->id, 'error' => $e->getMessage()]);
            return redirect()->route('leads.show', $lead)->with('error', __('Failed to send email. Please check your SMTP settings in Settings > Email.'));
        }
        // Log as activity
        $activity = \App\Models\Activity::create(['tenant_id' => auth()->user()->tenant_id, 'lead_id' => $lead->id, 'agent_id' => auth()->id(), \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_EMAIL, 'subject' => $subject, 'body' => $body, 'logged_at' => now()]);
        app(\App\Services\MotivationScoreService::class)->recalculate($lead);
        event(new \App\Events\ActivityLogged($activity));
        \App\Facades\Hooks::doAction('activity.logged', $activity);
        return redirect()->route('leads.show', $lead)->with('success', __('Email sent to :email.', [\App\Support\Constants::ENUM_EMAIL => $lead->email]));
    }
}
