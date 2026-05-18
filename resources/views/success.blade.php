@extends('layouts.app')
@section('content')
<div class="container my-5 py-5 text-center">
    <div class="card border-0 shadow-sm rounded-5 p-5 bg-light d-inline-block">
        <i class="fas fa-check-circle fa-6x text-success mb-4 animate__animated animate__bounceIn"></i>
        <h1 class="display-4 fw-bold text-success mb-3">¡Gracias por tu compra!</h1>
        <p class="h4 text-secondary mb-4">Tu pedido ha sido procesado correctamente.</p>
        <p class="text-muted mb-5">Recibirás un correo de confirmación con los detalles de tu envío en breve.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('home') }}" class="btn btn-outline-success btn-lg rounded-pill px-5">Ir al Inicio</a>
            <a href="{{ route('tienda') }}" class="btn btn-success btn-lg rounded-pill px-5 shadow">Seguir Comprando</a>
        </div>
    </div>
</div>
@endsection
