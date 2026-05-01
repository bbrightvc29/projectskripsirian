<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeetingStock extends Model
{
    use HasFactory;

    // Sertakan juga price karena fitur ini ada harganya
    protected $fillable = ['date', 'quota', 'price'];
}
