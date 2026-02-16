<?php

namespace App\Http\Controllers;

use App\Enums\RoleEnum;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'min:2', 'regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ ]+$/'],
            'last_name' => ['required', 'string', 'min:2', 'regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ ]+$/'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'first_name.required' => 'El nombre es obligatorio.',
            'first_name.string' => 'El nombre debe ser texto.',
            'first_name.min' => 'El nombre debe tener al menos 2 caracteres.',
            'first_name.regex' => 'El nombre solo puede contener letras, espacios y acentos.',
            'last_name.required' => 'El apellido es obligatorio.',
            'last_name.string' => 'El apellido debe ser texto.',
            'last_name.min' => 'El apellido debe tener al menos 2 caracteres.',
            'last_name.regex' => 'El apellido solo puede contener letras, espacios y acentos.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'El correo no es válido.',
            'email.unique' => 'El correo ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.string' => 'La contraseña debe ser texto.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ]);

        $user = User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'role_id' => RoleEnum::EMPLOYEE->value,
        ]);

        return UserResource::make($user)->response()->setStatusCode(201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'El correo no es válido.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.string' => 'La contraseña debe ser texto.',
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Credenciales inválidas'], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'expires_at' => now()->addHours(24)->toDateTimeString(),
            'user' => new UserResource($user),
        ], 200);
    }

    public function validate(Request $request)
    {
        $auth = $request->header('Authorization', '');

        if (!str_starts_with($auth, 'Bearer ')) {
            return response()->json(['is_valid' => false], 401);
        }

        $plainToken = substr($auth, 7);
        $accessToken = PersonalAccessToken::findToken($plainToken);

        if (!$accessToken) {
            return response()->json(['is_valid' => false], 401);
        }

        $expiresAt = $accessToken->created_at->addMinutes(config('sanctum.expiration'));

        if (now()->greaterThan($expiresAt)) {
            $accessToken->delete(); // revocar token vencido
            return response()->json(['is_valid' => false], 401);
        }

        $user = $accessToken->tokenable;

        return response()->json([
            'is_valid' => true,
            'user_id' => $user?->id ?? $accessToken->tokenable_id,
            'role_id' => $user?->role_id,
            'expires_at' => $expiresAt->toDateTimeString(),
        ], 200);
    }
}
