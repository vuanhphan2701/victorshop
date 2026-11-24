<?php

namespace App\Services\Client;

use App\Repositories\Client\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Exception;

class ClientAuthService
{
    protected UserRepository $userRepository;

    const MAX_ATTEMPTS = 5;
    const LOCK_MINUTES = 30;
    const RATE_LIMIT_PER_MINUTE = 5;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Register a new Job Seeker (Worker).
     */
    public function register(array $data)
    {
        // Default role is both for client portal (allows both applying and posting jobs)
        $role = $data['role'] ?? 'both';
        if (!in_array($role, ['worker', 'employer', 'both'])) {
            $role = 'both';
        }

        $user = $this->userRepository->save([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $role,
            'status' => 'active',
            'phone' => $data['phone'] ?? null,
            'city' => $data['city'] ?? null,
            'province' => $data['province'] ?? null,
        ]);

        // Commented out local bypass to enforce email OTP verification for Gmail testing
        // if (config('app.env') === 'local') {
        //     $this->userRepository->markEmailAsVerified($user->id);
        //     return [
        //         'user' => $user->fresh(),
        //         'message' => 'Đăng ký thành công và tự động xác thực email (Local).'
        //     ];
        // }

        // Generate OTP via Repository
        $this->userRepository->generateEmailOtp($user->id);
        $user->refresh();

        // Send email
        $user->sendEmailVerificationNotification();

        return [
            'user' => $user,
            'message' => 'Vui lòng kiểm tra email để nhận mã xác thực (OTP).'
        ];
    }

    /**
     * Authenticate Client and return JWT token.
     */
    public function login(array $credentials, string $ip)
    {
        $throttleKey = $this->throttleKey($credentials['email'], $ip);

        if (RateLimiter::tooManyAttempts($throttleKey, self::RATE_LIMIT_PER_MINUTE)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return [
                'error' => true,
                'type' => 'rate_limit',
                'message' => "Quá nhiều lần thử. Vui lòng đợi {$seconds} giây.",
                'retry_after' => $seconds
            ];
        }

        $user = $this->userRepository->findByEmail($credentials['email']);
        if (!$user) {
            RateLimiter::hit($throttleKey, 60);
            return [
                'error' => true,
                'type' => 'invalid_credentials',
                'message' => 'Thông tin đăng nhập không chính xác.'
            ];
        }

        // Check if locked
        if ($user->isLocked()) {
            $minutesLeft = (int) ceil(now()->diffInSeconds($user->locked_until) / 60);
            return [
                'error' => true,
                'type' => 'account_locked',
                'message' => "Tài khoản đã bị khóa. Vui lòng thử lại sau {$minutesLeft} phút."
            ];
        }

        // Check status (banned, suspended)
        if ($user->status === 'banned') {
            $reason = $user->rejection_reason ? ". {$user->rejection_reason}" : "";
            return [
                'error' => true,
                'type' => 'banned',
                'message' => "Tài khoản của bạn đã bị khóa vĩnh viễn{$reason}. Vui lòng liên hệ quản trị viên."
            ];
        }

        $autoReactivated = false;
        if ($user->status === 'suspended') {
            if (!$user->suspended_until || $user->suspended_until->isFuture()) {
                $until = $user->suspended_until
                    ? $user->suspended_until->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i')
                    : 'không xác định';
                $reason = $user->rejection_reason ? ". {$user->rejection_reason}" : "";
                return [
                    'error' => true,
                    'type' => 'suspended',
                    'message' => "Tài khoản của bạn bị tạm đình chỉ đến {$until}{$reason}."
                ];
            } else {
                // Suspension passed! Auto update DB to active
                $this->userRepository->update($user->id, [
                    'status' => 'active',
                    'suspended_until' => null,
                ]);
                $user = $user->fresh();
                $user->notify(new \App\Notifications\UserStatusNotification('active', 'Hết thời hạn tạm đình chỉ tài khoản.'));
                $autoReactivated = true;
            }
        }

        // Try authentication using jwt guard
        // We use 'api' guard for client authentication
        if (!$token = auth('api')->attempt($credentials)) {
            RateLimiter::hit($throttleKey, 60);
            
            // Increment failed login count
            $this->userRepository->incrementFailedAttempts($user->id, self::MAX_ATTEMPTS, self::LOCK_MINUTES);

            $user = $user->fresh();
            $attemptsLeft = self::MAX_ATTEMPTS - $user->failed_login_attempts;
            $message = 'Thông tin đăng nhập không chính xác.';

            if ($user->isLocked()) {
                $message = "Tài khoản đã bị khóa do quá nhiều lần đăng nhập thất bại. Vui lòng thử lại sau " . self::LOCK_MINUTES . " phút.";
            } elseif ($attemptsLeft <= 2 && $attemptsLeft > 0) {
                $message .= " Còn {$attemptsLeft} lần thử trước khi tài khoản bị khóa.";
            }

            return [
                'error' => true,
                'type' => 'invalid_credentials',
                'message' => $message
            ];
        }

        if (config('app.env') !== 'local' && !$user->hasVerifiedEmail()) {
            auth('api')->logout();
            return [
                'error' => true,
                'type' => 'email_not_verified',
                'message' => 'Vui lòng xác thực email trước khi đăng nhập.'
            ];
        }

        RateLimiter::clear($throttleKey);
        
        // Reset failed login count
        $this->userRepository->resetFailedAttempts($user->id);

        $response = $this->respondWithToken($token, $user);
        if ($autoReactivated) {
            $response['auto_reactivated'] = true;
        }
        return $response;
    }

    /**
     * Get details of currently logged-in user.
     */
    public function me()
    {
        return auth('api')->user();
    }

    /**
     * Log out currently authenticated user.
     */
    public function logout()
    {
        auth('api')->logout();
    }

    /**
     * Refresh access token.
     */
    public function refresh()
    {
        return $this->respondWithToken(auth('api')->refresh());
    }

    /**
     * Update client profile.
     */
    public function updateProfile(int $userId, array $data)
    {
        $fillable = array_intersect_key($data, array_flip([
            'name', 'phone', 'city', 'province', 'zalo_id', 'identity_card_number', 'cv_path', 'bio'
        ]));

        // Handle skills: accept JSON string or array
        if (isset($data['skills'])) {
            $skills = $data['skills'];
            if (is_string($skills)) {
                $decoded = json_decode($skills, true);
                $fillable['skills'] = is_array($decoded) ? $decoded : array_filter(array_map('trim', explode(',', $skills)));
            } elseif (is_array($skills)) {
                $fillable['skills'] = array_filter(array_map('trim', $skills));
            }
        }

        // Handle avatar upload
        if (isset($data['avatar']) && $data['avatar'] instanceof \Illuminate\Http\UploadedFile) {
            $fillable['avatar'] = $data['avatar']->store('avatars', 'public');
        }

        $kycFieldsUpdated = array_key_exists('identity_card_number', $fillable);

        // Handle identity card uploads (Stored securely on local/private disk)
        if (isset($data['identity_card_front']) && $data['identity_card_front'] instanceof \Illuminate\Http\UploadedFile) {
            $fillable['identity_card_front'] = $data['identity_card_front']->store('identity_cards', 'local');
            $kycFieldsUpdated = true;
        }

        if (isset($data['identity_card_back']) && $data['identity_card_back'] instanceof \Illuminate\Http\UploadedFile) {
            $fillable['identity_card_back'] = $data['identity_card_back']->store('identity_cards', 'local');
            $kycFieldsUpdated = true;
        }

        if ($kycFieldsUpdated) {
            $fillable['is_verified'] = false;
            $fillable['rejection_reason'] = null;
        }

        // Handle CV upload
        if (isset($data['cv']) && $data['cv'] instanceof \Illuminate\Http\UploadedFile) {
            $fillable['cv_path'] = $data['cv']->store('resumes', 'public');
        }

        return $this->userRepository->update($userId, $fillable);
    }

    /**
     * Change client password.
     */
    public function changePassword(int $userId, string $currentPassword, string $newPassword)
    {
        $user = $this->userRepository->find($userId);

        if (!Hash::check($currentPassword, $user->password)) {
            throw new Exception('Mật khẩu hiện tại không chính xác.');
        }

        return $this->userRepository->update($userId, [
            'password' => Hash::make($newPassword)
        ]);
    }

    /**
     * Format JWT response.
     */
    protected function respondWithToken($token, $user = null)
    {
        return [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
            'user' => $user ?? auth('api')->user()
        ];
    }

    protected function throttleKey(string $email, string $ip): string
    {
        return Str::transliterate(Str::lower($email) . '|' . $ip);
    }

    public function verifyOtp(string $email, string $otp)
    {
        $user = $this->userRepository->findByEmail($email);

        if (!$user) {
            throw new Exception('Người dùng không tồn tại.');
        }

        if ($user->hasVerifiedEmail()) {
            return ['message' => 'Email đã được xác thực trước đó.', 'user' => $user];
        }

        if (!$user->verifyEmailOtp($otp)) {
            throw new Exception('Mã xác thực không hợp lệ hoặc đã hết hạn.');
        }

        // Mutation via Repository
        $this->userRepository->markEmailAsVerified($user->id);
        $this->userRepository->clearEmailOtp($user->id);

        $token = auth('api')->login($user);

        return [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
            'user' => $user->fresh(),
        ];
    }

    public function sendVerificationEmailByEmail(string $email)
    {
        $user = $this->userRepository->findByEmail($email);
        if (!$user) {
            throw new Exception('Người dùng không tồn tại.');
        }
        return $this->sendVerificationEmail($user);
    }

    public function sendVerificationEmail($user)
    {
        if ($user->hasVerifiedEmail()) {
            return ['message' => 'Email đã được xác thực.'];
        }

        // Mutation via Repository
        $this->userRepository->generateEmailOtp($user->id);
        $user->refresh();
        
        $user->sendEmailVerificationNotification();
        return ['message' => 'Mã xác thực mới đã được gửi đến email của bạn.'];
    }

    public function sendPasswordResetLink(string $email)
    {
        $user = $this->userRepository->findByEmail($email);

        if (!$user) {
            return ['message' => 'Nếu email tồn tại trong hệ thống, bạn sẽ nhận được liên kết đặt lại mật khẩu.'];
        }

        \Illuminate\Support\Facades\Password::sendResetLink(['email' => $email]);

        return ['message' => 'Nếu email tồn tại trong hệ thống, bạn sẽ nhận được liên kết đặt lại mật khẩu.'];
    }

    public function resetPassword(array $data)
    {
        $status = \Illuminate\Support\Facades\Password::reset(
            [
                'email' => $data['email'],
                'password' => $data['password'],
                'password_confirmation' => $data['password_confirmation'],
                'token' => $data['token'],
            ],
            function ($user, $password) {
                // Mutation via Repository
                $this->userRepository->update($user->id, [
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ]);
                $this->userRepository->resetFailedAttempts($user->id);
            }
        );

        if ($status === \Illuminate\Support\Facades\Password::PASSWORD_RESET) {
            return ['success' => true, 'message' => 'Mật khẩu đã được đặt lại thành công.'];
        }

        return ['success' => false, 'message' => 'Không thể đặt lại mật khẩu. Token không hợp lệ hoặc đã hết hạn.'];
    }

    /**
     * Get public profile of a user.
     */
    public function getPublicProfile(int $id): array
    {
        $user = $this->userRepository->findWithPublicPosts($id);

        if (!$user) {
            throw new \Exception('Không tìm thấy người dùng hoặc tài khoản không tồn tại.', 404);
        }

        $publicData = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'city' => $user->city,
            'province' => $user->province,
            'zalo_id' => $user->zalo_id,
            'role' => $user->role,
            'is_verified' => $user->is_verified,
            'status' => $user->status,
            'created_at' => $user->created_at ? $user->created_at->toIso8601String() : null,
        ];

        if ($user->role === 'employer' || $user->role === 'both') {
            $publicData['posted_jobs'] = $user->jobPosts ?? [];
        }

        return $publicData;
    }
}

