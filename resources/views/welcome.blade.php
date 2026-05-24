<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>ECOCREATIONS S.A.C.</title>

        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">

        <style>
            :root {
                --eco-green: #2d5a27;
                --eco-light-green: #e9f5e9;
                --eco-dark: #1b1b18;
            }
            body {
                font-family: 'Instrument Sans', sans-serif;
                background-color: #fdfdfc;
                color: var(--eco-dark);
            }
            .navbar {
                background-color: var(--eco-green);
            }
            .navbar-brand, .nav-link {
                color: white !important;
            }
            .product-card {
                transition: transform 0.2s;
                border: 1px solid #e3e3e0;
                height: 100%;
            }
            .product-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            }
            .product-image {
                height: 200px;
                object-fit: cover;
            }
            .btn-eco {
                background-color: var(--eco-green);
                color: white;
            }
            .btn-eco:hover {
                background-color: #23471e;
                color: white;
            }
            footer {
                background-color: var(--eco-light-green);
                padding: 2rem 0;
                margin-top: 3rem;
            }
        </style>
    </head>
    <body>
        <nav class="navbar navbar-expand-lg mb-4">
            <div class="container">
                <a class="navbar-brand fw-bold" href="#">ECOCREATIONS</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="#">Inicio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Tienda</a>
                        </li>
                        @auth
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/dashboard') }}">Dashboard</a>
                            </li>
                        @else
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">Ingresar</a>
                                </li>
                            @endif
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>

        <main class="container">
            <div class="text-center mb-5">
                <h1 class="display-4 fw-bold">Nuestros Productos</h1>
                <p class="lead text-muted">Artesanía sostenible para un futuro mejor.</p>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @foreach($productos as $producto)
                    <div class="col">
                        <div class="card product-card rounded-3 overflow-hidden">
                            @if($producto->imagen_url)
                                <img src="{{ $producto->imagen_url }}" class="card-img-top product-image" alt="{{ $producto->nombre }}">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center product-image">
                                    <span class="text-muted">Sin imagen</span>
                                </div>
                            @endif
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-bold">{{ $producto->nombre }}</h5>
                                <p class="card-text text-muted flex-grow-1 small">{{ $producto->descripcion }}</p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="h5 mb-0 fw-bold">S/ {{ number_format($producto->precio, 2) }}</span>
                                    <button class="btn btn-eco px-4">Agregar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </main>

        <footer>
            <div class="container text-center">
                <p class="mb-0">© {{ date('Y') }} ECOCREATIONS S.A.C. - Todos los derechos reservados.</p>
                <p class="small text-muted">Hecho con ❤️ por el planeta.</p>
            </div>
        </footer>

        <!-- Bootstrap 5 JS Bundle -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
