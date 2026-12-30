<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        if (!$user->is_active) {
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan oleh Admin.',
            ]);
        }

        if (!in_array($user->role, $roles, true)) {
            if ($user->role === 'cashier') {
                return redirect()->route('cashier.index')->with('error', 'Akses ditolak: halaman khusus Admin.');
            }
            abort(403, 'Unauthorized role.');
        }

        return $next($request);
    }
}
