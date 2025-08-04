<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pacientes | Hospital Santa Rosita</title>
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

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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
                    <li class="nav-item"><a class="nav-link" href="/"><i class="fas fa-home"></i>Inicio</a></li>
                    <li class="nav-item"><a class="nav-link active" href="/pacientes"><i class="fas fa-users"></i>Pacientes</a></li>
                    <!-- Puedes agregar más enlaces aquí -->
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
        @hasanyrole('Admin|RH')
            <!-- Contenido principal de pacientes -->
            <main class="container" style="margin-top: 100px;">
                <div class="table-section">
                    <h1 class="section-title"><i class="fas fa-users"></i> Pacientes</h1>
                    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#mCrearPaciente"><i class="fas fa-user-plus me-2"></i>Crear Paciente</button>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Usuario</th>
                                    <th scope="col">Birth Date</th>
                                    <th scope="col">Gender</th>
                                    <th scope="col">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($listapacientes as $pacientes)
                                <tr>
                                    <th scope="row">{{$pacientes->id_paciente}}</th>
                                    <td>{{ $pacientes->user ? $pacientes->user->name : 'Sin usuario' }}</td>
                                    <td>{{$pacientes->birth_date}}</td>
                                    <td>{{$pacientes->gender}}</td>
                                    <td>
                                        <button class='btn btn-success edit' data-bs-toggle='modal' data-bs-target='#mEditarPaciente'
                                            data-idpaciente='{{$pacientes->id_paciente}}'
                                            data-idusuario='{{$pacientes->id_usuario}}'
                                            data-birth='{{$pacientes->birth_date}}'
                                            data-gender='{{$pacientes->gender}}'>
                                            <i class="fas fa-edit"></i> Editar
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-4">
                        <nav aria-label="Page navigation">
                            <ul class="pagination">
                                {{-- Previous Page Link --}}
                                @if ($listapacientes->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">&laquo;</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $listapacientes->previousPageUrl() }}" rel="prev">&laquo;</a>
                                    </li>
                                @endif

                                {{-- Pagination Elements --}}
                                @foreach ($listapacientes->getUrlRange(1, $listapacientes->lastPage()) as $page => $url)
                                    @if ($page == $listapacientes->currentPage())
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
                                @if ($listapacientes->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $listapacientes->nextPageUrl() }}" rel="next">&raquo;</a>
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

    @php
        $hoy = date('Y-m-d');
    @endphp

    <!-- Modal Crear Paciente -->
    <div class='modal fade' id='mCrearPaciente' tabindex="-1">
        <div class='modal-dialog'>
            <div class='modal-content'>
                <div class='modal-header'>
                    <h2 class="modal-title">Crear Paciente</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class='modal-body'>
                    <form action="/pacientes" id='myform' method='POST'>
                        @csrf
                        <div class="mb-3">
                          <label for="id_usuario" class="form-label">Usuario del Sistema</label>
                          <select class="form-select" name="id_usuario" id="usuarioSelect" required>
                            <option value="">Seleccione un usuario...</option>
                            @foreach ($usuarios as $usuario)
                              <option value="{{ $usuario->id_usuario }}">
                                {{ strtoupper($usuario->name) }} - {{ $usuario->email }}
                              </option>
                            @endforeach
                          </select>
                        </div>
                        @push('scripts')
                        <script>
                        $(document).ready(function () {
                            // Inicializar Select2 con búsqueda personalizada
                            $('#usuarioSelect').select2({
                                dropdownParent: $('#mCrearPaciente'),
                                placeholder: 'Seleccione un usuario...',
                                width: '100%',
                                matcher: function (params, data) {
                                    if ($.trim(params.term) === '') return data;
                                
                                    const term = params.term.toUpperCase();
                                    const text = (data.text || '').toUpperCase();
                                
                                    return text.includes(term) ? data : null;
                                }
                            });
                        
                            // Convertir campos de texto a mayúscula al enviar
                            $('#myform').on('submit', function () {
                                $(this).find('input[type="text"]').each(function () {
                                    this.value = this.value.toUpperCase();
                                });
                            });
                        });
                        </script>
                        @endpush
                        <div class="mb-3">
                            <label for="birth_date" class="form-label">Año de Nacimiento</label>
                            <input type="date" class="form-control" id="birth_date" name="birth_date" required max="{{ $hoy }}">
                        </div>
                        <div class="mb-3">
                            <label for="gender" class="form-label">Genero</label>
                            <select class="form-control" id="gender" name="gender" required>
                                <option value="">Seleccione...</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                            </select>
                        </div>
                        <div class='modal-footer'>
                            <button type='submit' class='btn btn-primary' form='myform'>Crear Paciente</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss='modal'>Cancelar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Editar Paciente -->
    <div class='modal fade' id='mEditarPaciente' tabindex="-1">
        <div class='modal-dialog'>
            <div class='modal-content'>
                <div class='modal-header'>
                    <h2 class="modal-title">Editar Paciente</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="/pacientes" id='myforme' method='POST'>
                    @csrf
                    @method('PUT')
                    <div class='modal-body'>
                        <div class="mb-3">
                        <label for="id_usuario" class="form-label">Usuario del Sistema</label>
                        <select class="form-select" name="id_usuario" id="usuarioSelect" required>
                            <option value="">Seleccione un usuario...</option>
                            @foreach ($usuarios as $usuario)
                                <option value="{{ $usuario->id_usuario }}">
                                    {{ strtoupper($usuario->name) }} - {{ $usuario->email }}
                                </option>
                            @endforeach
                        </select>
                        </div>
                        @push('scripts')
                        <script>
                            $(document).ready(function () {
                            $('#usuarioSelect').select2({
                                dropdownParent: $('#mCrearPaciente'),
                                placeholder: 'Seleccione un usuario...',
                                width: '100%',
                                matcher: function (params, data) {
                                    if ($.trim(params.term) === '') return data;
                                
                                    const term = params.term.toUpperCase();
                                    const text = (data.text || '').toUpperCase();
                                
                                    return text.includes(term) ? data : null;
                                }
                            });
                        
                            // Convertir campos de texto a mayúscula al enviar
                            $('#myform').on('submit', function () {
                                $(this).find('input[type="text"]').each(function () {
                                    this.value = this.value.toUpperCase();
                                });
                            });
                        });
                        </script>
                        @endpush
                        <div class="mb-3">
                            <label for="birth_datee" class="form-label">Año de Nacimiento</label>
                            <input type="date" class="form-control" id="birth_datee" name="birth_datee" required max="{{ $hoy }}">
                        </div>
                        <div class="mb-3">
                            <label for="gendere" class="form-label">Genero</label>
                            <select class="form-control" id="gendere" name="gendere" required>
                                <option value="">Seleccione...</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                            </select>
                        </div>
                        @if(isset($paciente))
                            <input type="hidden" id="id_paciente" name="id_paciente" value="{{ $paciente->id_paciente }}">
                            <div class="mb-3">
                                <label>Paciente</label>
                                <input type="text" class="form-control" value="{{ $paciente->usuario->name }}" readonly>
                            </div>
                        @endif
                        <input type="hidden" id="id_pacientee" name="id_pacientee">
                        <div class='modal-footer'>
                            <button type='submit' class='btn btn-primary' form='myforme'>Editar Paciente</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss='modal'>Cancelar</button>
                        </div>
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
            // Inicializa Select2 para el modal de editar también
          //

            // Al dar click en editar
            $('.edit').on('click',function(){
                var idpaciente = $(this).data('idpaciente');
                var idusuario = $(this).data('idusuario');
                var birth = $(this).data('birth');
                var gender = $(this).data('gender');
                $('#id_pacientee').val(idpaciente);
                $('#id_usuarioe').val(idusuario).trigger('change');
                $('#birth_datee').val(birth);
                $('#gendere').val(gender);
                $('#myforme').attr('action', '/pacientes/' + idpaciente);
                // Abre el modal (por si el botón no lo hace)
                $('#mEditarPaciente').modal('show');
            });

            // Validación para crear
            $('#myform').on('submit', function(e){
                if(!$('#usuarioSelect').val() || !$('#birth_date').val() || !$('#gender').val()){
                    alert('Por favor, complete todos los campos.');
                    e.preventDefault();
                }
            });

            // Validación para editar
            $('#myforme').on('submit', function(e){
                if(!$('#id_pacientee').val() || !$('#id_usuarioe').val() || !$('#birth_datee').val() || !$('#gendere').val()){
                    alert('Por favor, complete todos los campos.');
                    e.preventDefault();
                }
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>



</body>
</html>


