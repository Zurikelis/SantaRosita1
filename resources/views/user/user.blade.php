<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios | Hospital Santa Rosita</title>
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
        .badge-activo {
            background-color: #28a745;
        }
        .badge-inactivo {
            background-color: #dc3545;
        }
        /* Estilos para la paginación */
        .pagination {
            flex-wrap: wrap;
        }
        .page-item .page-link {
            color: #1976d2;
            border: 1px solid #dee2e6;
            margin: 0 3px;
            border-radius: 8px !important;
        }
        .page-item.active .page-link {
            background-color: #1976d2;
            border-color: #1976d2;
            color: white;
        }
        .page-item.disabled .page-link {
            color: #6c757d;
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
                    <li class="nav-item"><a class="nav-link active" href="/users"><i class="fas fa-users"></i>Usuarios</a></li>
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
            <!-- Contenido principal de gestión de usuarios -->
            <main class="container" style="margin-top: 100px;">
                <div class="table-section">
                    <h1 class="section-title"><i class="fas fa-users"></i> Gestión de Usuarios</h1>
                    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#mCrearUsuario"><i class="fas fa-user-plus me-2"></i>Crear Usuario</button>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Nombre</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Estado</th>
                                    <th scope="col">Rol</th>
                                    <th scope="col">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                <tr>
                                    <th scope="row">{{ $user->id_usuario }}</th>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="badge rounded-pill {{ $user->estado == 'activo' ? 'badge-activo' : 'badge-inactivo' }}">
                                            {{ ucfirst($user->estado) }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $user->getRoleNames()->first() ?? 'Sin rol' }}
                                    </td>
                                    <td>
                                        <button class="btn btn-success btn-sm edit"
                                            data-bs-toggle="modal"
                                            data-bs-target="#mEditarUsuario"
                                            data-id="{{ $user->id_usuario }}"
                                            data-name="{{ $user->name }}"
                                            data-email="{{ $user->email }}"
                                            data-estado="{{ $user->estado }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm delete"
                                            data-id="{{ $user->id_usuario }}">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <!-- Paginación corregida -->
                        <div class="d-flex justify-content-center mt-4">
                            <nav aria-label="Page navigation">
                                <ul class="pagination">
                                    {{-- Previous Page Link --}}
                                    @if ($users->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">&laquo;</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $users->previousPageUrl() }}" rel="prev">&laquo;</a>
                                        </li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                                        @if ($page == $users->currentPage())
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
                                    @if ($users->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $users->nextPageUrl() }}" rel="next">&raquo;</a>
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

    <!-- Modal Crear Usuario -->
    <div class="modal fade" id="mCrearUsuario" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Crear Nuevo Usuario</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf

                    @if ($errors->any())
                        <div class="alert alert-danger mt-2">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre Completo</label>
                            <input type="text" class="form-control" id="name" name="name" pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ\s]+"
       oninput="this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúñÑ\s]/g, '')" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="password" name="password" required minlength="8" required>
                        </div>
                        <div class="mb-3">
                            <label for="estado" class="form-label">Estado</label>
                            <select class="form-select" id="estado" name="estado" required>
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Rol</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="">Seleccione un rol</option>
                                @foreach($roles as $rol)
                                    @if(
                                        (auth()->user()->hasRole('RH') && $rol->name !== 'Admin' && $rol->name !== 'RH') ||
                                        !auth()->user()->hasRole('RH')
                                    )
                                        <option value="{{ $rol->name }}">{{ $rol->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Crear Usuario</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Editar Usuario -->
    <div class="modal fade" id="mEditarUsuario" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Editar Usuario</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEditarUsuario" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">ID Usuario</label>
                            <input type="text" class="form-control" id="edit_id" readonly>
                            <input type="hidden" name="id_usuario" id="edit_id_hidden">
                        </div>
                        <div class="mb-3">
                            <label for="edit_name" class="form-label">Nombre Completo</label>
                            <input type="text" class="form-control" id="edit_name" name="name" pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ\s]+"
       oninput="this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúñÑ\s]/g, '')"required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit_email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_password" class="form-label">Nueva Contraseña (opcional)</label>
                            <input type="password" class="form-control" id="edit_password" name="password" minlength="8">
                        </div>
                        <div class="mb-3">
                            <label for="edit_estado" class="form-label">Estado</label>
                            <select class="form-select" id="edit_estado" name="estado" required>
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit_role" class="form-label">Rol</label>
                            <select class="form-select" id="edit_role" name="role" required>
                                <option value="">Seleccione un rol</option>
                                @php $rolesAgregados = []; @endphp
                                @foreach($roles as $rol)
                                    @if(
                                        (auth()->user()->hasRole('RH') && $rol->name !== 'Admin' && $rol->name !== 'RH') ||
                                        !auth()->user()->hasRole('RH')
                                    )
                                        @if(!in_array($rol->name, $rolesAgregados))
                                            <option value="{{ $rol->name }}">{{ $rol->name }}</option>
                                            @php $rolesAgregados[] = $rol->name; @endphp
                                        @endif
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit_current_role" class="form-label">Rol actual</label>
                            <input type="text" class="form-control" id="edit_current_role" readonly>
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

    <!-- Modal Eliminar Usuario -->
    <div class="modal fade" id="mEliminarUsuario" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Eliminar Usuario</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEliminarUsuario" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p>¿Estás seguro que deseas eliminar este usuario?</p>
                        <input type="hidden" name="id_usuario" id="delete_id">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-danger">Eliminar</button>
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
            // Configuración para editar usuario
            $('.edit').on('click', function(){
                const id = $(this).data('id');
                const name = $(this).data('name');
                const email = $(this).data('email');
                const estado = $(this).data('estado');
                const rol = $(this).closest('tr').find('td:nth-child(5)').text().trim();

                $('#edit_id').val(id);
                $('#edit_id_hidden').val(id);
                $('#edit_name').val(name);
                $('#edit_email').val(email);
                $('#edit_estado').val(estado);
                $('#edit_current_role').val(rol);

                $('#formEditarUsuario').attr('action', '/users/' + id);
            });

            // Configuración para eliminar usuario
            $('.delete').on('click', function(){
                const id = $(this).data('id');
                $('#delete_id').val(id);
                $('#formEliminarUsuario').attr('action', '/users/' + id);
                $('#mEliminarUsuario').modal('show');
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const passwordMsg = document.createElement('div');
            passwordMsg.className = 'text-danger mt-1';
            passwordMsg.style.display = 'none';
            passwordMsg.textContent = 'La contraseña debe tener al menos 8 caracteres.';

            passwordInput.parentNode.appendChild(passwordMsg);

            passwordInput.addEventListener('input', function() {
                if (passwordInput.value.length > 0 && passwordInput.value.length < 8) {
                    passwordMsg.style.display = 'block';
                } else {
                    passwordMsg.style.display = 'none';
                }
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>