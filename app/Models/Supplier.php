<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'contact_person',
        'phone',
        'email',
        'address',
        'materials_supplied',
    ];

    protected function casts(): array
    {
        return [
        ];
    }

    public function receiveProducts()
    {
        return $this->hasMany(ReceiveProduct::class);
    }
}
