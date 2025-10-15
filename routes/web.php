<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MedicamentoController;

// Redireciona a raiz para a lista de medicamentos
Route::get('/', function () {
    return redirect()->route('medicamentos.index');
});

// Rotas CRUD de medicamentos
Route::resource('medicamentos', MedicamentoController::class);
