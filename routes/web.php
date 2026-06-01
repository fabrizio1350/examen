<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DeporteController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PerfilController;
use App\Models\Deporte;
use App\Models\Equipo;

// ── PÚBLICAS ──────────────────────────────────────────────────────────────────
Route::get('/', function () {
    return view('home', [
        'totalDeportes' => Deporte::count(),
        'totalEquipos'  => Equipo::count(),
    ]);
})->name('home');

Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── AUTENTICADAS ──────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Perfil — ambos roles
    Route::get('/perfil',           [PerfilController::class, 'index'])->name('perfil.index');
    Route::post('/perfil/nombre',   [PerfilController::class, 'updateNombre'])->name('perfil.nombre');
    Route::post('/perfil/password', [PerfilController::class, 'updatePassword'])->name('perfil.password');

    // ── SOLO ADMIN — gestión completa ─────────────────────────────────────────
    Route::middleware('solo.admin')->group(function () {
        // Deportes CRUD
        Route::get('/deportes/crear',       [DeporteController::class, 'create'])->name('deportes.create');
        Route::post('/deportes',            [DeporteController::class, 'store'])->name('deportes.store');
        Route::get('/deportes/{id}/editar', [DeporteController::class, 'edit'])->name('deportes.edit');
        Route::put('/deportes/{id}',        [DeporteController::class, 'update'])->name('deportes.update');
        Route::delete('/deportes/{id}',     [DeporteController::class, 'destroy'])->name('deportes.destroy');

        // Equipos CRUD (rutas estáticas PRIMERO para evitar conflicto con {id})
        Route::get('/equipos/crear',        [EquipoController::class, 'create'])->name('equipos.create');
        Route::post('/equipos',             [EquipoController::class, 'store'])->name('equipos.store');
        Route::get('/equipos/{id}/editar',  [EquipoController::class, 'edit'])->name('equipos.edit');
        Route::put('/equipos/{id}',         [EquipoController::class, 'update'])->name('equipos.update');
        Route::delete('/equipos/{id}',      [EquipoController::class, 'destroy'])->name('equipos.destroy');
    });

    // Ver catálogo — AMBOS roles (RF-07, RF-15, RF-17) — después de las rutas estáticas
    Route::get('/deportes',         [DeporteController::class, 'index'])->name('deportes.index');
    Route::get('/galeria',          [EquipoController::class, 'galeria'])->name('equipos.galeria');
    Route::get('/equipos',          [EquipoController::class, 'index'])->name('equipos.index');
    Route::get('/equipos/{id}',     [EquipoController::class, 'show'])->name('equipos.show');

    // ── SOLO USUARIO NORMAL — carrito ─────────────────────────────────────────
    Route::middleware('solo.usuario')->group(function () {
        Route::get('/carrito',               [CarritoController::class, 'index'])->name('carrito.index');
        Route::get('/carrito/confirmar',     [CarritoController::class, 'confirmar'])->name('carrito.confirmar');
        Route::post('/carrito/agregar/{id}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
        Route::post('/carrito/quitar/{id}',  [CarritoController::class, 'quitar'])->name('carrito.quitar');
        Route::post('/carrito/vaciar',       [CarritoController::class, 'vaciar'])->name('carrito.vaciar');
    });
});
