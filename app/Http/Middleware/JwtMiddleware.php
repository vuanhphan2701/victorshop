<?php

namespace App\Http\Middleware;

use Closure;
use Core\Response;
use Exception;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class JwtMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
        } catch (Exception $e) {
            if ($e instanceof TokenInvalidException) {
                return Response::error('Token không hợp lệ', 401);
            } else if ($e instanceof TokenExpiredException) {
                return Response::error('Token đã hết hạn', 401);
            } else {
                return Response::error('Không tìm thấy Token ủy quyền', 401);
            }
        }

        // Force reload user from DB to get latest status (not cached from token payload)
        $user = $user->fresh();

        // Check account status after token is validated
        if ($user->status === 'banned') {
            $reason = $user->rejection_reason ? ". {$user->rejection_reason}" : "";
            return Response::error("Tài khoản của bạn đã bị khóa vĩnh viễn{$reason}. Vui lòng liên hệ quản trị viên.", 403);
        }

        if ($user->status === 'suspended') {
            // If suspended_until is null or still in the future → block access
            if (!$user->suspended_until || $user->suspended_until->isFuture()) {
                $until = $user->suspended_until
                    ? $user->suspended_until->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i')
                    : 'không xác định';
                $reason = $user->rejection_reason ? ". {$user->rejection_reason}" : "";
                return Response::error("Tài khoản của bạn bị tạm đình chỉ đến {$until}{$reason}.", 403);
            }
            
            // suspended_until passed → auto update DB to active and clear suspended_until
            $user->update([
                'status' => 'active',
                'suspended_until' => null,
            ]);
            $user->notify(new \App\Notifications\UserStatusNotification('active', 'Hết thời hạn tạm đình chỉ tài khoản.'));
        }

        return $next($request);
    }
}
