@extends('layouts.app')

@section('content')
<div class="row justify-content-center w-100 m-0">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4 text-center">
                @if($cliente->foto)
                    <img src="{{ asset('storage/' . $cliente->foto) }}" alt="Foto de {{ $cliente->nombre }}" 
                        class="rounded-circle object-fit-cover border shadow-sm mb-3" 
                        style="width: 130px; height: 130px;">
                @else
                    <div class="d-inline-flex align-items-center justify-content-center bg-secondary text-white rounded-circle fw-bold mb-3" 
                        style="width: 130px; height: 130px; font-size: 3.5rem;">
                        {{ substr($cliente->nombre, 0, 1) }}
                    </div>
                @endif
                <h3 class="mb-1 fw-bold">{{ $cliente->nombre }}</h3>
                <p class="text-muted small mb-4">Detalhes do Cadastro</p>

                <ul class="list-group list-group-flush text-start mb-4">
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-secondary small fw-bold text-uppercase">ID do Cliente</span>
                        <span class="fw-semibold">#{{ $cliente->id }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-secondary small fw-bold text-uppercase">Telefone</span>
                        <span>{{ $cliente->telefono }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-secondary small fw-bold text-uppercase">E-mail</span>
                        <span class="text-primary">{{ $cliente->email }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-secondary small fw-bold text-uppercase">Data de Cadastro</span>
                        <span>{{ $cliente->created_at->format('d/m/Y H:i') }}</span>
                    </li>
                </ul>

                <div class="d-flex justify-content-between gap-2 mt-4">
                    <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary px-4">Voltar</a>
                    <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-primary px-4">Editar Cliente</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
