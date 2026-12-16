<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OurBlog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'subtext',
        'description',
        'title',
        'image',
    ];
}
