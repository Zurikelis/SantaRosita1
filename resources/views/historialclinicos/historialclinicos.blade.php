<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial Clínico | Hospital Santa Rosita</title>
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
        .appointment-card {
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
        .appointment-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(25, 118, 210, 0.1);
            border-left: 4px solid var(--secondary-color);
        }
        .appointment-info {
            flex: 1;
            min-width: 250px;
        }
        .appointment-label {
            color: #777;
            font-size: 0.9rem;
            margin-bottom: 5px;
            display: block;
        }
        .appointment-value {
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
        .status-completed {
            background: rgba(67, 160, 71, 0.15);
            color: #43a047;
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
        @hasanyrole('Admin|RH|Doctor|Paciente')
            <div class="report-container" id="report-content">
                <div class="report-header">
                    <div class="action-buttons">
                        <button class="btn-report btn-pdf" id="export-pdf">
                            <i class="fas fa-file-pdf"></i> Exportar a PDF
                        </button>
                        <button class="btn-report btn-back" id="go-back" style="background: linear-gradient(90deg, #1976d2 0%, #2196f3 100%); color: white;">
                            <i class="fas fa-arrow-left"></i> Regresar
                        </button>
                    </div>
                    <img src="{{ asset('build/images/Santa-Rosita.jpg') }}" alt="Hospital Logo" class="hospital-logo">
                    <h1 class="report-title">Historial Clínico</h1>
                    <p class="report-subtitle">Listado de historiales clínicos - Hospital Santa Rosita</p>
                    <div class="report-meta">
                        <div class="meta-item">
                            <span class="meta-label">Fecha de generación</span>
                            <span class="meta-value">{{ \Carbon\Carbon::now()->format('d \d\e F, Y') }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Total de registros</span>
                            <span class="meta-value">{{ $historiales->count() }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Generado por</span>
                            <span class="meta-value">{{ auth()->user()->name }}</span>
                        </div>
                    </div>
                    <form method="GET" action="{{ route('historialclinicos.historialclinicos') }}" class="row g-3 mb-4 justify-content-center" id="filtro-historial">
                        <div class="col-md-4">
                            <select name="paciente" class="form-select">
                                <option value="">Paciente</option>
                                @foreach($pacientes as $paciente)
                                    @if($paciente->user)
                                        <option value="{{ $paciente->user->name }}" {{ request('paciente') == $paciente->user->name ? 'selected' : '' }}>
                                            {{ $paciente->user->name }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="date" name="fecha" class="form-control" value="{{ request('fecha') }}">
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filtrar</button>
                        </div>
                        @php
                            $idPaciente = auth()->user()->paciente->id_paciente ?? null;
                            
                            $historialesFiltrados = $historiales->filter(function($h) use ($idPaciente) {
                                return !auth()->user()->hasRole('Paciente') || $h->id_paciente === $idPaciente;
                            });
                        @endphp
                    </form>
                </div>
                <div class="stats-container">
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <i class="fas fa-users"></i>
                        </div>
                       <div class="stat-value">{{ $historiales->unique('id_paciente')->count() }}</div>
                        <div class="stat-label">Pacientes con historial</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon green">
                            <i class="fas fa-file-medical"></i>
                        </div>
                        <div class="stat-value">{{ $historiales->count() }}</div>
                        <div class="stat-label">Registros clínicos</div>
                    </div>
                </div>
                <div class="book-container">
                   @php
                        $porPagina = 5;
                        $totalPaginas = ceil($historialesFiltrados->count() / $porPagina);
                        $paginaActual = 1;
                        $historialesPorPagina = $porPagina;
                    @endphp
                    @for($pagina = 1; $pagina <= $totalPaginas; $pagina++)
                        <div class="book-page" @if($pagina > 1) style="display: none;" @endif>
                            <div class="page-header">
                                <div class="page-title">Historial Clínico - Página {{ $pagina }}</div>
                                <div class="status-badge status-completed">Registrado</div>
                            </div>
                            @foreach($historialesFiltrados->slice(($pagina - 1) * $historialesPorPagina, $historialesPorPagina) as $historial)
                                <div class="appointment-card">
                                    <div class="appointment-info">
                                        <span class="appointment-label">ID Historial</span>
                                        <div class="appointment-value">H-{{ $historial->id_historial }}</div>
                                        <span class="appointment-label">Paciente</span>
                                        <div class="appointment-value">
                                            {{ $historial->paciente && $historial->paciente->user ? $historial->paciente->user->name : 'Paciente #'.$historial->id_paciente }}
                                        </div>
                                    </div>
                                    <div class="appointment-info">
                                        <span class="appointment-label">Consulta</span>
                                        <div class="appointment-value">
                                            {{ $historial->consulta ? 'Consulta #'.$historial->consulta->id_consulta : 'Sin consulta' }}
                                        </div>
                                        @if($historial->consulta)
                                            <span class="appointment-label">Diagnóstico</span>
                                            <div class="appointment-value">
                                                {{ $historial->consulta->diagnosis }}
                                            </div>
                                            <span class="appointment-label">Doctor</span>
                                            <div class="appointment-value">
                                                {{ $historial->consulta->doctor && $historial->consulta->doctor->user ? $historial->consulta->doctor->user->name : 'N/A' }}
                                            </div>
                                        @endif
                                        <span class="appointment-label">Fecha de registro</span>
                                        <div class="appointment-value">
                                            {{ \Carbon\Carbon::parse($historial->registration_date)->format('d \d\e F, Y - h:i A') }}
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
                <div class="d-flex justify-content-center mt-4">
                    {{ $historiales->links() }}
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

    @if(isset($mensajeError) && $mensajeError)
        <div class="alert alert-danger text-center">
            {{ $mensajeError }}
        </div>
    @endif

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
            doc.text('Historial Clínico', margin, yPos);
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
                ['Pacientes con historial', '{{ $historiales->unique('id_paciente')->count() }}'],
                ['Registros clínicos', '{{ $historiales->count() }}']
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
            doc.text('Historial Clínico (Resumen)', margin, yPos);
            yPos += 8;
            const historialData = [
                @foreach($historiales as $historial)
                    [
                        'H-{{ $historial->id_historial }}',
                        '{{ $historial->paciente && $historial->paciente->user ? $historial->paciente->user->name : "Paciente #".$historial->id_paciente }}',
                        '{{ $historial->consulta ? "Consulta #".$historial->consulta->id_consulta : "Sin consulta" }}',
                        '{{ $historial->consulta && $historial->consulta->enfermedad ? $historial->consulta->enfermedad->name : "Sin enfermedad" }}',
                        '{{ $historial->consulta ? $historial->consulta->diagnosis : "Sin diagnóstico" }}',
                        @php
                $meds = $historial->consulta && $historial->consulta->medicamentos ? $historial->consulta->medicamentos->pluck('name')->implode(', ') : 'Sin medicamentos';
            @endphp
            '{{ $meds }}',
            '{{ \Carbon\Carbon::parse($historial->registration_date)->format("d/m/Y H:i") }}'
        ],
    @endforeach
];
doc.autoTable({
    startY: yPos,
    head: [['ID Historial', 'Paciente', 'Consulta', 'Enfermedad', 'Diagnóstico', 'Medicamentos', 'Fecha de registro']],
    body: historialData,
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
                    'Hospital Santa Rosita - Historial Clínico',
                    margin,
                    doc.internal.pageSize.getHeight() - 10
                );
            }
            doc.save('historial_clinico_hospital_santa_rosita.pdf');
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-check"></i> PDF Generado';
            this.style.background = 'linear-gradient(90deg, #43a047 0%, #2e7d32 100%)';
            setTimeout(() => {
                this.innerHTML = originalText;
                this.style.background = 'linear-gradient(90deg, #e53935 0%, #d32f2f 100%)';
            }, 2000);
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>