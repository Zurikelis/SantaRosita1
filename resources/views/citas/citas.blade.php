<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citas | Hospital Santa Rosita</title>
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
        .status-scheduled { color: #1976d2; font-weight: 600; }
        .status-completed { color: #43a047; font-weight: 600; }
        .status-canceled { color: #e53935; font-weight: 600; }
        .read-only-badge {
            background-color: #6c757d;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.85rem;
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
                    <li class="nav-item"><a class="nav-link active" href="/citas"><i class="fas fa-calendar-check"></i>Citas</a></li>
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

    <main class="container" style="margin-top: 100px;">
        <div class="table-section">
            <h1 class="section-title"><i class="fas fa-calendar-check"></i> Citas Médicas</h1>
            
            @if(auth()->user()->hasRole('Admin') || auth()->user()->hasRole('RH') || auth()->user()->hasRole('Paciente'))
                <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#mCrearCita">
                    <i class="fas fa-plus-circle me-2"></i>Agendar Cita
                </button>
            @endif
            
            @if($listadoCitas->isEmpty())
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>No se encontraron citas para mostrar.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Paciente</th>
                                @if(!auth()->user()->hasRole('Doctor'))
                                    <th scope="col">Doctor</th>
                                @endif
                                <th scope="col">Fecha</th>
                                <th scope="col">Estado</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($listadoCitas as $cita)
                            <tr>
                                <th scope="row">{{ $cita->id_cita }}</th>
                                <td>
                                    @php
                                        // Buscar paciente por ID en la colección
                                        $paciente = $pacientes->firstWhere('id_paciente', $cita->id_paciente);
                                        $nombrePaciente = $paciente ? ($paciente->user ? $paciente->user->name : 'Paciente #'.$cita->id_paciente) : 'Paciente #'.$cita->id_paciente;
                                    @endphp
                                    {{ $nombrePaciente }}
                                </td>
                                @if(!auth()->user()->hasRole('Doctor'))
                                    <td>
                                        @php
                                            // Buscar doctor por ID en la colección
                                            $doctor = $doctores->firstWhere('id_doctor', $cita->id_doctor);
                                            $nombreDoctor = $doctor ? ($doctor->user ? $doctor->user->name : 'Doctor #'.$cita->id_doctor) : 'Doctor #'.$cita->id_doctor;
                                        @endphp
                                        {{ $nombreDoctor }}
                                    </td>
                                @endif
                                <td>{{ \Carbon\Carbon::parse($cita->appointment_date)->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="status-{{ $cita->status }}">
                                        @if($cita->status == 'scheduled') Programada
                                        @elseif($cita->status == 'completed') Completada
                                        @elseif($cita->status == 'canceled') Cancelada
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    @if(auth()->user()->hasRole('Admin') || auth()->user()->hasRole('RH'))
                                        <button class="btn btn-success edit"
                                            data-bs-toggle="modal"
                                            data-bs-target="#mEditarCita"
                                            data-idcita="{{ $cita->id_cita }}"
                                            data-idpaciente="{{ $cita->id_paciente }}"
                                            data-iddoctor="{{ $cita->id_doctor }}"
                                            data-fecha="{{ $cita->appointment_date->format('Y-m-d\TH:i') }}"
                                            data-estado="{{ $cita->status }}">
                                            Editar
                                        </button>
                                    @else
                                        <span class="read-only-badge">Solo lectura</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center mt-4">
                        <nav aria-label="Page navigation">
                            <ul class="pagination">
                                {{-- Previous Page Link --}}
                                @if ($listadoCitas->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">&laquo;</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $listadoCitas->previousPageUrl() }}" rel="prev">&laquo;</a>
                                    </li>
                                @endif

                                {{-- Pagination Elements --}}
                                @foreach ($listadoCitas->getUrlRange(1, $listadoCitas->lastPage()) as $page => $url)
                                    @if ($page == $listadoCitas->currentPage())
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
                                @if ($listadoCitas->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $listadoCitas->nextPageUrl() }}" rel="next">&raquo;</a>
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
            @endif
        </div>
    </main>

    <!-- Modal Crear Cita -->
    <div class="modal fade" id="mCrearCita" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Agendar Nueva Cita</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="/citas" id="formCrearCita" method="POST">
                    @csrf
                    <div class="modal-body">
                        @if(auth()->user()->hasRole('Paciente'))
                            @php
                                $paciente = \App\Models\Paciente::where('id_usuario', auth()->user()->id_usuario)->first();
                            @endphp
                            @if($paciente)
                                <input type="hidden" name="id_paciente" value="{{ $paciente->id_paciente }}">
                                <div class="mb-3">
                                    <label class="form-label">Paciente</label>
                                    <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
                                </div>
                            @else
                                <div class="alert alert-danger">
                                    No tienes un perfil de paciente registrado. Contacta al administrador.
                                </div>
                            @endif
                        @else
                            <div class="mb-3">
                                <label for="id_paciente" class="form-label">Paciente</label>
                                <select class="form-select" id="id_paciente" name="id_paciente" required>
                                    <option value="">Seleccione un paciente</option>
                                    @foreach($pacientes as $paciente)
                                        <option value="{{ $paciente->id_paciente }}">
                                            {{ $paciente->user ? $paciente->user->name : 'Paciente ID: '.$paciente->id_paciente }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <div class="mb-3">
                            <label for="id_doctor" class="form-label">Doctor</label>
                            <select class="form-select" id="id_doctor" name="id_doctor" required>
                                <option value="">Seleccione un doctor</option>
                                @foreach($doctores as $doctor)
                                    <option value="{{ $doctor->id_doctor }}">
                                        {{ $doctor->user ? $doctor->user->name : 'Doctor ID: '.$doctor->id_doctor }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="appointment_date" class="form-label">Fecha y Hora</label>
                            <input type="datetime-local" class="form-control" id="appointment_date" name="appointment_date" 
                            required min="{{ now()->format('Y-m-d\TH:i') }}"
                            value="{{ old('appointment_date', now()->format('Y-m-d\TH:i')) }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Agendar Cita</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Editar Cita (CORREGIDO) -->
    <div class="modal fade" id="mEditarCita" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formEditarCita" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Editar Cita</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit_id_cita" name="id_cita" value="">

                        <!-- PACIENTE: Dropdown en lugar de input readonly -->
                        <div class="mb-3">
                            <label for="edit_id_paciente" class="form-label">Paciente</label>
                            <select class="form-select" id="edit_id_paciente" name="id_paciente" required>
                                <option value="">Seleccione un paciente</option>
                                @foreach($pacientes as $paciente)
                                    <option value="{{ $paciente->id_paciente }}">
                                        {{ $paciente->user ? $paciente->user->name : 'Paciente ID: '.$paciente->id_paciente }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- DOCTOR: Dropdown en lugar de input readonly -->
                        <div class="mb-3">
                            <label for="edit_id_doctor" class="form-label">Doctor</label>
                            <select class="form-select" id="edit_id_doctor" name="id_doctor" required>
                                <option value="">Seleccione un doctor</option>
                                @foreach($doctores as $doctor)
                                    <option value="{{ $doctor->id_doctor }}">
                                        {{ $doctor->user ? $doctor->user->name : 'Doctor ID: '.$doctor->id_doctor }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit_appointment_date" class="form-label">Fecha y hora</label>
                            <input type="datetime-local" class="form-control" id="edit_appointment_date" name="appointment_date" required>          
                        </div>
                        <div class="mb-3">
                            <label for="edit_status" class="form-label">Estado</label>
                            <select class="form-select" id="edit_status" name="status" required>
                                <option value="scheduled">Programada</option>
                                <option value="completed">Completada</option>
                                <option value="canceled">Cancelada</option>
                            </select>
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

    <!-- Modal MessageBox para errores -->
    <div class="modal fade" id="errorMessageBox" tabindex="-1" aria-labelledby="errorMessageBoxLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="errorMessageBoxLabel"><i class="fas fa-exclamation-triangle"></i> Error</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if ($errors->any())
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                    @if (session('error'))
                        <div>{{ session('error') }}</div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center py-4">
        <div class="container">
            <p class="mb-0">© 2025 Hospital Santa Rosita. Todos los derechos reservados.</p>
        </div>
    </footer>

    <!-- jQuery (necesario) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if ($errors->any() || session('error'))
                var errorModal = new bootstrap.Modal(document.getElementById('errorMessageBox'));
                errorModal.show();
            @endif
            
            // Script para llenar el modal de edición (CORREGIDO)
            document.querySelectorAll('.edit').forEach(button => {
                button.addEventListener('click', () => {
                    const idcita = button.getAttribute('data-idcita');
                    const idpaciente = button.getAttribute('data-idpaciente');
                    const iddoctor = button.getAttribute('data-iddoctor');
                    const fecha = button.getAttribute('data-fecha');
                    const estado = button.getAttribute('data-estado');

                    document.getElementById('edit_id_cita').value = idcita;
                    
                    // Actualizar los dropdowns en lugar de inputs readonly
                    document.getElementById('edit_id_paciente').value = idpaciente;
                    document.getElementById('edit_id_doctor').value = iddoctor;
                    
                    document.getElementById('edit_appointment_date').value = fecha;
                    document.getElementById('edit_status').value = estado;

                    // Actualizar la acción del formulario
                    document.getElementById('formEditarCita').action = `/citas/${idcita}`;
                });
            });
            
            // Validación de fecha al crear cita
            document.getElementById('appointment_date').addEventListener('change', function() {
                const selectedDate = new Date(this.value);
                const minutes = selectedDate.getMinutes();
                
                if (minutes !== 0 && minutes !== 30) {
                    alert('La hora debe estar en intervalos de 30 minutos (ej: 08:00, 08:30).');
                    this.value = '';
                }
            });
        });
    </script>
</body>
</html>