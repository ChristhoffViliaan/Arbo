<?php

namespace App\Models;

use App\Models\Concerns\Auditable;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use Auditable;

    protected $fillable = [
        'title',
        'description',
        'discount_percentage',
        'starts_at',
        'ends_at',
        'status',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class)->withTimestamps();
    }

    protected function casts(): array
    {
        return [
            'discount_percentage' => 'decimal:2',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime'
        ];
    }
}
