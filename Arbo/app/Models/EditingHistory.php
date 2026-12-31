<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EditingHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'actor_name',
        'action',
        'model_type',
        'model_id',
        'record_label',
        'changes'
    ];

    protected function casts(): array { return ['changes' => 'array']; }
    public function user() { return $this->belongsTo(User::class); }
}
