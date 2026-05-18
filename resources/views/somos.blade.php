@extends('layouts.app')
@section('content')
<div class="container my-5">
    <h2 class="fw-bold text-success mb-5 text-center display-5">Nosotros - ECOCREATIONS S.A.C.</h2>
    <div class="row align-items-center g-5">
        <div class="col-md-6">
            <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-5 shadow" alt="Sobre Nosotros">
        </div>
        <div class="col-md-6">
            <h3 class="fw-bold mb-4">Transformando el consumo en Perú</h3>
            <p class="lead text-secondary">Somos una empresa peruana apasionada por la sostenibilidad. Nuestra misión es ofrecer alternativas ecológicas personalizadas que no solo sean funcionales, sino también hermosas.</p>
            <p class="text-secondary">Desde 2020, hemos ayudado a miles de hogares y empresas a reducir su huella de carbono mediante productos duraderos y reciclables.</p>
            <div class="row mt-4">
                <div class="col-6 mb-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-leaf text-success fa-2x me-3"></i>
                        <span class="fw-bold">100% Ecológico</span>
                    </div>
                </div>
                <div class="col-6 mb-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-heart text-success fa-2x me-3"></i>
                        <span class="fw-bold">Hecho con Amor</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
