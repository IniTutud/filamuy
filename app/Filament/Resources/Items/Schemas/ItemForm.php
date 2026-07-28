<?php

namespace App\Filament\Resources\Items\Schemas;

use App\Models\Item;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->label('Kategori')
                    ->required(),

                // NAMA PRODUK (Mengisi slug otomatis saat selesai ngetik/pindah kolom)
                TextInput::make('name')
                    ->label('Nama Produk')
                    ->required()
                    ->live(onBlur: true)
                    // Typehint $set dihapus agar tidak terjadi TypeError antar versi Filament
                    ->afterStateUpdated(fn ($set, ?string $state) => $set('slug', Str::slug($state))),

                // SLUG (Terisi otomatis, Ditinggalkan readOnly/disabled agar user tidak usah mengetik)
                TextInput::make('slug')
                    ->label('Slug / URL')
                    ->required()
                    ->readOnly() // Mengunci inputan agar murni otomatis dari nama produk
                    ->unique(Item::class, 'slug', ignoreRecord: true),

                TextInput::make('brand')
                    ->label('Merk/Brand')
                    ->required(),

                TextInput::make('price')
                    ->label('Harga')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                TextInput::make('stock')
                    ->label('Stok')
                    ->numeric()
                    ->default(0)
                    ->required(),

                Textarea::make('description')
                    ->label('Deskripsi Produk')
                    ->columnSpanFull(),

                KeyValue::make('specifications')
                    ->label('Spesifikasi Produk')
                    ->keyLabel('Nama Fitur')
                    ->valueLabel('Keterangan / Nilai')
                    ->addActionLabel('Tambah Spesifikasi')
                    ->reorderable()
                    ->columnSpanFull(),

                FileUpload::make('images')
                    ->label('Galeri Foto Produk')
                    ->multiple()
                    ->directory('products')
                    ->reorderable()
                    ->columnSpanFull(),
            ]);
    }
}