<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// A student living in the hostel who can receive visitors.
class Resident extends Model
{
    protected $fillable = ['name', 'room', 'phone'];

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }
}
