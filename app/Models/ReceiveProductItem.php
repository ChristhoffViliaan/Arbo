<?php

namespace App\Models;

use App\Models\Concerns\Auditable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceiveProductItem extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'receive_product_id',
        'product_id',
        'quantity',
        'unit_price',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'product_id' => 'integer',
            'quantity' => 'integer',
            'unit_price' => 'integer',
            'subtotal' => 'integer',
        ];
    }

    public function receiveProduct()
    {
        return $this->belongsTo(ReceiveProduct::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
