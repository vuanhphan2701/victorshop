<?php

namespace App\Http\Controllers\Client;

use App\Services\Client\NotificationService;
use Core\Controllers\BaseController;
use Core\Response;
use Illuminate\Http\Request;

class NotificationController extends BaseController
{
    protected NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Get paginated notifications for the logged-in user.
     */
    public function index(Request $request)
    {
        $userId = auth('api')->id();
        if (!$userId) {
            return Response::error('Người dùng chưa đăng nhập.', 401);
        }

        try {
            $perPage = $request->integer('per_page', 10);
            if ($perPage < 1 || $perPage > 100) {
                $perPage = 10;
            }

            $notifications = $this->notificationService->getUserNotifications($userId, $perPage);
            return Response::success($notifications, 'Lấy danh sách thông báo thành công');
        } catch (\Exception $e) {
            return Response::error('Không thể lấy danh sách thông báo: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Mark a notification as read.
     */
    public function markAsRead(int $id)
    {
        $userId = auth('api')->id();
        if (!$userId) {
            return Response::error('Người dùng chưa đăng nhập.', 401);
        }

        try {
            $notification = $this->notificationService->markAsRead($userId, $id);
            if (!$notification) {
                return Response::error('Thông báo không tồn tại hoặc không thuộc quyền sở hữu của bạn.', 404);
            }
            return Response::success($notification, 'Đánh dấu thông báo đã đọc thành công');
        } catch (\Exception $e) {
            return Response::error('Đánh dấu thông báo thất bại: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Mark all user notifications as read.
     */
    public function markAllAsRead()
    {
        $userId = auth('api')->id();
        if (!$userId) {
            return Response::error('Người dùng chưa đăng nhập.', 401);
        }

        try {
            $this->notificationService->markAllAsRead($userId);
            return Response::success(null, 'Đánh dấu tất cả thông báo đã đọc thành công');
        } catch (\Exception $e) {
            return Response::error('Đánh dấu tất cả thông báo thất bại: ' . $e->getMessage(), 500);
        }
    }
}
