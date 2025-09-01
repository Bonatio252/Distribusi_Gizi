@extends('layouts.app')

@section('page-title', 'Laporan Sistem MBG')

@push('styles')
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        --success-gradient: linear-gradient(135deg, #059669 0%, #10b981 100%);
        --warning-gradient: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);
        --danger-gradient: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
        --info-gradient: linear-gradient(135deg, #0284c7 0%, #0ea5e9 100%);
    }

    .page-header {
        background: var(--primary-gradient);
        color: white;
        padding: 3rem 0;
        margin: -1.5rem -1.5rem 3rem -1.5rem;
        border-radius: 0 0 30px 30px;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .stats-overview {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border: none;
        overflow: hidden;
        transition: transform 0.3s ease;
    }

    .stats-overview:hover {
        transform: translateY(-5px);
    }

    .report-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        border: none;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
    }

    .report-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }

    .report-header {
        padding: 2rem;
        position: relative;
        overflow: hidden;
    }

    .report-header.distribusi {
        background: var(--primary-gradient);
    }

    .report-header.penerima {
        background: var(--success-gradient);
    }

    .report-header.master {
        background: var(--warning-gradient);
    }


    .report-header::after {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 100px;
        height: 100px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
    }

    .report-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        color: white;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }

    .report-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: white;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }

    .report-subtitle {
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.95rem;
        margin-bottom: 0;
    }

    .report-body {
        padding: 2rem;
    }

    .filter-section {
        background: #f8fafc;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        border: 1px solid #e2e8f0;
    }

    .export-buttons .btn {
        margin: 0.25rem;
        border-radius: 10px;
        font-weight: 600;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
        border: none;
        position: relative;
        overflow: hidden;
    }

    .export-buttons .btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s ease;
    }

    .export-buttons .btn:hover::before {
        left: 100%;
    }

    .btn-pdf {
        background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
        color: white;
    }

    .btn-excel {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        color: white;
    }

    .btn-primary-gradient {
        background: var(--primary-gradient);
        color: white;
    }

    .stats-number {
        font-size: 2.5rem;
        font-weight: 800;
        color: #1f2937;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .stats-label {
        color: #6b7280;
        font-weight: 600;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-control, .form-select {
        border-radius: 10px;
        border: 2px solid #e5e7eb;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    .alert-modern {
        border-radius: 15px;
        border: none;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 2rem 0;
        }
        
        .report-header {
            padding: 1.5rem;
        }
        
        .report-body {
            padding: 1.5rem;
        }
        
        .stats-number {
            font-size: 2rem;
        }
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
                    <h1 class="display-5 fw-bold mb-3">
                        <i class="bi bi-file-earmark-bar-graph-fill me-3"></i>
                        Laporan Sistem MBG
                    </h1>
                    <p class="lead mb-0 opacity-90">
                        Pusat laporan dan analisis data Makanan Bergizi terpadu
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="d-flex flex-column gap-2">
                        <span class="badge bg-white text-primary px-3 py-2 rounded-pill">
                            <i class="bi bi-calendar-date me-2"></i>{{ date('d F Y') }}
                        </span>
                        <span class="badge bg-white text-primary px-3 py-2 rounded-pill">
                            <i class="bi bi-clock me-2"></i>{{ date('H:i') }} WIB
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-modern alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-modern alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Statistics Overview -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="stats-overview">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4">
                        <i class="bi bi-graph-up text-primary me-2"></i>
                        Ringkasan Data Sistem
                    </h4>
                    <div class="row g-4">
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <div class="text-center">
                                <div class="stats-number text-primary">{{ number_format($stats['total_distribusi']) }}</div>
                                <div class="stats-label">Total Distribusi</div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <div class="text-center">
                                <div class="stats-number text-success">{{ number_format($stats['total_penerima']) }}</div>
                                <div class="stats-label">Total Penerima</div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <div class="text-center">
                                <div class="stats-number text-warning">{{ number_format($stats['total_sekolah']) }}</div>
                                <div class="stats-label">Data Sekolah</div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <div class="text-center">
                                <div class="stats-number text-info">{{ number_format($stats['total_data_3b']) }}</div>
                                <div class="stats-label">Data 3B</div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <div class="text-center">
                                <div class="stats-number text-secondary">{{ number_format($stats['total_menu']) }}</div>
                                <div class="stats-label">Daftar Menu</div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <div class="text-center">
                                <div class="stats-number text-danger">{{ number_format($stats['pending_verifikasi']) }}</div>
                                <div class="stats-label">Pending Verifikasi</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Cards -->
    <div class="row g-4">
        <!-- Laporan Distribusi -->
        <div class="col-lg-6 col-md-12 mb-4">
            <div class="report-card">
                <div class="report-header distribusi">
                    <i class="bi bi-calendar-check-fill report-icon"></i>
                    <h3 class="report-title">Laporan Distribusi</h3>
                    <p class="report-subtitle">Laporan jadwal dan realisasi distribusi MBG</p>
                </div>
                <div class="report-body">
                    <form id="distribusiForm" class="mb-4">
                        <div class="filter-section">
                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-funnel me-2"></i>Filter Laporan
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Tanggal Mulai</label>
                                    <input type="date" class="form-control" name="tanggal_mulai" id="distribusi_tanggal_mulai">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Tanggal Akhir</label>
                                    <input type="date" class="form-control" name="tanggal_akhir" id="distribusi_tanggal_akhir">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Jenis Sasaran</label>
                                    <select class="form-select" name="jenis_sasaran" id="distribusi_jenis_sasaran">
                                        <option value="">Semua Sasaran</option>
                                        <option value="anak_sekolah">Anak Sekolah</option>
                                        <option value="3b">3B (Balita, Busui, Bumil)</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Status</label>
                                    <select class="form-select" name="status" id="distribusi_status">
                                        <option value="">Semua Status</option>
                                        <option value="rencana">Rencana</option>
                                        <option value="dalam_perjalanan">Dalam Perjalanan</option>
                                        <option value="selesai">Selesai</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="export-buttons text-center">
                            <button type="button" class="btn btn-pdf" onclick="exportDistribusi('pdf')">
                                <i class="bi bi-file-pdf me-2"></i>Export PDF
                            </button>
                            <button type="button" class="btn btn-excel" onclick="exportDistribusi('excel')">
                                <i class="bi bi-file-excel me-2"></i>Export Excel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Laporan Penerima MBG -->
        <div class="col-lg-6 col-md-12 mb-4">
            <div class="report-card">
                <div class="report-header penerima">
                    <i class="bi bi-people-fill report-icon"></i>
                    <h3 class="report-title">Laporan Penerima MBG</h3>
                    <p class="report-subtitle">Laporan data penerimaan dan verifikasi</p>
                </div>
                <div class="report-body">
                    <form id="penerimaForm" class="mb-4">
                        <div class="filter-section">
                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-funnel me-2"></i>Filter Laporan
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Tanggal Mulai</label>
                                    <input type="date" class="form-control" name="tanggal_mulai" id="penerima_tanggal_mulai">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Tanggal Akhir</label>
                                    <input type="date" class="form-control" name="tanggal_akhir" id="penerima_tanggal_akhir">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Status Verifikasi</label>
                                    <select class="form-select" name="status_verifikasi" id="penerima_status_verifikasi">
                                        <option value="">Semua Status</option>
                                        <option value="pending">Pending</option>
                                        <option value="terverifikasi">Terverifikasi</option>
                                        <option value="ditolak">Ditolak</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="export-buttons text-center">
                            <button type="button" class="btn btn-pdf" onclick="exportPenerima('pdf')">
                                <i class="bi bi-file-pdf me-2"></i>Export PDF
                            </button>
                            <button type="button" class="btn btn-excel" onclick="exportPenerima('excel')">
                                <i class="bi bi-file-excel me-2"></i>Export Excel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Laporan Master Data -->
        <div class="col-lg-6 col-md-12 mb-4">
            <div class="report-card">
                <div class="report-header master">
                    <i class="bi bi-database-fill report-icon"></i>
                    <h3 class="report-title">Laporan Master Data</h3>
                    <p class="report-subtitle">Laporan data sekolah, data 3B, dan menu</p>
                </div>
                <div class="report-body">
                    <div class="filter-section">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-info-circle me-2"></i>Jenis Data
                        </h6>
                        <p class="text-muted mb-3">
                            Export data master yang digunakan dalam sistem MBG
                        </p>
                    </div>
                    <div class="export-buttons text-center">
                        <button type="button" class="btn btn-excel" onclick="exportSekolah()">
                            <i class="bi bi-building me-2"></i>Data Sekolah
                        </button>
                        <button type="button" class="btn btn-excel" onclick="exportData3B()">
                            <i class="bi bi-heart me-2"></i>Data 3B
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Quick Stats Footer -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="stats-overview">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-speedometer2 text-primary me-2"></i>
                        Aktivitas Bulan Ini
                    </h5>
                    <div class="row g-4">
                        <div class="col-lg-3 col-md-6">
                            <div class="text-center">
                                <div class="stats-number text-primary">{{ number_format($stats['distribusi_bulan_ini']) }}</div>
                                <div class="stats-label">Distribusi Bulan Ini</div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="text-center">
                                <div class="stats-number text-success">{{ number_format($stats['penerima_bulan_ini']) }}</div>
                                <div class="stats-label">Penerima Bulan Ini</div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="text-center">
                                <div class="stats-number text-info">{{ number_format($stats['terverifikasi_bulan_ini']) }}</div>
                                <div class="stats-label">Terverifikasi Bulan Ini</div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="text-center">
                                <div class="stats-number text-warning">{{ number_format($stats['pending_verifikasi']) }}</div>
                                <div class="stats-label">Menunggu Verifikasi</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Export Distribusi
function exportDistribusi(format) {
    const form = document.getElementById('distribusiForm');
    const formData = new FormData(form);
    
    const params = new URLSearchParams();
    for (let [key, value] of formData.entries()) {
        if (value) params.append(key, value);
    }
    
    const url = format === 'pdf' 
        ? '{{ route("laporan.distribusi.pdf") }}'
        : '{{ route("laporan.distribusi.excel") }}';
        
    window.location.href = url + '?' + params.toString();
}

// Export Penerima MBG
function exportPenerima(format) {
    const form = document.getElementById('penerimaForm');
    const formData = new FormData(form);
    
    const params = new URLSearchParams();
    for (let [key, value] of formData.entries()) {
        if (value) params.append(key, value);
    }
    
    const url = format === 'pdf' 
        ? '{{ route("laporan.penerima-mbg.pdf") }}'
        : '{{ route("laporan.penerima-mbg.excel") }}';
        
    window.location.href = url + '?' + params.toString();
}

// Export Sekolah
function exportSekolah() {
    window.location.href = '{{ route("laporan.sekolah.excel") }}';
}

// Export Data 3B
function exportData3B() {
    window.location.href = '{{ route("laporan.data3b.excel") }}';
}


// Set default dates (last 30 days)
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date();
    const thirtyDaysAgo = new Date(today.getTime() - (30 * 24 * 60 * 60 * 1000));
    
    const formatDate = (date) => {
        return date.toISOString().split('T')[0];
    };
    
    // Set default dates for distribusi
    document.getElementById('distribusi_tanggal_akhir').value = formatDate(today);
    document.getElementById('distribusi_tanggal_mulai').value = formatDate(thirtyDaysAgo);
    
    // Set default dates for penerima
    document.getElementById('penerima_tanggal_akhir').value = formatDate(today);
    document.getElementById('penerima_tanggal_mulai').value = formatDate(thirtyDaysAgo);
});
</script>
@endpush