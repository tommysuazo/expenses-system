<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthGateway
{
    public function __construct(
        private readonly \App\Services\UsersServiceClient $usersServiceClient
    ) {}
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $auth = trim((string) $request->header('Authorization', ''));

        $token = '';
        if ($auth !== '') {
            $token = str_starts_with($auth, 'Bearer ')
                ? trim(substr($auth, 7))
                : $auth;
        } else {
            $token = (string) $request->session()->get('auth_token', '');
        }

        if ($token === '') {
            return response()->json([
                'status' => 'error',
                'data' => null,
                'message' => 'Token inválido o expirado.',
            ], 401);
        }

        $result = $this->usersServiceClient->validate($token);

        if ($result['status'] !== 'success') {
            $message = $result['message'] ?? 'Token inválido o expirado.';

            return response()->json([
                'status' => 'error',
                'data' => null,
                'message' => $message,
            ], $result['code']);
        }

        $data = $result['data'] ?? [];
        $request->attributes->set('user_id', $data['user_id'] ?? null);
        $request->attributes->set('role_id', $data['role_id'] ?? null);
        $request->attributes->set('expires_at', $data['expires_at'] ?? null);

        return $next($request);
    }
}
