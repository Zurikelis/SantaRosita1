<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión | Hospital Santa Rosita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e0ecf7 0%, #f4f8fb 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        .login-container {
            max-width: 420px;
            margin: 90px auto 0 auto;
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 4px 24px rgba(25,118,210,0.08);
            padding: 40px 32px 32px 32px;
        }
        .login-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
        }
        .login-logo img {
            height: 54px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-right: 12px;
        }
        .login-title {
            font-weight: 700;
            color: #1976d2;
            margin-bottom: 8px;
            text-align: center;
        }
        .login-desc {
            color: #607d8b;
            font-size: 1rem;
            text-align: center;
            margin-bottom: 24px;
        }
        .form-label {
            font-weight: 500;
            color: #264653;
        }
        .btn-primary {
            background: linear-gradient(90deg, #1976d2 0%, #43a047 100%);
            border: none;
            font-weight: 600;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 8px rgba(67,160,71,0.08);
            width: 100%;
            padding: 10px 0;
        }
        .btn-primary:hover {
            background: linear-gradient(90deg, #1565c0 0%, #388e3c 100%);
        }
        .text-link {
            color: #1976d2;
            text-decoration: none;
            font-weight: 500;
        }
        .text-link:hover {
            text-decoration: underline;
            color: #1565c0;
        }
        .login-footer {
            text-align: center;
            margin-top: 18px;
            color: #607d8b;
            font-size: 0.97rem;
        }
        .alert {
            font-size: 0.97rem;
        }
        .error-message {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        .is-invalid {
            border-color: #dc3545 !important;
        }
    </style>
    @livewireStyles
</head>
<body>
    <div class="login-container">
        <div class="login-logo">
            <img src="{{ asset('build/images/Santa-Rosita.jpg') }}" alt="Logo Hospital">
            <span class="fs-4 fw-bold" style="color:#1976d2;">Santa Rosita</span>
        </div>
        <div class="login-title">Iniciar Sesión</div>
        <div class="login-desc">Ingresa tu correo y contraseña para acceder</div>

        <!-- Mostrar errores generales -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Session Status -->
        <x-auth-session-status class="alert alert-info text-center" :status="session('status')" />

        <form wire:submit="login" class="mt-3">
            <!-- Email Address -->
            <div class="mb-3">
                <label for="email" class="form-label"><i class="fas fa-envelope me-2"></i>Correo electrónico</label>
                <input
                    wire:model="email"
                    id="email"
                    type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="email@example.com"
                />
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label"><i class="fas fa-lock me-2"></i>Contraseña</label>
                <input
                    wire:model="password"
                    id="password"
                    type="password"
                    class="form-control @error('password') is-invalid @enderror"
                    required
                    autocomplete="current-password"
                    placeholder="Contraseña"
                />
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
                @if (Route::has('password.request'))
                    <div class="text-end mt-1">
                        <a class="text-link" href="{{ route('password.request') }}">
                            ¿Olvidaste tu contraseña?
                        </a>
                    </div>
                @endif
            </div>

            <!-- Remember Me -->
            <div class="mb-3 form-check">
                <input wire:model="remember" id="remember" type="checkbox" class="form-check-input">
                <label class="form-check-label" for="remember">Recordarme</label>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-sign-in-alt me-2"></i>Ingresar
            </button>
        </form>

        @if (Route::has('register'))
            <div class="login-footer mt-3">
                ¿No tienes una cuenta?
                <a class="text-link" href="{{ route('register') }}">Regístrate</a>
            </div>
        @endif
    </div>

    @livewireScripts
    <script>
        document.addEventListener('livewire:init', () => {
            // Manejar errores específicos de Livewire
            Livewire.on('loginFailed', (message) => {
                // Puedes personalizar cómo mostrar estos errores
                alert(message); // Esto es temporal, puedes reemplazarlo con un toast o modal
            });
        });
    </script>
</body>
</html>