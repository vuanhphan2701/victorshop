<?php

namespace App\Services\Client;

use App\Repositories\Client\NotificationRepository;

class NotificationService
{
    protected NotificationRepository $notificationRepository;

    public function __construct(NotificationRepository $notificationRepository)
    {
        $this->notificationRepository = $notificationRepository;
    }

    /**
     * Get paginated notifications for a user.
     */
    public function getUserNotifications(int $userId, int $perPage = 10)
    {
        return $this->notificationRepository->getUserNotifications($userId, $perPage);
    }

    /**
     * Mark a specific notification as read.
     */
    public function markAsRead(int $userId, int $notificationId)
    {
        return $this->notificationRepository->markAsRead($userId, $notificationId);
    }

    /**
     * Mark all notifications for a user as read.
     */
    public function markAllAsRead(int $userId)
    {
        return $this->notificationRepository->markAllAsRead($userId);
    }
}
