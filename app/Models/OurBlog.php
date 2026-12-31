<?php

namespace App\Models;

use App\Models\Concerns\Auditable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OurBlog extends Model
{
    use HasFactory, Auditable;

    public $timestamps = false;

    protected $fillable = [
        'subtext',
        'description',
        'title',
        'image',
    ];
}
