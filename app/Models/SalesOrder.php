<?php

namespace App\Models;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Model;

class SalesOrder extends Model
{
    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_email',
        'product_description',
        'quantity',
        'total_amount',
        'order_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'order_date' => 'date'
        ];
    }

    public function payments() { return $this->hasMany(Payment::class); }
}
