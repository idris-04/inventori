<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\KategoriBarang;

class KategoriChart extends ChartWidget
{
    protected static ?string $heading = 'Top 5 Kategori Terbanyak';

    protected function getData(): array
    {
        $data = KategoriBarang::withCount('barangs')
            ->orderByDesc('barangs_count')
            ->take(5)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Barang per Kategori',
                    'data' => $data->pluck('barangs_count'),
                    'backgroundColor' => 'rgba(54, 162, 235, 0.6)',
                    'borderColor' => 'rgba(54, 162, 235, 1)',
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $data->pluck('nama_kategori'),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected static ?int $sort = 2;
}
