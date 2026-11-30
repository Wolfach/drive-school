<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $fillable = ['user_id', 'instructor_id', 'category', 'status', 'is_paid'];

    public function user() { return $this->belongsTo(User::class); }
    public function instructor() { return $this->belongsTo(User::class, 'instructor_id'); }
    public function schedules() { return $this->hasMany(Schedule::class); }
}
