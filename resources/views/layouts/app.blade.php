<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal de Imóveis')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand fw-semibold d-inline-flex align-items-center gap-2" href="{{ route('properties.index') }}">
                <i class="bi bi-building" aria-hidden="true"></i>
                <span>PlaceFy</span>
            </a>
            
            <div class="d-flex align-items-center gap-2">
                @auth
                    <a href="{{ route('properties.create') }}" class="btn btn-light btn-sm">
                        + Cadastrar Imóvel
                    </a>

                    <a href="{{ route('inquiries.index') }}" class="btn btn-light btn-sm">
                        Solicitações de Visita
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-light btn-sm">
                            Sair
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-light btn-sm">
                        Entrar
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container pb-5 flex-grow-1">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-primary text-white py-3 mt-5">
        <div class="container d-flex flex-wrap justify-content-center align-items-center gap-1">
            <span class="small">&copy; 2026 PlaceFy.</span>
            <span class="small">Todos os direitos reservados.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>