<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// One visit: who came, who they came to see, and when they came and left.
class Visit extends Model
{
    protected $fillable = ['name', 'phone', 'resident_id', 'purpose', 'time_in', 'time_out'];

    protected $casts = [
        'time_in' => 'datetime',
        'time_out' => 'datetime',
    ];

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }
}
