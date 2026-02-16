<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WebGuest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->session()->get('auth_token');
        $expiresAt = $request->session()->get('auth_expires_at');

        if (!empty($token) && !empty($expiresAt)) {
            try {
                $expires = \Illuminate\Support\Carbon::parse($expiresAt);
                if (now()->lessThan($expires)) {
                    return redirect('/expenses');
                }
            } catch (\Throwable $e) {
                $this->clearSession($request);
            }
        }

        return $next($request);
    }

    private function clearSession(Request $request): void
    {
        $request->session()->forget([
            'auth_token',
            'auth_expires_at',
            'auth_user',
            'auth_role_id',
        ]);
    }
}
