<?php

namespace App\Repositories\Client;

use App\Models\Notification;
use Core\Repositories\BaseRepository;

class NotificationRepository extends BaseRepository
{
    protected string $model = Notification::class;

    /**
     * Get paginated notifications for a user.
     */
    public function getUserNotifications(int $userId, int $perPage = 10)
    {
        return $this->model::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Mark a specific notification as read.
     */
    public function markAsRead(int $userId, int $notificationId)
    {
        $notification = $this->model::where('user_id', $userId)
            ->where('id', $notificationId)
            ->first();

        if ($notification && !$notification->is_read) {
            $notification->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        return $notification;
    }

    /**
     * Mark all notifications for a user as read.
     */
    public function markAllAsRead(int $userId)
    {
        return $this->model::where('user_id', $userId)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }
}
