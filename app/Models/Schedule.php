<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'instructor_id',
        'user_id',
        'start_time',
        'end_time',
        'topic',
    ];

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
