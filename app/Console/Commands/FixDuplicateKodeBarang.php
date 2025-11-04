<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Barang;

class FixDuplicateKodeBarang extends Command
{
    protected $signature = 'barang:fix-kode';
    protected $description = 'Memperbaiki kode_barang duplikat dengan menambahkan akhiran huruf';

    public function handle()
    {
        $barangs = Barang::orderBy('id')->get();
        $kodeMap = [];

        foreach ($barangs as $barang) {
            $kode = $barang->kode_barang;

            if (!isset($kodeMap[$kode])) {
                $kodeMap[$kode] = 0;
            } else {
                $kodeMap[$kode]++;
                $suffix = $this->toAlpha($kodeMap[$kode]);
                $newKode = "{$kode}.{$suffix}";

                while (Barang::where('kode_barang', $newKode)->exists()) {
                    $kodeMap[$kode]++;
                    $suffix = $this->toAlpha($kodeMap[$kode]);
                    $newKode = "{$kode}.{$suffix}";
                }

                $barang->kode_barang = $newKode;
                $barang->save();

                $this->info("Updated: {$kode} => {$newKode}");
            }
        }

        $this->info('Duplikat kode_barang telah diperbaiki.');
        return 0;
    }

    private function toAlpha($n)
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
