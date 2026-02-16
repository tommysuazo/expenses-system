<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'user_id',
        'expense_category_id',
        'amount',
        'ruc',
        'invoiced_at',
        'receipt_url',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'invoiced_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    public function getReceiptUrlAttribute($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return rtrim(config('filesystems.disks.receipts.url'), '/') . '/' . $value;
    }
}
