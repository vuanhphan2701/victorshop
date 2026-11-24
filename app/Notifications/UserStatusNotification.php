<?php

namespace App\Notifications;

use App\Notifications\Channels\CustomDbChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserStatusNotification extends Notification
{
    use Queueable;

    public string $status;
    public ?string $reason;
    public ?string $suspendedUntil;

    /**
     * Create a new notification instance.
     *
     * @param string $status
     * @param string|null $reason
     * @param string|null $suspendedUntil
     */
    public function __construct(string $status, ?string $reason = null, ?string $suspendedUntil = null)
    {
        $this->status = $status;
        $this->reason = $reason;
        $this->suspendedUntil = $suspendedUntil;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array<int, string>
     */
    public function via($notifiable): array
    {
        return [CustomDbChannel::class, 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return MailMessage
     */
    public function toMail($notifiable): MailMessage
    {
        $subject = 'Thông báo tài khoản - Microjob';
        if ($this->status === 'suspended') {
            $subject = 'Tài khoản của bạn đã bị tạm đình chỉ - Microjob';
        } elseif ($this->status === 'banned') {
            $subject = 'Tài khoản của bạn đã bị khóa vĩnh viễn - Microjob';
        } elseif ($this->status === 'active') {
            $subject = 'Tài khoản của bạn đã hoạt động trở lại - Microjob';
        }

        return (new MailMessage)
            ->subject($subject)
            ->view('emails.user_status', [
                'notifiable' => $notifiable,
                'status' => $this->status,
                'reason' => $this->reason,
                'suspended_until' => $this->suspendedUntil,
            ]);
    }

    /**
     * Get the representation of the notification for the custom database channel.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toCustomDb($notifiable): array
    {
        $title = 'Thông báo tài khoản';
        $content = '';
        $reasonText = $this->reason ? ". Lý do: {$this->reason}" : "";

        if ($this->status === 'suspended') {
            $title = 'Tài khoản bị tạm đình chỉ';
            $untilText = $this->suspendedUntil ? " đến {$this->suspendedUntil}" : "";
            $content = "Tài khoản của bạn đã bị tạm đình chỉ{$untilText}{$reasonText}";
        } elseif ($this->status === 'banned') {
            $title = 'Tài khoản bị khóa vĩnh viễn';
            $content = "Tài khoản của bạn đã bị khóa vĩnh viễn{$reasonText}";
        } elseif ($this->status === 'active') {
            $title = 'Tài khoản đã được kích hoạt';
            $content = "Tài khoản của bạn đã được kích hoạt lại{$reasonText}";
        } else {
            $content = "Tài khoản của bạn đã được cập nhật{$reasonText}";
        }

        return [
            'title' => $title,
            'content' => $content,
            'type' => 'account',
            'data' => [
                'status' => $this->status,
                'reason' => $this->reason,
                'suspended_until' => $this->suspendedUntil,
            ],
        ];
    }
}
