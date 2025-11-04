<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokBarang extends Model
{
    protected $fillable = ['barang_id', 'lokasi', 'jumlah'];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
