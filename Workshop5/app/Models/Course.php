<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['name', 'description', 'duration', 'fee', 'difficulty']; // never user_id

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}