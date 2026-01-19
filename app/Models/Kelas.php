<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    /** @use HasFactory<\Database\Factories\KelasFactory> */
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'namaKelas',
        'waliKelas',
        'ketuaKelas',
        'kursi',
        'meja',
        'gambarKelas',
    ];

    protected $casts = [
        'kursi' => 'integer',
        'meja' => 'integer',
    ];
}
