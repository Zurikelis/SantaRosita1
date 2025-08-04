<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hospital Santa Rosita</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
        .nav-link.active, .nav-link:hover {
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
        .hero {
            background: linear-gradient(120deg, rgba(25,118,210,0.7) 0%, rgba(67,160,71,0.7) 100%), url('https://images.unsplash.com/photo-1603398938378-7c5b6e78e530?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80') center/cover no-repeat;
            color: white;
            text-shadow: 0 2px 8px rgba(0,0,0,0.25);
            padding: 120px 0 90px 0;
            border-radius: 0 0 32px 32px;
            position: relative;
        }
        .hero h1 {
            font-weight: 800;
            letter-spacing: 1px;
        }
        .hero .lead {
            font-size: 1.3rem;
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
        footer {
            background: linear-gradient(90deg, #264653 0%, #1976d2 100%);
            color: #fff;
            border-radius: 18px 18px 0 0;
            box-shadow: 0 -2px 12px rgba(25,118,210,0.08);
            margin-top: 40px;
        }
        @media (max-width: 991px) {
            .navbar { padding: 1rem 1rem; }
            .hero { padding: 80px 0 50px 0; }
            #services, #gallery { margin-top: 0; border-radius: 0; }
        }
        @media (max-width: 767px) {
            .hero { padding: 40px 0 20px 0; border-radius: 0; }
            .gallery-img { height: 140px; }
        }
    </style>
</head>
<body>
    <header>
        @if (Route::has('login'))
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid">
                <a class="navbar-brand d-flex align-items-center" href="#">
                    <img src="{{ asset('build/images/Santa-Rosita.jpg') }}" alt="Logo Hospital">
                    <span class="ms-2">Hospital Santa Rosita</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        @auth
                            <li class="nav-item">
                                <a class="nav-link active" href="{{ url('/dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}"><i class="fas fa-sign-in-alt"></i> Ingresar</a>
                            </li>
                            {{-- 
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true"><i class="fas fa-user-plus"></i> Registrarse</a>
                                </li>
                            @endif
                            --}}
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
        @endif
    </header>

    <section class="hero text-center text-white mt-5">
        <img src="{{ asset('images/Santa-Rosita.jpg') }}" 
            alt="Hospital Santa Rosita" 
            style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0.35; z-index: 0;">
        <div class="container" style="position: relative; z-index: 1;">
            <h1 class="display-4">Hospital Santa Rosita</h1>
            <p class="lead">Cuidamos de ti con tecnología y corazón</p>
            <a href="#services" class="btn btn-lg btn-primary mt-3"><i class="fas fa-arrow-down me-2"></i>Ver Servicios</a>
        </div>
    </section>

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

    <section id="gallery" class="py-5">
        <div class="container text-center">
            <h2 class="mb-5">Conoce nuestras instalaciones</h2>
            <div class="row g-3 gallery">
                <div class="col-sm-6 col-md-4">
                    <img src="{{ asset('images/recepcion.jpg') }}" alt="Recepción" class="gallery-img">
                </div>
                <div class="col-sm-6 col-md-4">
                    <img src="https://images.unsplash.com/photo-1579154203451-0e9ed60b3b8f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Área de espera" class="gallery-img">
                </div>
                <div class="col-sm-6 col-md-4">
                    <img src="https://images.unsplash.com/photo-1576765607924-d9d26eb6a17b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Sala de operaciones" class="gallery-img">
                </div>
            </div>
        </div>
    </section>

    <footer class="text-center py-4">
        <div class="container">
            <p class="mb-0">© 2025 Hospital Santa Rosita. Todos los derechos reservados.</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
