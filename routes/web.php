<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard'); // We might want to change this view or layout too
    })->name('dashboard');
    
    Route::get('/users', \App\Livewire\Users::class)->name('users.index');
    Route::get('/products', \App\Livewire\Products::class)->name('products.index');
    Route::get('/audits', \App\Livewire\Audits::class)->name('audits.index');
});
