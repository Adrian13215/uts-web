<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;
    
    // Memberikan izin pengisian massal (Mass Assignment) untuk kolom-kolom ini
    protected $fillable = [
        'nama', 
        'jabatan', 
        'umur', 
        'alamat'
    ];
}