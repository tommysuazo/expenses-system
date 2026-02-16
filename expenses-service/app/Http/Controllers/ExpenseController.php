<?php

namespace App\Http\Controllers;

use App\Http\Resources\ExpenseResource;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with('category');

        if (!empty($request->user_id)) {
            $query->where('user_id', $request->user_id);
        }

        $expenses = $query->orderByDesc('invoiced_at')->paginate(
            $request->get('per_page', 15)
        );

        return ExpenseResource::collection($expenses);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer'],
            'expense_category_id' => ['required', 'exists:expense_categories,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'ruc' => ['required', 'digits:11'],
            'invoiced_at' => ['required', 'date_format:Y-m-d H:i:s'],
            'receipt' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'user_id.required' => 'El usuario es obligatorio.',
            'user_id.integer' => 'El usuario debe ser válido.',
            'expense_category_id.required' => 'La categoría es obligatoria.',
            'expense_category_id.exists' => 'La categoría seleccionada no existe.',
            'amount.required' => 'El monto es obligatorio.',
            'amount.numeric' => 'El monto debe ser numérico.',
            'amount.min' => 'El monto debe ser mayor a 0.01.',
            'ruc.required' => 'El RUC es obligatorio.',
            'ruc.digits' => 'El RUC debe tener 11 dígitos.',
            'invoiced_at.required' => 'La fecha y hora es obligatoria.',
            'invoiced_at.date_format' => 'La fecha y hora no tiene un formato válido.',
            'receipt.required' => 'El comprobante es obligatorio.',
            'receipt.file' => 'El comprobante debe ser un archivo.',
            'receipt.mimes' => 'El comprobante debe ser JPG, PNG o PDF.',
            'receipt.max' => 'El comprobante no debe exceder 5 MB.',
        ]);

        $file = $request->file('receipt');

        DB::beginTransaction();

        $filename = null;

        try {
            $expense = Expense::create([
                'user_id' => $data['user_id'],
                'expense_category_id' => $data['expense_category_id'],
                'amount' => $data['amount'],
                'ruc' => $data['ruc'],
                'invoiced_at' => $data['invoiced_at'],
            ]);

            $extension = $file->getClientOriginalExtension();
            $filename = $expense->id . '-' .  Str::uuid() . '.' . $extension;

            Storage::disk('receipts')->putFileAs('', $file, $filename);

            $expense->update([
                'receipt_url' => $filename
            ]);

            $expense->refresh();

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();

            if ($filename !== null && Storage::disk('receipts')->exists($filename)) {
                Storage::disk('receipts')->delete($filename);
            }

            throw $e;
        }

        return ExpenseResource::make($expense->load('category'))->response()->setStatusCode(201);
    }
}
