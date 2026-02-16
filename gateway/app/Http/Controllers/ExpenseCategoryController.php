<?php

namespace App\Http\Controllers;

use App\Services\ExpensesServiceClient;

class ExpenseCategoryController extends Controller
{
    public function __construct(
        protected ExpensesServiceClient $expensesServiceClient
    ) {}

    public function index() {
        $response = $this->expensesServiceClient->listCategories();

        $code = $response['code'] ?? 200;
        unset($response['code']);

        return response()->json($response, $code);
    }
}
