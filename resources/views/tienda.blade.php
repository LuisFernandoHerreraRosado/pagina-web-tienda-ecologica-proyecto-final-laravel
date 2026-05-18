@extends('layouts.app')
@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-3 mb-4">
            <h4 class="fw-bold text-success mb-4">Colecciones</h4>
            <div class="list-group list-group-flush shadow-sm rounded-4 overflow-hidden border">
                <a href="{{ route('tienda') }}" class="list-group-item list-group-item-action {{ !request('category') ? 'active bg-success border-success' : '' }}">Todas</a>
                @foreach($categorias as $cat)
                <a href="{{ route('tienda', ['category' => $cat->id_categoria]) }}" class="list-group-item list-group-item-action {{ request('category') == $cat->id_categoria ? 'active bg-success border-success' : '' }}">
                    {{ $cat->nombre_categoria }}
                </a>
                @endforeach
            </div>
        </div>
        <div class="col-md-9">
            <h2 class="fw-bold mb-4">Catálogo de Productos</h2>
            <div class="row g-4">
                @forelse($productos as $producto)
                <div class="col-md-4 col-sm-6">
                    <div class="card h-100 border-0 shadow-sm card-product rounded-4 overflow-hidden">
                        <img src="{{ $producto->imagen }}" class="card-img-top" alt="{{ $producto->nombre_producto }}" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title fw-bold">{{ $producto->nombre_producto }}</h6>
                            <p class="text-success fw-bold mb-3">S/ {{ number_format($producto->precio, 2) }}</p>
                            <div class="mt-auto d-grid gap-2">
                                <a href="{{ route('producto.show', $producto->id_producto) }}" class="btn btn-outline-success btn-sm rounded-pill">Detalles</a>
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id_producto" value="{{ $producto->id_producto }}">
                                    <button type="submit" class="btn btn-success btn-sm w-100 rounded-pill">Agregar al Carrito</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <p class="h4 text-muted">No se encontraron productos.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
