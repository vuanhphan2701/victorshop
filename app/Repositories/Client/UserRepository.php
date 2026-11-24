<?php

namespace App\Repositories\Client;

use App\Models\User;
use Core\Repositories\BaseRepository;

class UserRepository extends BaseRepository
{
    protected string $model = User::class;

    /**
     * Find user by email.
     */
    public function findByEmail(string $email)
    {
        return $this->model::where('email', $email)->first();
    }

    /**
     * Increment failed login attempts.
     */
    public function incrementFailedAttempts(int $userId, int $maxAttempts = 5, int $lockMinutes = 30)
    {
        $user = $this->find($userId);
        $user->increment('failed_login_attempts');

        if ($user->failed_login_attempts >= $maxAttempts) {
            $this->update($userId, [
                'locked_until' => now()->addMinutes($lockMinutes),
            ]);
        }
    }

    /**
     * Reset failed login attempts.
     */
    public function resetFailedAttempts(int $userId)
    {
        $this->update($userId, [
            'failed_login_attempts' => 0,
            'locked_until' => null,
        ]);
    }

    /**
     * Generate email verification OTP.
     */
    public function generateEmailOtp(int $userId, int $expiresInMinutes = 15)
    {
        $otp = str_pad((string)random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        $this->update($userId, [
            'email_verification_otp' => $otp,
            'email_verification_otp_expires_at' => now()->addMinutes($expiresInMinutes),
        ]);

        return $otp;
    }

    /**
     * Clear OTP after verification.
     */
    public function clearEmailOtp(int $userId)
    {
        $this->update($userId, [
            'email_verification_otp' => null,
            'email_verification_otp_expires_at' => null,
        ]);
    }

    /**
     * Mark email as verified.
     */
    public function markEmailAsVerified(int $userId)
    {
        $this->update($userId, [
            'email_verified_at' => now(),
        ]);
    }

    /**
     * Find user with public posts by ID.
     */
    public function findWithPublicPosts(int $userId)
    {
        return $this->model::with(['jobPosts' => function ($query) {
            $query->where('status', 'published')->with('category')->orderBy('created_at', 'desc');
        }])->find($userId);
    }
}

