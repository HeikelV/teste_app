<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Essentia App' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">Essentia Teste</a>
            
            @auth
            <ul class="navbar-nav me-auto mb-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}" href="{{ route('clientes.index') }}">Clientes</a>
                </li>
            </ul>
            @endauth
            
            <div class="ms-auto">
                @auth
                    <div class="d-flex align-items-center gap-3 text-white">
                        <span class="small">Usuário: <strong>{{ auth()->user()->name }}</strong></span>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">Sair</button>
                        </form>
                    </div>
                @else
                    @if (request()->routeIs('login'))
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-sm">Criar conta</a>
                    @elseif (request()->routeIs('register'))
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Entrar</a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 d-flex align-items-center py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="bg-dark text-white-50 text-center py-3 mt-auto">
        <div class="container text-center">
            <span class="small">&copy; {{ date('Y') }} Desenhado com Blade e Bootstrap.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
