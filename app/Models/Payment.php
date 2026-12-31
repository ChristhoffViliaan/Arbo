<?php

namespace App\Models;

use App\Models\Concerns\Auditable;

use App\Models\SalesOrder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory, Auditable;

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
            'sales_order_id' => 'integer',
            'amount' => 'decimal:2',
            'payment_date' => 'date'
        ];
    }

    public function salesOrder() { return $this->belongsTo(SalesOrder::class); }
}
