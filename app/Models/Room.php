<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    // Tambahkan baris ini untuk mengizinkan pengisian data
    protected $fillable = [
        'room_number',
        'room_type',
        'price',
        'status',
    ];

    // Relasi ke tabel room_stocks (Stok Harian / Allotment)
    public function dailyStocks()
    {
        // Menghubungkan berdasarkan nama tipe kamar
        return $this->hasMany(RoomStock::class, 'room_type', 'room_type');
    }
}
