@extends('layouts.app')
@section('content')
<div class="container my-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-success display-5">Tu Carrito de Compras</h2>
        <div class="mx-auto bg-success" style="height: 3px; width: 60px;"></div>
    </div>

    @if(empty($cart))
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-5x text-light mb-4"></i>
            <h3 class="text-muted">Tu carrito está vacío</h3>
            <a href="{{ route('tienda') }}" class="btn btn-success btn-lg mt-4 rounded-pill">Explorar Tienda</a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-md-8">
                @foreach($cart as $id => $details)
                <div class="card mb-3 border-0 shadow-sm rounded-4 overflow-hidden p-3">
                    <div class="row align-items-center text-center text-md-start">
                        <div class="col-md-2 mb-3 mb-md-0">
                            <img src="{{ $details['imagen'] }}" class="img-fluid rounded-3" alt="{{ $details['nombre'] }}">
                        </div>
                        <div class="col-md-4">
                            <h5 class="fw-bold mb-1">{{ $details['nombre'] }}</h5>
                            <span class="text-success fw-bold">S/ {{ number_format($details['precio'], 2) }}</span>
                        </div>
                        <div class="col-md-3 mb-3 mb-md-0">
                            <div class="input-group input-group-sm justify-content-center justify-content-md-start">
                                <span class="input-group-text bg-white">Cant: {{ $details['cantidad'] }}</span>
                            </div>
                        </div>
                        <div class="col-md-3 text-md-end">
                            <form action="{{ route('cart.remove') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id_producto" value="{{ $id }}">
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-trash me-2"></i>Eliminar</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-light">
                    <h4 class="fw-bold mb-4">Resumen de Compra</h4>
                    <div class="d-flex justify-content-between h5 mb-4">
                        <span>Total:</span>
                        <span class="fw-bold text-success">S/ {{ number_format($total, 2) }}</span>
                    </div>
                    <a href="{{ route('checkout') }}" class="btn btn-success btn-lg w-100 rounded-pill shadow">Finalizar Compra</a>
                    <div class="mt-4 text-center">
                        <p class="small text-muted mb-2">Aceptamos todos los medios de pago</p>
                        <img src="https://via.placeholder.com/200x30?text=VISA+MASTERCARD+PAYPAL" class="img-fluid opacity-50">
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
