<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultas | Hospital Santa Rosita</title>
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
        .btn-success {
            background: linear-gradient(90deg, #43a047 0%, #7cb342 100%);
            border: none;
            box-shadow: 0 2px 8px rgba(67,160,71,0.08);
        }
        .btn-success:hover {
            background: linear-gradient(90deg, #388e3c 0%, #689f38 100%);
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
        .diagnosis-preview {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        footer {
            background: linear-gradient(90deg, #264653 0%, #1976d2 100%);
            color: #fff;
            border-radius: 18px 18px 0 0;
            box-shadow: 0 -2px 12px rgba(25,118,210,0.08);
            margin-top: 40px;
        }
        .medicamento-card {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid #1976d2;
            transition: all 0.3s ease;
        }
        .medicamento-card:hover {
            background-color: #e9f7fe;
            transform: translateY(-3px);
        }
        .stock-disponible {
            font-size: 0.85rem;
            color: #28a745;
            font-weight: 500;
        }
        .stock-insuficiente {
            color: #dc3545;
        }
        .medicamento-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .medicamento-title {
            font-weight: 600;
            color: #1976d2;
            margin-bottom: 0;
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
                    <li class="nav-item"><a class="nav-link active" href="/consultas"><i class="fas fa-notes-medical"></i>Consultas</a></li>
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
                    <h1 class="section-title"><i class="fas fa-notes-medical"></i> Consultas Médicas</h1>
                    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#mCrearConsulta"><i class="fas fa-plus me-2"></i>Nueva Consulta</button>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Cita ID</th>
                                    <th>Enfermedad</th>
                                    <th>Doctor</th>
                                    <th>Diagnóstico</th>
                                    <th>Fecha</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($consultas as $consulta)
                                <tr>
                                    <td>{{ $consulta->id_consulta }}</td>
                                    <td>{{ $consulta->id_cita }}</td>
                                    <td>{{ $consulta->enfermedad->name ?? 'N/A' }}</td>
                                    <td>{{ $consulta->doctor->user->name ?? 'N/A' }}</td>
                                    <td class="diagnosis-preview" title="{{ $consulta->diagnosis }}">
                                        {{ Str::limit($consulta->diagnosis, 30) }}
                                    </td>
                                    <td>{{ date('d/m/Y H:i', strtotime($consulta->consultation_date)) }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" 
                                            data-bs-target="#viewModal"
                                            data-diagnosis="{{ $consulta->diagnosis }}"
                                            data-date="{{ date('d/m/Y H:i', strtotime($consulta->consultation_date)) }}"
                                            data-id="{{ $consulta->id_consulta }}">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-success" data-bs-toggle="modal"
                                            data-bs-target="#editModal"
                                            data-id="{{ $consulta->id_consulta }}"
                                            data-id_cita="{{ $consulta->id_cita }}"
                                            data-id_enfermedad="{{ $consulta->id_enfermedad }}"
                                            data-id_doctor="{{ $consulta->id_doctor }}"
                                            data-doctor_name="{{ $consulta->doctor->user->name ?? '' }}"
                                            data-diagnosis="{{ $consulta->diagnosis }}"
                                            data-date="{{ date('Y-m-d\TH:i', strtotime($consulta->consultation_date)) }}">
                                            <i class="fas fa-edit"></i>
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
                                @if ($consultas->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">&laquo;</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $consultas->previousPageUrl() }}" rel="prev">&laquo;</a>
                                    </li>
                                @endif

                                {{-- Pagination Elements --}}
                                @foreach ($consultas->getUrlRange(1, $consultas->lastPage()) as $page => $url)
                                    @if ($page == $consultas->currentPage())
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
                                @if ($consultas->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $consultas->nextPageUrl() }}" rel="next">&raquo;</a>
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

    <!-- Modal Crear Consulta -->
    <div class="modal fade" id="mCrearConsulta" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Nueva Consulta Médica</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="/consultas" id="formCrearConsulta" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_cita" class="form-label">ID Cita</label>
                                    <select class="form-select" id="id_cita" name="id_cita" required>
                                        <option value="">Seleccione una cita</option>
                                        @foreach($citas as $cita)
                                            <option value="{{ $cita->id_cita }}"
                                                data-id-doctor="{{ $cita->id_doctor }}"
                                                data-doctor-name="{{ $cita->doctor->user->name ?? 'Doctor no asignado' }}">
                                                {{ $cita->id_cita }} - {{ $cita->paciente->user->name ?? 'Paciente' }} ({{ date('d/m/Y H:i', strtotime($cita->appointment_date)) }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <!-- Campo para mostrar doctor automático -->
                                <div class="mb-3">
                                    <label class="form-label">Doctor Asignado</label>
                                    <input type="text" class="form-control" id="doctor_auto" readonly>
                                    <input type="hidden" name="id_doctor" id="id_doctor_hidden">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="id_enfermedad" class="form-label">Enfermedad</label>
                                    <select class="form-select" id="id_enfermedad" name="id_enfermedad" required>
                                        @foreach($enfermedades as $enfermedad)
                                            <option value="{{ $enfermedad->id_enfermedad }}">{{ $enfermedad->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="diagnosis" class="form-label">Diagnóstico</label>
                                    <textarea class="form-control" id="diagnosis" name="diagnosis" rows="4" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="consultation_date" class="form-label">Fecha y Hora</label>
                                    <?php
                                    $now = date('Y-m-d\TH:i');
                                    ?>
                                    <input type="datetime-local" class="form-control" id="consultation_date" name="consultation_date" required min="{{ $now }}" value="{{ $now }}">
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Medicamentos Recetados</label>
                            <div id="medicamentos-list">
                                <div class="row mb-2 medicamento-row">
                                    <div class="col-7">
                                        <select name="medicamentos[0][id]" class="form-select" required>
                                            <option value="">Seleccione medicamento</option>
                                            @foreach(\App\Models\Medicamento::all() as $med)
                                                @if($med->quantity > 0)
                                                    <option value="{{ $med->id_medicamento }}" data-stock="{{ $med->quantity }}">{{ $med->name }}</option>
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
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Crear</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para Ver Detalles -->
    <div class="modal fade" id="viewModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Detalles de Consulta Médica</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label"><strong>Fecha:</strong></label>
                                <p id="consultationDate"></p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label"><strong>Diagnóstico:</strong></label>
                                <div class="p-3 bg-light rounded">
                                    <p id="diagnosisDetail" class="mb-0"></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <h5>Medicamentos Recetados</h5>
                            <div id="medicamentos-detail" class="mt-3">
                                <!-- Los medicamentos se mostrarán aquí -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Editar -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Editar Consulta Médica</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <input type="hidden" name="id_consulta" id="editId">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">ID Cita</label>
                                    <input type="text" class="form-control" name="id_cita" id="editCitaId" readonly>
                                </div>
                                
                                <!-- Campo para mostrar doctor automático -->
                                <div class="mb-3">
                                    <label class="form-label">Doctor</label>
                                    <input type="text" class="form-control" id="editDoctorName" readonly>
                                    <input type="hidden" name="id_doctor" id="editDoctorId">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Enfermedad</label>
                                    <select class="form-select" name="id_enfermedad" id="editEnfermedadId">
                                        @foreach($enfermedades as $enfermedad)
                                            <option value="{{ $enfermedad->id_enfermedad }}">{{ $enfermedad->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Diagnóstico</label>
                                    <textarea class="form-control" name="diagnosis" id="editDiagnosis" rows="4"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Fecha y Hora</label>
                                    <input type="datetime-local" class="form-control" name="consultation_date" id="editDate">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <h5>Medicamentos Recetados</h5>
                                <div id="medicamentos-edit" class="mt-3">
                                    <!-- Los medicamentos se mostrarán aquí -->
                                </div>
                            </div>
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

    <footer class="text-center py-4">
        <div class="container">
            <p class="mb-0">© 2025 Hospital Santa Rosita. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        $(document).ready(function(){
            // Actualizar doctor al seleccionar cita (crear)
            $('#id_cita').on('change', function() {
                const selectedOption = $(this).find('option:selected');
                const doctorName = selectedOption.data('doctor-name');
                const doctorId = selectedOption.data('id-doctor');
                
                $('#doctor_auto').val(doctorName);
                $('#id_doctor_hidden').val(doctorId);
            });

            // Modal de visualización
            $('#viewModal').on('show.bs.modal', function(event){
                var button = $(event.relatedTarget);
                const consultaId = button.data('id');
                
                $('#diagnosisDetail').text(button.data('diagnosis'));
                $('#consultationDate').text(button.data('date'));
                
                // Cargar medicamentos reales
                cargarMedicamentosConsulta(consultaId, 'medicamentos-detail');
            });

            // Modal de edición
            $('#editModal').on('show.bs.modal', function(event){
                var button = $(event.relatedTarget);
                const consultaId = button.data('id');
                
                $('#editId').val(button.data('id'));
                $('#editCitaId').val(button.data('id_cita'));
                $('#editEnfermedadId').val(button.data('id_enfermedad'));
                $('#editDoctorName').val(button.data('doctor_name'));
                $('#editDoctorId').val(button.data('id_doctor'));
                $('#editDiagnosis').val(button.data('diagnosis'));
                $('#editDate').val(button.data('date'));
                $('#editForm').attr('action', '/consultas/' + button.data('id'));
                
                // Cargar medicamentos reales
                cargarMedicamentosConsulta(consultaId, 'medicamentos-edit');
            });

            // Agregar medicamento
            let medicamentoIndex = 1;
            $('.btn-add-medicamento').on('click', function(){
                const newRow = `
                    <div class="row mb-2 medicamento-row">
                        <div class="col-7">
                            <select name="medicamentos[${medicamentoIndex}][id]" class="form-select" required>
                                <option value="">Seleccione medicamento</option>
                                @foreach(\App\Models\Medicamento::all() as $med)
                                    @if($med->quantity > 0)
                                        <option value="{{ $med->id_medicamento }}" data-stock="{{ $med->quantity }}">{{ $med->name }}</option>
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
                actualizarOpcionesMedicamentos();
            });

            // Eliminar medicamento
            $(document).on('click', '.btn-remove-medicamento', function(){
                $(this).closest('.medicamento-row').remove();
                actualizarOpcionesMedicamentos();
            });

            // Al cambiar un select, actualiza las opciones disponibles
            $(document).on('change', '.medicamento-select', function(){
                actualizarOpcionesMedicamentos();
            });

            // Función para evitar seleccionar el mismo medicamento dos veces
            function actualizarOpcionesMedicamentos() {
                let seleccionados = [];
                $('.medicamento-select').each(function(){
                    let val = $(this).val();
                    if(val) seleccionados.push(val);
                });
                $('.medicamento-select').each(function(){
                    let current = $(this).val();
                    $(this).find('option').each(function(){
                        if($(this).val() && $(this).val() !== current && seleccionados.includes($(this).val())){
                            $(this).attr('disabled', true);
                        } else {
                            $(this).attr('disabled', false);
                        }
                    });
                });
            }

            // Inicializa la función al cargar la página
            actualizarOpcionesMedicamentos();
            
            // Función para cargar medicamentos reales de una consulta
            function cargarMedicamentosConsulta(consultaId, containerId) {
                $.ajax({
                    url: `/consultas/${consultaId}/medicamentos`,
                    method: 'GET',
                    success: function(response) {
                        let html = '';
                        
                        if (response.medicamentos && response.medicamentos.length > 0) {
                            response.medicamentos.forEach(med => {
                                html += `
                                    <div class="medicamento-card">
                                        <div class="medicamento-header">
                                            <h6 class="medicamento-title">${med.name}</h6>
                                            <span class="badge bg-primary">${med.pivot.quantity} unidades</span>
                                        </div>
                                        <p class="mb-1">${med.presentation}</p>
                                        <p class="stock-disponible">
                                            <i class="fas fa-pills"></i> Stock disponible: ${med.quantity}
                                        </p>
                                    </div>
                                `;
                            });
                        } else {
                            html = '<div class="alert alert-info">No se recetaron medicamentos</div>';
                        }
                        
                        $(`#${containerId}`).html(html);
                    },
                    error: function() {
                        $(`#${containerId}`).html('<div class="alert alert-danger">Error al cargar medicamentos</div>');
                    }
                });
            }
        });
    </script>

    <script>
        function abrirModalEditarConsulta(idConsulta) {
            fetch(`/consultas/${idConsulta}/medicamentos`)
                .then(res => res.json())
                .then(data => {
                    const contenedor = document.getElementById('listaMedicamentosEdit');
                    contenedor.innerHTML = '';

                    data.medicamentos.forEach((med, index) => {
                        const inputHTML = `
                            <div class="mb-3 border p-2 rounded">
                                <label><strong>${med.nombre} (${med.presentacion})</strong></label>
                                <input type="hidden" name="medicamentos[${index}][id]" value="${med.id}">
                                <input type="number" name="medicamentos[${index}][quantity]" class="form-control mt-1" value="${med.quantity}" min="1" max="${med.stock}" oninput="validarCantidad(this, ${med.stock})">
                                <small>Stock disponible: ${med.stock}</small>
                            </div>
                        `;
                        contenedor.innerHTML += inputHTML;
                    });

                    const form = document.getElementById('formEditarConsulta');
                    form.action = `/consultas/${idConsulta}`;
                    $('#modalEditarConsulta').modal('show');
                });
        }

        function validarCantidad(input, max) {
            if (parseInt(input.value) > max) {
                input.value = max;
            }
            if (parseInt(input.value) < 1) {
                input.value = 1;
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>