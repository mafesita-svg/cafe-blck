<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-black text-light">
    <nav class="navbar navbar-dark border-bottom border-secondary px-4 py-3">
        <span class="navbar-brand fw-bold" style="letter-spacing: .2em;">
            {{ strtoupper(config('app.name')) }}
        </span>
        <div class="d-flex align-items-center gap-3">
            <span class="text-secondary small">{{ $usuario?->name ?? 'Usuario' }}</span>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Cerrar sesión</button>
            </form>
        </div>
    </nav>

    <main class="container py-5">
        <h1 class="h4 mb-2">Panel de Gestión Comercial y Administrativa</h1>
        <p class="text-secondary mb-4">
            Bienvenido, <strong>{{ $usuario?->name ?? 'Administrador' }}</strong> ({{ $usuario?->email ?? '' }}).
        </p>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="card bg-dark text-light border-secondary h-100">
                    <div class="card-body">
                        <span class="badge bg-secondary mb-2">MOD-01</span>
                        <h2 class="h6">Usuarios y Roles</h2>
                        <p class="text-secondary small mb-0">Control de acceso, sesiones y permisos del personal.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-dark text-light border-secondary h-100">
                    <div class="card-body">
                        <span class="badge bg-secondary mb-2">MOD-02 / MOD-03</span>
                        <h2 class="h6">Productos y Mesas</h2>
                        <p class="text-secondary small mb-0">Catálogo de cafés, bebidas y disponibilidad de mesas.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-dark text-light border-secondary h-100">
                    <div class="card-body">
                        <span class="badge bg-secondary mb-2">MOD-04 a MOD-06</span>
                        <h2 class="h6">Pedidos, Cuentas y Pagos</h2>
                        <p class="text-secondary small mb-0">Flujo de atención, cuentas divididas y cierres de caja.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-dark text-light border-secondary h-100">
                    <div class="card-body">
                        <span class="badge bg-secondary mb-2">MOD-07</span>
                        <h2 class="h6">Eventos</h2>
                        <p class="text-secondary small mb-0">Programación de DJ, agenda y reservas.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-dark text-light border-secondary h-100">
                    <div class="card-body">
                        <span class="badge bg-secondary mb-2">MOD-08 / MOD-09</span>
                        <h2 class="h6">Ropa y Ventas</h2>
                        <p class="text-secondary small mb-0">Prendas, tallas, inventario y ventas consolidadas.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-dark text-light border-secondary h-100">
                    <div class="card-body">
                        <span class="badge bg-secondary mb-2">MOD-10 a MOD-12</span>
                        <h2 class="h6">Reportes, API y Auditoría</h2>
                        <p class="text-secondary small mb-0">Exportación CSV/PDF, app móvil y bitácora.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>