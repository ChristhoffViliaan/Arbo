<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OurGallery extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'image',
        'alt_text',
    ];
}
