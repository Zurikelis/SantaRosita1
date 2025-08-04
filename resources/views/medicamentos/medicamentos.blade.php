<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicamentos | Hospital Santa Rosita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e0ecf7 0%, #f4f8fb 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background-color: #fff;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            padding: 1rem 2rem;
            border-radius: 0 0 18px 18px;
        }
        .navbar-brand img {
            height: 54px;
            margin-right: 12px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .nav-link {
            color: #264653;
            font-weight: 500;
            margin-right: 1rem;
            display: flex;
            align-items: center;
            gap: 7px;
            transition: color 0.2s;
        }
        .nav-link.active, .nav-link:hover, .dropdown-item:hover {
            color: #1976d2 !important;
        }
        .dropdown-menu {
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.10);
        }
        .btn-primary {
            background: linear-gradient(90deg, #1976d2 0%, #43a047 100%);
            border: none;
            font-weight: 600;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 8px rgba(67,160,71,0.08);
        }
        .btn-primary:hover {
            background: linear-gradient(90deg, #1565c0 0%, #388e3c 100%);
        }
        .card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 2px 16px rgba(25,118,210,0.06);
            transition: transform 0.15s;
        }
        .card:hover {
            transform: translateY(-6px) scale(1.03);
            box-shadow: 0 8px 32px rgba(25,118,210,0.10);
        }
        .section-title {
            font-weight: 700;
            color: #1976d2;
            margin-bottom: 2rem;
        }
        .table-section {
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 4px 24px rgba(25,118,210,0.04);
            padding: 32px;
            margin-top: 40px;
        }
        footer {
            background: linear-gradient(90deg, #264653 0%, #1976d2 100%);
            color: #fff;
            border-radius: 18px 18px 0 0;
            box-shadow: 0 -2px 12px rgba(25,118,210,0.08);
            margin-top: 40px;
        }
        @media (max-width: 991px) {
            .navbar { padding: 1rem 1rem; }
            .table-section { padding: 16px; border-radius: 0; margin-top: 0; }
        }
        .stock-ok { color: #43a047; font-weight: 600; }
        .stock-warning { color: #ff9800; font-weight: 600; }
        .stock-danger { color: #e53935; font-weight: 600; }
        .pagination {
            flex-wrap: wrap;
        }
        .page-item .page-link {
            color: #1976d2;
            border: 1px solid #dee2e6;
            margin: 0 3px;
            border-radius: 8px !important;
            padding: 4px 12px;
            font-size: 0.95rem;
        }
        .page-item.active .page-link {
            background-color: #1976d2;
            border-color: #1976d2;
            color: white;
            font-weight: 600;
        }
        .page-item.disabled .page-link {
            color: #6c757d;
            background: #f5f9ff;
            border: none;
        }
        .page-link:hover {
            z-index: 2;
            color: #0d6efd;
            background-color: #e9ecef;
            border-color: #dee2e6;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <img src="{{ asset('build/images/Santa-Rosita.jpg') }}" alt="Logo Hospital">
                <span class="ms-2">Hospital Santa Rosita</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/dashboard"><i class="fas fa-home"></i>Inicio</a></li>
                    <li class="nav-item"><a class="nav-link active" href="/medicamentos"><i class="fas fa-pills"></i>Medicamentos</a></li>
                    @auth
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="btn btn-danger ms-3" type="submit"><i class="fas fa-sign-out-alt me-2"></i>Salir</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="btn btn-primary text-white ms-3" href="{{ route('login') }}"><i class="fas fa-sign-in-alt me-2"></i>Ingresar</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    @auth
        @hasanyrole('Admin|Doctor')
            <main class="container" style="margin-top: 100px;">
                <div class="table-section">
                    <h1 class="section-title"><i class="fas fa-pills"></i> Medicamentos</h1>
                    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#mCrearMedicamento"><i class="fas fa-plus-circle me-2"></i>Nuevo Medicamento</button>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Nombre</th>
                                    <th scope="col">Descripción</th>
                                    <th scope="col">Cantidad</th>
                                    <th scope="col">Estado</th>
                                    <th scope="col">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($medicamentos as $medicamento)
                                <tr>
                                    <th scope="row">{{ $medicamento->id_medicamento }}</th>
                                    <td>{{ $medicamento->name }}</td>
                                    <td>{{ Str::limit($medicamento->description, 50) }}</td>
                                    <td>
                                        <span class="
                                            @if($medicamento->quantity > 20) stock-ok
                                            @elseif($medicamento->quantity > 5) stock-warning
                                            @else stock-danger
                                            @endif">
                                            {{ $medicamento->quantity }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $medicamento->quantity > 0 ? 'Disponible' : 'Agotado' }}
                                    </td>
                                    <td>
                                        <button class="btn btn-success edit"
                                            data-bs-toggle="modal"
                                            data-bs-target="#mEditarMedicamento"
                                            data-id="{{ $medicamento->id_medicamento }}"
                                            data-name="{{ $medicamento->name }}"
                                            data-description="{{ $medicamento->description }}"
                                            data-quantity="{{ $medicamento->quantity }}">
                                            <i class="fas fa-edit"></i> Editar
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    <div class="d-flex justify-content-center mt-4">
                        <nav aria-label="Page navigation">
                            <ul class="pagination">
                                {{-- Previous Page Link --}}
                                @if ($medicamentos->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">&laquo;</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $medicamentos->previousPageUrl() }}" rel="prev">&laquo;</a>
                                    </li>
                                @endif

                                {{-- Pagination Elements --}}
                                @foreach ($medicamentos->getUrlRange(1, $medicamentos->lastPage()) as $page => $url)
                                    @if ($page == $medicamentos->currentPage())
                                        <li class="page-item active">
                                            <span class="page-link">{{ $page }}</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endif
                                @endforeach

                                {{-- Next Page Link --}}
                                @if ($medicamentos->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $medicamentos->nextPageUrl() }}" rel="next">&raquo;</a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link">&raquo;</span>
                                    </li>
                                @endif
                            </ul>
                        </nav>
                    </div>
                </div>
            </main>
        @else
            <main class="container" style="margin-top: 100px;">
                <div class="alert alert-danger text-center">
                    <strong>No tienes permisos para ver esta página.</strong>
                </div>
            </main>
        @endhasanyrole
    @endauth

    @guest
        <main class="container" style="margin-top: 100px;">
            <div class="alert alert-danger text-center">
                <strong>No puedes acceder sin iniciar sesión.</strong>
            </div>
        </main>
    @endguest

    <!-- Modal Crear Medicamento -->
    <div class="modal fade" id="mCrearMedicamento" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Nuevo Medicamento</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('medicamentos.store') }}" id="formCrearMedicamento" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Descripción</label>
                            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Cantidad</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" min="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Editar Medicamento -->
    <div class="modal fade" id="mEditarMedicamento" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Editar Medicamento</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="/medicamentos" id="formEditarMedicamento" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="id_edit" class="form-label">ID</label>
                            <input type="text" class="form-control" id="id_edit" name="id_medicamento" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="name_edit" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="name_edit" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="description_edit" class="form-label">Descripción</label>
                            <textarea class="form-control" id="description_edit" name="description" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="quantity_edit" class="form-label">Cantidad</label>
                            <input type="number" class="form-control" id="quantity_edit" name="quantity" min="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer class="text-center py-4">
        <div class="container">
            <p class="mb-0">© 2025 Hospital Santa Rosita. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        $(document).ready(function(){
            // Configurar modal de edición
            $('.edit').on('click', function(){
                const id = $(this).data('id');
                const name = $(this).data('name');
                const description = $(this).data('description');
                const quantity = $(this).data('quantity');

                $('#id_edit').val(id);
                $('#name_edit').val(name);
                $('#description_edit').val(description);
                $('#quantity_edit').val(quantity);

                $('#formEditarMedicamento').attr('action', '/medicamentos/' + id);
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>