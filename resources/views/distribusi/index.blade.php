@extends('layouts.app')

@section('page-title', 'Penjadwalan Distribusi')

@push('styles')
<style>
    /* Optimized CSS - Lighter version */
    :root {
        --primary-color: #667eea;
        --card-shadow: 0 2px 10px rgba(0,0,0,0.05);
        --border-radius: 8px;
    }

    /* Page Header - Simplified */
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: var(--border-radius);
        color: white;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--card-shadow);
    }

    /* Stats Cards - Lighter */
    .stats-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 1.2rem;
        box-shadow: var(--card-shadow);
        border: 1px solid #e9ecef;
    }

    .stats-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        margin-bottom: 0.8rem;
        color: white;
    }

    .stats-number {
        font-size: 1.6rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.3rem;
    }

    .stats-label {
        color: #6c757d;
        font-size: 0.85rem;
    }

    /* Filter Section - Simplified */
    .filter-section {
        background: white;
        border-radius: var(--border-radius);
        padding: 1.2rem;
        margin-bottom: 1.2rem;
        box-shadow: var(--card-shadow);
        border: 1px solid #e9ecef;
    }

    /* Table Container - Lightweight */
    .table-container {
        background: white;
        border-radius: var(--border-radius);
        padding: 1rem;
        box-shadow: var(--card-shadow);
        border: 1px solid #e9ecef;
    }

    .table-modern thead th {
        background: #f8f9fa;
        border: none;
        font-weight: 500;
        color: #495057;
        padding: 0.8rem 0.6rem;
        font-size: 0.9rem;
        border-bottom: 1px solid #dee2e6;
    }

    .table-modern tbody td {
        border: none;
        padding: 0.8rem 0.6rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f3f4;
    }

    .table-modern tbody tr:hover {
        background-color: #f8f9fa;
    }

    /* Button styles - Simplified */
    .btn-modern {
        border-radius: 6px;
        font-weight: 500;
        padding: 0.5rem 1rem;
    }

    .btn-primary-modern {
        background: var(--primary-color);
        color: white;
        border: none;
    }

    .btn-outline-primary-modern {
        border: 1px solid var(--primary-color);
        color: var(--primary-color);
        background: white;
    }

    .btn-secondary-modern {
        background: #6c757d;
        color: white;
        border: none;
    }

    /* Badge styles - Lightweight */
    .badge-modern {
        padding: 0.3rem 0.6rem;
        border-radius: 12px;
        font-weight: 500;
        font-size: 0.75rem;
    }

    .status-rencana { 
        background: #e9ecef;
        color: #495057; 
    }
    
    .status-dalam-perjalanan { 
        background: #fff3cd;
        color: #856404;
    }
    
    .status-selesai { 
        background: #d1edff;
        color: #0c63e4;
    }

    /* Search box - Simplified */
    .search-box {
        border-radius: 4px;
        border: 1px solid #e9ecef;
        padding: 0.5rem 0.8rem;
    }

    .search-box:focus {
        border-color: var(--primary-color);
        outline: none;
    }

    /* Action buttons - Enhanced for distribusi */
    .action-buttons {
        display: flex;
        gap: 0.2rem;
        align-items: center;
        justify-content: center;
    }

    .btn-action {
        width: 28px;
        height: 28px;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        font-size: 0.7rem;
        transition: all 0.2s ease;
        position: relative;
    }

    .btn-action:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }

    .btn-view { 
        background: #17a2b8;
        color: white; 
    }
    
    .btn-edit { 
        background: #ffc107;
        color: #212529; 
    }
    
    .btn-delete { 
        background: #dc3545;
        color: white; 
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
    }

    /* Enhanced stats cards */
    .stats-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    /* Table row enhancements */
    .table-modern tbody tr {
        transition: all 0.2s ease;
    }

    /* Enhanced dropdown for mobile */
    .dropdown-menu {
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border-radius: var(--border-radius);
    }

    .dropdown-item {
        padding: 0.5rem 1rem;
        transition: all 0.2s ease;
    }

    .dropdown-item:hover {
        background-color: #f8f9fa;
        transform: translateX(3px);
    }

    /* Alert styles - Simplified */
    .alert-modern {
        border: none;
        border-radius: var(--border-radius);
        padding: 0.8rem 1rem;
        margin-bottom: 1rem;
        border-left: 3px solid currentColor;
    }

    /* Modal - Lightweight */
    .modal-content {
        border: none;
        border-radius: var(--border-radius);
    }

    /* Filter clear button */
    .btn-clear-filter {
        background: #f8f9fa;
        color: #495057;
        border: 1px solid #dee2e6;
    }



    /* Mobile responsiveness */
    @media (max-width: 768px) {
        .page-header {
            padding: 1rem;
        }
        
        .page-header h1 {
            font-size: 1.5rem;
            text-align: center;
        }

        .page-header p {
            text-align: center;
        }

        .page-header .col-md-4 {
            text-align: center !important;
            margin-top: 1rem;
        }
        
        .stats-card {
            margin-bottom: 1rem;
        }

        .action-buttons {
            flex-direction: row;
            gap: 3px;
            justify-content: center;
        }

        .btn-action {
            width: 28px;
            height: 28px;
            font-size: 0.7rem;
        }

        .filter-section .row.g-3 > .col-md-3,
        .filter-section .row.g-3 > .col-md-2 {
            margin-bottom: 1rem;
        }

        .table-container {
            padding: 1rem;
            margin-left: -15px;
            margin-right: -15px;
            border-radius: 0;
        }

        .table-modern {
            font-size: 0.875rem;
        }

        .table-modern th,
        .table-modern td {
            padding: 0.5rem 0.25rem;
            font-size: 0.8rem;
        }

        /* Hide less important columns on mobile */
        .table-modern th:nth-child(6),
        .table-modern td:nth-child(6) {
            display: none;
        }

        /* Make table scrollable horizontally */
        .table-responsive {
            overflow-x: auto;
        }
        
        .badge.rounded-pill {
            font-size: 0.7rem;
            padding: 0.3rem 0.6rem;
        }

    }

    /* Custom Pagination Styles */
    .pagination {
        gap: 0.5rem;
    }

    .pagination .page-item .page-link {
        border: none;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        font-weight: 500;
        color: #6c757d;
        background-color: #f8f9fa;
        transition: all 0.3s ease;
        min-width: 45px;
        text-align: center;
    }

    .pagination .page-item .page-link:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    .pagination .page-item.disabled .page-link {
        background-color: transparent;
        color: #dee2e6;
        cursor: default;
    }

    .pagination .page-item.disabled .page-link:hover {
        background-color: transparent;
        transform: none;
        box-shadow: none;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
<!-- Page Header -->
<div class="page-header">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h1 class="mb-2">
                <i class="bi bi-truck me-2"></i>
                Manajemen Distribusi Makanan
            </h1>
            <p class="mb-0 opacity-75">Kelola distribusi makanan bergizi untuk sekolah dan program 3B (Balita, Bumil, Busui)</p>
        </div>
        <div class="col-md-4 text-end">
            <div class="d-flex gap-2 justify-content-end flex-wrap">
                <div class="btn-group" role="group">
                    <a href="{{ route('distribusi.dashboard') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                    <a href="{{ route('laporan.index') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-file-earmark-bar-graph me-1"></i> Laporan
                    </a>
                </div>
                <a href="{{ route('distribusi.create') }}" class="btn btn-light btn-modern">
                    <i class="bi bi-plus-circle-fill me-2"></i>
                    Jadwalkan Distribusi
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats Overview -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stats-number">{{ $stats['total_hari_ini'] ?? '0' }}</div>
                    <div class="stats-label">Distribusi Hari Ini</div>
                    <small class="text-muted">{{ date('d M Y') }}</small>
                </div>
                <div class="stats-icon" style="background: var(--primary-color);">
                    <i class="bi bi-truck"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stats-number">{{ $stats['total_bulan_ini'] ?? '0' }}</div>
                    <div class="stats-label">Total Bulan Ini</div>
                    <small class="text-muted">{{ date('M Y') }}</small>
                </div>
                <div class="stats-icon" style="background: #28a745;">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stats-number">{{ number_format($stats['total_porsi_bulan_ini'] ?? 0) }}</div>
                    <div class="stats-label">Porsi Terdistribusi</div>
                    <small class="text-muted">Bulan ini</small>
                </div>
                <div class="stats-icon" style="background: #17a2b8;">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stats-number">{{ $stats['pending_verifikasi'] ?? '0' }}</div>
                    <div class="stats-label">Perlu Verifikasi</div>
                    <small class="text-muted">Pending review</small>
                </div>
                <div class="stats-icon" style="background: #ffc107;">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Alerts -->
@if(session('success'))
    <div class="alert alert-success alert-modern alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-modern alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Quick Actions Bar -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="alert alert-info alert-modern mb-0">
            <div class="d-flex align-items-center">
                <i class="bi bi-lightbulb me-3"></i>
                <div class="flex-grow-1">
                    <h6 class="mb-1">🚀 Aksi Cepat</h6>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('distribusi.create') }}" class="btn btn-sm btn-outline-info">
                            <i class="bi bi-plus me-1"></i> Buat Distribusi
                        </a>
                        <a href="{{ route('laporan.index') }}" class="btn btn-sm btn-outline-info">
                            <i class="bi bi-file-text me-1"></i> Lihat Laporan
                        </a>
                        <button class="btn btn-sm btn-outline-info" onclick="window.location.reload()">
                            <i class="bi bi-arrow-clockwise me-1"></i> Refresh Data
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="alert alert-success alert-modern mb-0">
            <div class="text-center">
                <h6 class="mb-1">📈 Status Sistem</h6>
                <p class="mb-1 small">Sistem distribusi berjalan normal</p>
                <span class="badge bg-success rounded-pill">Online</span>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-funnel me-2"></i>Filter & Pencarian
        </h5>
        @if(request()->hasAny(['tanggal_mulai', 'tanggal_akhir', 'jenis_sasaran', 'status', 'search']))
            <a href="{{ route('distribusi.index') }}" class="btn btn-clear-filter btn-modern btn-sm">
                <i class="bi bi-x-circle me-1"></i>Clear Filter
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('distribusi.index') }}" id="filterForm">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal Mulai</label>
                <input type="date" class="form-control search-box" name="tanggal_mulai" 
                       value="{{ request('tanggal_mulai') }}" id="tanggalMulai">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal Akhir</label>
                <input type="date" class="form-control search-box" name="tanggal_akhir" 
                       value="{{ request('tanggal_akhir') }}" id="tanggalAkhir">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Jenis Sasaran</label>
                <select class="form-select search-box" name="jenis_sasaran" id="jenisSasaran">
                    <option value="">Semua</option>
                    <option value="anak_sekolah" {{ request('jenis_sasaran') == 'anak_sekolah' ? 'selected' : '' }}>Anak Sekolah</option>
                    <option value="3b" {{ request('jenis_sasaran') == '3b' ? 'selected' : '' }}>Balita, Bumil, Busui</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Status</label>
                <select class="form-select search-box" name="status" id="status">
                    <option value="">Semua</option>
                    <option value="rencana" {{ request('status') == 'rencana' ? 'selected' : '' }}>Rencana</option>
                    <option value="dalam_perjalanan" {{ request('status') == 'dalam_perjalanan' ? 'selected' : '' }}>Dalam Perjalanan</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Pencarian</label>
                <div class="input-group">
                    <input type="text" class="form-control search-box" placeholder="Cari..." 
                           name="search" value="{{ request('search') }}" id="searchInput">
                    <button class="btn btn-outline-primary-modern" type="submit" id="searchBtn">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Filter Summary -->
        @if(request()->hasAny(['tanggal_mulai', 'tanggal_akhir', 'jenis_sasaran', 'status', 'search']))
            <div class="mt-3 pt-3 border-top">
                <small class="text-muted fw-semibold">Filter Aktif:</small>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    @if(request('tanggal_mulai'))
                        <span class="badge bg-primary rounded-pill px-3 py-2 me-1 mb-1">
                            <i class="bi bi-calendar-date me-1"></i>Dari: {{ \Carbon\Carbon::parse(request('tanggal_mulai'))->format('d/m/Y') }}
                        </span>
                    @endif
                    @if(request('tanggal_akhir'))
                        <span class="badge bg-primary rounded-pill px-3 py-2 me-1 mb-1">
                            <i class="bi bi-calendar-check me-1"></i>Sampai: {{ \Carbon\Carbon::parse(request('tanggal_akhir'))->format('d/m/Y') }}
                        </span>
                    @endif
                    @if(request('jenis_sasaran'))
                        <span class="badge bg-info rounded-pill px-3 py-2 me-1 mb-1">
                            <i class="bi bi-{{ request('jenis_sasaran') == 'anak_sekolah' ? 'mortarboard' : 'person-hearts' }} me-1"></i>
                            {{ request('jenis_sasaran') == 'anak_sekolah' ? 'Anak Sekolah' : '3B' }}
                        </span>
                    @endif
                    @if(request('status'))
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2 me-1 mb-1">
                            <i class="bi bi-flag me-1"></i>{{ ucfirst(str_replace('_', ' ', request('status'))) }}
                        </span>
                    @endif
                    @if(request('search'))
                        <span class="badge bg-secondary rounded-pill px-3 py-2 me-1 mb-1">
                            <i class="bi bi-search me-1"></i>Pencarian: "{{ request('search') }}"
                        </span>
                    @endif
                </div>
            </div>
        @endif
    </form>
</div>

<!-- Table Container -->
<div class="table-container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-table me-2"></i>Jadwal Distribusi Makanan
            </h5>
            <small class="text-muted">Kelola dan pantau distribusi makanan bergizi</small>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="text-muted small">
                <strong>{{ $distribusi->total() }}</strong> jadwal distribusi
                @if($distribusi->hasPages())
                    | Hal. {{ $distribusi->currentPage() }}/{{ $distribusi->lastPage() }}
                @endif
            </div>
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('distribusi.create') }}">
                        <i class="bi bi-plus me-2"></i>Tambah Distribusi
                    </a></li>
                    <li><a class="dropdown-item" href="{{ route('laporan.index') }}">
                        <i class="bi bi-file-text me-2"></i>Export Laporan
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="javascript:window.location.reload()">
                        <i class="bi bi-arrow-clockwise me-2"></i>Refresh Data
                    </a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th style="width: 4%">No</th>
                    <th style="width: 11%">Kode Distribusi</th>
                    <th style="width: 9%">Tanggal</th>
                    <th style="width: 10%">Sasaran</th>
                    <th style="width: 18%">Tujuan Distribusi</th>
                    <th style="width: 12%">Menu Makanan</th>
                    <th style="width: 8%">Porsi</th>
                    <th style="width: 9%">Petugas</th>
                    <th style="width: 9%">Status</th>
                    <th style="width: 10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($distribusi ?? [] as $index => $item)
                    <tr>
                        <td class="text-center">{{ ($distribusi->currentPage() - 1) * $distribusi->perPage() + $index + 1 }}</td>
                        <td>
                            <div class="fw-semibold text-primary">{{ $item->kode_distribusi ?? '-' }}</div>
                            <small class="text-muted">ID: #{{ $item->id ?? '-' }}</small>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $item->tanggal_distribusi ? \Carbon\Carbon::parse($item->tanggal_distribusi)->format('d/m/Y') : '-' }}</div>
                            <small class="text-muted">{{ $item->tanggal_distribusi ? \Carbon\Carbon::parse($item->tanggal_distribusi)->format('D') : '' }}</small>
                        </td>
                        <td>
                            @if(($item->jenis_sasaran ?? '') == 'anak_sekolah')
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-mortarboard-fill text-primary me-2"></i>
                                    <div>
                                        <div class="fw-semibold">Sekolah</div>
                                        <small class="text-muted">Anak-anak</small>
                                    </div>
                                </div>
                            @else
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-person-hearts text-info me-2"></i>
                                    <div>
                                        <div class="fw-semibold">Program 3B</div>
                                        <small class="text-muted">Balita, Bumil, Busui</small>
                                    </div>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div>
                                <div class="fw-semibold text-truncate" style="max-width: 150px;" title="{{ $item->nama_sekolah_lembaga ?? '-' }}">
                                    {{ $item->nama_sekolah_lembaga ?? '-' }}
                                </div>
                                <small class="text-muted text-truncate d-block" style="max-width: 150px;" title="{{ $item->alamat_tujuan ?? '-' }}">
                                    <i class="bi bi-geo-alt me-1"></i>{{ Str::limit($item->alamat_tujuan ?? '-', 25) }}
                                </small>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border rounded-pill px-2 py-1" 
                                  title="{{ $item->jenis_menu ?? '-' }}">
                                {{ Str::limit($item->jenis_menu ?? '-', 10) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="fw-bold text-success">{{ number_format($item->jumlah_porsi_rencana ?? 0) }}</div>
                            <small class="text-muted">porsi</small>
                        </td>
                        <td>
                            <div class="fw-semibold" title="{{ $item->petugas_distribusi ?? '-' }}">
                                {{ Str::limit($item->petugas_distribusi ?? '-', 15) }}
                            </div>
                        </td>
                        <td>
                            @php
                                $statusClass = match($item->status ?? 'rencana') {
                                    'rencana' => 'status-rencana',
                                    'dalam_perjalanan' => 'status-dalam-perjalanan', 
                                    'selesai' => 'status-selesai',
                                    default => 'status-rencana'
                                };
                            @endphp
                            <span class="badge badge-modern {{ $statusClass }}">
                                {{ ucfirst(str_replace('_',' ', $item->status ?? 'rencana')) }}
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('distribusi.show', $item->id ?? '#') }}" 
                                   class="btn-action btn-view" 
                                   title="Lihat Detail Distribusi">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                @if(($item->status ?? 'rencana') !== 'selesai')
                                    <a href="{{ route('distribusi.edit', $item->id ?? '#') }}" 
                                       class="btn-action btn-edit" 
                                       title="Edit Jadwal Distribusi">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @endif
                                @if(($item->status ?? 'rencana') === 'rencana')
                                    <button class="btn-action btn-delete" 
                                            title="Hapus Jadwal Distribusi"
                                            onclick="confirmDelete('{{ $item->kode_distribusi ?? '' }}', {{ $item->id ?? 0 }})">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                @endif
                                <div class="btn-group dropstart">
                                    <button class="btn-action btn-secondary dropdown-toggle" 
                                            data-bs-toggle="dropdown" 
                                            title="Aksi Lainnya" 
                                            style="background: #6c757d;">
                                        <i class="bi bi-three-dots"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('distribusi.show', $item->id ?? '#') }}">
                                            <i class="bi bi-info-circle me-2"></i>Detail Lengkap
                                        </a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item text-primary" href="#" onclick="copyKode('{{ $item->kode_distribusi ?? '' }}')">
                                            <i class="bi bi-clipboard me-2"></i>Salin Kode
                                        </a></li>
                                    </ul>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center">
                                <i class="bi bi-truck display-1 text-muted mb-3"></i>
                                <h5 class="text-muted">
                                    @if(request()->hasAny(['tanggal_mulai', 'tanggal_akhir', 'jenis_sasaran', 'status', 'search']))
                                        📭 Tidak Ada Jadwal Distribusi Sesuai Filter
                                    @else
                                        🚚 Belum Ada Jadwal Distribusi
                                    @endif
                                </h5>
                                <p class="text-muted mb-3">
                                    @if(request()->hasAny(['tanggal_mulai', 'tanggal_akhir', 'jenis_sasaran', 'status', 'search']))
                                        Coba ubah kriteria pencarian atau hapus filter untuk melihat semua jadwal distribusi
                                    @else
                                        Mulai dengan membuat jadwal distribusi makanan bergizi untuk sekolah atau program 3B
                                    @endif
                                </p>
                                <div class="d-flex gap-2 flex-wrap justify-content-center">
                                    @if(request()->hasAny(['tanggal_mulai', 'tanggal_akhir', 'jenis_sasaran', 'status', 'search']))
                                        <a href="{{ route('distribusi.index') }}" class="btn btn-secondary-modern">
                                            <i class="bi bi-arrow-clockwise me-2"></i>Reset Filter
                                        </a>
                                    @endif
                                    <a href="{{ route('distribusi.create') }}" class="btn btn-primary-modern">
                                        <i class="bi bi-plus-circle-fill me-2"></i>Buat Jadwal Distribusi
                                    </a>
                                    <a href="{{ route('laporan.index') }}" class="btn btn-outline-primary">
                                        <i class="bi bi-file-text me-2"></i>Lihat Laporan
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($distribusi->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
            <div class="text-muted small">
                Menampilkan {{ $distribusi->firstItem() }} sampai {{ $distribusi->lastItem() }} dari {{ $distribusi->total() }} data
            </div>
            {{ $distribusi->withQueryString()->links('custom.simple-pagination') }}
        </div>
    @endif
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: var(--primary-gradient); color: white;">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Konfirmasi Penghapusan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-3">
                    <i class="bi bi-trash-fill text-danger" style="font-size: 3rem;"></i>
                </div>
                <p class="text-center mb-3">Apakah Anda yakin ingin menghapus distribusi dengan kode:</p>
                <div class="text-center mb-3">
                    <span class="badge bg-primary fs-6 p-2" id="deleteCode"></span>
                </div>
                <div class="alert alert-warning border-0">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill text-warning me-2 fs-5"></i>
                        <div>
                            <strong>Peringatan!</strong><br>
                            <small>Data yang sudah dihapus tidak dapat dikembalikan. Pastikan Anda benar-benar ingin menghapus data ini.</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary btn-modern" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-2"></i>Batal
                </button>
                <form method="POST" id="deleteForm" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-modern">
                        <i class="bi bi-trash me-2"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- PDF Loading Modal -->
<div class="modal fade" id="pdfLoadingModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <h5 class="mb-2">Sedang Menyiapkan PDF</h5>
                <p class="text-muted mb-0">Harap tunggu, laporan sedang dibuat...</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Fungsi konfirmasi hapus
    function confirmDelete(kodeDistribusi, id) {
        document.getElementById('deleteCode').textContent = kodeDistribusi;
        document.getElementById('deleteForm').action = `{{ url('distribusi') }}/${id}`;
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }

    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterForm');
        const searchBtn = document.getElementById('searchBtn');
        let isSubmitting = false;

        // Simple delete form handler
        const deleteForm = document.getElementById('deleteForm');
        if (deleteForm) {
            deleteForm.addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn.disabled) {
                    e.preventDefault();
                    return false;
                }
                submitBtn.disabled = true;
                submitBtn.innerHTML = 'Menghapus...';
            });
        }
        
        // Simple form submit
        function submitFilter() {
            if (isSubmitting) return;
            isSubmitting = true;
            filterForm.submit();
        }

        // Auto-submit form when date filters change
        const tanggalMulai = document.getElementById('tanggalMulai');
        const tanggalAkhir = document.getElementById('tanggalAkhir');
        
        if (tanggalMulai) {
            tanggalMulai.addEventListener('change', function() {
                const mulaiVal = this.value;
                const akhirVal = tanggalAkhir ? tanggalAkhir.value : '';
                
                if (mulaiVal) {
                    // Jika ada tanggal akhir, validasi
                    if (akhirVal && new Date(mulaiVal) > new Date(akhirVal)) {
                        alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir');
                        this.value = '';
                        return;
                    }
                    
                    // Submit jika valid atau tidak ada tanggal akhir
                    setTimeout(submitFilter, 300);
                }
            });
        }
        
        if (tanggalAkhir) {
            tanggalAkhir.addEventListener('change', function() {
                const akhirVal = this.value;
                const mulaiVal = tanggalMulai ? tanggalMulai.value : '';
                
                if (akhirVal) {
                    // Jika ada tanggal mulai, validasi
                    if (mulaiVal && new Date(mulaiVal) > new Date(akhirVal)) {
                        alert('Tanggal akhir tidak boleh lebih kecil dari tanggal mulai');
                        this.value = '';
                        return;
                    }
                    
                    // Submit jika valid atau tidak ada tanggal mulai
                    setTimeout(submitFilter, 300);
                }
            });
        }

        // Auto-submit when select filters change
        const jenisSasaran = document.getElementById('jenisSasaran');
        const status = document.getElementById('status');
        
        if (jenisSasaran) {
            jenisSasaran.addEventListener('change', function() {
                setTimeout(submitFilter, 300);
            });
        }
        
        if (status) {
            status.addEventListener('change', function() {
                setTimeout(submitFilter, 300);
            });
        }

        // Search dengan debounce untuk menghindari terlalu banyak request
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            let searchTimeout;
            
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const searchValue = this.value.trim();
                
                searchTimeout = setTimeout(() => {
                    // Submit jika ada nilai 3+ karakter atau kosong (untuk clear search)
                    if (searchValue.length >= 3 || searchValue.length === 0) {
                        submitFilter();
                    }
                }, 800); // Delay 800ms
            });
            
            // Submit saat Enter ditekan
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    clearTimeout(searchTimeout);
                    submitFilter();
                }
            });
        }

        // Prevent multiple form submissions
        if (filterForm) {
            filterForm.addEventListener('submit', function(e) {
                if (isSubmitting) {
                    e.preventDefault();
                    return false;
                }
                isSubmitting = true;
            });
        }

        // Reset submitting state on page load
        window.addEventListener('pageshow', function() {
            isSubmitting = false;
            if (searchBtn) {
                searchBtn.disabled = false;
                searchBtn.innerHTML = '<i class="bi bi-search"></i>';
            }
        });

        // Simple auto-dismiss alerts
        const alerts = document.querySelectorAll('.alert-dismissible');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.display = 'none';
            }, 5000);
        });

        // Handle clear filter button
        const clearFilterBtn = document.querySelector('.btn-clear-filter');
        if (clearFilterBtn) {
            clearFilterBtn.addEventListener('click', function(e) {
                e.preventDefault();
                // Redirect to clean URL
                window.location.href = '{{ route("distribusi.index") }}';
            });
        }

    });

    // Function untuk copy kode distribusi
    function copyKode(kode) {
        navigator.clipboard.writeText(kode).then(function() {
            // Show success notification
            const toast = document.createElement('div');
            toast.className = 'toast align-items-center text-white bg-success border-0 position-fixed';
            toast.style.top = '20px';
            toast.style.right = '20px';
            toast.style.zIndex = '9999';
            toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi bi-check-circle me-2"></i>
                        Kode distribusi "${kode}" berhasil disalin!
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            `;
            
            document.body.appendChild(toast);
            const bsToast = new bootstrap.Toast(toast);
            bsToast.show();
            
            // Remove toast after it's hidden
            toast.addEventListener('hidden.bs.toast', function() {
                toast.remove();
            });
            
        }).catch(function(err) {
            console.error('Failed to copy: ', err);
            alert('Gagal menyalin kode distribusi');
        });
    }

    // Enhanced table interactions
    document.addEventListener('DOMContentLoaded', function() {
        // Add hover effects to table rows
        const tableRows = document.querySelectorAll('.table-modern tbody tr');
        tableRows.forEach(row => {
            if (!row.querySelector('td[colspan]')) { // Skip empty state row
                row.addEventListener('mouseenter', function() {
                    this.style.backgroundColor = '#f8f9fa';
                    this.style.transform = 'scale(1.01)';
                    this.style.transition = 'all 0.2s ease';
                });
                
                row.addEventListener('mouseleave', function() {
                    this.style.backgroundColor = '';
                    this.style.transform = '';
                });
            }
        });

        // Auto refresh data setiap 5 menit (opsional)
        // setInterval(() => {
        //     if (!document.hidden) {
        //         window.location.reload();
        //     }
        // }, 300000); // 5 menit
    });

</script>
@endpush