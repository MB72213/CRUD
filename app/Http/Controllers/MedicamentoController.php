<?php

namespace App\Http\Controllers;

use App\Models\Medicamento;
use Illuminate\Http\Request;

class MedicamentoController extends Controller
{
    public function index() {
        $meds = Medicamento::all();
        return view('medicamentos.index', compact('meds'));
    }

    public function create() {
        return view('medicamentos.create');
    }

    public function store(Request $r) {
        Medicamento::create($r->all());
        return redirect()->route('medicamentos.index');
    }

    public function edit(Medicamento $medicamento) {
        return view('medicamentos.edit', compact('medicamento'));
    }

    public function update(Request $r, Medicamento $medicamento) {
        $medicamento->update($r->all());
        return redirect()->route('medicamentos.index');
    }

    public function destroy(Medicamento $medicamento) {
        $medicamento->delete();
        return redirect()->route('medicamentos.index');
    }
}
