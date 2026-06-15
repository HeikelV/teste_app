@extends('layouts.app')

@section('content')
<div class="row justify-content-center w-100 m-0">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h3 class="card-title mb-2">Editar Cliente</h3>
                <p class="text-muted small mb-4">Modifique os dados do cliente selecionado</p>

                <form method="POST" action="{{ route('clientes.update', $cliente) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nombre" class="form-label small fw-bold text-secondary">Nome Completo *</label>
                        <input id="nombre" type="text" name="nombre" value="{{ old('nombre', $cliente->nombre) }}" required
                            class="form-control @error('nombre') is-invalid @enderror" placeholder="Nome do cliente">
                        @error('nombre')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="telefono" class="form-label small fw-bold text-secondary">Telefone *</label>
                        <input id="telefono" type="text" name="telefono" value="{{ old('telefono', $cliente->telefono) }}" required
                            class="form-control @error('telefono') is-invalid @enderror" placeholder="Telefone do cliente">
                        @error('telefono')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-bold text-secondary">E-mail *</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $cliente->email) }}" required
                            class="form-control @error('email') is-invalid @enderror" placeholder="cliente@email.com">
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary d-block">Foto de Perfil *</label>
                        <div class="d-flex align-items-center gap-3">
                            @if($cliente->foto)
                                <img src="{{ asset('storage/' . $cliente->foto) }}" alt="Foto atual de {{ $cliente->nombre }}" class="rounded-circle object-fit-cover border" style="width: 60px; height: 60px;">
                            @else
                                <div class="d-inline-flex align-items-center justify-content-center bg-secondary text-white rounded-circle fw-bold" style="width: 60px; height: 60px; font-size: 1.3rem;">
                                    {{ substr($cliente->nombre, 0, 1) }}
                                </div>
                            @endif
                            <div class="flex-grow-1">
                                <input id="foto" type="file" name="foto" accept="image/*"
                                    class="form-control @error('foto') is-invalid @enderror">
                                <div class="form-text small m-0">Selecione um arquivo para substituir a foto atual (JPG, PNG, GIF. Máx 2MB).</div>
                            </div>
                        </div>
                        @error('foto')
                            <div class="invalid-feedback d-block mt-1">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Atualizar Cliente</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
