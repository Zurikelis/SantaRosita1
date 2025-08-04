<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultas Medicamentos | Hospital Santa Rosita</title>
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
        .btn-danger {
            background: linear-gradient(90deg, #e53935 0%, #d32f2f 100%);
            border: none;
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
                    <li class="nav-item"><a class="nav-link active" href="/consulta-medicamentos"><i class="fas fa-pills"></i>Medicamentos en Consultas</a></li>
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
                    <h1 class="section-title"><i class="fas fa-pills"></i> Medicamentos en Consultas</h1>
                    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#mCrearRelacion"><i class="fas fa-plus-circle me-2"></i>Agregar Relación</button>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">ID Relación</th>
                                    <th scope="col">ID Consulta</th>
                                    <th scope="col">ID Medicamento</th>
                                    <th scope="col">Cantidad</th>
                                    <th scope="col">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($listadoRelaciones as $relacion)
                                <tr>
                                    <th scope="row">{{ $relacion->id_consulta_medicamento }}</th>
                                    <td>{{ $relacion->id_consulta }}</td>
                                    <td>{{ $relacion->id_medicamento }}</td>
                                    <td>{{ $relacion->quantity }}</td>
                                    <td>
                                        <button class="btn btn-success edit"
                                            data-bs-toggle="modal"
                                            data-bs-target="#mEditarRelacion"
                                            data-id="{{ $relacion->id_consulta_medicamento }}"
                                            data-idconsulta="{{ $relacion->id_consulta }}"
                                            data-idmedicamento="{{ $relacion->id_medicamento }}"
                                            data-cantidad="{{ $relacion->quantity }}">
                                            <i class="fas fa-edit"></i> Editar
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>

            <!-- Modal Crear Relación -->
            <div class="modal fade" id="mCrearRelacion" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">Agregar Medicamento a Consulta</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="/consulta-medicamentos" id="formCrearRelacion" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="id_consulta" class="form-label">ID Consulta</label>
                                    <select class="form-select" id="id_consulta" name="id_consulta" required>
                                        @foreach($consultas as $consulta)
                                            <option value="{{ $consulta->id_consulta }}">Consulta #{{ $consulta->id_consulta }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="id_medicamento" class="form-label">Medicamento</label>
                                    <select class="form-select" id="id_medicamento" name="id_medicamento" required>
                                        @foreach($medicamentos as $medicamento)
                                            @if($medicamento->estado === 'Disponible')
                                                <option value="{{ $medicamento->id_medicamento }}">{{ $medicamento->nombre }} ({{ $medicamento->presentacion }})</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="quantity" class="form-label">Cantidad</label>
                                    <input type="number" class="form-control" id="quantity" name="quantity" min="1" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Guardar Relación</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Editar Relación -->
            <div class="modal fade" id="mEditarRelacion" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">Editar Relación</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="/consulta-medicamentos" id="formEditarRelacion" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="id_relacion_edit" class="form-label">ID Relación</label>
                                    <input type="text" class="form-control" id="id_relacion_edit" name="id_consulta_medicamento" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="id_consulta_edit" class="form-label">ID Consulta</label>
                                    <select class="form-select" id="id_consulta_edit" name="id_consulta" required>
                                        @foreach($consultas as $consulta)
                                            <option value="{{ $consulta->id_consulta }}">Consulta #{{ $consulta->id_consulta }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="id_medicamento_edit" class="form-label">Medicamento</label>
                                    <select class="form-select" id="id_medicamento_edit" name="id_medicamento" required>
                                        @foreach($medicamentos as $medicamento)
                                            @if($medicamento->estado === 'Disponible')
                                                <option value="{{ $medicamento->id_medicamento }}">{{ $medicamento->nombre }} ({{ $medicamento->presentacion }})</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="quantity_edit" class="form-label">Cantidad</label>
                                    <input type="number" class="form-control" id="quantity_edit" name="quantity" min="1" required>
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

    <footer class="text-center py-4">
        <div class="container">
            <p class="mb-0">© 2025 Hospital Santa Rosita. Todos los derechos reservados.</p>
        </div>
    </footer>

    <div id="medicamentos-list">
        <div class="row mb-2 medicamento-row">
            <div class="col-7">
                <select name="medicamentos[0][id]" class="form-select medicamento-select" required>
                    <option value="">Seleccione medicamento</option>
                    @foreach($medicamentos as $medicamento)
                        @if($medicamento->estado === 'Disponible')
                            <option value="{{ $medicamento->id_medicamento }}">{{ $medicamento->nombre }} ({{ $medicamento->presentacion }})</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="col-4">
                <input type="number" name="medicamentos[0][quantity]" class="form-control" min="1" placeholder="Cantidad" required>
            </div>
            <div class="col-1">
                <button type="button" class="btn btn-danger btn-remove-medicamento" style="display:none;">&times;</button>
            </div>
        </div>
    </div>
    <button type="button" class="btn btn-secondary btn-add-medicamento mt-2">Agregar otro</button>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        $(document).ready(function(){
            $('.edit').on('click', function(){
                const id = $(this).data('id');
                const idconsulta = $(this).data('idconsulta');
                const idmedicamento = $(this).data('idmedicamento');
                const cantidad = $(this).data('cantidad');

                $('#id_relacion_edit').val(id);
                $('#id_consulta_edit').val(idconsulta);
                $('#id_medicamento_edit').val(idmedicamento);
                $('#quantity_edit').val(cantidad);

                $('#formEditarRelacion').attr('action', '/consulta-medicamentos/' + id);
            });

            let medicamentoIndex = 1;
            $('.btn-add-medicamento').on('click', function(){
                const newRow = `
                    <div class="row mb-2 medicamento-row">
                        <div class="col-7">
                            <select name="medicamentos[${medicamentoIndex}][id]" class="form-select medicamento-select" required>
                                <option value="">Seleccione medicamento</option>
                                @foreach($medicamentos as $medicamento)
                                    @if($medicamento->estado === 'Disponible')
                                        <option value="{{ $medicamento->id_medicamento }}">{{ $medicamento->nombre }} ({{ $medicamento->presentacion }})</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="col-4">
                            <input type="number" name="medicamentos[${medicamentoIndex}][quantity]" class="form-control" min="1" placeholder="Cantidad" required>
                        </div>
                        <div class="col-1">
                            <button type="button" class="btn btn-danger btn-remove-medicamento">&times;</button>
                        </div>
                    </div>
                `;
                $('#medicamentos-list').append(newRow);
                medicamentoIndex++;
            });

            $(document).on('click', '.btn-remove-medicamento', function(){
                $(this).closest('.medicamento-row').remove();
            });

            // Evitar seleccionar el mismo medicamento dos veces
            $(document).on('change', '.medicamento-select', function(){
                let selected = [];
                $('.medicamento-select').each(function(){
                    let val = $(this).val();
                    if(val) selected.push(val);
                });
                $('.medicamento-select').each(function(){
                    let current = $(this).val();
                    $(this).find('option').each(function(){
                        if($(this).val() && $(this).val() !== current && selected.includes($(this).val())){
                            $(this).attr('disabled', true);
                        } else {
                            $(this).attr('disabled', false);
                        }
                    });
                });
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>