<?php

namespace App\Models;

use App\Models\Concerns\Auditable;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory, Auditable;

    public $timestamps = false;

    protected $fillable = [
        'name',
        'description',
        'image',
        'unit_price',
        'quantity',
        'show_price',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'integer',
            'quantity' => 'integer',
            'show_price' => 'boolean',
        ];
    }

    public function imageUrl(): string
    {
        if (str_starts_with($this->image, 'uploads/products/')) {
            return asset('storage/'.$this->image);
        }

        return asset('images/'.ltrim($this->image, '/'));
    }

    public function salesOrderItems()
    {
        return $this->hasMany(SalesOrderItem::class);
    }

    public function receiveProductItems()
    {
        return $this->hasMany(ReceiveProductItem::class);
    }

    public function salesHistories()
    {
        return $this->hasMany(SalesHistory::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function events()
    {
        return $this->belongsToMany(Event::class)->withTimestamps();
    }

    public function tracksInventory(): bool
    {
        return true;
    }
}
