<?php

namespace App\Http\Controllers;

use App\Services\UsersServiceClient;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        protected UsersServiceClient $usersServiceClient
    ) {}

    public function register(Request $request)
    {
        $response = $this->usersServiceClient->register($request->all());

        $code = $response['code'] ?? 200;

        unset($response['code']);

        return response()->json($response, $code);
    }

    public function login(Request $request)
    {
        $response = $this->usersServiceClient->login($request->all());

        if ($response['status'] === 'success') {
            $data = $response['data'] ?? [];
            $user = $data['user'] ?? null;

            $request->session()->put([
                'auth_token' => $data['token'] ?? null,
                'auth_expires_at' => $data['expires_at'] ?? null,
                'auth_user' => $user,
                'auth_role_id' => $user['role_id'] ?? null,
            ]);
        }

        $code = $response['code'] ?? 200;

        unset($response['code']);

        return response()->json($response, $code);
    }

    public function home()
    {
        return redirect('/expenses');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
