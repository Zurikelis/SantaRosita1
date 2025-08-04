<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\EnfermedadController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\ConsultaController;

use App\Http\Controllers\ConsultaMedicamentoController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\HistorialClinicoController;
use App\Http\Controllers\UserController;


Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

require __DIR__.'/auth.php';

Route::resource('roles','App\Http\Controllers\RolController');

Route::resource('pacientes','App\Http\Controllers\PacienteController');
Route::put('/pacientes/{idpaciente}',[PacienteController::class,'update']);

Route::resource('doctores','App\Http\Controllers\DoctorController');
Route::put('/doctores/{id_doctor}',[DoctorController::class,'update']);

Route::resource('enfermedades','App\Http\Controllers\EnfermedadController');
Route::put('/enfermedades/{id_enfermedad}',[EnfermedadController::class,'update']);

 //Route::resource('citas', CitaController::class)->middleware('auth');

Route::resource('citas', App\Http\Controllers\CitaController::class);
Route::put('/citas/{id_cita}', [CitaController::class, 'update'])->name('citas.update');

Route::resource('medicamentos', 'App\Http\Controllers\MedicamentoController');
Route::put('/medicamentos/{id}', [MedicamentoController::class, 'update']);

Route::resource('consultas', 'App\Http\Controllers\ConsultaController');
Route::put('/consultas/{id}', [ConsultaController::class, 'update']);



// Luego en las rutas:

// Sin usar 'use' al inicio, pero menos recomendado
Route::resource('consultamedicamentos', 'App\Http\Controllers\ConsultaMedicamentoController');
Route::put('consultamedicamentos/{id}', 'App\Http\Controllers\ConsultaMedicamentoController@update');

// Ruta resource para todas las operaciones CRUD
Route::resource('historial-clinico', HistorialClinicoController::class);

// O si prefieres definirlas manualmente:
Route::get('/historial', [HistorialClinicoController::class, 'index'])->name('historialclinicos.historialclinicos');
Route::post('/historial', [HistorialClinicoController::class, 'store'])->name('historialclinicos.store');
Route::get('/historial/{id}', [HistorialClinicoController::class, 'show'])->name('historialclinicos.show');
// ... otras rutas necesarias

Route::middleware(['auth'])->group(function () {
    Route::resource('roles', RolController::class);
    Route::put('/roles/{id_rol}', [RolController::class, 'update'])->name('roles.update');
});

Route::middleware(['auth'])->group(function () {
   Route::resource('users', UserController::class);
   Route::put('/users/{id_usuario}', [UserController::class, 'update'])->name('users.update');
});

//Route::middleware(['auth'])->group(function () {

    
    // Reporte de citas
  //  Route::get('/citas/reporte', [CitaController::class, 'reporte'])
    //    ->name('citas.reporte');
//});
Route::middleware(['auth'])->group(function () {
    Route::get('/ver-citas', [CitaController::class, 'verCitas'])
        ->name('citas.ver');
});
Route::get('/reporte-medicamentos-receptados', [App\Http\Controllers\ConsultaMedicamentoController::class, 'reporte'])
    ->name('medicamentosreceptados.reporte');
Route::get('/reporte-lista-pacientes', [App\Http\Controllers\PacienteController::class, 'reportePacientes'])
    ->name('reportelistapacientes.listapacientes');
Route::middleware(['auth'])->group(function () {
    Route::get('/reporte-historial-enfermedades', [EnfermedadController::class, 'historial'])
        ->name('reporteshistorialenfermedades.historialenfermedades');
});

