<?php

namespace App\Validators\Client;

use Core\Validators\BaseValidator;
use Illuminate\Validation\Rule;

class ClientAuthValidator extends BaseValidator
{
    /**
     * Rules for register.
     */
    public static function validateRegister($id = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'nullable|string|in:worker,employer,both',
            'phone' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
        ];
    }

    /**
     * Rules for login.
     */
    public static function validateLogin($id = null): array
    {
        return [
            'email' => 'required|string|email',
            'password' => 'required|string',
        ];
    }

    /**
     * Rules for updating profile.
     */
    public static function validateUpdateProfile($id = null): array
    {
        // $id is the user ID being updated
        $userId = $id ?? auth('api')->id();

        return [
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'zalo_id' => 'nullable|string|max:100',
            'identity_card_number' => 'nullable|string|max:50',
            'identity_card_front' => 'nullable|file|image|mimes:jpeg,jpg,png|max:5120',
            'identity_card_back' => 'nullable|file|image|mimes:jpeg,jpg,png|max:5120',
            'cv' => 'nullable|file|mimes:pdf,doc,docx,jpeg,jpg,png|max:5120',
        ];
    }

    /**
     * Rules for changing password.
     */
    public static function validateChangePassword($id = null): array
    {
        return [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ];
    }

    /**
     * Validation rules for forgot password.
     */
    public static function validateForgotPassword($id = null): array
    {
        return [
            'email' => 'required|string|email',
        ];
    }

    /**
     * Validation rules for reset password.
     */
    public static function validateResetPassword($id = null): array
    {
        return [
            'token' => 'required|string',
            'email' => 'required|string|email',
            'password' => 'required|string|min:8|confirmed',
        ];
    }

    /**
     * Validation rules for verify OTP.
     */
    public static function validateVerifyOtp($id = null): array
    {
        return [
            'email' => 'required|string|email',
            'otp' => 'required|string|size:6',
        ];
    }

    /**
     * Validation rules for resend verification email.
     */
    public static function validateResendVerification($id = null): array
    {
        return [
            'email' => 'required|string|email',
        ];
    }
}
