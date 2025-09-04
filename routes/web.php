<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\MascotaControllerMMM;
use Illuminate\Support\Facades\Auth;
use App\Models\MascotaMMM;

//Ruta a la zona pública (simplemente accediendo a / vía GET)
Route::get('/', function () {
    $mascotas = MascotaMMM::where('publica', 'Si')->get();
    return view('principal', ['mascotasMMM' => $mascotas]);
})->name('zonapublica');

//Ruta a la zona privada (simplemente accediendo a /zonaprivada vía GET)
Route::get('/zonaprivada', function () {
    $mascotas = MascotaMMM::where('user_id', Auth::id())->get();
    return view('privada.principal', ['mascotasMMM' => $mascotas]);
})->middleware('auth')->name('zonaprivada');

//Creamos una ruta nombrada (formlogin) tipo GET a '/login' que mostrará el formulario
Route::get('/login', [LoginController::class, 'mostrarFormularioLoginMMM'])->name('formlogin');
//Creamos una ruta nombrada (login) tipo POST a '/login' que procesará el formulario
Route::post('/login', [LoginController::class, 'loginMMM'])->name('login');
//Creamos una ruta nombrada (logout) tipo POST a '/logout' que cerrará la sesión
Route::get('/logout', [LoginController::class, 'logoutMMM'])->name('logout');

// Formulario de registro
Route::get('/mascota/nueva', [MascotaControllerMMM::class, 'mostrarFormRegistro'])->middleware('auth')->name('formmascotaMMM');
// Acción de registrar
Route::post('/mascota/nueva', [MascotaControllerMMM::class, 'registrar'])->middleware('auth')->name('nuevamascotaMMM');
// Acción de votar
Route::post('/mascota/{id}/votar', [MascotaControllerMMM::class, 'votar'])->middleware('auth')->name('votar');