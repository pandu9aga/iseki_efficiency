<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iseki - Efficiency (Fullscreen)</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/icon.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            background-color: #f8f9fa;
        }

        .fullscreen-container {
            padding: 10px;
            overflow-y: auto;
            height: 100vh;
        }

        .area-card {
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 5px;
            transition: transform 0.2s;
        }

        .area-card:hover {
            transform: translateY(-2px);
        }

        .chart-mini {
            height: 180px;
            position: relative;
        }

        .efficiency-mini {
            padding: 12px;
        }

        .efficiency-value {
            font-size: 1.25rem;
            font-weight: bold;
        }

        .progress {
            height: 6px;
        }

        .area-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 8px;
        }
    </style>

    <!-- Dynamic Favicon -->
    <script src="/iseki_pro_app/js/dynamic-favicon.js"></script>
    <script>document.addEventListener("DOMContentLoaded", function() { setDynamicFavicon("monitoring", "Efficiency"); });</script>

    <!-- Dynamic Favicon Assets -->
    <link rel="stylesheet" href="/iseki_pro_app/css/icon.css">
    <script src="/iseki_pro_app/js/dynamic-favicon.js"></script>
    <script>document.addEventListener("DOMContentLoaded", function() { setDynamicFavicon("monitoring", "Efficiency"); });</script>
</head>

<body>

    <div class="fullscreen-container">
        @php
            $currentDateVal = strlen($dateString) === 10 ? $dateString : \Carbon\Carbon::today()->format('Y-m-d');
            $prevDateVal = \Carbon\Carbon::parse($currentDateVal)->subDay()->format('Y-m-d');
            $nextDateVal = \Carbon\Carbon::parse($currentDateVal)->addDay()->format('Y-m-d');
        @endphp
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
            <div class="d-flex align-items-center gap-2">
                <h4 class="mb-0">Dashboard Fullscreen — {{ $dateString }} <span id="liveClock" data-istoday="{{ $isToday ? 'true' : 'false' }}"></span></h4>
                @if ($isToday)
                <span class="badge bg-info">Real-time</span>
                @endif
            </div>
            <div class="d-flex align-items-center gap-2">
                <form method="GET" action="{{ url()->current() }}" class="d-flex align-items-center gap-1 mb-0">
                    <a href="{{ url()->current() }}?date={{ $prevDateVal }}" class="btn btn-sm btn-outline-primary" title="Hari Sebelumnya">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                    <input type="date" name="date" value="{{ $currentDateVal }}" class="form-control form-control-sm" style="width: auto;" onchange="this.form.submit()">
                    <a href="{{ url()->current() }}?date={{ $nextDateVal }}" class="btn btn-sm btn-outline-primary" title="Hari Berikutnya">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </form>
                <a href="{{ route('admins.dashboard') }}" class="btn btn-sm btn-outline-secondary">Exit</a>
            </div>
        </div>

        <div class="row" id="areasContainer">
            @foreach ($areaData as $data)
            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
                <div class="card area-card">
                    <div class="card-body">
                        <div class="area-title">{{ $data['area']->Name_Area }}</div>

                        <!-- Chart Mini -->
                        <div class="chart-mini mb-2">
                            <canvas id="chart-{{ $data['area']->Id_Area }}"></canvas>
                        </div>

                        <!-- Rincian Jam Kerja (Legend) -->
                        <div class="row g-1 mb-2 text-center" style="font-size: 0.72rem;">
                            <!-- Atas Kiri: Handling -->
                            <div class="col-6">
                                <div class="p-1 rounded" style="background-color: rgba(251, 146, 60, 0.08); border: 1px solid rgba(251, 146, 60, 0.3);">
                                    <span class="fw-bold" style="color: #c2410c;">Handling</span>
                                    <div class="fw-bold text-dark">{{ number_format($data['penangananTotal'], 2) }} j</div>
                                </div>
                            </div>
                            <!-- Atas Kanan: Non Op -->
                            <div class="col-6">
                                <div class="p-1 rounded" style="background-color: rgba(244, 63, 94, 0.08); border: 1px solid rgba(244, 63, 94, 0.3);">
                                    <span class="fw-bold" style="color: #be123c;">Non Op</span>
                                    <div class="fw-bold text-dark">{{ number_format($data['costTotal'], 2) }} j</div>
                                </div>
                            </div>
                            <!-- Bawah Kiri: Member Net -->
                            <div class="col-6">
                                <div class="p-1 rounded" style="background-color: rgba(52, 211, 153, 0.08); border: 1px solid rgba(52, 211, 153, 0.3);">
                                    <span class="fw-bold" style="color: #047857;">Member Net</span>
                                    <div class="fw-bold text-dark">{{ number_format($data['reportNetHours'], 2) }} j</div>
                                </div>
                            </div>
                            <!-- Bawah Kanan: Tractor (92.2%) -->
                            <div class="col-6">
                                <div class="p-1 rounded" style="background-color: rgba(56, 189, 248, 0.08); border: 1px solid rgba(56, 189, 248, 0.3);">
                                    <span class="fw-bold" style="color: #0369a1;">Tractor (92.2%)</span>
                                    <div class="fw-bold text-dark">{{ number_format($data['scanTotal'], 2) }} j</div>
                                </div>
                            </div>
                        </div>

                        <!-- Efisiensi Mini -->
                        <div class="efficiency-mini">
                            <div class="d-flex justify-content-between mb-1">
                                <span>Selisih Jam:</span>
                                <span class="efficiency-value fw-bold"
                                    style="color: {{ $data['nilaiRupiah'] >= 0 ? '#047857' : '#be123c' }};"
                                    id="selisih-{{ $data['area']->Id_Area }}">
                                    @php
                                        $sign = $data['selisihJam'] < 0 ? '-' : '';
                                        $abs = abs($data['selisihJam']);
                                        $totalMinutes = round($abs * 60);
                                        $jam = floor($totalMinutes / 60);
                                        $menit = $totalMinutes % 60;
                                        $selisihFormat = $sign . $jam . ' jam ' . $menit . ' menit';
                                    @endphp
                                    {{ $selisihFormat }}
                                </span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span>Nilai:</span>
                                <span class="efficiency-value fw-bold"
                                    style="color: {{ $data['nilaiRupiah'] >= 0 ? '#047857' : '#be123c' }};"
                                    id="rupiah-{{ $data['area']->Id_Area }}">
                                    {{ $data['nilaiRupiah'] >= 0 ? '+' : '-' }}Rp{{ number_format(abs($data['nilaiRupiah']), 0, ',', '.') }}
                                </span>
                            </div>

                            @php
                            $kategori1 = $data['reportNetHours'] + $data['penangananTotal'];
                            $kategori2 = $data['scanTotal'] + $data['costTotal'];
                            $selisihJamArea = $kategori2 - $kategori1;
                            
                            // Sesuaikan rumus dengan Excel: Penghematan (selisihJamArea) / Total Beban (scanTotal)
                            $persenOperasional = $data['scanTotal'] != 0 ? ($selisihJamArea / $data['scanTotal']) * 100 : 0;
                            
                            // Sesuaikan rumus dengan Excel: Total NonOp / Total Power
                            $totalPowerForNonOp = $data['memberHours'] + $data['penangananTotal'] - $data['areaLainTotal'];
                            $persenNonOperasional = $totalPowerForNonOp != 0 ? ($data['costTotal'] / $totalPowerForNonOp) * 100 : 0;
                            @endphp

                            <div class="small mb-1">
                                Efficiency:
                                <strong>{{ number_format($persenOperasional, 0) }}%</strong>
                            </div>
                            <div class="progress mb-1">
                                <div class="progress-bar"
                                    style="width: {{ min(100, abs($persenOperasional)) }}%; background-color: {{ $data['nilaiRupiah'] >= 0 ? '#34d399' : '#f43f5e' }};"></div>
                            </div>

                            <div class="small mb-1">
                                Non-Operational:
                                <strong>{{ number_format($persenNonOperasional, 0) }}%</strong>
                            </div>
                            <div class="progress">
                                <div class="progress-bar"
                                    style="width: {{ min(100, $persenNonOperasional) }}%; background-color: #f43f5e;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Pass all chart data as JSON so JS formatter cannot break Blade syntax --}}
    <script id="chartDataJson" type="application/json">
        @json($chartDataJson)
    </script>

    <!-- JS -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/chart.js') }}"></script>
    <script src="{{ asset('assets/js/chartjs-plugin-datalabels@2.js') }}"></script>

    <script>
        function decimalToHoursMinutes(decimal) {
            if (isNaN(decimal)) return '0j 0m';
            const sign = decimal < 0 ? '-' : '';
            const abs = Math.abs(decimal);
            const totalMinutes = Math.round(abs * 60);
            const jam = Math.floor(totalMinutes / 60);
            const menit = totalMinutes % 60;
            return `${sign}${jam}j ${menit}m`;
        }

        // Read chart data from JSON script tag (formatter-safe)
        const chartDataList = JSON.parse(document.getElementById('chartDataJson').textContent);

        chartDataList.forEach(function(item) {
            const canvasEl = document.getElementById('chart-' + item.id);
            if (!canvasEl) return;
            const ctx = canvasEl.getContext('2d');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: [''],
                    datasets: [{
                            label: 'Member Net',
                            data: [item.reportNetHours],
                            backgroundColor: 'rgba(52, 211, 153, 0.80)',
                            borderColor: 'rgba(52, 211, 153, 1)',
                            borderWidth: 1.5,
                            stack: 'A',
                            order: 1
                        },
                        {
                            label: 'Handling',
                            data: [item.penangananTotal],
                            backgroundColor: 'rgba(251, 146, 60, 0.80)',
                            borderColor: 'rgba(251, 146, 60, 1)',
                            borderWidth: 1.5,
                            stack: 'A',
                            order: 2
                        },
                        {
                            label: 'Tractor',
                            data: [item.scanTotal],
                            backgroundColor: 'rgba(56, 189, 248, 0.80)',
                            borderColor: 'rgba(56, 189, 248, 1)',
                            borderWidth: 1.5,
                            stack: 'B',
                            order: 3
                        },
                        {
                            label: 'Non Op',
                            data: [item.costTotal],
                            backgroundColor: 'rgba(244, 63, 94, 0.80)',
                            borderColor: 'rgba(244, 63, 94, 1)',
                            borderWidth: 1.5,
                            stack: 'B',
                            order: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            enabled: false
                        },
                        datalabels: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            display: false,
                            stacked: true
                        },
                        y: {
                            display: true,
                            stacked: true,
                            beginAtZero: true,
                            ticks: {
                                font: {
                                    size: 9
                                }
                            }
                        }
                    }
                }
            });
        });

        // Live clock
        function updateClock() {
            const clockElement = document.getElementById('liveClock');
            if (!clockElement) return;

            const isToday = clockElement.getAttribute('data-istoday') === 'true';

            if (!isToday) {
                clockElement.textContent = ' 17:00';
                return;
            }

            const now = new Date();
            let h = now.getHours();
            let m = now.getMinutes();

            if (h >= 17) {
                clockElement.textContent = ' 17:00';
            } else {
                const hours = String(h).padStart(2, '0');
                const minutes = String(m).padStart(2, '0');
                clockElement.textContent = ` ${hours}:${minutes}`;
            }
        }
        setInterval(updateClock, 60000);
        updateClock();

        // Auto refresh
        setTimeout(() => location.reload(), 60000);
    </script>

</body>

</html>