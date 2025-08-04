<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top shadow-sm" style="background: linear-gradient(90deg, #1976d2 0%, #43a047 100%);">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">
            <i class="fas fa-hospital me-2"></i>Hospital Santa Rosita
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="#">
                        <i class="fas fa-home me-1"></i> Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-calendar-check me-1"></i> Citas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-prescription me-1"></i> Prescripciones
                    </a>
                </li>

                @auth
                    @can('ver reportes')
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="reportesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-chart-bar me-1"></i> Reportes
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="reportesDropdown">
                            @if(auth()->user()->hasRole('Admin'))
                                <li>
                                    <a class="dropdown-item" href="/reportes/historial-clinico">
                                        <i class="fas fa-file-medical me-2"></i> Historial Clínico
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="/reportes/doctores-atendidos">
                                        <i class="fas fa-user-md me-2"></i> Doctores atendidos
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="/reportes/medicamentos-recetados">
                                        <i class="fas fa-capsules me-2"></i> Medicamentos recetados
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="/reportes/lista-pacientes">
                                        <i class="fas fa-users me-2"></i> Ver lista de pacientes
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="/reportes/historial-enfermedades">
                                        <i class="fas fa-virus me-2"></i> Historial de Enfermedades
                                    </a>
                                </li>
                            @endif

                            @if(auth()->user()->hasRole('Doctor'))
                                <li>
                                    <a class="dropdown-item" href="/reportes/historial-clinico">
                                        <i class="fas fa-file-medical me-2"></i> Historial Clínico
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="/reportes/lista-pacientes">
                                        <i class="fas fa-users me-2"></i> Ver lista de pacientes
                                    </a>
                                </li>
                            @endif

                            @if(auth()->user()->hasRole('Paciente'))
                                <li>
                                    <a class="dropdown-item" href="/reportes/historial-clinico">
                                        <i class="fas fa-file-medical me-2"></i> Historial Clínico
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="/reportes/doctores-atendidos">
                                        <i class="fas fa-user-md me-2"></i> Doctores atendidos
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>
                    @endcan

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="fas fa-user-md me-1"></i> Dr. {{ Auth::user()->name ?? 'Usuario' }}
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Configuración</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>