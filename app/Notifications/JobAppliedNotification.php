<?php

namespace App\Notifications;

use App\Models\JobApplication;
use App\Models\User;
use App\Notifications\Channels\CustomDbChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class JobAppliedNotification extends Notification
{
    use Queueable;

    protected JobApplication $application;
    protected User $worker;

    /**
     * Create a new notification instance.
     */
    public function __construct(JobApplication $application, User $worker)
    {
        $this->application = $application;
        $this->worker = $worker;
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
        $jobPost = $this->application->jobPost;

        return (new MailMessage)
            ->subject('Hồ sơ ứng tuyển mới: ' . $jobPost->title)
            ->view('emails.new_job_application', [
                'notifiable' => $notifiable,
                'application' => $this->application,
                'worker' => $this->worker,
                'jobPost' => $jobPost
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
        $jobPost = $this->application->jobPost;

        return [
            'title' => 'Ứng tuyển mới',
            'content' => "{$this->worker->name} đã ứng tuyển vào vị trí '{$jobPost->title}'.",
            'type' => 'job',
            'data' => [
                'job_post_id' => $jobPost->id,
                'job_application_id' => $this->application->id,
                'worker_id' => $this->worker->id,
                'worker_name' => $this->worker->name,
                'job_title' => $jobPost->title,
            ],
        ];
    }
}
