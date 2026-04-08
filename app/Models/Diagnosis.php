<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diagnosis extends Model
{
    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }
}
