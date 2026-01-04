<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto Laravel CRUD - Inicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header text-center">
                        <h1>Proyecto Laravel CRUD</h1>
                        <p class="text-muted">Proyecto completo de Laravel con tres módulos funcionales</p>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Gestión de Productos</h5>
                                        <p class="card-text">Operaciones CRUD completas para productos con campos de nombre, precio y stock.</p>
                                        <a href="{{ route('products.index') }}" class="btn btn-primary">Ir a Productos</a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Gestión de Categorías</h5>
                                        <p class="card-text">Registrar y listar categorías con nombre y descripción.</p>
                                        <a href="{{ route('categories.index') }}" class="btn btn-success">Ir a Categorías</a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Usuarios Internos</h5>
                                        <p class="card-text">Gestionar usuarios internos con campos de nombre, correo y rol.</p>
                                        <a href="{{ route('internal-users.index') }}" class="btn btn-warning">Ir a Usuarios</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="text-center">
                            <h4>Características del Proyecto</h4>
                            <ul class="list-unstyled mt-3">
                                <li>✅ Framework Laravel 11</li>
                                <li>✅ Operaciones CRUD completas</li>
                                <li>✅ Migraciones y modelos de base de datos</li>
                                <li>✅ Plantillas Blade con Bootstrap</li>
                                <li>✅ Validación de formularios</li>
                                <li>✅ Relaciones entre modelos</li>
                                <li>✅ Enrutamiento RESTful</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>