<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PacienteController;

use App\Models\Paciente;
use App\Models\Medico;
use App\Models\Cita;
use App\Models\Diagnostico;
use App\Models\Tratamiento;
use App\Models\Medicamento;

/*
|--------------------------------------------------------------------------
| Página principal
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Rutas protegidas
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard', [
            'pacientes'      => class_exists(Paciente::class) ? Paciente::count() : 0,
            'medicos'        => class_exists(Medico::class) ? Medico::count() : 0,
            'citas'          => class_exists(Cita::class) ? Cita::count() : 0,
            'diagnosticos'   => class_exists(Diagnostico::class) ? Diagnostico::count() : 0,
            'tratamientos'   => class_exists(Tratamiento::class) ? Tratamiento::count() : 0,
            'medicamentos'   => class_exists(Medicamento::class) ? Medicamento::count() : 0,
        ]);
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Perfil
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | CRUD Pacientes
    |--------------------------------------------------------------------------
    */

    Route::resource('pacientes', PacienteController::class);
});

require __DIR__.'/auth.php';