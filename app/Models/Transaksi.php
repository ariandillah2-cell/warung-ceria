<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $fillable = [
        'kode',
        'tanggal',
        'status',
        'items',
        'total_harga',
    ];

    protected $casts = [
        'items'   => 'array',
        'tanggal' => 'datetime',
    ];
}
