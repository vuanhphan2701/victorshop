<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\SecurityHeadersMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Auth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->append(SecurityHeadersMiddleware::class);

        $middleware->alias([
            'is_admin' => EnsureUserIsAdmin::class,
        ]);

        $middleware->redirectGuestsTo('/admin/login');
        $middleware->redirectUsersTo('/admin');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            if ($request->is('admin/login') || $request->is('admin/*')) {
                if (Auth::check() && Auth::user()?->is_admin) {
                    return redirect()->route('admin.dashboard');
                }

                return redirect()
                    ->route('admin.login')
                    ->withInput($request->except(['password', '_token']))
                    ->with('status', 'Phiên đăng nhập vừa được làm mới. Vui lòng thử lại.');
            }

            return null;
        });
    })->create();
