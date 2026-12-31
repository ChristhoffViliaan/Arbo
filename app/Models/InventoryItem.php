<?php

namespace App\Models;

use App\Models\Concerns\Auditable;

use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    use Auditable;

    protected $fillable = [
        'name',
        'category',
        'quantity',
        'unit',
        'minimum_stock',
        'location',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'minimum_stock' => 'decimal:2'
        ];
    }
}
