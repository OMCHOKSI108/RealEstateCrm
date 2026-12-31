<?php

namespace App\Traits;

trait DigestAwareNotification
{
    public function via(object $notifiable): array
    {
        if (($notifiable->notification_delivery ?? \App\Support\Constants::ENUM_INSTANT) === \App\Support\Constants::ENUM_DAILY_DIGEST) {
            return ['database'];
        }
        return ['mail', 'database'];
    }
}
