@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h1 class="mb-4">Lista de Medicamentos</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('medicamentos.create') }}" class="btn btn-primary mb-3">+ Novo Medicamento</a>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Princípio Ativo</th>
                    <th>Laboratório</th>
                    <th>Preço</th>
                    <th>Quantidade</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($medicamentos as $med)
                <tr>
                    <td>{{ $med->id }}</td>
                    <td>{{ $med->nome }}</td>
                    <td>{{ $med->principio_ativo }}</td>
                    <td>{{ $med->laboratorio }}</td>
                    <td>R$ {{ number_format($med->preco, 2, ',', '.') }}</td>
                    <td>{{ $med->quantidade }}</td>
                    <td>
                        <a href="{{ route('medicamentos.show', $med->id) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('medicamentos.edit', $med->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('medicamentos.destroy', $med->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza?')">Excluir</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Nenhum medicamento encontrado.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $medicamentos->links() }}
</div>
@endsection
