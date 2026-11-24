<?php

namespace App\Notifications;

use App\Models\JobApplication;
use App\Models\JobPost;
use App\Notifications\Channels\CustomDbChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class JobApplicationStatusNotification extends Notification
{
    use Queueable;

    protected JobApplication $application;
    protected JobPost $jobPost;

    /**
     * Create a new notification instance.
     */
    public function __construct(JobApplication $application, JobPost $jobPost)
    {
        $this->application = $application;
        $this->jobPost = $jobPost;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array<int, string>
     */
    public function via($notifiable): array
    {
        return [CustomDbChannel::class, 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return MailMessage
     */
    public function toMail($notifiable): MailMessage
    {
        $statusText = in_array($this->application->status, ['approved', 'accepted']) ? 'accepted' : 'rejected';
        
        return (new MailMessage)
            ->subject('Kết quả ứng tuyển công việc: ' . $this->jobPost->title)
            ->view('emails.job_application_status', [
                'notifiable' => $notifiable,
                'application' => $this->application,
                'jobPost' => $this->jobPost,
                'status' => $statusText
            ]);
    }

    /**
     * Get the representation of the notification for the custom database channel.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toCustomDb($notifiable): array
    {
        $statusText = in_array($this->application->status, ['approved', 'accepted']) ? 'được duyệt' : 'bị từ chối';

        return [
            'title' => 'Trạng thái ứng tuyển đã cập nhật',
            'content' => "Hồ sơ ứng tuyển của bạn cho vị trí '{$this->jobPost->title}' đã {$statusText}.",
            'type' => 'job_status',
            'data' => [
                'job_post_id' => $this->jobPost->id,
                'job_application_id' => $this->application->id,
                'status' => $this->application->status,
                'job_title' => $this->jobPost->title,
            ],
        ];
    }
}
