@extends('layouts.app')

@section('content')
<!-- Carousel -->
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="https://images.unsplash.com/photo-1605600611284-195205ef5824?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80" class="d-block w-100" style="height: 500px; object-fit: cover;" alt="Botellas Reutilizables">
            <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-4 p-4">
                <h2 class="display-4 fw-bold">Botellas Reutilizables</h2>
                <p>Personaliza tu estilo mientras cuidas el planeta.</p>
                <a href="{{ route('tienda') }}" class="btn btn-success btn-lg rounded-pill">Ver Catálogo</a>
            </div>
        </div>
        <div class="carousel-item">
            <img src="https://images.unsplash.com/photo-1532634922-8fe0b757fb13?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80" class="d-block w-100" style="height: 500px; object-fit: cover;" alt="Bolsas Reciclables">
            <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-4 p-4">
                <h2 class="display-4 fw-bold">Bolsas Sostenibles</h2>
                <p>Reduce el plástico con nuestras bolsas de tela personalizadas.</p>
                <a href="{{ route('tienda') }}" class="btn btn-success btn-lg rounded-pill">Comprar Ahora</a>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- Featured Products -->
<section class="container my-5 py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-success display-5">Productos Destacados</h2>
        <div class="mx-auto bg-success" style="height: 3px; width: 60px;"></div>
    </div>
    <div class="row g-4">
        @foreach($destacados as $prod)
        <div class="col-md-3 col-sm-6">
            <div class="card h-100 border-0 shadow-sm card-product">
                <div class="position-relative overflow-hidden rounded-top-4">
                    <img src="{{ $prod->imagen }}" class="card-img-top" alt="{{ $prod->nombre_producto }}" style="height: 250px; object-fit: cover;">
                    @if($prod->oferta)
                        <span class="position-absolute top-0 start-0 m-3 badge bg-danger rounded-pill">OFERTA</span>
                    @endif
                </div>
                <div class="card-body text-center d-flex flex-column">
                    <h5 class="card-title fw-bold text-dark">{{ $prod->nombre_producto }}</h5>
                    <p class="text-success fw-bold h5 mb-3">S/ {{ number_format($prod->precio, 2) }}</p>
                    <div class="mt-auto d-grid gap-2">
                        <a href="{{ route('producto.show', $prod->id_producto) }}" class="btn btn-outline-success rounded-pill btn-sm">Ver Detalles</a>
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="id_producto" value="{{ $prod->id_producto }}">
                            <button type="submit" class="btn btn-success w-100 rounded-pill btn-sm">Agregar al Carrito</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Offers -->
<section class="bg-light py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-success display-5">Ofertas Especiales</h2>
            <div class="mx-auto bg-success" style="height: 3px; width: 60px;"></div>
        </div>
        <div class="row g-4">
            @foreach($ofertas as $prod)
            <div class="col-md-3 col-sm-6">
                <div class="card h-100 border-0 shadow-sm card-product">
                    <div class="position-relative overflow-hidden rounded-top-4">
                        <img src="{{ $prod->imagen }}" class="card-img-top" alt="{{ $prod->nombre_producto }}" style="height: 250px; object-fit: cover;">
                        <span class="position-absolute top-0 start-0 m-3 badge bg-danger rounded-pill">OFERTA</span>
                    </div>
                    <div class="card-body text-center d-flex flex-column">
                        <h5 class="card-title fw-bold text-dark">{{ $prod->nombre_producto }}</h5>
                        <div class="mb-3">
                            <span class="text-decoration-line-through text-muted small">S/ {{ number_format($prod->precio, 2) }}</span>
                            <span class="text-danger fw-bold h5">S/ {{ number_format($prod->precio_oferta, 2) }}</span>
                        </div>
                        <div class="mt-auto">
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id_producto" value="{{ $prod->id_producto }}">
                                <button type="submit" class="btn btn-success w-100 rounded-pill btn-sm">Agregar al Carrito</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
