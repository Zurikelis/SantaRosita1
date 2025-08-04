<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctores | Hospital Santa Rosita</title>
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
                    <li class="nav-item"><a class="nav-link active" href="/doctores"><i class="fas fa-user-md"></i>Doctores</a></li>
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
            {{-- Contenido para Admin o RH --}}
            <main class="container" style="margin-top: 100px;">
                <div class="table-section">
                    <h1 class="section-title"><i class="fas fa-user-md"></i> Doctores</h1>
                    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#mCrearDoctor"><i class="fas fa-user-plus me-2"></i>Crear Doctor</button>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Usuario</th>
                                    <th scope="col">Especialidad</th>
                                    <th scope="col">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($listadoDoctores as $doctor)
                                <tr>
                                    <th scope="row">{{ $doctor->id_doctor }}</th>
                                    <td>
                                        @if($doctor->user)
                                            {{ $doctor->user->id_usuario }} - {{ $doctor->user->name }}
                                        @else
                                            Sin usuario
                                        @endif
                                    </td>
                                    <td>{{ $doctor->especialty }}</td>
                                    <td>
                                        <button class="btn btn-success edit"
                                            data-bs-toggle="modal"
                                            data-bs-target="#mEditarDoctor"
                                            data-iddoctor="{{ $doctor->id_doctor }}"
                                            data-idusuario="{{ $doctor->id_usuario }}"
                                            data-especialidad="{{ $doctor->especialty }}">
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
                                @if ($listadoDoctores->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">&laquo;</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $listadoDoctores->previousPageUrl() }}" rel="prev">&laquo;</a>
                                    </li>
                                @endif

                                {{-- Pagination Elements --}}
                                @foreach ($listadoDoctores->getUrlRange(1, $listadoDoctores->lastPage()) as $page => $url)
                                    @if ($page == $listadoDoctores->currentPage())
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
                                @if ($listadoDoctores->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $listadoDoctores->nextPageUrl() }}" rel="next">&raquo;</a>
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

    <!-- Modal Crear Doctor -->
    <div class="modal fade" id="mCrearDoctor" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Crear Doctor</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="/doctores" id="formCrearDoctor" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="id_usuario" class="form-label">Usuario del Sistema</label>
                            <select class="form-select" id="id_usuario" name="id_usuario" required>
                                <option value="">Seleccione un usuario...</option>
                                @foreach($usuariosDoctor as $usuario)
                                    <option value="{{ $usuario->id_usuario }}">
                                        {{ $usuario->id_usuario }} - {{ $usuario->name }} ({{ $usuario->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="especialty" class="form-label">Especialidad</label>
                            <select class="form-select" id="especialty" name="especialty" required>
                                <option value="">Seleccione una especialidad...</option>
                                <optgroup label="🔬 Especialidades Médicas Generales">
                                    <option>Medicina General</option>
                                    <option>Medicina Interna</option>
                                    <option>Medicina Familiar y Comunitaria</option>
                                    <option>Pediatría</option>
                                    <option>Geriatría</option>
                                </optgroup>
                                <optgroup label="🧠 Especialidades Clínicas">
                                    <option>Neurología</option>
                                    <option>Psiquiatría</option>
                                    <option>Psicología Clínica</option>
                                    <option>Reumatología</option>
                                    <option>Endocrinología y Nutrición</option>
                                    <option>Nefrología</option>
                                    <option>Cardiología</option>
                                    <option>Hematología</option>
                                    <option>Oncología Médica</option>
                                    <option>Neumología</option>
                                    <option>Gastroenterología</option>
                                    <option>Infectología (Medicina Infecciosa)</option>
                                    <option>Alergología</option>
                                    <option>Inmunología Clínica</option>
                                    <option>Medicina del Deporte</option>
                                </optgroup>
                                <optgroup label="🏥 Especialidades Quirúrgicas">
                                    <option>Cirugía General</option>
                                    <option>Cirugía Pediátrica</option>
                                    <option>Cirugía Plástica, Estética y Reconstructiva</option>
                                    <option>Cirugía Torácica</option>
                                    <option>Cirugía Cardiovascular</option>
                                    <option>Cirugía Vascular y Endovascular</option>
                                    <option>Neurocirugía</option>
                                    <option>Urología</option>
                                    <option>Traumatología y Ortopedia</option>
                                    <option>Proctología</option>
                                    <option>Otorrinolaringología (ORL)</option>
                                    <option>Oftalmología</option>
                                    <option>Ginecología y Obstetricia</option>
                                    <option>Dermatología Quirúrgica</option>
                                </optgroup>
                                <optgroup label="🧬 Especialidades Diagnósticas">
                                    <option>Radiología e Imagen</option>
                                    <option>Medicina Nuclear</option>
                                    <option>Anatomía Patológica</option>
                                    <option>Genética Médica</option>
                                    <option>Bioquímica Clínica</option>
                                    <option>Microbiología Clínica</option>
                                    <option>Laboratorio Clínico</option>
                                </optgroup>
                                <optgroup label="🩺 Especialidades Médico-Quirúrgicas">
                                    <option>Dermatología</option>
                                    <option>Ginecología y Obstetricia</option>
                                    <option>Oftalmología</option>
                                    <option>Otorrinolaringología</option>
                                    <option>Urología</option>
                                </optgroup>
                                <optgroup label="🦷 Especialidades Odontológicas">
                                    <option>Odontología General</option>
                                    <option>Ortodoncia</option>
                                    <option>Endodoncia</option>
                                    <option>Periodoncia</option>
                                    <option>Cirugía Oral y Maxilofacial</option>
                                    <option>Odontopediatría</option>
                                    <option>Prostodoncia</option>
                                </optgroup>
                                <optgroup label="👶 Especialidades Pediátricas">
                                    <option>Neonatología</option>
                                    <option>Pediatría General</option>
                                    <option>Cardiología Pediátrica</option>
                                    <option>Endocrinología Pediátrica</option>
                                    <option>Nefrología Pediátrica</option>
                                    <option>Oncología Pediátrica</option>
                                    <option>Neurología Pediátrica</option>
                                    <option>Cirugía Pediátrica</option>
                                </optgroup>
                                <optgroup label="⚕️ Otras Especialidades o Subespecialidades">
                                    <option>Medicina del Trabajo</option>
                                    <option>Medicina Legal y Forense</option>
                                    <option>Cuidados Paliativos</option>
                                    <option>Terapia Intensiva / Medicina Crítica</option>
                                    <option>Anestesiología</option>
                                    <option>Salud Pública y Epidemiología</option>
                                    <option>Medicina Aeroespacial</option>
                                    <option>Medicina Hiperbárica</option>
                                    <option>Sexología Clínica</option>
                                    <option>Medicina del Sueño</option>
                                    <option>Gerontología Clínica</option>
                                </optgroup>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Crear Doctor</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Editar Doctor -->
    <div class="modal fade" id="mEditarDoctor" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Editar Doctor</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="/doctores" id="formEditarDoctor" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="id_doctor_edit" class="form-label">Código Doctor</label>
                            <input type="text" class="form-control" id="id_doctor_edit" name="id_doctor" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="id_usuario_edit" class="form-label">Usuario del Sistema</label>
                            <select class="form-select" id="id_usuario_edit" name="id_usuario" required>
                                <option value="">Seleccione un usuario...</option>
                                @foreach($usuariosDoctor as $usuario)
                                    <option value="{{ $usuario->id_usuario }}">
                                        {{ $usuario->id_usuario }} - {{ $usuario->name }} ({{ $usuario->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="especialty_edit" class="form-label">Especialidad</label>
                            <select class="form-select" id="especialty_edit" name="especialty" required>
                                <option value="">Seleccione una especialidad...</option>
                                <optgroup label="🔬 Especialidades Médicas Generales">
                                    <option>Medicina General</option>
                                    <option>Medicina Interna</option>
                                    <option>Medicina Familiar y Comunitaria</option>
                                    <option>Pediatría</option>
                                    <option>Geriatría</option>
                                </optgroup>
                                <optgroup label="🧠 Especialidades Clínicas">
                                    <option>Neurología</option>
                                    <option>Psiquiatría</option>
                                    <option>Psicología Clínica</option>
                                    <option>Reumatología</option>
                                    <option>Endocrinología y Nutrición</option>
                                    <option>Nefrología</option>
                                    <option>Cardiología</option>
                                    <option>Hematología</option>
                                    <option>Oncología Médica</option>
                                    <option>Neumología</option>
                                    <option>Gastroenterología</option>
                                    <option>Infectología (Medicina Infecciosa)</option>
                                    <option>Alergología</option>
                                    <option>Inmunología Clínica</option>
                                    <option>Medicina del Deporte</option>
                                </optgroup>
                                <optgroup label="🏥 Especialidades Quirúrgicas">
                                    <option>Cirugía General</option>
                                    <option>Cirugía Pediátrica</option>
                                    <option>Cirugía Plástica, Estética y Reconstructiva</option>
                                    <option>Cirugía Torácica</option>
                                    <option>Cirugía Cardiovascular</option>
                                    <option>Cirugía Vascular y Endovascular</option>
                                    <option>Neurocirugía</option>
                                    <option>Urología</option>
                                    <option>Traumatología y Ortopedia</option>
                                    <option>Proctología</option>
                                    <option>Otorrinolaringología (ORL)</option>
                                    <option>Oftalmología</option>
                                    <option>Ginecología y Obstetricia</option>
                                    <option>Dermatología Quirúrgica</option>
                                </optgroup>
                                <optgroup label="🧬 Especialidades Diagnósticas">
                                    <option>Radiología e Imagen</option>
                                    <option>Medicina Nuclear</option>
                                    <option>Anatomía Patológica</option>
                                    <option>Genética Médica</option>
                                    <option>Bioquímica Clínica</option>
                                    <option>Microbiología Clínica</option>
                                    <option>Laboratorio Clínico</option>
                                </optgroup>
                                <optgroup label="🩺 Especialidades Médico-Quirúrgicas">
                                    <option>Dermatología</option>
                                    <option>Ginecología y Obstetricia</option>
                                    <option>Oftalmología</option>
                                    <option>Otorrinolaringología</option>
                                    <option>Urología</option>
                                </optgroup>
                                <optgroup label="🦷 Especialidades Odontológicas">
                                    <option>Odontología General</option>
                                    <option>Ortodoncia</option>
                                    <option>Endodoncia</option>
                                    <option>Periodoncia</option>
                                    <option>Cirugía Oral y Maxilofacial</option>
                                    <option>Odontopediatría</option>
                                    <option>Prostodoncia</option>
                                </optgroup>
                                <optgroup label="👶 Especialidades Pediátricas">
                                    <option>Neonatología</option>
                                    <option>Pediatría General</option>
                                    <option>Cardiología Pediátrica</option>
                                    <option>Endocrinología Pediátrica</option>
                                    <option>Nefrología Pediátrica</option>
                                    <option>Oncología Pediátrica</option>
                                    <option>Neurología Pediátrica</option>
                                    <option>Cirugía Pediátrica</option>
                                </optgroup>
                                <optgroup label="⚕️ Otras Especialidades o Subespecialidades">
                                    <option>Medicina del Trabajo</option>
                                    <option>Medicina Legal y Forense</option>
                                    <option>Cuidados Paliativos</option>
                                    <option>Terapia Intensiva / Medicina Crítica</option>
                                    <option>Anestesiología</option>
                                    <option>Salud Pública y Epidemiología</option>
                                    <option>Medicina Aeroespacial</option>
                                    <option>Medicina Hiperbárica</option>
                                    <option>Sexología Clínica</option>
                                    <option>Medicina del Sueño</option>
                                    <option>Gerontología Clínica</option>
                                </optgroup>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Editar Doctor</button>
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
            $('.edit').on('click', function(){
                const iddoctor = $(this).data('iddoctor');
                const idusuario = $(this).data('idusuario');
                const especialidad = $(this).data('especialidad');

                $('#id_doctor_edit').val(iddoctor);
                $('#id_usuario_edit').val(idusuario); // selecciona el usuario en el select
                $('#especialty_edit').val(especialidad);

                $('#formEditarDoctor').attr('action', '/doctores/' + iddoctor);
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
