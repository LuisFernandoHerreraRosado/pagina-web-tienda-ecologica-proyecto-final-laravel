@extends('layouts.app')
@section('content')
<div class="container my-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-success display-5">Finalizar Compra</h2>
        <div class="mx-auto bg-success" style="height: 3px; width: 60px;"></div>
    </div>

    <div class="row g-5">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h4 class="fw-bold mb-4"><i class="fas fa-shipping-fast text-success me-2"></i>Datos de Envío</h4>
                <form action="{{ route('order.place') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label small fw-bold">Nombre</label>
                            <input type="text" name="nombre" class="form-control rounded-pill" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-bold">Apellido</label>
                            <input type="text" name="apellido" class="form-control rounded-pill" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Correo Electrónico</label>
                            <input type="email" name="correo" class="form-control rounded-pill" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Dirección de Envío</label>
                            <input type="text" name="direccion" class="form-control rounded-pill" placeholder="Calle, Av, Jr..." required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-bold">Distrito</label>
                            <select name="distrito" class="form-select rounded-pill" required>
                                <option value="">Seleccionar...</option>
                                <option>Miraflores</option>
                                <option>San Isidro</option>
                                <option>Surco</option>
                                <option>San Borja</option>
                                <option>Otros</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-bold">Teléfono</label>
                            <input type="text" name="telefono" class="form-control rounded-pill" required>
                        </div>
                    </div>

                    <h4 class="fw-bold mt-5 mb-4"><i class="fas fa-credit-card text-success me-2"></i>Método de Pago</h4>
                    <div class="d-flex gap-3 mb-4">
                        <div class="form-check card p-3 flex-grow-1 border-success bg-light rounded-4">
                            <input class="form-check-input" type="radio" name="metodo_pago" value="PayPal" id="pay1" checked>
                            <label class="form-check-label d-flex align-items-center" for="pay1">
                                <i class="fab fa-paypal fa-2x text-primary me-2"></i> PayPal
                            </label>
                        </div>
                        <div class="form-check card p-3 flex-grow-1 border-secondary rounded-4">
                            <input class="form-check-input" type="radio" name="metodo_pago" value="Niubiz" id="pay2">
                            <label class="form-check-label d-flex align-items-center" for="pay2">
                                <i class="fas fa-credit-card fa-2x text-dark me-2"></i> Niubiz / Visa
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill shadow py-3">Pagar S/ {{ number_format($total, 2) }}</button>
                </form>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-light position-sticky" style="top: 100px;">
                <h5 class="fw-bold mb-4">Resumen del Pedido</h5>
                @foreach($cart as $item)
                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-secondary">{{ $item['cantidad'] }}x {{ $item['nombre'] }}</span>
                    <span class="fw-bold">S/ {{ number_format($item['precio'] * $item['cantidad'], 2) }}</span>
                </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between h4 mt-2">
                    <span class="fw-bold">Total:</span>
                    <span class="fw-bold text-success">S/ {{ number_format($total, 2) }}</span>
                </div>
                <div class="alert alert-info mt-4 small border-0 rounded-4">
                    <i class="fas fa-info-circle me-2"></i> <strong>Envío Gratuito</strong> para compras mayores a S/ 100.00
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
