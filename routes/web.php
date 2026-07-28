<?php

use Illuminate\Support\Facades\Route;
use App\Models\Item; // 1. Import Model Item di paling atas

// 2. Route untuk halaman depan (index.blade.php)
Route::get('/', function () {
    // Ambil semua data produk dari database yang diinput lewat Filament
    $items = Item::latest()->get(); 

    // Kirim data $items ke view index.blade.php
    return view('index', compact('items'));
});

Route::view('/products', 'products.index')->name('products.index');


// 3. Route untuk Halaman Detail Produk (opsional, jika kartu diklik)
Route::get('/product/{slug}', function ($slug) {
    $item = Item::where('slug', $slug)->firstOrFail();

    return view('products.Sshow', compact('item')); // sesuaikan nama file blade detailmu
})->name('items.show');