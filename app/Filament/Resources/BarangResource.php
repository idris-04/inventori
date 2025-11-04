<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BarangResource\Pages;
use App\Models\Barang;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BarangResource extends Resource
{
    protected static ?string $navigationLabel = 'Data Inventaris';
    protected static ?string $pluralLabel = 'Data Inventaris';
    protected static ?string $modelLabel = 'Data Inventaris';
    protected static ?string $model = Barang::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Manajemen Inventaris';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('kategori_id')
                ->label('Kategori Barang')
                ->relationship('kategori', 'nama_kategori')
                ->searchable()
                ->required(),

            Forms\Components\TextInput::make('kode_barang')
                ->label('Kode Barang')
                ->required()
                ->unique(ignoreRecord: true)
                ->helperText('Harus unik. Jika ada duplikat akan otomatis ditambahkan akhiran huruf.'),

            Forms\Components\TextInput::make('nama_barang')->required()->label('Nama Barang'),
            Forms\Components\TextInput::make('merk_type')->label('Merk / Type'),
            Forms\Components\TextInput::make('no_sertifikat')->label('No Sertifikat / Pabrik'),
            Forms\Components\TextInput::make('bahan'),
            Forms\Components\TextInput::make('asal_perolehan')->required()->label('Asal / Cara Perolehan'),
            Forms\Components\TextInput::make('tahun_perolehan')->required()->numeric()->label('Tahun Perolehan'),
            Forms\Components\TextInput::make('ukuran_konstruksi')->label('Ukuran / Konstruksi'),
            Forms\Components\TextInput::make('satuan'),
            Forms\Components\TextInput::make('lokasi')->required(),
            Forms\Components\TextInput::make('jumlah_barang')->required()->numeric()->label('Jumlah Barang'),
            Forms\Components\TextInput::make('harga_barang')->required()->numeric()->prefix('Rp')->label('Harga Barang'),

            Forms\Components\Select::make('kondisi')
                ->label('Kondisi Barang')
                ->options([
                    'Baik' => 'Baik',
                    'Rusak Ringan' => 'Rusak Ringan',
                    'Rusak' => 'Rusak',
                ])
                ->default('Baik')
                ->required(),

            Forms\Components\Textarea::make('keterangan')->rows(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('no')
                    ->label('No')
                    ->rowIndex()
                    ->alignCenter()
                    ->sortable(false),

                Tables\Columns\TextColumn::make('kategori.nama_kategori')->label('Kategori')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('kode_barang')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('nama_barang')->sortable()->searchable(),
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
                Tables\Columns\TextColumn::make('kondisi')->label('Kondisi')->colors([
                    'success' => 'Baik',
                    'warning' => 'Rusak Ringan',
                    'danger' => 'Rusak',
                ])->icons([
                    'heroicon-m-check-circle' => 'Baik',
                    'heroicon-m-exclamation-triangle' => 'Rusak Ringan',
                    'heroicon-m-x-circle' => 'Rusak',
                ])->sortable(),
                Tables\Columns\TextColumn::make('keterangan')->limit(30),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('kategori_id')->label('Filter Kategori')->relationship('kategori', 'nama_kategori'),
                Tables\Filters\SelectFilter::make('lokasi')->label('Filter Lokasi')->options(fn () => Barang::query()->pluck('lokasi', 'lokasi')->unique()),
                Tables\Filters\SelectFilter::make('asal_perolehan')->label('Filter Asal Perolehan')->options(fn () => Barang::query()->pluck('asal_perolehan', 'asal_perolehan')->unique()),
                Tables\Filters\SelectFilter::make('tahun_perolehan')->label('Filter Tahun Perolehan')->options(fn () => Barang::query()->pluck('tahun_perolehan', 'tahun_perolehan')->unique()),
                Tables\Filters\SelectFilter::make('kondisi')->label('Filter Kondisi')->options([
                    'Baik' => 'Baik',
                    'Rusak Ringan' => 'Rusak Ringan',
                    'Rusak' => 'Rusak',
                ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->visible(fn ($record) => auth()->user()->role === 'admin'),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn ($record) => auth()->user()->role === 'admin')
                    ->requiresConfirmation()
                    ->modalHeading('Hapus Data Barang')
                    ->modalSubheading(fn ($record) => 'Apakah kamu yakin ingin menghapus barang dengan kode: ' . $record->kode_barang . '?')
                    ->successNotificationTitle('Data berhasil dihapus'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->visible(fn () => auth()->user()->role === 'admin'),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->when(request('filter.kondisi'), function ($query) {
                $query->where('kondisi', request('filter.kondisi'));
            });
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBarangs::route('/'),
            'create' => Pages\CreateBarang::route('/create'),
            'edit' => Pages\EditBarang::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return true;
    }

    public static function canCreate(): bool
    {
        return in_array(auth()->user()->role, ['admin', 'staff']);
    }

    public static function canEdit($record): bool
    {
        return in_array(auth()->user()->role, ['admin']);
    }

    public static function canDelete($record): bool
    {
        return in_array(auth()->user()->role, ['admin']);
    }
}
