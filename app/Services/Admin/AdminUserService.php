<?php

namespace App\Services\Admin;

use App\Repositories\Admin\AdminUserRepository;
use App\Repositories\Admin\AdminActivityLogRepository;
use App\Repositories\Admin\AdminNotificationRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserService
{
    protected AdminUserRepository $AdminUserRepository;
    protected AdminActivityLogRepository $adminActivityLogRepository;
    protected AdminNotificationRepository $notificationRepository;

    public function __construct(
        AdminUserRepository $AdminUserRepository,
        AdminActivityLogRepository $adminActivityLogRepository,
        AdminNotificationRepository $notificationRepository
    ) {
        $this->AdminUserRepository = $AdminUserRepository;
        $this->adminActivityLogRepository = $adminActivityLogRepository;
        $this->notificationRepository = $notificationRepository;
    }

    public function listUsers(array $filters)
    {
        return $this->AdminUserRepository->searchAndFilter($filters, $filters['per_page'] ?? 15);
    }

    public function getUserDetail(int $id)
    {
        $user = $this->AdminUserRepository->find($id);

        if (!$user) {
            throw new \Exception('Người dùng không tồn tại.');
        }

        return $user;
    }

    public function getUserActivityLogs(int $userId)
    {
        return $this->adminActivityLogRepository->getByTarget('user', $userId);
    }

    public function updateStatus(int $userId, string $status, ?string $reason = null, ?int $days = null)
    {
        $user = $this->AdminUserRepository->find($userId);
        if (!$user) throw new \Exception('Người dùng không tồn tại.');

        $updateData = ['status' => $status];
        $suspendedUntilStr = null;

        if ($status === 'banned') {
            $updateData['banned_at'] = now();
        } elseif ($status === 'suspended' && $days) {
            $suspendedUntilDate = now()->addDays($days);
            $updateData['suspended_until'] = $suspendedUntilDate;
            $suspendedUntilStr = $suspendedUntilDate->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i');
        } elseif ($status === 'active') {
            $updateData['banned_at'] = null;
            $updateData['suspended_until'] = null;
        }

        if ($reason) {
            $updateData['rejection_reason'] = $reason;
        }

        $this->AdminUserRepository->update($userId, $updateData);

        // Notify User via Notification system (which saves to DB via CustomDbChannel and sends mail)
        $user = $user->fresh();
        $user->notify(new \App\Notifications\UserStatusNotification($status, $reason, $suspendedUntilStr));

        $this->logActivity("Changed user {$userId} status to {$status}", 'medium', 'user', $userId);

        return $this->AdminUserRepository->find($userId);
    }

    public function verifyKYC(int $userId, bool $approve, ?string $reason = null)
    {
        $user = $this->AdminUserRepository->find($userId);
        if (!$user) throw new \Exception('Người dùng không tồn tại.');

        $updateData = [
            'is_verified' => $approve
        ];

        if (!$approve && $reason) {
            $updateData['rejection_reason'] = $reason;
        }

        $this->AdminUserRepository->update($userId, $updateData);

        // Notify User
        $this->notificationRepository->save([
            'user_id' => $userId,
            'title' => $approve ? 'Xác thực danh tính thành công' : 'Xác thực danh tính bị từ chối',
            'content' => $approve 
                ? 'Chúc mừng! Hồ sơ CCCD của bạn đã được duyệt.'
                : 'Hồ sơ xác thực danh tính bị từ chối. Lý do: ' . ($reason ?? 'Thông tin không rõ ràng.'),
            'type' => 'kyc',
        ]);

        $action = $approve ? "Approved" : "Rejected";
        $this->logActivity("{$action} KYC for user {$userId}", 'high', 'user', $userId);

        return $this->AdminUserRepository->find($userId);
    }

    public function resetPassword(int $userId)
    {
        $user = $this->AdminUserRepository->find($userId);
        if (!$user) throw new \Exception('Người dùng không tồn tại.');

        \Illuminate\Support\Facades\Password::broker('users')->sendResetLink(['email' => $user->email]);

        $this->logActivity("Reset password for user {$userId}", 'medium', 'user', $userId);

        return true;
    }

    private function logActivity(string $action, string $severity = 'low', ?string $targetType = null, ?int $targetId = null)
    {
        $admin = auth('admin')->user();
        $this->adminActivityLogRepository->save([
            'admin_id' => $admin->id,
            'action' => $action,
            'action_type' => 'write', // Updated to match enum/allowed values
            'severity' => $severity,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
