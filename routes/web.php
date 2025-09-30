<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ConsultasController;
use App\Http\Controllers\ProductosController;
use App\Http\Controllers\VentaController;

// Ruta principal - Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Rutas de productos
Route::prefix('productos')->group(function () {
    // Listar productos
    Route::get('/', [ProductosController::class, 'index'])->name('productos.listar');
    
    // Guardar producto (desde modal)
    Route::post('/registrar', [ProductosController::class, 'store'])->name('productos.guardar');
    
    // Editar producto
    Route::get('/editar/{id}', [ProductosController::class, 'edit'])->name('productos.editar');
    Route::post('/actualizar/{id}', [ProductosController::class, 'update'])->name('productos.actualizar');
    
    // Eliminar producto
    Route::delete('/eliminar/{id}', [ProductosController::class, 'destroy'])->name('productos.eliminar');
});

// Rutas de proveedores
Route::prefix('proveedores')->group(function () {
    Route::get('/', function () {
        return view('proveedores.listar');
    })->name('proveedores.listar');
});

// Ruta de categorías
Route::get('/categorias', function () {
    return view('categorias.listar');
})->name('categorias.listar');

// Rutas de Ventas
Route::prefix('ventas')->group(function () {
    Route::get('/', [VentaController::class, 'index'])->name('ventas.index');
    Route::get('/create', [VentaController::class, 'create'])->name('ventas.create');
    Route::post('/', [VentaController::class, 'store'])->name('ventas.store');
    Route::get('/{id}', [VentaController::class, 'show'])->name('ventas.show');
    Route::post('/add-to-cart', [VentaController::class, 'addToCart'])->name('ventas.addToCart');
    Route::delete('/remove-from-cart/{id}', [VentaController::class, 'removeFromCart'])->name('ventas.removeFromCart');
    Route::delete('/clear-cart', [VentaController::class, 'clearCart'])->name('ventas.clearCart');
    });