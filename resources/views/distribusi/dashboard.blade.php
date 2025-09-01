@extends('layouts.app')

@section('page-title', 'Dashboard Distribusi MBG')

@push('styles')
<style>
    :root {
        --primary-color: #4f46e5;
        --success-color: #059669;
        --warning-color: #d97706;
        --danger-color: #dc2626;
        --info-color: #0284c7;
        --gray-100: #f3f4f6;
        --gray-800: #1f2937;
    }

    .stats-card {
        background: linear-gradient(135deg, var(--primary-color) 0%, #6366f1 100%);
        border-radius: 16px;
        padding: 2rem;
        color: white;
        transition: all 0.3s ease;
        border: none;
        position: relative;
        overflow: hidden;
    }

    .stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        transform: translate(30%, -30%);
    }

    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    .stats-card.success {
        background: linear-gradient(135deg, var(--success-color) 0%, #10b981 100%);
    }

    .stats-card.warning {
        background: linear-gradient(135deg, var(--warning-color) 0%, #f59e0b 100%);
    }

    .stats-card.danger {
        background: linear-gradient(135deg, var(--danger-color) 0%, #ef4444 100%);
    }

    .stats-number {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .stats-label {
        font-size: 1rem;
        opacity: 0.9;
        font-weight: 500;
    }

    .stats-icon {
        position: absolute;
        top: 1.5rem;
        right: 1.5rem;
        font-size: 2rem;
        opacity: 0.3;
    }

    .chart-card {
        background: white;
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .chart-header {
        background: linear-gradient(135deg, var(--gray-100) 0%, white 100%);
        padding: 1.5rem;
        border-bottom: 1px solid #e5e7eb;
    }

    .table-modern {
        border: none;
    }

    .table-modern thead th {
        background: var(--gray-100);
        border: none;
        font-weight: 600;
        color: var(--gray-800);
        padding: 1rem;
    }

    .table-modern td {
        border: none;
        padding: 1rem;
        border-bottom: 1px solid #f3f4f6;
    }

    .badge-status {
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-weight: 500;
        font-size: 0.875rem;
    }

    .page-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, #6366f1 100%);
        color: white;
        padding: 2rem 0;
        margin: -1.5rem -1.5rem 2rem -1.5rem;
        border-radius: 0 0 24px 24px;
    }

    @media (max-width: 768px) {
        .stats-number { font-size: 2rem; }
        .stats-card { padding: 1.5rem; }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-6 fw-bold mb-2">
                        <i class="bi bi-pie-chart-fill me-3"></i>
                        Dashboard Distribusi MBG
                    </h1>
                    <p class="lead mb-0 opacity-90">
                        Monitor dan analisis data distribusi makanan bergizi
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="d-flex gap-2 justify-content-md-end">
                        <a href="{{ route('distribusi.index') }}" class="btn btn-light">
                            <i class="bi bi-list me-2"></i>Lihat Semua
                        </a>
                        <a href="{{ route('distribusi.create') }}" class="btn btn-warning">
                            <i class="bi bi-plus-lg me-2"></i>Tambah Distribusi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-5">
        <div class="col-lg-3 col-md-6">
            <div class="stats-card">
                <div class="stats-number">{{ $stats['distribusi_hari_ini'] }}</div>
                <div class="stats-label">Distribusi Hari Ini</div>
                <i class="bi bi-calendar-day stats-icon"></i>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stats-card success">
                <div class="stats-number">{{ $stats['distribusi_bulan_ini'] }}</div>
                <div class="stats-label">Distribusi Bulan Ini</div>
                <i class="bi bi-calendar-month stats-icon"></i>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stats-card warning">
                <div class="stats-number">{{ number_format($stats['total_porsi_bulan_ini']) }}</div>
                <div class="stats-label">Total Porsi Bulan Ini</div>
                <i class="bi bi-box-seam stats-icon"></i>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stats-card danger">
                <div class="stats-number">{{ $stats['pending_penerimaan'] }}</div>
                <div class="stats-label">Pending Penerimaan</div>
                <i class="bi bi-exclamation-triangle stats-icon"></i>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="chart-card">
                <div class="chart-header">
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-graph-up-arrow text-primary me-2"></i>
                        Tren Distribusi MBG (12 Bulan Terakhir)
                    </h5>
                    <p class="text-muted mb-0 small">
                        Jumlah distribusi dan total porsi per bulan
                    </p>
                </div>
                <div class="p-4">
                    <canvas id="distribusiChart" height="100"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="chart-card">
                <div class="chart-header">
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-pie-chart text-success me-2"></i>
                        Status Distribusi
                    </h5>
                    <p class="text-muted mb-0 small">
                        Breakdown status distribusi
                    </p>
                </div>
                <div class="p-4">
                    <canvas id="statusChart" height="150"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Distributions Table -->
    <div class="row">
        <div class="col-12">
            <div class="chart-card">
                <div class="chart-header">
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-clock-history text-info me-2"></i>
                        Distribusi Hari Ini
                    </h5>
                    <p class="text-muted mb-0 small">
                        {{ $distribusiHariIni->count() }} distribusi dijadwalkan hari ini
                    </p>
                </div>
                <div class="table-responsive">
                    <table class="table table-modern mb-0">
                        <thead>
                            <tr>
                                <th>Kode Distribusi</th>
                                <th>Jenis Sasaran</th>
                                <th>Tujuan</th>
                                <th>Porsi Rencana</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($distribusiHariIni as $distribusi)
                            <tr>
                                <td>
                                    <span class="fw-bold">{{ $distribusi->kode_distribusi }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ ucfirst(str_replace('_', ' ', $distribusi->jenis_sasaran)) }}
                                    </span>
                                </td>
                                <td>
                                    <div>
                                        <div class="fw-semibold">{{ $distribusi->nama_sekolah_lembaga }}</div>
                                        <small class="text-muted">{{ Str::limit($distribusi->alamat_tujuan, 40) }}</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-bold">{{ number_format($distribusi->jumlah_porsi_rencana) }}</span> porsi
                                </td>
                                <td>
                                    @php
                                        $statusClass = match($distribusi->status) {
                                            'rencana' => 'bg-secondary',
                                            'dalam_perjalanan' => 'bg-warning text-dark',
                                            'selesai' => 'bg-success',
                                            default => 'bg-secondary'
                                        };
                                    @endphp
                                    <span class="badge {{ $statusClass }} badge-status">
                                        {{ ucfirst(str_replace('_', ' ', $distribusi->status)) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('distribusi.show', $distribusi->id) }}" 
                                           class="btn btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('distribusi.edit', $distribusi->id) }}" 
                                           class="btn btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-calendar-x fs-1 d-block mb-3"></i>
                                        <h5>Tidak ada distribusi hari ini</h5>
                                        <p>Belum ada jadwal distribusi untuk hari ini</p>
                                        <a href="{{ route('distribusi.create') }}" class="btn btn-primary">
                                            <i class="bi bi-plus-lg me-2"></i>Tambah Distribusi
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Data dari controller
    const chartData = @json($chartData);
    
    // Chart Distribusi Bulanan
    const ctx1 = document.getElementById('distribusiChart').getContext('2d');
    const distribusiChart = new Chart(ctx1, {
        type: 'line',
        data: {
            labels: chartData.labels || [],
            datasets: [
                {
                    label: 'Jumlah Distribusi',
                    data: chartData.distribusi || [],
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#4f46e5',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 8,
                    yAxisID: 'y'
                },
                {
                    label: 'Total Porsi',
                    data: chartData.porsi || [],
                    borderColor: '#059669',
                    backgroundColor: 'rgba(5, 150, 105, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#059669',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 8,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: {
                            size: 12,
                            weight: '500'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: '#4f46e5',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: true,
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.datasetIndex === 1) {
                                label += new Intl.NumberFormat('id-ID').format(context.parsed.y) + ' porsi';
                            } else {
                                label += context.parsed.y + ' distribusi';
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        maxRotation: 45,
                        font: {
                            size: 11
                        }
                    }
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.1)'
                    },
                    ticks: {
                        font: {
                            size: 11
                        },
                        callback: function(value) {
                            return value + ' dist';
                        }
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    beginAtZero: true,
                    grid: {
                        drawOnChartArea: false,
                    },
                    ticks: {
                        font: {
                            size: 11
                        },
                        callback: function(value) {
                            return new Intl.NumberFormat('id-ID').format(value) + ' porsi';
                        }
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    });

    // Status Chart (Pie Chart)
    const ctx2 = document.getElementById('statusChart').getContext('2d');
    const statusData = @json([
        'rencana' => $distribusiHariIni->where('status', 'rencana')->count(),
        'dalam_perjalanan' => $distribusiHariIni->where('status', 'dalam_perjalanan')->count(),
        'selesai' => $distribusiHariIni->where('status', 'selesai')->count()
    ]);
    
    const statusChart = new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Rencana', 'Dalam Perjalanan', 'Selesai'],
            datasets: [{
                data: [statusData.rencana, statusData.dalam_perjalanan, statusData.selesai],
                backgroundColor: [
                    '#6c757d',
                    '#f59e0b',
                    '#059669'
                ],
                borderWidth: 3,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 15,
                        font: {
                            size: 11
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
                            return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                        }
                    }
                }
            },
            cutout: '60%'
        }
    });
});
</script>
@endpush