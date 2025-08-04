<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Citas | Hospital Santa Rosita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        .btn-print {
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
        .chart-container {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            height: 300px;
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
        @hasanyrole('Admin')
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
                    <h1 class="report-title">Reporte de Citas Médicas</h1>
                    <p class="report-subtitle">Citas completadas - Hospital Santa Rosita</p>
                    <div class="report-meta">
                        <div class="meta-item">
                            <span class="meta-label">Fecha de generación</span>
                            <span class="meta-value">{{ \Carbon\Carbon::now()->format('d \d\e F, Y') }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Período del reporte</span>
                            <span class="meta-value">
                                {{ \Carbon\Carbon::now()->startOfMonth()->format('d \d\e F') }} - {{ \Carbon\Carbon::now()->endOfMonth()->format('d \d\e F, Y') }}
                            </span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Total de citas</span>
                            <span class="meta-value">{{ $totalCitas }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Generado por</span>
                            <span class="meta-value">{{ auth()->user()->name }}</span>
                        </div>
                    </div>
                    <form method="GET" action="{{ route('citas.ver') }}" class="row g-3 mb-4 justify-content-center" id="filtro-citas">
                        <div class="col-md-3">
                            <select name="paciente" class="form-select">
                                <option value="">Paciente</option>
                                @foreach($citas->getCollection()->pluck('paciente.user.name')->unique() as $nombre)
                                    @if($nombre)
                                        <option value="{{ $nombre }}" {{ request('paciente') == $nombre ? 'selected' : '' }}>{{ $nombre }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="doctor" class="form-select">
                                <option value="">Doctor</option>
                                @foreach($citas->getCollection()->pluck('doctor.user.name')->unique() as $nombre)
                                    @if($nombre)
                                        <option value="{{ $nombre }}" {{ request('doctor') == $nombre ? 'selected' : '' }}>{{ $nombre }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="date" name="fecha" class="form-control" value="{{ request('fecha') }}">
                        </div>
                        <div class="col-md-1 d-grid">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filtrar</button>
                        </div>
                    </form>
                </div>
                <!-- Estadísticas resumidas -->
                <div class="stats-container">
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div class="stat-value">{{ $medicosParticipantes }}</div>
                        <div class="stat-label">Médicos participantes</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon green">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-value">{{ $pacientesAtendidos }}</div>
                        <div class="stat-label">Pacientes atendidos</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon green">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-value">{{ $tasaCumplimiento }}%</div>
                        <div class="stat-label">Tasa de cumplimiento</div>
                    </div>
                </div>
                <!-- Gráfico de citas por doctor -->
                <div class="chart-container">
                    <canvas id="doctorChart"></canvas>
                </div>
                <!-- Contenedor de citas con paginación estándar -->
                <div class="book-container">
                    @forelse($citas as $cita)
                        <div class="appointment-card">
                            <div class="appointment-info">
                                <span class="appointment-label">ID Cita</span>
                                <div class="appointment-value">C-{{ $cita->id_cita }}</div>
                                <span class="appointment-label">Paciente</span>
                                <div class="appointment-value">
                                    {{ $cita->paciente && $cita->paciente->user ? $cita->paciente->user->name : 'Paciente #'.$cita->id_paciente }}
                                </div>
                            </div>
                            <div class="appointment-info">
                                <span class="appointment-label">Doctor</span>
                                <div class="appointment-value">
                                    {{ $cita->doctor && $cita->doctor->user ? $cita->doctor->user->name : 'Doctor #'.$cita->id_doctor }}
                                </div>
                            </div>
                            <div class="appointment-info">
                                <span class="appointment-label">Fecha y Hora</span>
                                <div class="appointment-value">
                                    {{ \Carbon\Carbon::parse($cita->appointment_date)->format('d \d\e F, Y - h:i A') }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-warning text-center">
                            No hay citas agendadas para mostrar.
                        </div>
                    @endforelse
                </div>
                <div class="d-flex justify-content-center mt-4">
                    {{ $citas->links() }}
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
        // Gráfico de citas por doctor
        const doctorLabels = {!! json_encode(array_keys($doctores->toArray())) !!};
        const doctorData = {!! json_encode(array_values($doctores->toArray())) !!};
        const ctxDoctor = document.getElementById('doctorChart').getContext('2d');
        const doctorChart = new Chart(ctxDoctor, {
            type: 'bar',
            data: {
                labels: doctorLabels,
                datasets: [{
                    label: 'Citas por Doctor',
                    data: doctorData,
                    backgroundColor: 'rgba(25, 118, 210, 0.7)',
                    borderColor: 'rgba(25, 118, 210, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    title: {
                        display: true,
                        text: 'Distribución de Citas por Doctor',
                        font: { size: 16 }
                    }
                },
                scales: {
                    y: { beginAtZero: true, title: { display: true, text: 'Número de Citas' } },
                    x: { title: { display: true, text: 'Doctor' } }
                }
            }
        });
        // Exportar a PDF con jsPDF y autoTable
        document.getElementById('export-pdf').addEventListener('click', function() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF({
                orientation: 'landscape',
                unit: 'mm',
                format: 'a4'
            });
            const margin = 15;
            let yPos = margin;
            // Título y encabezado
            doc.setFontSize(22);
            doc.setFont('helvetica', 'bold');
            doc.setTextColor(25, 118, 210);
            doc.text('Reporte de Citas Médicas', margin, yPos);
            doc.setFontSize(12);
            doc.setFont('helvetica', 'normal');
            doc.setTextColor(0, 0, 0);
            doc.text('Hospital Santa Rosita', margin, yPos + 8);
            doc.text('Generado el: {{ \Carbon\Carbon::now()->format("d \d\e F, Y") }}', margin, yPos + 14);
            doc.text('Período: {{ \Carbon\Carbon::now()->startOfMonth()->format("d \d\e F") }} - {{ \Carbon\Carbon::now()->endOfMonth()->format("d \d\e F, Y") }}', margin, yPos + 20);
            yPos += 30;
            // Estadísticas
            doc.setFontSize(14);
            doc.setFont('helvetica', 'bold');
            doc.text('Estadísticas Resumidas', margin, yPos);
            yPos += 8;
            const statsData = [
                ['Médicos participantes', '{{ $medicosParticipantes }}'],
                ['Pacientes atendidos', '{{ $pacientesAtendidos }}'],
                ['Tasa de cumplimiento', '{{ $tasaCumplimiento }}%']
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
            // Gráfico - tabla de doctores
            doc.setFontSize(14);
            doc.setFont('helvetica', 'bold');
            doc.text('Distribución de Citas por Doctor', margin, yPos);
            yPos += 8;
            const doctors = {!! json_encode(array_keys($doctores->toArray())) !!};
            const doctorCounts = {!! json_encode(array_values($doctores->toArray())) !!};
            const doctorChartData = doctors.map((doctor, index) => [doctor, doctorCounts[index]]);
            doc.autoTable({
                startY: yPos,
                head: [['Doctor', 'Número de Citas']],
                body: doctorChartData,
                theme: 'grid',
                headStyles: { fillColor: [25, 118, 210] },
                margin: { left: margin }
            });
            yPos = doc.autoTable.previous.finalY + 15;
            // Tabla de citas completadas
            doc.setFontSize(14);
            doc.setFont('helvetica', 'bold');
            doc.text('Citas Completadas (Resumen)', margin, yPos);
            yPos += 8;
            // Datos de las citas (solo las de la página actual)
            const citasData = [
                @foreach($citas as $cita)
                    [
                        'C-{{ $cita->id_cita }}',
                        '{{ $cita->paciente && $cita->paciente->user ? $cita->paciente->user->name : "Paciente #".$cita->id_paciente }}',
                        '{{ $cita->doctor && $cita->doctor->user ? $cita->doctor->user->name : "Doctor #".$cita->id_doctor }}',
                        '{{ \Carbon\Carbon::parse($cita->appointment_date)->format("d/m/Y H:i") }}'
                    ],
                @endforeach
            ];
            doc.autoTable({
                startY: yPos,
                head: [['ID Cita', 'Paciente', 'Doctor', 'Fecha']],
                body: citasData,
                theme: 'grid',
                headStyles: { fillColor: [25, 118, 210] },
                margin: { left: margin, right: margin },
                styles: { fontSize: 8 },
                pageBreak: 'auto'
            });
            // Pie de página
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
                    'Hospital Santa Rosita - Reporte de Citas Médicas',
                    margin,
                    doc.internal.pageSize.getHeight() - 10
                );
            }
            doc.save('reporte_citas_hospital_santa_rosita.pdf');
            // Feedback visual
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-check"></i> PDF Generado';
            this.style.background = 'linear-gradient(90deg, #43a047 0%, #2e7d32 100%)';
            setTimeout(() => {
                this.innerHTML = originalText;
                this.style.background = 'linear-gradient(90deg, #e53935 0%, #d32f2f 100%)';
            }, 2000);
        });
        document.getElementById('go-back').addEventListener('click', function() {
            window.history.back();
        });
    </script>
</body>
</html>