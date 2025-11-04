<?php

namespace App\Filament\Resources\KategoriBarangResource\Pages;
use App\Filament\Resources\KategoriBarangResource\Pages\ViewKategoriBarang;
use Filament\Tables\Actions\Action;

use App\Filament\Resources\KategoriBarangResource;
use App\Models\KategoriBarang;
use Filament\Resources\Pages\Page;
use Filament\Tables;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;

class ViewKategoriBarang extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string $resource = KategoriBarangResource::class;
    protected static string $view = 'filament.pages.view-kategori-barang';
    protected KategoriBarang $record;
    public function mount($record): void
    {
        $this->record = KategoriBarang::findOrFail($record);
    }
    protected function getRecord(): KategoriBarang
    {
        return $this->record;
    }
    public function getTableQuery()
    {
        return $this->record->barangs()->getTableQuery();
    }
    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->query(fn () => $this->record->barangs()->getQuery())
            ->columns([
                Tables\Columns\TextColumn::make('kode_barang')->sortable(),
                Tables\Columns\TextColumn::make('nama_barang')->sortable(),
                Tables\Columns\TextColumn::make('merk_type')->label('Merk / Type'),
                Tables\Columns\TextColumn::make('no_sertifikat'),
                Tables\Columns\TextColumn::make('bahan'),
                Tables\Columns\TextColumn::make('asal_perolehan')->label('Asal Perolehan'),
                Tables\Columns\TextColumn::make('tahun_perolehan'),
                Tables\Columns\TextColumn::make('ukuran_konstruksi'),
                Tables\Columns\TextColumn::make('satuan'),
                Tables\Columns\TextColumn::make('lokasi'),
                Tables\Columns\TextColumn::make('jumlah_barang'),
                Tables\Columns\TextColumn::make('harga_barang')->money('IDR', true)->label('Harga Barang'),
                Tables\Columns\TextColumn::make('keterangan')->limit(30),
            ]);
            Action::make('lihat')
    ->label('Lihat Detail')
    ->url(fn ($record) => ViewKategoriBarang::getUrl(['record' => $record->id]))
    ->icon('heroicon-o-eye');
    }
}
