<?php

namespace App\Http\Controllers\Concerns\DealController;

trait UpdateStage
{
    public function updateStage(\Illuminate\Http\Request $request, \App\Models\Deal $deal)
    {
        $this->authorize('changeStage', $deal);
        $request->validate(['stage' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_IN__edbb9cee'] . implode(',', array_keys(\App\Models\Deal::stages()))]);
        $oldStage = $deal->stage;
        $updateData = ['stage' => $request->stage, 'stage_changed_at' => now()];
        // Auto-calculate due_diligence_end_date when moving to under_contract
        if ($request->stage === \App\Support\Constants::ENUM_UNDER_CONTRACT && $deal->contract_date && $deal->inspection_period_days > 0) {
            $updateData['due_diligence_end_date'] = $deal->contract_date->copy()->addDays($deal->inspection_period_days);
        }
        $deal->update($updateData);
        \App\Models\Activity::create(['tenant_id' => auth()->user()->tenant_id, 'lead_id' => $deal->lead_id, 'agent_id' => auth()->id(), \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_STAGE_CHANGE, 'subject' => 'Deal stage changed', 'body' => 'Stage changed from "' . \App\Models\Deal::stageLabel($oldStage) . '" to "' . \App\Models\Deal::stageLabel($request->stage) . '"', 'logged_at' => now()]);
        event(new \App\Events\DealStageChanged($deal, $oldStage));
        \App\Models\AuditLog::log('deal.stage_changed', $deal, ['stage' => $oldStage], ['stage' => $request->stage]);
        \App\Facades\Hooks::doAction('deal.stage_changed', $deal, $oldStage);
        \App\Services\WebhookService::dispatch('deal.stage_changed', ['deal_id' => $deal->id, 'title' => $deal->title, 'old_stage' => $oldStage, 'new_stage' => $request->stage, 'agent_id' => $deal->agent_id], auth()->user()->tenant_id);
        // Notify deal agent of stage change
        $tenant = auth()->user()->tenant;
        if ($tenant->wantsNotification(\App\Support\Constants::ENUM_DEAL_STAGE_CHANGED) && $deal->agent_id) {
            $deal->load(\App\Support\Constants::ENUM_LEAD);
            $deal->agent->notify(new \App\Notifications\DealStageChanged($deal, $oldStage, $tenant));
        }
        // Dispatch buyer matching when deal moves to the mode-appropriate trigger stage
        $matchTrigger = \App\Services\BusinessModeService::getBuyerMatchTriggerStage();
        if ($request->stage === $matchTrigger) {
            app(\App\Services\BuyerMatchService::class)->matchForDeal($deal);
            // Notify admins and relevant agents if buyer matches found
            if ($tenant->wantsNotification('buyer_matched')) {
                $deal->load('buyerMatches');
                $matches = $deal->buyerMatches;
                if ($matches->count() > 0) {
                    $topScore = $matches->max('score') ?? 0;
                    $adminRoleId = \App\Models\Role::where('name', \App\Support\Constants::ENUM_ADMIN)->value('id');
                    $isRE = \App\Services\BusinessModeService::isRealEstate($tenant);
                    $notifyRoles = $isRE ? [\App\Support\Constants::ENUM_LISTING_AGENT, \App\Support\Constants::ENUM_BUYERS_AGENT] : [\App\Support\Constants::ENUM_DISPOSITION_AGENT];
                    $extraRoleIds = \App\Models\Role::whereIn('name', $notifyRoles)->pluck('id')->all();
                    $recipients = \App\Models\User::where('tenant_id', $tenant->id)->whereIn('role_id', array_merge([$adminRoleId], $extraRoleIds))->where('is_active', true)->get();
                    if ($recipients->isNotEmpty()) {
                        \Illuminate\Support\Facades\Notification::send($recipients, new \App\Notifications\BuyerMatchFound($deal, $matches->count(), $topScore, $tenant));
                    }
                }
            }
        }
        // Decrease buyer reliability if deal reverts back to match trigger stage (buyer backed out)
        if ($oldStage !== $matchTrigger && $request->stage === $matchTrigger) {
            $assignedMatch = $deal->buyerMatches()->where(\App\Support\Constants::ENUM_STATUS, \App\Support\Constants::ENUM_INTERESTED)->first();
            if ($assignedMatch && $assignedMatch->buyer) {
                $assignedMatch->update([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_PASSED]);
                \App\Services\BuyerScoreService::recalculate($assignedMatch->buyer);
            }
        }
        // Auto-create transaction checklist when entering under_contract in realestate mode
        if ($request->stage === \App\Support\Constants::ENUM_UNDER_CONTRACT && \App\Services\BusinessModeService::isRealEstate()) {
            if ($deal->checklistItems()->count() === 0) {
                foreach (\App\Models\TransactionChecklist::DEFAULT_ITEMS as $item) {
                    \App\Models\TransactionChecklist::create(['tenant_id' => auth()->user()->tenant_id, 'deal_id' => $deal->id, ...$item]);
                }
            }
        }
        return response()->json(['success' => true]);
    }
}
