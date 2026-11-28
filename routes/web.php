<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MarcaController as AdminMarcaController;
use App\Http\Controllers\Admin\SapatilhaController as AdminSapatilhaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('inicio');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:administrar'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('marcas', AdminMarcaController::class)->parameters(['marcas' => 'marca']);
    Route::resource('sapatilhas', AdminSapatilhaController::class)->parameters(['sapatilhas' => 'sapatilha']);
});
