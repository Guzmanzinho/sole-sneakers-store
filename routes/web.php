<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MarcaController as AdminMarcaController;
use App\Http\Controllers\Admin\SapatilhaController as AdminSapatilhaController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\FavoritoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImagemLocalController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SapatilhaController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('inicio');
Route::get('/sapatilhas', [SapatilhaController::class, 'index'])->name('sapatilhas.index');
Route::get('/sapatilhas/{sapatilha:slug}', [SapatilhaController::class, 'show'])->name('sapatilhas.show');
Route::get('/marcas', [MarcaController::class, 'index'])->name('marcas.index');
Route::get('/marcas/{marca:slug}', [MarcaController::class, 'show'])->name('marcas.show');
Route::get('/contactos', [ContactoController::class, 'create'])->name('contactos');
Route::post('/contactos', [ContactoController::class, 'store'])->middleware('throttle:5,1')->name('contactos.enviar');
Route::get('/storage/catalogo/{ficheiro}', ImagemLocalController::class)
    ->where('ficheiro', '[A-Za-z0-9]{40}\.(jpg|jpeg|png|webp)');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware(['auth', 'can:usar-favoritos'])->prefix('favoritos')->name('favoritos.')->group(function () {
    Route::get('/', [FavoritoController::class, 'index'])->name('index');
    Route::post('/{sapatilha:slug}', [FavoritoController::class, 'store'])->name('store');
    Route::delete('/{sapatilha:slug}', [FavoritoController::class, 'destroy'])->name('destroy');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:administrar'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('marcas', AdminMarcaController::class)->parameters(['marcas' => 'marca']);
    Route::resource('sapatilhas', AdminSapatilhaController::class)->parameters(['sapatilhas' => 'sapatilha']);
});
