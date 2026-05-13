<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegistroController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RutaController;

Route::get('/', [RegistroController::class, 'create'])->name('registro.formulario');

Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');

Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

Route::get('/password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');

Route::post('/password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified']);

Route::get('/email/verify', function () {
    return view('verifica_email');
})->middleware('auth')->name('verification.notice');


Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill(); 
    return redirect('/'); 
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Correo de verificación reenviado!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');


Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.guardar');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::get('/registro', [RegistroController::class, 'create'])->name('registro.formulario');
Route::post('/registro', [RegistroController::class, 'store'])->name('registro.guardar');


Route::get('/home', [HomeController::class, 'index'])->middleware(['auth', 'verified'])->name('home');

Route::get('/perfil', [PerfilController::class, 'show'])->middleware(['auth', 'verified'])->name('perfil.mostrar');

Route::post('/perfil', [PerfilController::class, 'update'])->middleware(['auth', 'verified'])->name('perfil.actualizar');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');

    Route::get('/vehicles/create', [VehicleController::class, 'create'])->name('vehicles.create');
    Route::post('/vehicles', [VehicleController::class, 'store'])->name('vehicles.store');

    Route::get('/vehicles/{vehicle}/edit', [VehicleController::class, 'edit'])->name('vehicles.edit');
    Route::post('/vehicles/{vehicle}', [VehicleController::class, 'update'])->name('vehicles.update');

    Route::post('/vehicles/{vehicle}/delete', [VehicleController::class, 'destroy'])->name('vehicles.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/rutes', [RutaController::class, 'index'])->name('rutes.index');

    Route::get('/rutes/crear', [RutaController::class, 'create'])->name('rutes.create');
    Route::post('/rutes', [RutaController::class, 'store'])->name('rutes.store');

    Route::get('/rutes/{ruta}/editar', [RutaController::class, 'edit'])->name('rutes.edit');
    Route::post('/rutes/{ruta}', [RutaController::class, 'update'])->name('rutes.update');
    Route::post('/rutes/{ruta}/esborrar', [RutaController::class, 'destroy'])->name('rutes.destroy');

    Route::post('/rutes/{ruta}/reservar', [ReservationController::class, 'store'])->name('reserves.store');

    Route::get('/reserves', [ReservationController::class, 'index'])->name('reserves.index');

    Route::post('/reserves/{reserva}/cancelar', [ReservationController::class, 'cancel'])->name('reserves.cancel');
});

Route::get('/buscar-rutes', [RutaController::class, 'search'])->name('rutes.search');

Route::middleware(['auth','verified'])->group(function () {

    Route::get('/rutes', [RutaController::class, 'index'])->name('rutes.index');
    Route::get('/rutes/create', [RutaController::class, 'create'])->name('rutes.create');
    Route::post('/rutes', [RutaController::class, 'store'])->name('rutes.store');

    Route::get('/rutes/{ruta}/edit', [RutaController::class, 'edit'])->name('rutes.edit');
    Route::post('/rutes/{ruta}', [RutaController::class, 'update'])->name('rutes.update');
    Route::post('/rutes/{ruta}/delete', [RutaController::class, 'destroy'])->name('rutes.destroy');

    Route::post('/rutes/{ruta}/reservar', [ReservationController::class, 'store'])->name('reserves.store');
    Route::get('/reserves', [ReservationController::class, 'index'])->name('reserves.index');
    Route::post('/reserves/{reserva}/cancelar', [ReservationController::class, 'cancel'])->name('reserves.cancel');
});

Route::get('/rutes', [RutaController::class, 'publicIndex'])->name('rutes.public');
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/mis-rutes', [RutaController::class, 'myRutes'])->name('rutes.mis');
});
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/rutes/disponibles', [RutaController::class, 'publicIndex'])->name('rutes.public');
    Route::post('/rutes/{ruta}/reservar', [ReservationController::class, 'store'])->name('reserves.store');
});
Route::middleware(['auth','verified'])->group(function () {
    Route::get('/rutes/{ruta}/reserves', [ReservationController::class, 'manage'])->name('reserves.manage');
    Route::post('/reserves/{reserva}/accept', [ReservationController::class, 'accept'])->name('reserves.accept');
    Route::post('/reserves/{reserva}/reject', [ReservationController::class, 'reject'])->name('reserves.reject');
});

