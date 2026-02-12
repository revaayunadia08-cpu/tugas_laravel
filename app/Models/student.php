<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class student extends Model
{
    protected $fillable = [
        'name',
        'classroom_id',
        'gender'
    ];

    public function classroom()
    {
        return $this->belongsTo(classroom::class, 'classroom_id');
    }
}
