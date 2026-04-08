<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Inertia\Testing\Concerns\Has;

class Patient extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    use HasFactory;
    protected $fillable = [
        'user_id',
    ];
}
