<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Barang;

class BarangChart extends ChartWidget
{
    protected static ?string $heading = 'Top 5 Barang Terbanyak';

    protected function getData(): array
    {
        $data = Barang::orderByDesc('jumlah_barang')
            ->take(5)
            ->get(['nama_barang', 'jumlah_barang']);

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Barang',
                    'data' => $data->pluck('jumlah_barang'),
                    'backgroundColor' => 'rgba(59, 130, 246, 0.5)',
                    'borderColor' => 'rgba(59, 130, 246, 1)',
                ],
            ],
            'labels' => $data->pluck('nama_barang'),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
