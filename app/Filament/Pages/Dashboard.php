<?php
namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Filament\Widgets\StatsOverview;
use Filament\Widgets\ChartWidget;
use App\Filament\Widgets\BarangChart;
use App\Filament\Widgets\KategoriChart;
use App\Filament\Widgets\StatusBarang;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static string $view = 'filament.pages.dashboard';
    protected static ?string $title = 'Dashboard';
    protected static string $chartId = 'kategori-chart';
    protected static ?int $navigationSort = -1;

    protected function getHeaderWidgets(): array
    {
        return [
            StatusBarang::class,
            BarangChart::class,
            KategoriChart::class,
            StatsOverview::class,
        ];
    }
}
