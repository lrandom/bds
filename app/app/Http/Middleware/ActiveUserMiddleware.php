<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ActiveUserMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && !auth()->user()->isActive()) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = auth()->user()?->isPending()
                ? 'Tài khoản đang chờ admin xét duyệt.'
                : 'Tài khoản đã bị khóa, vui lòng liên hệ admin.';

            return redirect()->route('login')->withErrors(['email' => $message]);
        }
        return $next($request);
    }
}
