<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Vida Nueva</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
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
            max-height: 350px;
            overflow-y: auto;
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
        .hero {
            background: linear-gradient(120deg, rgba(25,118,210,0.7) 0%, rgba(67,160,71,0.7) 100%), url('https://images.unsplash.com/photo-1603398938378-7c5b6e78e530?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80') center/cover no-repeat;
            color: white;
            text-shadow: 0 2px 8px rgba(0,0,0,0.25);
            padding: 150px 0 120px 0;
            border-radius: 0 0 32px 32px;
            position: relative;
        }
        .hero h1 {
            font-weight: 800;
            letter-spacing: 1px;
        }
        .hero .lead {
            font-size: 1.4rem;
            margin-bottom: 2rem;
        }
        #services {
            background-color: #fff;
            border-radius: 24px;
            margin-top: 40px;
            padding-top: 40px;
            box-shadow: 0 4px 24px rgba(25,118,210,0.04);
        }
        .service-icon {
            font-size: 44px;
            margin-bottom: 18px;
            color: #1976d2;
            background: #e3f2fd;
            border-radius: 50%;
            padding: 18px;
            box-shadow: 0 2px 8px rgba(25,118,210,0.08);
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
        .card img {
            height: 180px;
            object-fit: cover;
            border-radius: 18px 18px 0 0;
        }
        #gallery {
            background-color: #fff;
            border-radius: 24px;
            margin-top: 40px;
            box-shadow: 0 4px 24px rgba(67,160,71,0.04);
        }
        .gallery-img {
            width: 100%;
            height: 210px;
            object-fit: cover;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(67,160,71,0.08);
            transition: transform 0.18s;
        }
        .gallery-img:hover {
            transform: scale(1.04);
            box-shadow: 0 8px 24px rgba(67,160,71,0.12);
        }
        #contact {
            background: linear-gradient(90deg, #e3f2fd 0%, #e8f5e9 100%);
            border-radius: 24px;
            box-shadow: 0 4px 24px rgba(25,118,210,0.04);
        }
        #contact form {
            background: #fff;
            padding: 28px 24px;
            border-radius: 18px;
            box-shadow: 0 2px 12px rgba(25,118,210,0.06);
        }
        #contact input, #contact textarea {
            border-radius: 8px;
            border: 1px solid #b0bec5;
        }
        #contact input:focus, #contact textarea:focus {
            border-color: #1976d2;
            box-shadow: 0 0 0 2px #1976d233;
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
            .hero { padding: 100px 0 80px 0; }
            #services, #gallery, #contact { margin-top: 0; border-radius: 0; }
        }
        @media (max-width: 767px) {
            .hero { padding: 60px 0 40px 0; border-radius: 0; }
            .gallery-img { height: 140px; }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}" style="margin-right: 2rem;">
                <img src="{{ asset('build/images/Santa-Rosita.jpg') }}" alt="Logo Hospital">
                <span class="ms-2">Hospital Santa Rosita</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="{{ route('dashboard') }}"><i class="fas fa-home"></i>Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services"><i class="fas fa-hospital"></i>Servicios</a></li>
                    <li class="nav-item"><a class="nav-link" href="#gallery"><i class="fas fa-images"></i>Galería</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact"><i class="fas fa-envelope"></i>Contacto</a></li>
                    <!-- Opción solo para Paciente -->
                    @auth
                        @if(auth()->user()->hasRole('Paciente'))
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="pacienteDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-user"></i> Menú Paciente
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="pacienteDropdown">
                                    <li>
                                        <a class="dropdown-item" href="/historial-clinico">
                                            <i class="fas fa-file-medical me-2"></i> Historial Clínico
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="/citas">
                                            <i class="fas fa-calendar-plus me-2"></i> Agendar Cita
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endif
                    @endauth

@auth
    @if(auth()->user()->hasRole('Admin'))
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="reportesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-chart-bar me-1"></i> Reportes
        </a>
        <ul class="dropdown-menu" aria-labelledby="reportesDropdown">
            <li>
                <a class="dropdown-item" href="/historial-clinico">
                    <i class="fas fa-file-medical me-2"></i> Historial Clínico
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="/reporte-medicamentos-receptados">
                    <i class="fas fa-capsules me-2"></i> Historial de Medicamentos
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="/reporte-lista-pacientes">
                    <i class="fas fa-users me-2"></i> Lista de Pacientes
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="/reporte-historial-enfermedades">
                    <i class="fas fa-virus me-2"></i> Historial de Enfermedades
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="/ver-citas">
                    <i class="fas fa-calendar-alt me-2"></i> Ver Citas
                </a>
            </li>
        </ul>
    </li>
    @endif
@endauth
                    @auth
                        @if(auth()->user()->hasRole('RH'))
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="rhDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-user-tie"></i> Menú RH
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="rhDropdown">
                <li><h6 class="dropdown-header">Acciones RH</h6></li>
                <li>
                    <a class="dropdown-item" href="/doctores">
                        <i class="fas fa-user-md"></i> Gestionar Doctores
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="/users">
                        <i class="fas fa-user-plus"></i> Crear Usuarios
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="/pacientes">
                        <i class="fas fa-user-injured"></i> Gestionar Pacientes
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="/citas">
                        <i class="fas fa-calendar-alt"></i> Gestionar Citas
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="/historial-clinico">
                        <i class="fas fa-file-medical"></i> Ver Historial Clínico
                    </a>
                </li>
                <!-- Agrega más opciones según lo que RH debe ver -->
            </ul>
        </li>
    @endif
    {{-- Menú Admin y Doctor --}}
    @if(auth()->user()->hasRole('Admin') || auth()->user()->hasRole('Doctor'))
        <!-- Desplegable Administrador -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-user-shield"></i> Menú
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
                <li><h6 class="dropdown-header">Acciones rápidas</h6></li>
                @can('crear usuario')
                <li>
                    <a class="dropdown-item" href="/users" title="Crear usuarios en el sistema">
                        <i class="fas fa-user-plus"></i> Crear Usuarios
                        <small class="text-muted d-block">Crear Usuarios</small>
                    </a>
                </li>
                @endcan
                @can('crear doctor')
                <li>
                    <a class="dropdown-item" href="/doctores" title="Añadir especialidad a un doctor">
                        <i class="fas fa-user-plus"></i> Gestionar Doctores
                        <small class="text-muted d-block">Asignar Especialidades</small>
                    </a>
                </li>
                @endcan
                @can('crear paciente')
                <li>
                    <a class="dropdown-item" href="/pacientes" title="Añadir paciente al sistema">
                        <i class="fas fa-user-plus"></i> Registrirar Paciente
                        <small class="text-muted d-block">Registrar Paciente</small>
                    </a>
                </li>
                @endcan
                @can('crear cita')
                    <li>
                        <a class="dropdown-item" href="/citas" title="Agendar una nueva cita">
                            <i class="fas fa-calendar-plus"></i> Cita
                            <small class="text-muted d-block">Agendar cita</small>
                        </a>
                    </li>
                @endcan
                @can('realizar consulta')
                    <li>
                        <a class="dropdown-item" href="/consultas" title="Realizar una consulta médica">
                            <i class="fas fa-notes-medical"></i> Consulta
                            <small class="text-muted d-block">Consulta médica</small>
                        </a>
                    </li>
                @endcan
                @can('ver enfermedades')
                    <li>
                        <a class="dropdown-item" href="/enfermedades" title="Ver historial clínico de pacientes">
                            <i class="fas fa-virus"></i> Enfermedades
                            <small class="text-muted d-block">Enfermedades Registradas</small>
                        </a>
                    </li>
                @endcan
                @can('ver stock de medicinas')
                    <li>
                        @if(auth()->user()->hasRole('Doctor'))
                            <a class="dropdown-item" href="/reporte-medicamentos-receptados" title="Ver el stock de medicinas">
                                <i class="fas fa-pills"></i> Medicinas
                                <small class="text-muted d-block">Stock de medicinas</small>
                            </a>
                        @elseif(auth()->user()->hasRole('Admin'))
                            <a class="dropdown-item" href="/medicamentos" title="Agregar o editar medicinas">
                                <i class="fas fa-pills"></i> Medicinas
                                <small class="text-muted d-block">Agregar/Editar medicinas</small>
                            </a>
                        @endif
                    </li>
                @endcan
                @can('ver roles')
                <li>
                    <a class="dropdown-item" href="/roles" title="Ver roles dentro del sistema">
                        <i class="fas fa-users-cog"></i> Roles
                        <small class="text-muted d-block">Administrar Roles</small>
                    </a>
                </li>
                @endcan
            </ul>
        </li>
    @endif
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

    <!-- Hero -->
    <header class="hero text-center text-white mt-5" style="position: relative;">
        <img src="{{ asset('images/Santa-Rosita.jpg') }}" 
            alt="Hospital Santa Rosita" 
            style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0.35; z-index: 0;">
        <div class="container" style="position: relative; z-index: 1;">
            <h1 class="display-4">Hospital Santa Rosita</h1>
            <p class="lead">Cuidamos de ti con tecnología y corazón</p>
            <a href="/citas" class="btn btn-lg btn-primary mt-3"><i class="fas fa-calendar-check me-2"></i>Reservar Cita</a>
        </div>
    </header>

    <!-- Servicios -->
    <section id="services" class="py-5 text-center">
        <div class="container">
            <h2 class="mb-5">Nuestros Servicios</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm">
                        <img src="https://images.unsplash.com/photo-1638202993928-7267aad84c31?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="card-img-top" alt="Consulta Médica">
                        <div class="card-body">
                            <div class="mb-3">
                                <i class="fas fa-user-md service-icon"></i>
                            </div>
                            <h5 class="card-title">Consulta Médica</h5>
                            <p class="card-text">Atención personalizada con especialistas en múltiples áreas.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm">
                        <img src="https://images.unsplash.com/photo-1526256262350-7da7584cf5eb?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Emergencias 24/7">
                        <div class="card-body">
                            <div class="mb-3">
                                <i class="fas fa-ambulance service-icon"></i>
                            </div>
                            <h5 class="card-title">Emergencias 24/7</h5>
                            <p class="card-text">Siempre listos para atender cualquier emergencia médica.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm">
                        <img src="https://plus.unsplash.com/premium_photo-1702599141406-b311dca96153?q=80&w=1470&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="card-img-top" alt="Laboratorio Clínico">
                        <div class="card-body">
                            <div class="mb-3">
                                <i class="fas fa-vials service-icon"></i>
                            </div>
                            <h5 class="card-title">Laboratorio Clínico</h5>
                            <p class="card-text">Resultados rápidos y precisos para un mejor diagnóstico.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Galería -->
    <section id="gallery" class="py-5">
        <div class="container text-center">
            <h2 class="mb-5">Conoce nuestras instalaciones</h2>
            <div class="row g-3 gallery">
                <div class="col-sm-6 col-md-4">
                    <img src="{{ asset('build/images/Recepcion.jpg') }}" alt="Recepción" class="gallery-img">
                </div>
                <div class="col-sm-6 col-md-4">
                    <img src="{{ asset('build/images/Espera.jpg') }}" alt="Área de espera" class="gallery-img">
                </div>
                <div class="col-sm-6 col-md-4">
                    <img src="{{ asset('build/images/Operaciones.jpg') }}" alt="Sala de operaciones" class="gallery-img">
                </div>
            </div>
        </div>
    </section>

    <!-- Contacto -->
    <section id="contact" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-4">Contacto</h2>
            <div class="row">
                <div class="col-md-6 mb-4 mb-md-0">
                    <iframe src="https://www.google.com/maps/embed?" width="100%" height="320" style="border:0; border-radius:10px;" allowfullscreen="" loading="lazy"></iframe>
                </div>
                <div class="col-md-6">
                    <form>
                        <div class="mb-3"><input type="text" class="form-control" placeholder="Nombre" required></div>
                        <div class="mb-3"><input type="email" class="form-control" placeholder="Correo" required></div>
                        <div class="mb-3"><textarea class="form-control" rows="4" placeholder="Mensaje" required></textarea></div>
                        <button class="btn btn-primary w-100"><i class="fas fa-paper-plane me-2"></i>Enviar Mensaje</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center py-4">
        <div class="container">
            <p class="mb-0">© 2025 Hospital Vida Nueva. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>