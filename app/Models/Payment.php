<?php

namespace App\Models;

use App\Models\SalesOrder;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'sales_order_id',
        'amount',
        'payment_method',
        'payment_date',
        'reference',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'sales_order_id' => 'decimal:2',
            'amount' => 'decimal:2',
            'payment_date' => 'date'
        ];
    }

    public function salesOrder() { return $this->belongsTo(SalesOrder::class); }
}
