<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();
        abort_unless($user, 401);
        if ($user->isInactive()) {
            Auth::logout();
            $request->session()->invalidate();
            return redirect()->route('login')->withErrors(['email' => 'Akun Anda dinonaktifkan.']);
        }
        abort_unless($user->hasRole(...$roles), 403, 'Akun Anda tidak memiliki akses untuk tindakan ini.');
        return $next($request);
    }
}
