@extends('layouts.app')

@section('content')
<div class="row justify-content-center w-100 m-0">
    <div class="col-md-6 col-lg-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h3 class="card-title text-center mb-2">Entrar na Conta</h3>
                <p class="text-muted text-center small mb-4">Insira suas credenciais para acessar</p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-bold text-secondary">E-mail</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                            class="form-control @error('email') is-invalid @enderror" placeholder="nome@exemplo.com">
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-bold text-secondary">Senha</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            class="form-control @error('password') is-invalid @enderror" placeholder="••••••••">
                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input">
                        <label class="form-check-label small text-muted" for="remember">Lembrar-me neste dispositivo</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">Entrar</button>
                </form>

                <div class="text-center mt-4">
                    <span class="small text-muted">Não tem uma conta? <a href="{{ route('register') }}" class="text-decoration-none">Registre-se aqui</a></span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
