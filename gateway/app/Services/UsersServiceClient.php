<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class UsersServiceClient
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('USERS_SERVICE_URL');
    }

    public function register(array $payload): array
    {
        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->post($this->baseUrl . '/auth/register', $payload);
        } catch (\Throwable $e) {
            return [
              'status' => 'error',
              'message' => 'Servicio de usuarios no disponible',
              'data' => null,
              'code' => 503,
            ];  
        }

        if ($response->successful()) {
            return [
                'status' => 'success',
                'message' => 'Usuario registrado exitosamente.',
                'data' => $response->json(),
                'code' => $response->status(),
            ];
        }

        $responseData = [
            'status' => 'error',
            'message' => $response->json('message') ?? 'No se pudo registrar el usuario.',
            'data' => null,
            'code' => $response->status(),
        ];

        $errors = $response->json('errors');
        if (!empty($errors)) {
            $responseData['errors'] = $errors;
        }

        return $responseData;
    }

    public function login(array $payload): array
    {
        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->post($this->baseUrl . '/auth/login', $payload);
        } catch (\Throwable $e) {
            return [
              'status' => 'error',
              'message' => 'Servicio de usuarios no disponible',
              'data' => null,
              'code' => 503,
            ];
        }

        if ($response->successful()) {
            return [
                'status' => 'success',
                'message' => 'Inicio de sesión exitoso.',
                'data' => $response->json(),
                'code' => $response->status(),
            ];
        }

        $responseData = [
            'status' => 'error',
            'message' => $response->json('message') ?? 'No se pudo iniciar sesión.',
            'data' => null,
            'code' => $response->status(),
        ];

        $errors = $response->json('errors');
        if (!empty($errors)) {
            $responseData['errors'] = $errors;
        }

        return $responseData;
    }

    public function validate(string $token): array
    {
        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->withHeaders(['Authorization' => 'Bearer ' . $token])
                ->post($this->baseUrl . '/auth/validate');
        } catch (\Throwable $e) {
            return [
              'status' => 'error',
              'message' => 'Servicio de usuarios no disponible',
              'data' => null,
              'code' => 503,
            ];  
        }

        $isValid = (bool) $response->json('is_valid');

        if ($response->successful() && $isValid) {
            return [
                'status' => 'success',
                'message' => 'Token válido.',
                'data' => [
                    'user_id' => $response->json('user_id'),
                    'role_id' => $response->json('role_id'),
                    'expires_at' => $response->json('expires_at'),
                ],
                'code' => $response->status(),
            ];
        }

        return [
            'status' => 'error',
            'message' => 'Token inválido o expirado.',
            'data' => null,
            'code' => $response->status(),
        ];
    }
}
