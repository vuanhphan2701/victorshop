<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use App\Models\Notification as NotificationModel;

class CustomDbChannel
{
    /**
     * Send the given notification.
     *
     * @param  mixed  $notifiable
     * @param  \Illuminate\Notifications\Notification  $notification
     * @return void
     */
    public function send($notifiable, Notification $notification): void
    {
        if (!method_exists($notification, 'toCustomDb')) {
            throw new \RuntimeException('Notification must implement toCustomDb method to be sent via CustomDbChannel.');
        }

        $data = $notification->toCustomDb($notifiable);

        NotificationModel::create([
            'user_id' => $notifiable->id,
            'title' => $data['title'],
            'content' => $data['content'],
            'type' => $data['type'] ?? 'system',
            'is_read' => false,
            'data' => $data['data'] ?? null,
        ]);
    }
}
