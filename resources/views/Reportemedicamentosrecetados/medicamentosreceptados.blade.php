<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Medicamentos Registrados | Hospital Santa Rosita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
    <style>
        :root {
            --primary-color: #1976d2;
            --secondary-color: #43a047;
            --accent-color: #e53935;
            --light-bg: #f0f7ff;
        }
        body {
            background: linear-gradient(135deg, #e0ecf7 0%, #f4f8fb 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-bottom: 60px;
        }
        .report-container {
            background: white;
            border-radius: 24px;
            box-shadow: 0 8px 32px rgba(25, 118, 210, 0.1);
            padding: 35px;
            margin: 100px auto 50px;
            max-width: 1400px;
            min-height: 80vh;
            position: relative;
        }
        .report-header {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 2px dashed #e0e0e0;
            margin-bottom: 30px;
            position: relative;
        }
        .hospital-logo {
            height: 80px;
            margin-bottom: 15px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
        }
        .report-title {
            font-weight: 800;
            color: var(--primary-color);
            font-size: 2.2rem;
            letter-spacing: 0.5px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.05);
            margin-bottom: 10px;
        }
        .report-subtitle {
            color: #555;
            font-weight: 500;
            margin-bottom: 25px;
            font-size: 1.15rem;
        }
        .action-buttons {
            position: absolute;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 12px;
        }
        .btn-report {
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            letter-spacing: 0.5px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-report:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .btn-pdf {
            background: linear-gradient(90deg, #e53935 0%, #d32f2f 100%);
            border: none;
            color: white;
        }
        .btn-back {
            background: linear-gradient(90deg, #1976d2 0%, #2196f3 100%);
            border: none;
            color: white;
        }
        .report-meta {
            display: flex;
            justify-content: space-between;
            background: #f5f9ff;
            border-radius: 12px;
            padding: 15px 25px;
            margin-bottom: 30px;
            font-size: 0.95rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .meta-item {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .meta-label {
            color: #666;
            font-weight: 500;
            margin-bottom: 5px;
        }
        .meta-value {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 1.1rem;
        }
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            font-size: 1.8rem;
        }
        .stat-icon.blue {
            background: rgba(25, 118, 210, 0.15);
            color: var(--primary-color);
        }
        .stat-icon.green {
            background: rgba(67, 160, 71, 0.15);
            color: var(--secondary-color);
        }
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .stat-label {
            color: #666;
            font-weight: 500;
        }
        .book-container {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }
        .book-page {
            background: white;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            padding: 25px;
            border: 1px solid #eaeaea;
            position: relative;
            overflow: hidden;
            min-height: 400px;
        }
        .page-number {
            position: absolute;
            bottom: 15px;
            right: 25px;
            color: #aaa;
            font-size: 0.9rem;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 15px;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .page-title {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 1.3rem;
        }
        .pagination-controls {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
        }
        .page-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
            border: 1px solid #e0e0e0;
        }
        .page-btn.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
        .page-btn:hover:not(.active) {
            background: #f0f7ff;
            transform: translateY(-2px);
        }
        .medicine-card {
            background: #f9fbfe;
            border-radius: 14px;
            border-left: 4px solid var(--primary-color);
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.04);
            transition: all 0.3s ease;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .medicine-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(25, 118, 210, 0.1);
            border-left: 4px solid var(--secondary-color);
        }
        .medicine-info {
            flex: 1;
            min-width: 250px;
        }
        .medicine-label {
            color: #777;
            font-size: 0.9rem;
            margin-bottom: 5px;
            display: block;
        }
        .medicine-value {
            font-weight: 600;
            font-size: 1.1rem;
            color: #333;
            margin-bottom: 15px;
        }
        .status-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-block;
        }
        .status-available {
            background: rgba(67, 160, 71, 0.15);
            color: #43a047;
        }
        .status-out {
            background: rgba(229, 57, 53, 0.15);
            color: #e53935;
        }
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .report-container {
                box-shadow: none;
                margin: 0;
                padding: 15px;
            }
            .action-buttons, .pagination-controls {
                display: none;
            }
            @page {
                size: landscape;
                margin: 0.5cm;
            }
        }
        @media (max-width: 992px) {
            .report-container {
                padding: 25px 15px;
                margin-top: 80px;
            }
            .report-meta {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    @auth
        @hasanyrole('Admin|Doctor')
            <div class="report-container" id="report-content">
                <div class="action-buttons" style="margin-bottom: 20px;">
                    <button class="btn-report btn-pdf" id="export-pdf">
                        <i class="fas fa-file-pdf"></i> Exportar a PDF
                    </button>
                    <button class="btn-report btn-back" id="go-back">
                        <i class="fas fa-arrow-left"></i> Regresar
                    </button>
                </div>
                <div class="report-header">
                    <img src="{{ asset('build/images/Santa-Rosita.jpg') }}" alt="Hospital Logo" class="hospital-logo">
                    <h1 class="report-title">Reporte de Medicamentos Registrados</h1>
                    <p class="report-subtitle">Inventario de medicamentos - Hospital Santa Rosita</p>
                    <div class="report-meta">
                        <div class="meta-item">
                            <span class="meta-label">Fecha de generación</span>
                            <span class="meta-value">{{ \Carbon\Carbon::now()->format('d \d\e F, Y') }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Total de medicamentos</span>
                            <span class="meta-value">{{ $medicamentos->count() }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Generado por</span>
                            <span class="meta-value">{{ auth()->user()->name }}</span>
                        </div>
                    </div>
                </div>
                <form method="GET" action="{{ route('medicamentosreceptados.reporte') }}" class="row g-3 mb-4 justify-content-center" id="filtro-medicamentos">
                    <div class="col-md-4">
                        <select name="nombre" class="form-select">
                            <option value="">Buscar por nombre</option>
                            @foreach($medicamentos->unique('name') as $medicamento)
                                <option value="{{ $medicamento->name }}" {{ request('nombre') == $medicamento->name ? 'selected' : '' }}>
                                    {{ $medicamento->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select name="estado" class="form-select">
                            <option value="">Todos los estados</option>
                            <option value="disponible" {{ request('estado') == 'disponible' ? 'selected' : '' }}>Disponible</option>
                            <option value="agotado" {{ request('estado') == 'agotado' ? 'selected' : '' }}>Agotado</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filtrar</button>
                    </div>
                </form>
                <div class="stats-container">
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <i class="fas fa-pills"></i>
                        </div>
                        <div class="stat-value">{{ $medicamentos->count() }}</div>
                        <div class="stat-label">Medicamentos registrados</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon green">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-value">{{ $medicamentos->where('quantity', '>', 0)->count() }}</div>
                        <div class="stat-label">Disponibles</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background:rgba(229,57,53,0.15);color:#e53935;">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="stat-value">{{ $medicamentos->where('quantity', '<=', 0)->count() }}</div>
                        <div class="stat-label">Agotados</div>
                    </div>
                </div>
                <div class="book-container">
                    @php
                        $porPagina = 5;
                        $totalPaginas = ceil($medicamentos->count() / $porPagina);
                    @endphp
                    @for($pagina = 1; $pagina <= $totalPaginas; $pagina++)
                        <div class="book-page" @if($pagina > 1) style="display: none;" @endif>
                            <div class="page-header">
                                <div class="page-title">Medicamentos - Página {{ $pagina }}</div>
                                <div class="status-badge status-available">Inventario</div>
                            </div>
                            @foreach($medicamentos->slice(($pagina-1)*$porPagina, $porPagina) as $medicamento)
                                <div class="medicine-card">
                                    <div class="medicine-info">
                                        <span class="medicine-label">ID Medicamento</span>
                                        <div class="medicine-value">M-{{ $medicamento->id_medicamento }}</div>
                                        <span class="medicine-label">Nombre</span>
                                        <div class="medicine-value">{{ $medicamento->name }}</div>
                                    </div>
                                    <div class="medicine-info">
                                        <span class="medicine-label">Descripción</span>
                                        <div class="medicine-value">{{ $medicamento->description }}</div>
                                        <span class="medicine-label">Cantidad</span>
                                        <div class="medicine-value">{{ $medicamento->quantity }}</div>
                                    </div>
                                    <div class="medicine-info">
                                        <span class="medicine-label">Estado</span>
                                        <div class="medicine-value">
                                            @if($medicamento->quantity > 0)
                                                <span class="status-badge status-available">Disponible</span>
                                            @else
                                                <span class="status-badge status-out">Agotado</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            <div class="page-number">Página {{ $pagina }} de {{ $totalPaginas }}</div>
                        </div>
                    @endfor
                </div>
                <div class="pagination-controls">
                    @for($i = 1; $i <= $totalPaginas; $i++)
                        <div class="page-btn @if($i == 1) active @endif" data-page="{{ $i }}">{{ $i }}</div>
                    @endfor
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

    <script>
        document.querySelectorAll('.page-btn').forEach(button => {
            button.addEventListener('click', function() {
                document.querySelectorAll('.page-btn').forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                document.querySelectorAll('.book-page').forEach(page => page.style.display = 'none');
                const pageNumber = this.getAttribute('data-page');
                document.querySelector(`.book-page:nth-child(${pageNumber})`).style.display = 'block';
            });
        });
        document.getElementById('go-back').addEventListener('click', function() {
            window.history.back();
        });
        document.getElementById('export-pdf').addEventListener('click', function() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF({
                orientation: 'landscape',
                unit: 'mm',
                format: 'a4'
            });
            const margin = 15;
            let yPos = margin;
            doc.setFontSize(22);
            doc.setFont('helvetica', 'bold');
            doc.setTextColor(25, 118, 210);
            doc.text('Reporte de Medicamentos Registrados', margin, yPos);
            doc.setFontSize(12);
            doc.setFont('helvetica', 'normal');
            doc.setTextColor(0, 0, 0);
            doc.text('Hospital Santa Rosita', margin, yPos + 8);
            doc.text('Generado el: {{ \Carbon\Carbon::now()->format("d \d\e F, Y") }}', margin, yPos + 14);
            yPos += 30;
            doc.setFontSize(14);
            doc.setFont('helvetica', 'bold');
            doc.text('Estadísticas Resumidas', margin, yPos);
            yPos += 8;
            const statsData = [
                ['Total de medicamentos', '{{ $medicamentos->count() }}'],
                ['Disponibles', '{{ $medicamentos->where('quantity', '>', 0)->count() }}'],
                ['Agotados', '{{ $medicamentos->where('quantity', '<=', 0)->count() }}']
            ];
            doc.autoTable({
                startY: yPos,
                head: [['Indicador', 'Valor']],
                body: statsData,
                theme: 'grid',
                headStyles: { fillColor: [25, 118, 210] },
                margin: { left: margin }
            });
            yPos = doc.autoTable.previous.finalY + 10;
            doc.setFontSize(14);
            doc.setFont('helvetica', 'bold');
            doc.text('Listado de Medicamentos', margin, yPos);
            yPos += 8;
            const medicamentosData = [
                @foreach($medicamentos as $medicamento)
                    [
                        'M-{{ $medicamento->id_medicamento }}',
                        '{{ $medicamento->name }}',
                        '{{ $medicamento->description }}',
                        '{{ $medicamento->quantity }}',
                        '{{ $medicamento->quantity > 0 ? "Disponible" : "Agotado" }}'
                    ],
                @endforeach
            ];
            doc.autoTable({
                startY: yPos,
                head: [['ID', 'Nombre', 'Descripción', 'Cantidad', 'Estado']],
                body: medicamentosData,
                theme: 'grid',
                headStyles: { fillColor: [25, 118, 210] },
                margin: { left: margin, right: margin },
                styles: { fontSize: 8 },
                pageBreak: 'auto'
            });
            const pageCount = doc.internal.getNumberOfPages();
            for (let i = 1; i <= pageCount; i++) {
                doc.setPage(i);
                doc.setFontSize(10);
                doc.setTextColor(100);
                doc.text(
                    `Página ${i} de ${pageCount}`,
                    doc.internal.pageSize.getWidth() - margin,
                    doc.internal.pageSize.getHeight() - 10,
                    { align: 'right' }
                );
                doc.text(
                    'Hospital Santa Rosita - Medicamentos Registrados',
                    margin,
                    doc.internal.pageSize.getHeight() - 10
                );
            }
            doc.save('reporte_medicamentos_registrados.pdf');
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-check"></i> PDF Generado';
            this.style.background = 'linear-gradient(90deg, #43a047 0%, #2e7d32 100%)';
            setTimeout(() => {
                this.innerHTML = originalText;
                this.style.background = 'linear-gradient(90deg, #e53935 0%, #d32f2f 100%)';
            }, 2000);
        });
    </script>
</body>
</html>