<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Ruta Principal (Redirección al Login)
|--------------------------------------------------------------------------
*/

// CAMBIO AQUÍ: Al entrar a la raíz ('/'), te manda directo al Login
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Rutas para Usuarios Normales (Requieren Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    
    // 1. Dashboard del Usuario (Mapa y Formulario)
    Route::get('/dashboard', [ReporteController::class, 'index'])->name('dashboard');

    // 2. Enviar un reporte (Guardar en BD)
    Route::post('/reportar', [ReporteController::class, 'store'])->name('reportes.store');

    // 3. Rutas de Perfil (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Rutas para ADMINISTRADORES (Requieren Login + Middleware 'isAdmin')
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/create', [AdminController::class, 'createAdmin'])->name('admin.create');
    
    // NUEVA RUTA: Marcar como resuelto
    Route::put('/reportes/{id}/resolver', [AdminController::class, 'resolver'])->name('reportes.resolver');
});

/*
|--------------------------------------------------------------------------
| Archivo de Autenticación de Breeze
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';