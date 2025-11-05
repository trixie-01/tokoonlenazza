<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProdukResource\Pages;
use App\Models\Produk;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;

class ProdukResource extends Resource
{
    protected static ?string $model = Produk::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Manajemen Produk';
    protected static ?string $navigationLabel = 'Produk';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('product_name')
                ->label('Nama Produk')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('product_code')
                ->label('Kode Produk')
                ->required()
                ->maxLength(100),

            Forms\Components\TextInput::make('price')
                ->label('Harga')
                ->numeric()
                ->prefix('Rp')
                ->required(),

            Forms\Components\TextInput::make('quantity')
                ->label('Stok')
                ->numeric()
                ->required(),

            Forms\Components\DatePicker::make('tanggal_masuk')
                ->label('Tanggal Masuk')
                ->required(),

            // Upload foto produk
            SpatieMediaLibraryFileUpload::make('product_images')
                ->collection('product_images')
                ->disk('public')
                ->label('Foto_Produk'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            // Kolom gambar
            SpatieMediaLibraryImageColumn::make('product_images')
                ->label('Foto')
                ->disk('public')
                ->height(80)
                ->width(80)
                ->collection('product_images')
                ->circular(),
                
            Tables\Columns\TextColumn::make('product_name')
                ->label('Nama Produk')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('price')
                ->label('Harga')
                ->money('IDR')
                ->sortable(),

            Tables\Columns\TextColumn::make('quantity')
                ->label('Stok'),

            Tables\Columns\TextColumn::make('tanggal_masuk')
                ->label('Tanggal Masuk')
                ->date()
                ->sortable(),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
            ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProduk::route('/'),
            'create' => Pages\CreateProduk::route('/create'),
            'edit' => Pages\EditProduk::route('/{record}/edit'),
        ];
    }
}