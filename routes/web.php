<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/productos', [App\Http\Controllers\ProductoController::class, 'index'])
    ->name('productos.index');
Route::get('/productos/{id}', [App\Http\Controllers\ProductoController::class, 'show'])
    ->name('productos.show');

Route::get('/contacto', [App\Http\Controllers\ContactoController::class, 'index'])
    ->name('contacto');
Route::post('/contacto.enviar', [App\Http\Controllers\ContactoController::class, 'enviar'])
    ->name('contacto.enviar');
Route::post('/contacto', [App\Http\Controllers\ContactoController::class, 'store'])
    ->name('contacto.store');

Route::post('/login', [App\Http\Controllers\AuthController::class, 'ingresar'])
    ->name('login');
    Route::post('/registro', [App\Http\Controllers\AuthController::class, 'registrar'])
    ->name('registro');

    use App\Http\Controllers\Admin\ProductoController
    as AdminProductoController;

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('productos', AdminProductoController::class)
        ->except(['show', 'destroy']);

    Route::patch('/productos/{producto}/estado',
        [AdminProductoController::class, 'cambiarEstado'])
        ->name('productos.estado');

    Route::get('/productos/{producto}/comentarios',
        [AdminProductoController::class, 'comentarios'])
        ->name('productos.comentarios');


});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
