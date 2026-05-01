<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TableStock extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar kolom date dan quota bisa disimpan
    protected $fillable = ['date', 'quota'];
}
