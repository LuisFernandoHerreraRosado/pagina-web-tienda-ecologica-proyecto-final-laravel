@extends('layouts.app')
@section('content')
<div class="container my-5">
    <h2 class="fw-bold text-success mb-5 text-center">Políticas y Condiciones</h2>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm p-4 rounded-4">
                <h4 class="fw-bold text-success mb-3"><i class="fas fa-lock me-2"></i>Privacidad</h4>
                <p class="small text-secondary">Tus datos están protegidos. Solo los utilizamos para procesar tus pedidos y mejorar tu experiencia de compra.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm p-4 rounded-4">
                <h4 class="fw-bold text-success mb-3"><i class="fas fa-truck me-2"></i>Envíos</h4>
                <p class="small text-secondary">Realizamos envíos a todo el Perú. Tiempo estimado: 2-3 días hábiles en Lima y 5-7 días en provincias.</p>
                <ul class="small text-secondary ps-3">
                    <li>Lima Metropolitana: S/ 10.00</li>
                    <li>Provincias: S/ 20.00</li>
                    <li>Gratis por compras > S/ 100.00</li>
                </ul>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm p-4 rounded-4">
                <h4 class="fw-bold text-success mb-3"><i class="fas fa-undo me-2"></i>Devoluciones</h4>
                <p class="small text-secondary">Tienes 7 días calendario para solicitar un cambio o devolución si el producto presenta fallas de fábrica.</p>
            </div>
        </div>
    </div>
</div>
@endsection
