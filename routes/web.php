<?php

use App\Http\Controllers\EventoController;
use App\Http\Controllers\InvitadoController;
use App\Http\Controllers\InvitacionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('users', UserController::class)->middleware('can:admin');

    Route::resource('eventos', EventoController::class);

    Route::prefix('eventos/{evento}/invitados')->name('eventos.invitados.')->group(function () {
        Route::get('/', [InvitadoController::class, 'index'])->name('index');
        Route::get('/create', [InvitadoController::class, 'create'])->name('create');
        Route::post('/', [InvitadoController::class, 'store'])->name('store');
        Route::get('/{invitado}', [InvitadoController::class, 'show'])->name('show');
        Route::get('/{invitado}/edit', [InvitadoController::class, 'edit'])->name('edit');
        Route::put('/{invitado}', [InvitadoController::class, 'update'])->name('update');
        Route::delete('/{invitado}', [InvitadoController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('eventos/{evento}/invitaciones')->name('eventos.invitaciones.')->group(function () {
        Route::get('/', [InvitacionController::class, 'index'])->name('index');
        Route::get('/create', [InvitacionController::class, 'create'])->name('create');
        Route::post('/', [InvitacionController::class, 'store'])->name('store');
        Route::get('/{invitacion}', [InvitacionController::class, 'show'])->name('show');
        Route::get('/{invitacion}/edit', [InvitacionController::class, 'edit'])->name('edit');
        Route::put('/{invitacion}', [InvitacionController::class, 'update'])->name('update');
        Route::delete('/{invitacion}', [InvitacionController::class, 'destroy'])->name('destroy');
        Route::post('/{invitacion}/confirmar', [InvitacionController::class, 'confirmar'])->name('confirmar');
    });
});
