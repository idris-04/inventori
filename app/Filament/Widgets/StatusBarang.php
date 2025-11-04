<?php

namespace App\Filament\Widgets;

use App\Models\Barang;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class StatusBarang extends BaseWidget
{
    protected function getCards(): array
    {
        return [
            Card::make('Barang Baik', Barang::where('kondisi', 'Baik')->count())
                ->chartColor('success')
                ->icon('heroicon-m-check-circle')
                 ->url(route('filament.admin.resources.barangs.index', ['filter[kondisi]' => 'Baik'])),

            Card::make('Rusak Ringan', Barang::where('kondisi', 'Rusak Ringan')->count())
                ->chartColor('warning')
                ->icon('heroicon-m-exclamation-triangle')
                ->url(route('filament.admin.resources.barangs.index', ['filter[kondisi]' => 'Rusak Ringan'])),

            Card::make('Rusak', Barang::where('kondisi', 'Rusak')->count())
                ->chartColor('danger')
                ->icon('heroicon-m-x-circle')
                 ->url(route('filament.admin.resources.barangs.index', ['filter[kondisi]' => 'Rusak'])),
        ];
    }
}
