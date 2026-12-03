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
    use App\Http\Controllers\Admin\CategoriaController;
    use App\Http\Controllers\Admin\MarcaController;
    use App\Http\Controllers\Admin\ComentarioController;
    use App\Http\Controllers\Admin\UsuarioController;
    use App\Http\Controllers\Admin\PerfilController;

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('productos', AdminProductoController::class)
        ->only(['index', 'edit','create']);

    Route::get('/productos/{producto}/comentarios',
        [AdminProductoController::class, 'comentarios'])
        ->name('productos.comentarios');

Route::get('/categorias', [CategoriaController::class, 'index'])
    ->name('categorias.index');

Route::get('/categorias/create', [CategoriaController::class, 'create'])
    ->name('categorias.create');

Route::get('/categorias/{id}/edit', [CategoriaController::class, 'edit'])
    ->name('categorias.edit');

 Route::get('/marcas', [MarcaController::class, 'index'])
    ->name('marcas.index');

Route::get('/marcas/create', [MarcaController::class, 'create'])
    ->name('marcas.create');

Route::get('/marcas/{id}/edit', [MarcaController::class, 'edit'])
    ->name('marcas.edit');

   Route::get('/comentarios', [ComentarioController::class, 'index'])
    ->name('comentarios.index'); 

   Route::get('/usuarios', [UsuarioController::class, 'index'])
    ->name('usuarios.index');

Route::get('/usuarios/create', [UsuarioController::class, 'create'])
    ->name('usuarios.create');

Route::get('/usuarios/{id}/edit', [UsuarioController::class, 'edit'])
    ->name('usuarios.edit');
    
  Route::get('/perfiles', [PerfilController::class, 'index'])
    ->name('perfiles.index');

Route::get('/perfiles/create', [PerfilController::class, 'create'])
    ->name('perfiles.create');

Route::get('/perfiles/{id}/edit', [PerfilController::class, 'edit'])
    ->name('perfiles.edit');  
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
