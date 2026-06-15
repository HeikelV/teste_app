@extends('layouts.app')

@section('content')
<div class="row justify-content-center w-100 m-0">
    <div class="col-md-10">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="card-title m-0">Clientes</h3>
                        <p class="text-muted small m-0">Administração de clientes do sistema</p>
                    </div>
                    <a href="{{ route('clientes.create') }}" class="btn btn-primary">Novo Cliente</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 80px;">Foto</th>
                                <th>Nome</th>
                                <th>Telefone</th>
                                <th>E-mail</th>
                                <th style="width: 180px;" class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($clientes as $cliente)
                                <tr>
                                    <td>
                                        @if($cliente->foto)
                                            <img src="{{ asset('storage/' . $cliente->foto) }}" alt="Foto de {{ $cliente->nombre }}" 
                                                class="rounded-circle object-fit-cover" 
                                                style="width: 45px; height: 45px; cursor: pointer;"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#imageModal"
                                                data-bs-image="{{ asset('storage/' . $cliente->foto) }}"
                                                data-bs-name="{{ $cliente->nombre }}">
                                        @else
                                            <div class="d-inline-flex align-items-center justify-content-center bg-secondary text-white rounded-circle fw-bold" style="width: 45px; height: 45px; font-size: 1.1rem;">
                                                {{ substr($cliente->nombre, 0, 1) }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="fw-semibold">{{ $cliente->nombre }}</td>
                                    <td>{{ $cliente->telefono ?? 'N/A' }}</td>
                                    <td>{{ $cliente->email }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-sm btn-outline-secondary me-1">Visualizar</a>
                                        <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-sm btn-outline-primary me-1">Editar</a>
                                        <form action="{{ route('clientes.destroy', $cliente) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este cliente?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Excluir</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        Não há clientes cadastrados no sistema.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="imageModalLabel">Visualizar Foto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <img id="modalImage" src="" alt="" class="img-fluid rounded border shadow-sm" style="max-height: 450px; object-fit: contain;">
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var imageModal = document.getElementById('imageModal');
        if (imageModal) {
            imageModal.addEventListener('show.bs.modal', function(event) {
                var triggerElement = event.relatedTarget;
                var imageUrl = triggerElement.getAttribute('data-bs-image');
                var clientName = triggerElement.getAttribute('data-bs-name');
                
                var modalTitle = imageModal.querySelector('.modal-title');
                var modalImg = imageModal.querySelector('#modalImage');
                
                if (modalTitle) modalTitle.textContent = clientName;
                if (modalImg) {
                    modalImg.src = imageUrl;
                    modalImg.alt = 'Foto de ' + clientName;
                }
            });
        }
    });
</script>
@endsection
