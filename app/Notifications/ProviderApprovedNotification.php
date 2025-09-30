<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ProviderApprovedNotification extends Notification
{
    use Queueable;

    public function __construct(public $providerName)
    {
    }

    public function via($notifiable): array
    {
        return ['database']; // تخزين بالجدول فقط
    }

    public function toDatabase($notifiable): array
    {
        return [
            'title' => 'تمت الموافقة على طلبك',
            'message' => "تمت الموافقة على انضمامك كمقدم خدمة: {$this->providerName}",
        ];
    }
}
