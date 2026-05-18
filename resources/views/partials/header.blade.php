<header class="bg-white border-bottom py-3">
    <div class="container">
        <div class="row align-items-center">
            <!-- Logo -->
            <div class="col-md-3 col-6">
                <a href="{{ route('home') }}" class="text-decoration-none d-flex align-items-center">
                    <img src="https://via.placeholder.com/50?text=ECO" alt="Logo" class="me-2 rounded-circle">
                    <span class="h4 mb-0 fw-bold text-success">ECOCREATIONS</span>
                </a>
            </div>
            <!-- Search Bar -->
            <div class="col-md-5 d-none d-md-block">
                <form action="{{ route('tienda') }}" method="GET" class="d-flex">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control border-success" placeholder="Buscar productos ecológicos...">
                        <button class="btn btn-success" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </form>
            </div>
            <!-- Actions -->
            <div class="col-md-4 col-6 text-end d-flex align-items-center justify-content-end gap-3">
                <a href="{{ route('cart.index') }}" class="text-success text-decoration-none position-relative">
                    <i class="fas fa-shopping-cart fa-lg"></i>
                    @if(session('cart'))
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ count(session('cart')) }}
                        </span>
                    @endif
                </a>
                <a href="#" class="btn btn-outline-success btn-sm d-none d-md-block rounded-pill">Acceso / Login</a>
                <button class="btn btn-success d-md-none rounded-circle" type="button" data-bs-toggle="collapse" data-bs-target="#mobileSearch">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
        <!-- Mobile Search Collapse -->
        <div class="collapse mt-3 d-md-none" id="mobileSearch">
            <form action="{{ route('tienda') }}" method="GET" class="d-flex">
                <input type="text" name="search" class="form-control border-success me-2" placeholder="Buscar...">
                <button class="btn btn-success" type="submit">Ir</button>
            </form>
        </div>
    </div>
</header>
