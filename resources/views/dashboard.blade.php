@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Data Sekolah -->
        <div class="col-xl-3 col-md-6 mb-4">
            <a href="{{ route('sekolah.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 card-hover">
                    <div class="card-body text-center p-4">
                        <div class="icon-wrapper mb-3">
                            <i class="bi bi-mortarboard-fill display-4 text-primary"></i>
                        </div>
                        <h6 class="font-weight-bold text-primary mb-1">Data Sekolah</h6>
                        <p class="text-muted small mb-0">Kelola informasi sekolah</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Data 3B -->
        <div class="col-xl-3 col-md-6 mb-4">
            <a href="{{ route('data3b.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 card-hover">
                    <div class="card-body text-center p-4">
                        <div class="icon-wrapper mb-3">
                            <i class="bi bi-heart-pulse display-4 text-success"></i>
                        </div>
                        <h6 class="font-weight-bold text-success mb-1">Data 3B</h6>
                        <p class="text-muted small mb-0">Kelola Informasi 3B</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Penjadwalan Distribusi -->
        <div class="col-xl-3 col-md-6 mb-4">
            <a href="{{ route('distribusi.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 card-hover">
                    <div class="card-body text-center p-4">
                        <div class="icon-wrapper mb-3">
                            <i class="bi bi-calendar-check display-4 text-warning"></i>
                        </div>
                        <h6 class="font-weight-bold text-warning mb-1">Penjadwalan</h6>
                        <p class="text-muted small mb-0">Atur jadwal distribusi</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Penerima MBG -->
        <div class="col-xl-3 col-md-6 mb-4">
            <a href="{{ route('penerima-mbg.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 card-hover">
                    <div class="card-body text-center p-4">
                        <div class="icon-wrapper mb-3">
                            <i class="bi bi-people-fill display-4 text-info"></i>
                        </div>
                        <h6 class="font-weight-bold text-info mb-1">Penerima MBG</h6>
                        <p class="text-muted small mb-0">Data penerima bantuan</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <!-- Total Data MBG -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 stats-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Data MBG
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">
                                {{ number_format(($totalDistribusiMenuAnak ?? 0) + ($totalDistribusiMenu3B ?? 0)) }}
                            </div>
                            <div class="text-muted small mt-1">
                                <i class="bi bi-database me-1"></i>
                                Data keseluruhan
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-primary">
                                <i class="bi bi-database text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Distribusi Hari Ini -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 stats-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Distribusi Hari Ini
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($totalPorsiHariIni ?? 0) }}
                            </div>
                            <div class="text-muted small mt-1">
                                <i class="bi bi-calendar-day me-1"></i>
                                {{ date('d M Y') }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-success">
                                <i class="bi bi-truck text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Sistem -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 stats-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Status Sistem
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-success">
                                <i class="bi bi-check-circle me-2"></i>Aktif
                            </div>
                            <div class="text-muted small mt-1">
                                <i class="bi bi-clock me-1"></i>
                                Online sejak {{ date('H:i') }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-info">
                                <i class="bi bi-gear text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Row -->
    <div class="row">
        <!-- Distribusi MBG Chart -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-gradient-primary py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-white">
                            <i class="bi bi-bar-chart me-2"></i>
                            Distribusi MBG
                        </h6>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                6 Bulan Terakhir
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">6 Bulan</a></li>
                                <li><a class="dropdown-item" href="#">3 Bulan</a></li>
                                <li><a class="dropdown-item" href="#">1 Bulan</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="distribusiChart" height="300"></canvas>
                    </div>
                    <div class="chart-legend mt-3">
                        <div class="row text-center">
                            <div class="col">
                                <div class="legend-item">
                                    <span class="legend-color bg-primary"></span>
                                    <small class="text-muted">Distribusi Anak Sekolah</small>
                                </div>
                            </div>
                            <div class="col">
                                <div class="legend-item">
                                    <span class="legend-color bg-success"></span>
                                    <small class="text-muted">Distribusi 3B</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data MBG Summary -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-gradient-info py-3">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="bi bi-pie-chart me-2"></i>
                        Data Distribusi
                    </h6>
                </div>
                <div class="card-body p-0">
                    @if(isset($menuTerbaru) && $menuTerbaru->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($menuTerbaru->take(5) as $menu)
                            <div class="list-group-item border-0">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        @if($menu->dokumentasi)
                                            <img src="{{ asset('storage/' . $menu->dokumentasi) }}" 
                                                 class="rounded-circle" 
                                                 width="40" height="40" 
                                                 alt="Menu"
                                                 style="object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" 
                                                 style="width: 40px; height: 40px;">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1 fw-bold">{{ Str::limit($menu->jenis_menu, 20) }}</h6>
                                                <p class="mb-1 text-muted small">
                                                    <span class="badge bg-{{ $menu instanceof App\Models\MenuAnakSekolah ? 'primary' : 'success' }} badge-sm">
                                                        {{ $menu instanceof App\Models\MenuAnakSekolah ? 'Anak' : '3B' }}
                                                    </span>
                                                </p>
                                                <small class="text-muted">
                                                    <i class="bi bi-calendar3 me-1"></i>
                                                    {{ \Carbon\Carbon::parse($menu->tanggal_distribusi)->format('d M Y') }}
                                                </small>
                                            </div>
                                            <div class="text-end">
                                                <small class="text-primary fw-bold">
                                                    {{ number_format($menu->jumlah_distribusi ?? 0) }}
                                                </small>
                                                <small class="text-muted d-block">porsi</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="card-footer bg-light text-center">
                            <a href="{{ route('distribusi.index') }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-eye me-1"></i>
                                Lihat Semua Data Distribusi
                            </a>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="empty-state">
                                <i class="bi bi-inbox display-1 text-muted mb-3"></i>
                                <h6 class="text-muted">Belum Ada Data MBG</h6>
                                <p class="text-muted small mb-3">Mulai tambahkan data MBG untuk melihat ringkasan di sini</p>
                                <a href="{{ route('data3b.create') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg me-1"></i>
                                    Tambah Data MBG
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Distribusi Hari Ini -->
    @if(isset($menuHariIniDetail) && $menuHariIniDetail->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-gradient-success py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-white">
                            <i class="bi bi-calendar-check me-2"></i>
                            Menu Distribusi Hari Ini
                        </h6>
                        <span class="badge bg-white text-success">{{ $menuHariIniDetail->count() }} Menu</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        @foreach($menuHariIniDetail as $menu)
                        <div class="col-lg-4 col-md-6">
                            <div class="card h-100 menu-card border-0 shadow-sm">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="badge bg-{{ $menu instanceof App\Models\MenuAnakSekolah ? 'primary' : 'success' }} me-2">
                                            {{ $menu instanceof App\Models\MenuAnakSekolah ? 'Anak Sekolah' : 'Menu 3B' }}
                                        </span>
                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i>
                                            {{ \Carbon\Carbon::parse($menu->tanggal_distribusi)->format('H:i') }}
                                        </small>
                                    </div>
                                    
                                    <h6 class="card-title fw-bold text-dark mb-3">{{ $menu->jenis_menu }}</h6>
                                    
                                    <div class="menu-details">
                                        <div class="detail-item mb-2">
                                            <i class="bi bi-people text-muted me-2"></i>
                                            <span class="text-muted small">Sasaran:</span>
                                            <span class="fw-medium">{{ $menu->sasaran }}</span>
                                        </div>
                                        
                                        <div class="detail-item mb-2">
                                            <i class="bi bi-basket text-muted me-2"></i>
                                            <span class="text-muted small">Bahan:</span>
                                            <span class="fw-medium">{{ Str::limit($menu->bahan_makanan, 40) }}</span>
                                        </div>
                                        
                                        <div class="detail-item mb-3">
                                            <i class="bi bi-heart-pulse text-muted me-2"></i>
                                            <span class="text-muted small">Gizi:</span>
                                            <span class="fw-medium">{{ Str::limit($menu->kandungan_gizi, 40) }}</span>
                                        </div>
                                        
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="porsi-info">
                                                <span class="h5 fw-bold text-{{ $menu instanceof App\Models\MenuAnakSekolah ? 'primary' : 'success' }} mb-0">
                                                    {{ number_format($menu->jumlah_distribusi) }}
                                                </span>
                                                <small class="text-muted d-block">porsi</small>
                                            </div>
                                            <div class="action-buttons">
                                                <button class="btn btn-outline-secondary btn-sm" title="Detail">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection

@push('styles')
<style>
/* Custom Styles */
.card-hover {
    transition: all 0.3s ease;
    border: 1px solid rgba(0,0,0,0.05);
}

.card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.icon-wrapper {
    display: inline-block;
    padding: 15px;
    border-radius: 50%;
    background: rgba(255,255,255,0.1);
}

.stats-card {
    border-left: 4px solid transparent;
    transition: all 0.3s ease;
}

.stats-card:nth-child(1) { border-left-color: #4e73df; }
.stats-card:nth-child(2) { border-left-color: #1cc88a; }
.stats-card:nth-child(3) { border-left-color: #36b9cc; }

.icon-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.icon-circle i {
    font-size: 1.5rem;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-gradient-info {
    background: linear-gradient(135deg, #36b9cc 0%, #1cc88a 100%);
}

.bg-gradient-success {
    background: linear-gradient(135deg, #1cc88a 0%, #36b9cc 100%);
}

.chart-container {
    position: relative;
    height: 300px;
}

.legend-color {
    display: inline-block;
    width: 12px;
    height: 12px;
    border-radius: 2px;
    margin-right: 5px;
}

.legend-item {
    display: flex;
    align-items: center;
    justify-content: center;
}

.menu-card {
    transition: all 0.3s ease;
}

.menu-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.detail-item {
    display: flex;
    align-items: flex-start;
    gap: 5px;
}

.detail-item i {
    margin-top: 2px;
    font-size: 0.9rem;
}

.empty-state i {
    opacity: 0.3;
}

.badge-sm {
    font-size: 0.7rem;
    padding: 0.25em 0.5em;
}

.porsi-info {
    text-align: center;
}

.action-buttons .btn {
    width: 32px;
    height: 32px;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .col-xl-3 {
        flex: 0 0 50%;
        max-width: 50%;
    }
    
    .h4 {
        font-size: 1.2rem;
    }
    
    .icon-circle {
        width: 50px;
        height: 50px;
    }
    
    .icon-circle i {
        font-size: 1.2rem;
    }
}

@media (max-width: 576px) {
    .col-xl-3 {
        flex: 0 0 100%;
        max-width: 100%;
    }
}

/* Chart customizations */
#distribusiChart {
    max-height: 300px;
}

/* Text utilities */
.text-xs {
    font-size: 0.75rem;
}

.fw-bold {
    font-weight: 600 !important;
}

.fw-medium {
    font-weight: 500 !important;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('distribusiChart').getContext('2d');
    const chartData = @json($chartData ?? ['labels' => [], 'menuAnak' => [], 'menu3B' => []]);

    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.labels || [],
            datasets: [
                {
                    label: 'Distribusi Anak Sekolah',
                    data: chartData.menuAnak || [],
                    borderColor: '#4e73df',
                    backgroundColor: 'rgba(78, 115, 223, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#4e73df',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                },
                {
                    label: 'Distribusi 3B',
                    data: chartData.menu3B || [],
                    borderColor: '#1cc88a',
                    backgroundColor: 'rgba(28, 200, 138, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#1cc88a',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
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
                    backgroundColor: 'rgba(255, 255, 255, 0.95)',
                    titleColor: '#333',
                    bodyColor: '#666',
                    borderColor: '#ddd',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: true,
                    intersect: false,
                    mode: 'index'
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#666',
                        font: {
                            size: 12
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.1)'
                    },
                    ticks: {
                        color: '#666',
                        font: {
                            size: 12
                        },
                        stepSize: 1,
                        callback: function(value) {
                            return value + ' porsi';
                        }
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            },
            animation: {
                duration: 1000,
                easing: 'easeOutQuart'
            }
        }
    });

    // Animate cards on load
    const cards = document.querySelectorAll('.card-hover, .stats-card, .menu-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
});

// Auto-refresh data setiap 5 menit
setInterval(function() {
    // Uncomment jika ingin auto refresh
    // location.reload();
}, 300000);
</script>
@endpush