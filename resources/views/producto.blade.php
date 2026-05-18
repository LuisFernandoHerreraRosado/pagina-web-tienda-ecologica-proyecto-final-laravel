@extends('layouts.app')
@section('content')
<div class="container my-5">
    <div class="row g-5">
        <div class="col-md-6">
            <div class="rounded-4 overflow-hidden shadow-sm">
                <img src="{{ $producto->imagen }}" class="img-fluid w-100" alt="{{ $producto->nombre_producto }}">
            </div>
        </div>
        <div class="col-md-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('tienda') }}" class="text-success text-decoration-none">Tienda</a></li>
                    <li class="breadcrumb-item active">{{ $producto->categoria->nombre_categoria }}</li>
                </ol>
            </nav>
            <h1 class="fw-bold text-success mb-3">{{ $producto->nombre_producto }}</h1>
            <p class="badge bg-success rounded-pill mb-4">{{ $producto->material }}</p>
            <div class="mb-4">
                @if($producto->oferta)
                    <span class="text-decoration-line-through text-muted h4 me-2">S/ {{ number_format($producto->precio, 2) }}</span>
                    <span class="text-danger fw-bold h2">S/ {{ number_format($producto->precio_oferta, 2) }}</span>
                @else
                    <span class="text-success fw-bold h2">S/ {{ number_format($producto->precio, 2) }}</span>
                @endif
            </div>
            <p class="text-secondary mb-4">{{ $producto->descripción }}</p>

            <form action="{{ route('cart.add') }}" method="POST" class="mb-5">
                @csrf
                <input type="hidden" name="id_producto" value="{{ $producto->id_producto }}">
                <div class="row g-3">
                    <div class="col-3">
                        <input type="number" name="cantidad" value="1" min="1" class="form-control rounded-pill border-success text-center">
                    </div>
                    <div class="col-9">
                        <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill shadow-sm">Agregar al Carrito</button>
                    </div>
                </div>
            </form>

            <div class="card border-0 bg-light rounded-4 p-4">
                <h5 class="fw-bold mb-3">Reseñas de Clientes</h5>
                @forelse($producto->reseñas as $reseña)
                <div class="mb-3 border-bottom pb-2">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-bold">{{ $reseña->nombre_cliente }}</span>
                        <div class="text-warning">
                            @for($i = 0; $i < 5; $i++)
                                <i class="{{ $i < $reseña->calificacion ? 'fas' : 'far' }} fa-star"></i>
                            @endfor
                        </div>
                    </div>
                    <p class="small text-secondary mb-0">"{{ $reseña->comentario }}"</p>
                </div>
                @empty
                <p class="text-muted small">No hay reseñas aún para este producto.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
