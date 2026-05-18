@extends('layouts.app')
@section('content')
<div class="container my-5">
    <h2 class="fw-bold text-success mb-5 text-center">Contacto</h2>
    <div class="row g-5">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h4 class="fw-bold mb-4">Envíanos un mensaje</h4>
                @if(session('success'))
                    <div class="alert alert-success border-0 rounded-pill">{{ session('success') }}</div>
                @endif
                <form action="{{ route('contacto.send') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nombre Completo</label>
                        <input type="text" name="nombre" class="form-control rounded-pill" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Correo Electrónico</label>
                        <input type="email" name="email" class="form-control rounded-pill" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Mensaje</label>
                        <textarea name="mensaje" class="form-control rounded-4" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill shadow">Enviar Mensaje</button>
                </form>
            </div>
        </div>
        <div class="col-md-6">
            <div class="h-100 d-flex flex-column justify-content-center">
                <h4 class="fw-bold mb-4">Ubicación e Info</h4>
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-success text-white rounded-circle p-3 me-3">
                        <i class="fas fa-map-marker-alt fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Dirección</h6>
                        <p class="text-secondary mb-0">Av. Las Camelias 456, San Isidro, Lima - Perú</p>
                    </div>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-success text-white rounded-circle p-3 me-3">
                        <i class="fas fa-phone fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Teléfono</h6>
                        <p class="text-secondary mb-0">+51 1 234 5678 / +51 987 654 321</p>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <div class="bg-success text-white rounded-circle p-3 me-3">
                        <i class="fas fa-clock fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Horario de Atención</h6>
                        <p class="text-secondary mb-0">Lunes a Viernes: 9:00 AM - 6:00 PM</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
