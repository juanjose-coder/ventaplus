<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\ImpuestoController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

// Zona pública: login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Zona privada: requiere sesión iniciada
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD de tablas maestras
    Route::resource('categorias', CategoriaController::class)->except('show');
    Route::resource('marcas', MarcaController::class)->except('show');
    Route::resource('proveedores', ProveedorController::class)->except('show');
    Route::resource('clientes', ClienteController::class)->except('show');
    Route::resource('impuestos', ImpuestoController::class)->except('show');
    Route::resource('productos', ProductoController::class)->except('show');

    // Transacción de ventas
    Route::get('ventas/{venta}/pdf', [VentaController::class, 'pdf'])->name('ventas.pdf');
    Route::resource('ventas', VentaController::class)->only(['index', 'create', 'store', 'show']);

    // Solo administradores
    Route::middleware('rol:admin')->group(function () {
        Route::resource('usuarios', UserController::class)->except('show');
        Route::get('empresa', [EmpresaController::class, 'edit'])->name('empresa.edit');
        Route::put('empresa', [EmpresaController::class, 'update'])->name('empresa.update');
    });
});
