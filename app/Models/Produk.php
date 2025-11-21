<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produks'; // atau nama tabelmu
    protected $fillable = ['nama', 'harga', 'stok', 'deskripsi'];
}

