<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;

class ExpensesServiceClient
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('EXPENSES_SERVICE_URL');
    }

    public function createExpense(array $payload, ?UploadedFile $receipt, string $token = ''): array
    {
        try {
            $request = Http::timeout(5)->acceptJson();

            if ($token !== '') {
                $request = $request->withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                ]);
            }

            if ($receipt) {
                $request = $request->attach(
                    'receipt',
                    file_get_contents($receipt->getRealPath()),
                    $receipt->getClientOriginalName(),
                    ['Content-Type' => $receipt->getMimeType()]
                );
            }

            $response = $request->post($this->baseUrl . '/expenses', $payload);
        } catch (\Throwable $e) {
            return [
                'status' => 'error',
                'message' => 'No se pudo contactar al servicio de gastos.',
                'data' => null,
                'code' => 503,
            ];
        }

        if ($response->successful()) {
            return [
                'status' => 'success',
                'message' => 'Gasto registrado exitosamente.',
                'data' => $response->json(),
                'code' => $response->status(),
            ];
        }

        $responseData = [
            'status' => 'error',
            'message' => $response->json('message') ?? 'No se pudo registrar el gasto.',
            'data' => null,
            'code' => $response->status(),
        ];

        $errors = $response->json('errors');
        if (!empty($errors)) {
            $responseData['errors'] = $errors;
        }

        return $responseData;
    }

    public function listExpenses(array $params = [], string $token = ''): array
    {
        try {
            $request = Http::timeout(5)->acceptJson();

            if ($token !== '') {
                $request = $request->withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                ]);
            }

            $response = $request->get($this->baseUrl . '/expenses', $params);
        } catch (\Throwable $e) {
            return [
                'status' => 'error',
                'message' => 'No se pudo contactar al servicio de gastos.',
                'data' => null,
                'code' => 503,
            ];
        }

        if ($response->successful()) {
            $info = $response->json();
            return [
                'status' => 'success',
                'message' => 'Lista de gastos obtenida exitosamente.',
                'data' => $info['data'],
                'code' => $response->status(),
                'meta' => $info['meta'],
                'links' => $info['links'],
            ];
        }

        return [
            'status' => 'error',
            'message' => $response->json('message') ?? 'No se pudo obtener la lista de gastos.',
            'data' => null,
            'code' => $response->status(),
        ];
    }

    public function listCategories(): array
    {
        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->get($this->baseUrl . '/expense-categories');
        } catch (\Throwable $e) {
            return [
                'status' => 'error',
                'message' => 'No se pudo contactar al servicio de gastos.',
                'data' => null,
                'code' => 503,
            ];
        }

        if ($response->successful()) {
            return [
                'status' => 'success',
                'message' => 'Lista de categorías de gastos obtenida exitosamente.',
                'data' => $response->json('data'),
                'code' => $response->status(),
            ];
        }

        return [
            'status' => 'error',
            'message' => $response->json('message') ?? 'No se pudo obtener las categorías de gastos.',
            'data' => null,
            'code' => $response->status(),
        ];
    }
}
