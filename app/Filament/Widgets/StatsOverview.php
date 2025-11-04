<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Barang;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $barangTerbanyak = Barang::orderBy('jumlah_barang', 'desc')->first();
        $barangTerbanyakNama = $barangTerbanyak ? $barangTerbanyak->nama_barang : 'Tidak ada barang';
        $penggunaAktif = User::where('updated_at', '>=', now()->subDays(30))->count();

return [
    Stat::make('Pengguna/User Aktif',User::count())
        ->description("Pengguna yang aktif dalam 30 hari terakhir: {$penggunaAktif}")
        ->color('success'),

    Stat::make('Total Jumlah Aset', Barang::count())
        ->description("Barang terbanyak: {$barangTerbanyakNama}")
        ->color('info'),

    Stat::make('Total Nilai Aset', 'Rp ' . number_format(Barang::sum('harga_barang'), 0, ',', '.'))
        ];
    }
}
