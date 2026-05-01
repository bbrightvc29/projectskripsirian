<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reservation_type',
        'item_id',
        'start_time',
        'end_time',
        'total_price',
        'status',
        'note' // <-- Diperbaiki menjadi 'note' (tanpa 's') agar sinkron dengan form dan database
    ];

    // Relasi untuk menarik data nama tamu (User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
