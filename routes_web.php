<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MedicamentoController;

Route::get('/', function () {
    return redirect()->route('medicamentos.index');
});

Route::resource('medicamentos', MedicamentoController::class);
