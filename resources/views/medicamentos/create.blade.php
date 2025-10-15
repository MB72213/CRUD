@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h1 class="mb-4">{{ isset($med) ? 'Editar Medicamento' : 'Novo Medicamento' }}</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ isset($med) ? route('medicamentos.update', $med->id) : route('medicamentos.store') }}" method="POST">
        @csrf
        @if(isset($med)) @method('PUT') @endif

        <div class="mb-3">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" name="nome" class="form-control" value="{{ old('nome', $med->nome ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label for="principio_ativo" class="form-label">Princípio Ativo</label>
            <input type="text" name="principio_ativo" class="form-control" value="{{ old('principio_ativo', $med->principio_ativo ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label for="laboratorio" class="form-label">Laboratório</label>
            <input type="text" name="laboratorio" class="form-control" value="{{ old('laboratorio', $med->laboratorio ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label for="preco" class="form-label">Preço</label>
            <input type="number" name="preco" class="form-control" value="{{ old('preco', $med->preco ?? '') }}" step="0.01" required>
        </div>
        <div class="mb-3">
            <label for="quantidade" class="form-label">Quantidade</label>
            <input type="number" name="quantidade" class="form-control" value="{{ old('quantidade', $med->quantidade ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label for="descricao" class="form-label">Descrição (opcional)</label>
            <textarea name="descricao" class="form-control">{{ old('descricao', $med->descricao ?? '') }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">{{ isset($med) ? 'Atualizar' : 'Salvar' }}</button>
        <a href="{{ route('medicamentos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
