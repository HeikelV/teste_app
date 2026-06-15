@extends('layouts.app')

@section('content')
<div class="row justify-content-center w-100 m-0">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h3 class="card-title text-center mb-2">Criar Conta</h3>
                <p class="text-muted text-center small mb-4">Registre-se para obter acesso</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-bold text-secondary">Nome Completo</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                            class="form-control @error('name') is-invalid @enderror" placeholder="Seu nome">
                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-bold text-secondary">E-mail</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                            class="form-control @error('email') is-invalid @enderror" placeholder="nome@exemplo.com">
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label small fw-bold text-secondary">Senha</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                            class="form-control @error('password') is-invalid @enderror" placeholder="Mínimo de 8 caracteres">
                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label small fw-bold text-secondary">Confirmar Senha</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                            class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="Confirme sua senha">
                        @error('password_confirmation')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2">Registrar-se</button>
                </form>
                <div class="text-center mt-4">
                    <span class="small text-muted">Já tem uma conta? <a href="{{ route('login') }}" class="text-decoration-none">Entre aqui</a></span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
