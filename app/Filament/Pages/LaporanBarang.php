<?php

namespace App\Filament\Pages;

use App\Models\Barang;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Illuminate\Database\Eloquent\Builder;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;
use Illuminate\Support\Collection;


class LaporanBarang extends Page implements Tables\Contracts\HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $title = 'Laporan Inventaris';
    protected static ?int $navigationSort = 2;
    protected static string $view = 'filament.pages.laporan-barang';
    protected static ?string $navigationGroup = 'Laporan';

    public ?string $tahunFilter = null;

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->role === 'admin';
    }

    protected function getTableQuery(): Builder
    {
        return Barang::query();
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('no')
            ->label('No')
            ->rowIndex()
            ->alignCenter()
            ->sortable(false),
            Tables\Columns\TextColumn::make('kode_barang')->label('Kode barang'),
            Tables\Columns\TextColumn::make('nama_barang')->label('Nama barang'),
            Tables\Columns\TextColumn::make('merk_type')->label('Merk / Type'),
            Tables\Columns\TextColumn::make('no_sertifikat')->label('No sertifikat'),
            Tables\Columns\TextColumn::make('bahan')->label('Bahan'),
            Tables\Columns\TextColumn::make('asal_perolehan')->label('Asal Perolehan'),
            Tables\Columns\TextColumn::make('tahun_perolehan')->label('Tahun perolehan'),
            Tables\Columns\TextColumn::make('ukuran_konstruksi')->label('Ukuran konstruksi'),
            Tables\Columns\TextColumn::make('satuan')->label('Satuan'),
            Tables\Columns\TextColumn::make('lokasi')->label('Lokasi'),
            Tables\Columns\TextColumn::make('jumlah_barang')->label('Jumlah'),
            Tables\Columns\TextColumn::make('harga_barang')->label('Harga')->money('IDR', locale: 'id'),
            Tables\Columns\TextColumn::make('keterangan')->label('Keterangan'),
        ];
    }

    protected function getTableFilters(): array
    {
        return [
            Tables\Filters\SelectFilter::make('tahun_perolehan')
                ->label('Filter Tahun')
                ->options(
                    Barang::query()
                        ->select('tahun_perolehan')
                        ->distinct()
                        ->orderBy('tahun_perolehan', 'desc')
                        ->pluck('tahun_perolehan', 'tahun_perolehan')
                        ->toArray()
                )
                ->attribute('tahun_perolehan'),
        ];
    }

    // Override agar simpan filter aktif ke properti $tahunFilter
    protected function applyTableQueryFilters(Builder $query): Builder
    {
        $filters = $this->getTableFiltersState();
        $this->tahunFilter = $filters['tahun_perolehan']['value']  ?? null;
        return parent::applyTableQueryFilters($query);
    }
    protected function getHeaderActions(): array
    {
        $actions = [];

        return $actions;
    }
}
