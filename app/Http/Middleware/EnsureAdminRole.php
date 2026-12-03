<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('admin.login');
        }

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.login')
                ->withErrors(['email' => 'Akun Anda sedang dinonaktifkan. Hubungi Owner Sanjaya Motor.']);
        }

        if ($roles !== [] && ! $user->hasRole($roles)) {
            abort(403, 'Akses ditolak. Peran akun Anda tidak memiliki izin untuk membuka halaman ini.');
        }

        return $next($request);
    }
}
