<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendapatan extends Model
{
    use HasFactory;

    // Menentukan nama tabel secara eksplisit (opsional, untuk memastikan sinkron dengan migration 'pendapatans')
    protected $table = 'pendapatans';

    /**
     * Kolom yang diizinkan untuk pengisian massal (Mass Assignment)
     */
    protected $fillable = [
        'tanggal',
        'keterangan',
        'harga_beli', // Kolom baru menggantikan nominal
        'harga_jual', // Kolom baru menggantikan nominal
    ];

    /**
     * Opsional: Casting tipe data agar Laravel otomatis mengubahnya 
     * menjadi tipe float/numeric saat dipanggil di Controller/View
     */
    protected $casts = [
        'tanggal' => 'datetime',
        'harga_beli' => 'float',
        'harga_jual' => 'float',
    ];
}