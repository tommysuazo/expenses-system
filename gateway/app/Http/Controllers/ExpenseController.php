<?php

namespace App\Http\Controllers;

use App\Services\ExpensesServiceClient;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function __construct(
        protected ExpensesServiceClient $expensesServiceClient
    ) {}

    public function index(Request $request) 
    {
        $params = $request->all();

        $token = (string) $request->session()->get('auth_token', '');
        $response = $this->expensesServiceClient->listExpenses($params, $token);

        $code = $response['code'] ?? 200;
        
        unset($response['code']);

        return response()->json($response, $code);
    }

    public function store(Request $request) 
    {
        $payload = $request->all();
        $payload['user_id'] = $request->attributes->get('user_id');

        $token = (string) $request->session()->get('auth_token', '');
        $response = $this->expensesServiceClient->createExpense($payload, $request->file('receipt'), $token);

        $code = $response['code'] ?? 200;
        unset($response['code']);

        return response()->json($response, $code);
    }

    public function showList()
    {
        return view('expenses.paginated');
    }

    public function showCreate()
    {
        return view('expenses.create');
    }
}
