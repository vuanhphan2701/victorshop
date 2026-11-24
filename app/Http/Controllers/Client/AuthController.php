<?php

namespace App\Http\Controllers\Client;

use App\Services\Client\ClientAuthService;
use App\Validators\Client\ClientAuthValidator;
use Core\Controllers\BaseController;
use Core\Response;
use Illuminate\Http\Request;

class AuthController extends BaseController
{
    protected ClientAuthService $authService;
    protected string $validator = ClientAuthValidator::class;

    public function __construct(ClientAuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Handle registration request.
     */
    public function register(Request $request)
    {
        $this->validate('validateRegister');

        try {
            $result = $this->authService->register($request->all());
            return Response::success($result, 'Đăng ký tài khoản thành công', 201);
        } catch (\Exception $e) {
            return Response::error('Đăng ký thất bại: ' . $e->getMessage(), 400);
        }
    }

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        $this->validate('validateLogin');

        $result = $this->authService->login($request->only('email', 'password'), $request->ip());

        if (!$result) {
            return Response::error('Thông tin đăng nhập không chính xác.', 401);
        }

        if (isset($result['error']) && $result['error'] === true) {
            $statusCode = match ($result['type'] ?? '') {
                'rate_limit' => 429,
                'account_locked' => 423,
                'banned' => 403,
                'suspended' => 403,
                'email_not_verified' => 403,
                default => 401,
            };
            return Response::error($result['message'], $statusCode, [
                'type' => $result['type'] ?? 'unknown',
                'retry_after' => $result['retry_after'] ?? null,
            ]);
        }

        return Response::success($result, 'Đăng nhập thành công');
    }

    /**
     * Get authenticated User.
     */
    public function me()
    {
        $user = $this->authService->me();
        if (!$user) {
            return Response::error('Người dùng chưa đăng nhập hoặc token không hợp lệ.', 401);
        }
        return Response::success($user, 'Lấy thông tin người dùng thành công');
    }

    /**
     * Update client profile.
     */
    public function updateProfile(Request $request)
    {
        $userId = auth('api')->id();
        if (!$userId) {
            return Response::error('Người dùng chưa đăng nhập.', 401);
        }

        $this->validate('validateUpdateProfile', $userId);

        try {
            $user = $this->authService->updateProfile($userId, $request->all());
            return Response::success($user, 'Cập nhật thông tin cá nhân thành công');
        } catch (\Exception $e) {
            return Response::error('Cập nhật thất bại: ' . $e->getMessage(), 400);
        }
    }

    /**
     * Change client password.
     */
    public function changePassword(Request $request)
    {
        $userId = auth('api')->id();
        if (!$userId) {
            return Response::error('Người dùng chưa đăng nhập.', 401);
        }

        $this->validate('validateChangePassword');

        try {
            $this->authService->changePassword(
                $userId,
                $request->input('current_password'),
                $request->input('new_password')
            );
            return Response::success(null, 'Đổi mật khẩu thành công');
        } catch (\Exception $e) {
            return Response::error('Đổi mật khẩu thất bại: ' . $e->getMessage(), 400);
        }
    }

    /**
     * Invalidate token (Logout).
     */
    public function logout()
    {
        $this->authService->logout();
        return Response::success(null, 'Đăng xuất thành công');
    }

    /**
     * Refresh current token.
     */
    public function refresh()
    {
        try {
            $result = $this->authService->refresh();
            return Response::success($result, 'Làm mới token thành công');
        } catch (\Exception $e) {
            return Response::error('Không thể làm mới token: ' . $e->getMessage(), 401);
        }
    }

    /**
     * Verify user email via OTP.
     */
    public function verifyOtp(Request $request)
    {
        $this->validate('validateVerifyOtp');

        try {
            $result = $this->authService->verifyOtp($request->input('email'), $request->input('otp'));
            return Response::success($result, 'Xác thực email thành công.');
        } catch (\Exception $e) {
            return Response::error($e->getMessage(), 400);
        }
    }

    /**
     * Resend email verification notification via OTP.
     */
    public function resendVerification(Request $request)
    {
        $this->validate('validateResendVerification');

        try {
            $result = $this->authService->sendVerificationEmailByEmail($request->input('email'));
            return Response::success(null, $result['message']);
        } catch (\Exception $e) {
            return Response::error('Không thể gửi email xác thực: ' . $e->getMessage(), 404);
        }
    }

    /**
     * Send password reset link.
     */
    public function forgotPassword(Request $request)
    {
        $this->validate('validateForgotPassword');

        try {
            $result = $this->authService->sendPasswordResetLink($request->input('email'));
            return Response::success(null, $result['message']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Forgot password error: ' . $e->getMessage(), [
                'email' => $request->input('email'),
                'trace' => $e->getTraceAsString(),
            ]);
            return Response::error('Không thể gửi email đặt lại mật khẩu: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Reset password with token.
     */
    public function resetPassword(Request $request)
    {
        $this->validate('validateResetPassword');

        try {
            $result = $this->authService->resetPassword($request->all());

            if ($result['success']) {
                return Response::success(null, $result['message']);
            }

            return Response::error($result['message'], 400);
        } catch (\Exception $e) {
            return Response::error('Không thể đặt lại mật khẩu: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get public profile of a user.
     */
    public function getPublicProfile($id)
    {
        try {
            $result = $this->authService->getPublicProfile((int)$id);
            return Response::success($result, 'Lấy hồ sơ công khai thành công');
        } catch (\Exception $e) {
            $code = $e->getCode();
            $statusCode = ($code >= 400 && $code < 600) ? $code : 500;
            return Response::error($e->getMessage(), $statusCode);
        }
    }

    /**
     * Securely serve identity card image for the authenticated user.
     */
    public function getIdentityCard($side)
    {
        $user = auth('api')->user();
        if (!$user) {
            return Response::error('Người dùng chưa đăng nhập.', 401);
        }

        if (!in_array($side, ['front', 'back'])) {
            return Response::error('Mặt ảnh không hợp lệ (phải là front hoặc back).', 400);
        }

        $path = $side === 'front' ? $user->identity_card_front : $user->identity_card_back;

        if (!$path) {
            return Response::error('Hình ảnh CCCD chưa được tải lên.', 404);
        }

        // Try local disk first (for new secure storage)
        if (\Illuminate\Support\Facades\Storage::disk('local')->exists($path)) {
            return response()->file(\Illuminate\Support\Facades\Storage::disk('local')->path($path));
        }

        // Fallback to public disk (for legacy uploads)
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
            return response()->file(\Illuminate\Support\Facades\Storage::disk('public')->path($path));
        }

        return Response::error('Hình ảnh CCCD không tồn tại trên máy chủ.', 404);
    }
}

