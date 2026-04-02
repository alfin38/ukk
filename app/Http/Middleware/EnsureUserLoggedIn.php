<?php

namespace App\Http\Middleware;

use App\Models\UserLogin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserLoggedIn
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $sessionUserId = $request->session()->get('auth_userid');

        if (! $sessionUserId) {
            return redirect()->route('login')->withErrors([
                'login' => 'Silakan login terlebih dahulu.',
            ]);
        }

        $user = UserLogin::query()->where('userid', $sessionUserId)->first();

        if (! $user) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'login' => 'Sesi login tidak valid. Silakan login ulang.',
            ]);
        }

        view()->share('loggedInUser', $user);

        return $next($request);
    }
}
