@extends('layouts.app')

@section('content')
<div class="row justify-content-center w-100 m-0">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h3 class="card-title mb-2">Adicionar Cliente</h3>
                <p class="text-muted small mb-4">Insira os dados para cadastrar um novo cliente</p>

                <form method="POST" action="{{ route('clientes.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="nombre" class="form-label small fw-bold text-secondary">Nome Completo *</label>
                        <input id="nombre" type="text" name="nombre" value="{{ old('nombre') }}" required autofocus
                            class="form-control @error('nombre') is-invalid @enderror" placeholder="Nome do cliente">
                        @error('nombre')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="telefono" class="form-label small fw-bold text-secondary">Telefone *</label>
                        <input id="telefono" type="text" name="telefono" value="{{ old('telefono') }}" required
                            class="form-control @error('telefono') is-invalid @enderror" placeholder="Telefone do cliente">
                        @error('telefono')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-bold text-secondary">E-mail *</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                            class="form-control @error('email') is-invalid @enderror" placeholder="cliente@email.com">
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="foto" class="form-label small fw-bold text-secondary">Foto de Perfil *</label>
                        <input id="foto" type="file" name="foto" accept="image/*" required
                            class="form-control @error('foto') is-invalid @enderror">
                        <div class="form-text small">Formatos permitidos: JPG, PNG, GIF. Máximo 2MB.</div>
                        @error('foto')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Salvar Cliente</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
