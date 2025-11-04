<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KategoriBarangResource\Pages;
use App\Models\KategoriBarang;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;

class KategoriBarangResource extends Resource
{
    protected static ?string $model = KategoriBarang::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?string $navigationLabel = 'Kategori Barang Inventaris';
    protected static ?string $pluralModelLabel = 'Kategori Barang Inventaris';
    protected static ?string $modelLabel = 'Kategori Barang Inventaris';
    protected static ?string $navigationGroup = 'Manajemen Inventaris';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->role === 'admin';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
        TextInput::make('nama_kategori')
            ->label('Nama Kategori')
            ->required()
            ->maxLength(100)
            ->rules(fn ($get, $record) => [
                Rule::unique('kategori_barangs', 'nama_kategori')->ignore($record?->id),
            ]),
            ]);
    }

public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('no')->label('No')->rowIndex()->alignCenter()->sortable(false),
            TextColumn::make('id')->label('ID')->sortable(),
            TextColumn::make('nama_kategori')->label('Nama Kategori')->searchable()->sortable(),
            TextColumn::make('created_at')->label('Dibuat')->dateTime(),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
            Tables\Actions\Action::make('lihatDetail')
                ->label('Lihat Detail')
                ->url(fn ($record) => route('filament.admin.resources.kategori-barangs.view', ['record' => $record->id]))
                ->icon('heroicon-o-eye'),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([
            Tables\Actions\DeleteBulkAction::make(),
            ]),
        ]);
}
    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKategoriBarangs::route('/'),
            'create' => Pages\CreateKategoriBarang::route('/create'),
            'edit' => Pages\EditKategoriBarang::route('/{record}/edit'),
            'view' => Pages\ViewKategoriBarang::route('/{record}/view'),
        ];
    }
}
