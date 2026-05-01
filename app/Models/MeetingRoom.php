<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeetingRoom extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar data ruang meeting bisa disimpan massal
    protected $fillable = [
        'room_name',
        'capacity',
        'price_per_hour',
        'status',
    ];
}
