<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barangs';
    protected $fillable = [
        'kategori_id',
        'kode_barang',
        'nama_barang',
        'merk_type',
        'no_sertifikat',
        'bahan',
        'asal_perolehan',
        'tahun_perolehan',
        'ukuran_konstruksi',
        'satuan',
        'lokasi',
        'jumlah_barang',
        'harga_barang',
        'kondisi',
        'keterangan',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriBarang::class, 'kategori_id');
    }

    public function stokBarangs()
    {
        return $this->hasMany(StokBarang::class);
    }

    public function lokasiBarang()
    {
        return $this->hasMany(BarangLokasi::class);
    }

    protected static function booted()
    {
        static::creating(function ($barang) {
            $barang->kode_barang = self::generateUniqueKode($barang->kode_barang);
        });

        static::updating(function ($barang) {
            // Hanya jalankan jika kode_barang berubah
            if ($barang->isDirty('kode_barang')) {
                $barang->kode_barang = self::generateUniqueKode($barang->kode_barang, $barang->id);
            }
        });
    }

    protected static function generateUniqueKode(string $kodeAwal, $ignoreId = null): string
    {
        $kodeFinal = $kodeAwal;
        $counter = 0;

        while (
            self::where('kode_barang', $kodeFinal)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $counter++;
            $suffix = self::toAlpha($counter);
            $kodeFinal = $kodeAwal . '.' . $suffix;
        }

        return $kodeFinal;
    }

    protected static function toAlpha($n)
    {
        $n -= 1;
        $alpha = '';
        while ($n >= 0) {
            $alpha = chr($n % 26 + 65) . $alpha;
            $n = floor($n / 26) - 1;
        }
        return $alpha;
    }
}
