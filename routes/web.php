<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\ProductManager;

Route::get('/', function () {
    return view('catalog.index');
})->name('catalog');

require __DIR__ . '/auth.php';

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/products', ProductManager::class)->name('products');
});