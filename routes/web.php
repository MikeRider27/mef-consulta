<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultaPagosController;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('home') : view('auth.login');
})->name('inicio');

Auth::routes();

// Página principal del dashboard (Laravel por defecto)
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


// ===================================================
// 📌 RUTAS DEL MÓDULO DE CONSULTA DE PAGOS DEL MEF
// ===================================================

// 1️⃣ Ruta para obtener el captcha del MEF
Route::get('/captcha', [ConsultaPagosController::class, 'obtenerCaptcha'])->name('captcha.mef');

// 2️⃣ Ruta para la vista del formulario de consulta
Route::get('/pagos/consulta', function () {
    return view('pagos.consulta');
})->name('pagos.consulta');

// 3️⃣ Ruta para enviar los datos al MEF (consulta real)
Route::post('/pagos/consultar', [ConsultaPagosController::class, 'consultarPagos'])->name('pagos.consultar');
