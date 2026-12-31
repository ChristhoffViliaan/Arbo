<?php

namespace App\Models;

use App\Models\Concerns\Auditable;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesOrder extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'user_id',
        'order_number',
        'customer_name',
        'customer_email',
        'total_amount',
        'order_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'order_date' => 'date'
        ];
    }

    public function payments() { return $this->hasMany(Payment::class); }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(SalesOrderItem::class);
    }
}
