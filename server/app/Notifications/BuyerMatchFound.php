<?php

namespace App\Notifications;

use App\Models\Deal;
use App\Models\Tenant;
use App\Services\BusinessModeService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Traits\DigestAwareNotification;
class BuyerMatchFound extends Notification implements ShouldQueue
{
    use Queueable;
    use DigestAwareNotification;
    public function __construct(protected Deal $deal, protected int $matchCount, protected float $topScore, protected Tenant $tenant)
    {
    }
    public function toArray(object $notifiable): array
    {
        $terms = BusinessModeService::getTerminology($this->tenant);
        return [\App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_BUYER_MATCH_FOUND, 'icon' => 'users', 'color' => \App\Support\Constants::ENUM_GREEN, 'title' => __(':label match found', [\App\Support\Constants::ENUM_LABEL => $terms['buyer_singular']]), 'body' => __(':count match(es) for :title (top score: :score)', ['count' => $this->matchCount, 'title' => $this->deal->title, 'score' => $this->topScore]), 'url' => url("/pipeline/{$this->deal->id}"), 'deal_id' => $this->deal->id];
    }
    public function toMail(object $notifiable): MailMessage
    {
        $deal = $this->deal;
        $tenantName = $this->tenant->name;
        $terms = BusinessModeService::getTerminology($this->tenant);
        $label = $terms['buyer_singular'];
        $labelPlural = $terms['buyer_label'];
        return (new MailMessage())->subject("[{$tenantName}] {$label} match found for deal: {$deal->title}")->greeting("Hello {$notifiable->name},")->line("{$label} matches have been found for a deal.")->line("**Deal:** {$deal->title}")->line("**Number of Matches:** {$this->matchCount}")->line("**Top Match Score:** {$this->topScore}")->action(__('View :label', [\App\Support\Constants::ENUM_LABEL => $terms['deal_label']]), url("/pipeline/{$deal->id}"))->line(__('Review the matches and notify interested :label.', [\App\Support\Constants::ENUM_LABEL => strtolower($labelPlural)]));
    }
}
