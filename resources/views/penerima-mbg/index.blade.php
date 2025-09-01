@extends('layouts.app')

@section('title', 'Data Penerima MBG')
@section('page-title', 'Data Penerima MBG')

@push('styles')
<style>
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --success-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    --danger-gradient: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
    --card-shadow: 0 5px 20px rgba(0,0,0,0.08);
    --border-radius: 15px;
    --transition: all 0.3s ease;
}

/* Page Header */
.page-header {
    background: var(--primary-gradient);
    color: white;
    padding: 30px;
    border-radius: var(--border-radius);
    margin-bottom: 2rem;
    box-shadow: var(--card-shadow);
    position: relative;
    overflow: hidden;
}

.page-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%);
    pointer-events: none;
}

.page-header h1 {
    font-size: 2.2rem;
    font-weight: 700;
    margin: 0;
}

.page-header .btn {
    border-radius: 12px;
    font-weight: 500;
    padding: 12px 24px;
    transition: var(--transition);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.page-header .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

/* Statistics Cards */
.stats-card {
    border-radius: var(--border-radius);
    box-shadow: var(--card-shadow);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
    border: none;
}

.stats-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%);
    pointer-events: none;
}

.stats-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
}

.stats-icon {
    width: 60px;
    height: 60px;
    background: rgba(255,255,255,0.25);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(15px);
}

.today-card {
    background: var(--primary-gradient);
}

.monthly-card {
    background: var(--success-gradient);
}

.pending-card {
    background: var(--warning-gradient);
}

/* Cards */
.custom-card {
    background: white;
    border-radius: var(--border-radius);
    box-shadow: var(--card-shadow);
    border: none;
    margin-bottom: 1rem;
    transition: var(--transition);
}

.custom-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

.custom-card-header {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.05) 100%);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(102, 126, 234, 0.1);
    padding: 1.5rem 2rem;
    border-radius: var(--border-radius) var(--border-radius) 0 0;
    font-weight: 600;
    color: #495057;
}

.main-card-header {
    background: var(--primary-gradient);
    color: white;
    border: none;
}

.main-card-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%);
    pointer-events: none;
}

    /* Buttons */
    .btn-primary-custom {
        background: var(--primary-color);
        border: 1px solid var(--primary-color);
        color: white;
        border-radius: var(--border-radius);
        padding: 0.5rem 1rem;
        font-weight: 500;
        transition: all 0.15s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-primary-custom:hover {
        background: var(--primary-dark);
        border-color: var(--primary-dark);
        color: white;
        text-decoration: none;
    }

    .btn-outline-custom {
        border: 1px solid var(--primary-color);
        color: var(--primary-color);
        background: transparent;
        border-radius: var(--border-radius);
        padding: 0.5rem 1rem;
        font-weight: 500;
        transition: all 0.15s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-outline-custom:hover {
        background: var(--primary-color);
        color: white;
        text-decoration: none;
    }

    /* Status Badges */
    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-block;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fbbf24;
    }

    .status-terverifikasi {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #34d399;
    }

    .status-ditolak {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #f87171;
    }

    /* Table */
    .table-custom {
        margin: 0;
        width: 100%;
    }

    .table-custom thead th {
        background: var(--gray-50);
        border-bottom: 2px solid var(--gray-200);
        font-weight: 600;
        color: var(--gray-800);
        padding: 1rem 0.75rem;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.025em;
        white-space: nowrap;
    }

    .table-custom tbody td {
        padding: 1rem 0.75rem;
        border-bottom: 1px solid var(--gray-100);
        vertical-align: middle;
    }

    .table-custom tbody tr:hover {
        background-color: var(--gray-50);
    }

    /* Form Controls */
    .form-control, .form-select {
        border: 1px solid var(--gray-200);
        border-radius: var(--border-radius);
        padding: 0.5rem 0.75rem;
        transition: border-color 0.15s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 2px rgb(79 70 229 / 0.1);
        outline: none;
    }

    /* Action Buttons */
    .action-buttons .btn {
        margin: 1px;
        border-radius: var(--border-radius);
        font-size: 0.8rem;
        padding: 0.375rem 0.5rem;
    }

    /* Photo Preview */
    .photo-preview {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 6px;
        border: 2px solid var(--gray-200);
        cursor: pointer;
        transition: transform 0.15s ease;
    }

    .photo-preview:hover {
        border-color: var(--primary-color);
        transform: scale(1.05);
    }

    /* Empty State */
    .empty-state {
        padding: 4rem 2rem;
        text-align: center;
        color: var(--gray-600);
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
        color: var(--gray-600);
    }

    /* Modal */
    .custom-modal .modal-header {
        background: var(--primary-color);
        color: white;
        border: none;
        border-radius: var(--border-radius-lg) var(--border-radius-lg) 0 0;
    }

    .custom-modal .modal-content {
        border-radius: var(--border-radius-lg);
        box-shadow: var(--shadow-lg);
        border: none;
    }

    /* Notification */
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        opacity: 0;
        transform: translateX(100%);
        transition: all 0.3s ease;
    }

    .notification.show {
        opacity: 1;
        transform: translateX(0);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .stats-card {
            margin-bottom: 1rem;
            padding: 1.25rem;
            min-height: 100px;
        }
        
        .stats-number {
            font-size: 1.75rem;
        }
        
        .stats-icon {
            font-size: 2rem;
        }
        
        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 0.25rem;
        }
        
        .action-buttons .btn {
            flex: 1;
            min-width: auto;
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }
        
        .table-custom tbody td {
            font-size: 0.875rem;
            padding: 0.75rem 0.5rem;
        }
    }

    /* Loading Button */
    .btn-loading {
        pointer-events: none;
        opacity: 0.7;
    }

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInLeft {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.fade-in-up {
    animation: fadeInUp 0.6s ease-out;
}

.stats-card {
    animation: fadeInUp 0.6s ease-out;
}

.custom-card {
    animation: fadeInLeft 0.6s ease-out;
}

.stats-card:nth-child(1) { animation-delay: 0.1s; }
.stats-card:nth-child(2) { animation-delay: 0.2s; }
.stats-card:nth-child(3) { animation-delay: 0.3s; }

/* Enhanced Responsive */
@media (max-width: 768px) {
    .page-header h1 {
        font-size: 1.8rem;
    }
    
    .page-header .btn {
        padding: 10px 20px;
    }
    
    .stats-icon {
        width: 50px;
        height: 50px;
        font-size: 1.5rem;
    }
    
    .custom-card-header {
        padding: 1rem 1.5rem;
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
    background: var(--primary-gradient);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.pagination .page-item.active .page-link {
    background: var(--primary-gradient);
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
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Error!</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Page Header -->
    <div class="page-header fade-in-up mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="mb-2">
                    <i class="bi bi-people-fill me-3"></i>
                    Data Penerima MBG
                </h1>
                <p class="mb-0 opacity-75">Kelola data penerimaan dan verifikasi makanan bergizi gratis (MBG)</p>
            </div>
            <div class="col-md-4 text-end">
                <div class="d-flex gap-2 justify-content-end flex-wrap">
                    <a href="{{ route('laporan.index') }}" class="btn btn-outline-light">
                        <i class="bi bi-file-earmark-bar-graph me-1"></i>
                        Laporan
                    </a>
                    <a href="{{ route('penerima-mbg.create') }}" class="btn btn-light">
                        <i class="bi bi-plus-circle me-2"></i>
                        Tambah Penerimaan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-lg-4 col-md-6">
            <div class="stats-card today-card">
                <div class="card-body text-white d-flex align-items-center">
                    <div class="stats-icon me-3">
                        <i class="bi bi-calendar-check fs-2"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">{{ number_format($stats['total_hari_ini']) }}</h3>
                        <p class="mb-0 opacity-75">Penerimaan Hari Ini</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="stats-card monthly-card">
                <div class="card-body text-white d-flex align-items-center">
                    <div class="stats-icon me-3">
                        <i class="bi bi-calendar-month fs-2"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">{{ number_format($stats['total_bulan_ini']) }}</h3>
                        <p class="mb-0 opacity-75">Penerimaan Bulan Ini</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="stats-card pending-card">
                <div class="card-body text-white d-flex align-items-center">
                    <div class="stats-icon me-3">
                        <i class="bi bi-hourglass-split fs-2"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">{{ number_format($stats['pending_verifikasi']) }}</h3>
                        <p class="mb-0 opacity-75">Pending Verifikasi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Card -->
    <div class="custom-card">
        <div class="custom-card-header">
            <i class="bi bi-funnel me-2"></i>
            Filter & Pencarian Data
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-calendar-date me-1"></i>Tanggal Mulai
                    </label>
                    <input type="date" name="tanggal_mulai" class="form-control" 
                           value="{{ request('tanggal_mulai') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-calendar-date me-1"></i>Tanggal Akhir
                    </label>
                    <input type="date" name="tanggal_akhir" class="form-control" 
                           value="{{ request('tanggal_akhir') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-check-circle me-1"></i>Status Verifikasi
                    </label>
                    <select name="status_verifikasi" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status_verifikasi') == 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>
                        <option value="terverifikasi" {{ request('status_verifikasi') == 'terverifikasi' ? 'selected' : '' }}>
                            Terverifikasi
                        </option>
                        <option value="ditolak" {{ request('status_verifikasi') == 'ditolak' ? 'selected' : '' }}>
                            Ditolak
                        </option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-search me-1"></i>Pencarian
                    </label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Kode, nama, atau lembaga..." 
                               value="{{ request('search') }}">
                        <button class="btn btn-primary-custom" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </form>
            
            <div class="mt-3 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                <a href="{{ route('penerima-mbg.index') }}" class="btn btn-outline-custom btn-sm">
                    <i class="bi bi-arrow-clockwise me-1"></i>Reset Filter
                </a>
                
                <a href="{{ route('penerima-mbg.create') }}" class="btn btn-primary-custom btn-sm">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Data
                </a>
            </div>
        </div>
    </div>

    <!-- Main Data Table -->
    <div class="custom-card">
        <div class="custom-card-header main-card-header">
            <h5 class="mb-0">
                <i class="bi bi-table me-2"></i>
                Data Penerimaan MBG
                @if($penerimaan->count() > 0 && request()->hasAny(['search', 'status_verifikasi', 'tanggal_mulai', 'tanggal_akhir']))
                    <span class="badge bg-light text-dark ms-2" style="font-size: 0.7rem;">
                        {{ $penerimaan->total() }} hasil ditemukan
                    </span>
                @endif
            </h5>
        </div>
        
        @if($penerimaan->count() > 0)
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Kode & Distribusi</th>
                            <th>Data Penerima</th>
                            <th>Waktu & Lokasi</th>
                            <th>Lembaga</th>
                            <th>Status</th>
                            <th>Foto</th>
                            <th width="80px">Catatan</th>
                            <th width="120px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($penerimaan as $item)
                            <tr>
                                <td>
                                    <div class="fw-bold text-success mb-1">{{ $item->kode_penerimaan }}</div>
                                    <div class="small text-muted">
                                        <i class="bi bi-link-45deg me-1"></i>{{ $item->kode_distribusi }}
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark mb-1">{{ $item->nama_penerima }}</div>
                                    <div class="small text-muted mb-1">{{ $item->jabatan_penerima }}</div>
                                    <div class="small text-info">
                                        <i class="bi bi-person me-1"></i>{{ $item->petugas_distribusi }}
                                    </div>
                                </td>
                                <td>
                                    <div class="mb-1">
                                        <i class="bi bi-calendar3 me-1 text-primary"></i>
                                        <strong>{{ $item->tanggal_penerimaan_formatted }}</strong>
                                    </div>
                                    <div class="mb-1">
                                        <i class="bi bi-clock me-1 text-info"></i>
                                        {{ $item->waktu_penerimaan_formatted }}
                                    </div>
                                    <div class="small text-muted">
                                        <i class="bi bi-geo-alt me-1 text-danger"></i>
                                        {{ Str::limit($item->lokasi_penerimaan, 25) }}
                                    </div>
                                </td>
                                <td>
                                    @if($item->distribusi)
                                        <div class="fw-bold text-dark mb-1">
                                            {{ Str::limit($item->distribusi->nama_sekolah_lembaga, 30) }}
                                        </div>
                                        @if(isset($item->distribusi->jenis_sasaran))
                                            <span class="badge {{ $item->distribusi->jenis_sasaran == 'anak_sekolah' ? 'bg-info' : 'bg-success' }} mb-1">
                                                {{ $item->distribusi->jenis_sasaran == 'anak_sekolah' ? 'Anak Sekolah' : '3B' }}
                                            </span>
                                        @endif
                                        @if(isset($item->distribusi->jenis_menu))
                                            <div class="small text-muted">{{ $item->distribusi->jenis_menu }}</div>
                                        @endif
                                    @else
                                        <span class="text-muted small">Data distribusi tidak ditemukan</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="status-badge status-{{ $item->status_verifikasi }}">
                                        @switch($item->status_verifikasi)
                                            @case('pending')
                                                <i class="bi bi-hourglass-split me-1"></i>Pending
                                                @break
                                            @case('terverifikasi')
                                                <i class="bi bi-check-circle me-1"></i>Verified
                                                @break
                                            @case('ditolak')
                                                <i class="bi bi-x-circle me-1"></i>Ditolak
                                                @break
                                        @endswitch
                                    </span>
                                    
                                    @if($item->verified_at)
                                        <div class="small text-muted mt-1">
                                            {{ $item->verified_at->format('d/m/Y H:i') }}
                                        </div>
                                        @if($item->verifikator)
                                            <div class="small text-muted">
                                                by {{ $item->verifikator->name }}
                                            </div>
                                        @endif
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($item->hasFoto())
                                        <img src="{{ $item->foto_penerimaan_url }}" 
                                             alt="Foto Penerimaan" 
                                             class="photo-preview"
                                             onclick="showPhotoModal('{{ $item->foto_penerimaan_url }}', '{{ $item->kode_penerimaan }}')"
                                             title="Klik untuk memperbesar">
                                    @else
                                        <i class="bi bi-image text-muted" title="Tidak ada foto"></i>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($item->catatan_penerima)
                                        <button type="button" class="btn btn-outline-info btn-sm" 
                                                data-bs-toggle="popover" 
                                                data-bs-placement="left" 
                                                data-bs-content="{{ $item->catatan_penerima }}"
                                                title="Catatan Penerima">
                                            <i class="bi bi-chat-text"></i>
                                        </button>
                                    @else
                                        <i class="bi bi-dash-circle text-muted" title="Tidak ada catatan"></i>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('penerima-mbg.show', $item->id) }}" 
                                           class="btn btn-outline-info btn-sm" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        
                                        @if($item->canBeVerified())
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-outline-success dropdown-toggle btn-sm" 
                                                        data-bs-toggle="dropdown" title="Verifikasi">
                                                    <i class="bi bi-check-square"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <form action="{{ route('penerima-mbg.verifikasi', $item->id) }}" 
                                                              method="POST" class="d-inline verification-form">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status_verifikasi" value="terverifikasi">
                                                            <button type="submit" class="dropdown-item text-success">
                                                                <i class="bi bi-check-circle me-2"></i>Verifikasi
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <button type="button" class="dropdown-item text-danger" 
                                                                onclick="showRejectModal({{ $item->id }})">
                                                            <i class="bi bi-x-circle me-2"></i>Tolak
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                        @endif
                                        
                                        @if($item->canBeEdited())
                                            <a href="{{ route('penerima-mbg.edit', $item->id) }}" 
                                               class="btn btn-outline-primary btn-sm" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endif
                                        
                                        @if($item->canBeDeleted())
                                            <button type="button" class="btn btn-outline-danger btn-sm" 
                                                    onclick="deletePenerimaan({{ $item->id }})" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        @endif

                                        @if($item->hasFoto())
                                            <a href="{{ route('penerima-mbg.download-foto', $item->id) }}" 
                                               class="btn btn-outline-secondary btn-sm" title="Download Foto">
                                                <i class="bi bi-download"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="card-footer bg-light">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                    <div class="text-muted mb-2 mb-md-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Menampilkan <strong>{{ $penerimaan->firstItem() }}</strong> - 
                        <strong>{{ $penerimaan->lastItem() }}</strong> 
                        dari <strong>{{ $penerimaan->total() }}</strong> data
                    </div>
                    <nav aria-label="Pagination">
                        {{ $penerimaan->appends(request()->query())->links('custom.simple-pagination') }}
                    </nav>
                </div>
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-clipboard-x"></i>
                <h5 class="text-muted">Tidak Ada Data Penerimaan</h5>
                <p class="text-muted mb-4">
                    @if(request()->hasAny(['search', 'status_verifikasi', 'tanggal_mulai', 'tanggal_akhir']))
                        Data dengan kriteria pencarian tidak ditemukan. Coba ubah filter atau kata kunci pencarian.
                    @else
                        Belum ada data penerimaan MBG yang tercatat dalam sistem.
                    @endif
                </p>
                <div class="d-flex justify-content-center gap-2">
                    @if(request()->hasAny(['search', 'status_verifikasi', 'tanggal_mulai', 'tanggal_akhir']))
                        <a href="{{ route('penerima-mbg.index') }}" class="btn btn-outline-custom">
                            <i class="bi bi-arrow-clockwise me-1"></i>Reset Filter
                        </a>
                    @endif
                    <a href="{{ route('penerima-mbg.create') }}" class="btn btn-primary-custom">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Data Penerimaan
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Photo Modal -->
<div class="modal fade custom-modal" id="photoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-image me-2"></i>Foto Penerimaan - <span id="photoModalTitle"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="photoModalImage" src="" alt="Foto Penerimaan" class="img-fluid">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x me-1"></i>Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade custom-modal" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-x-circle me-2"></i>Tolak Verifikasi
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <input type="hidden" name="status_verifikasi" value="ditolak">
                    <div class="mb-3">
                        <label for="keterangan_verifikasi" class="form-label fw-semibold">
                            Alasan Penolakan <span class="text-danger">*</span>
                        </label>
                        <textarea name="keterangan_verifikasi" id="keterangan_verifikasi" 
                                  class="form-control" rows="4" 
                                  placeholder="Jelaskan alasan mengapa data ini ditolak..."
                                  required></textarea>
                    </div>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Perhatian:</strong> Data yang ditolak dapat diperbaiki dan diajukan ulang.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle me-1"></i>Tolak Verifikasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade custom-modal" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-trash me-2"></i>Konfirmasi Hapus Data
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
                </div>
                <h6 class="text-center mb-3">Apakah Anda yakin ingin menghapus data penerimaan ini?</h6>
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Perhatian:</strong> Data yang dihapus tidak dapat dikembalikan dan akan mengubah status distribusi kembali ke "dalam_perjalanan".
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x me-1"></i>Batal
                </button>
                <form id="deleteForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Hapus Data
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Global variables
let isProcessing = false;

document.addEventListener('DOMContentLoaded', function() {
    console.log('Initializing MBG Penerima Index...');
    
    // Initialize components
    initializeBootstrapComponents();
    initializeFormHandlers();
    showNotifications();
    
    console.log('MBG Penerima Index initialized successfully');
});

function initializeBootstrapComponents() {
    // Initialize popovers
    const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
    popoverTriggerList.forEach(function (popoverTriggerEl) {
        new bootstrap.Popover(popoverTriggerEl, {
            html: true,
            trigger: 'hover focus',
            container: 'body'
        });
    });

    // Initialize tooltips
    const tooltipTriggerList = document.querySelectorAll('[title]');
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
        new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

function initializeFormHandlers() {
    // Handle verification forms
    document.querySelectorAll('.verification-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            if (isProcessing) {
                e.preventDefault();
                return false;
            }
            
            if (!confirm('Apakah Anda yakin ingin memverifikasi data ini?')) {
                e.preventDefault();
                return false;
            }
            
            isProcessing = true;
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.classList.add('btn-loading');
            }
        });
    });

    // Handle reject form
    const rejectForm = document.getElementById('rejectForm');
    if (rejectForm) {
        rejectForm.addEventListener('submit', function(e) {
            if (isProcessing) {
                e.preventDefault();
                return false;
            }
            
            const textarea = document.getElementById('keterangan_verifikasi');
            if (!textarea.value.trim()) {
                e.preventDefault();
                showErrorNotification('Alasan penolakan harus diisi');
                textarea.focus();
                return false;
            }
            
            isProcessing = true;
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
            }
        });
    }

    // Handle delete form
    const deleteForm = document.getElementById('deleteForm');
    if (deleteForm) {
        deleteForm.addEventListener('submit', function(e) {
            if (isProcessing) {
                e.preventDefault();
                return false;
            }
            
            isProcessing = true;
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menghapus...';
            }
        });
    }
}

function showNotifications() {
    @if(session('success'))
        showSuccessNotification('{{ addslashes(session('success')) }}');
    @endif

    @if(session('error'))
        showErrorNotification('{{ addslashes(session('error')) }}');
    @endif
}

// Modal functions
function showRejectModal(id) {
    if (isProcessing) return;
    
    const form = document.getElementById('rejectForm');
    const textarea = document.getElementById('keterangan_verifikasi');
    
    if (!form || !id) {
        showErrorNotification('Terjadi kesalahan sistem');
        return;
    }
    
    form.action = '{{ url("penerima-mbg") }}/' + id + '/verifikasi';
    textarea.value = '';
    
    const modal = new bootstrap.Modal(document.getElementById('rejectModal'));
    modal.show();
    
    document.getElementById('rejectModal').addEventListener('shown.bs.modal', function() {
        textarea.focus();
    }, { once: true });
}

function deletePenerimaan(id) {
    if (isProcessing) return;
    
    const form = document.getElementById('deleteForm');
    
    if (!form || !id) {
        showErrorNotification('Terjadi kesalahan sistem');
        return;
    }
    
    form.action = '{{ url("penerima-mbg") }}/' + id;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

function showPhotoModal(imageUrl, kode) {
    const modal = document.getElementById('photoModal');
    const modalImage = document.getElementById('photoModalImage');
    const modalTitle = document.getElementById('photoModalTitle');
    
    if (modal && modalImage && modalTitle) {
        modalImage.src = imageUrl;
        modalTitle.textContent = kode;
        
        const modalInstance = new bootstrap.Modal(modal);
        modalInstance.show();
    }
}

// Notification functions
function showSuccessNotification(message) {
    showNotification(message, 'success');
}

function showErrorNotification(message) {
    showNotification(message, 'danger');
}

function showNotification(message, type) {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());
    
    const notification = document.createElement('div');
    notification.className = 'notification';
    notification.innerHTML = `
        <div class="alert alert-${type} alert-dismissible shadow">
            <i class="bi ${type === 'success' ? 'bi-check-circle' : 'bi-x-circle'} me-2"></i>
            ${message}
            <button type="button" class="btn-close" onclick="this.closest('.notification').remove()"></button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Show notification
    setTimeout(() => notification.classList.add('show'), 100);
    
    // Auto hide after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
}

// Reset processing state on page unload
window.addEventListener('beforeunload', function() {
    isProcessing = false;
});

// Expose functions globally
window.showRejectModal = showRejectModal;
window.deletePenerimaan = deletePenerimaan;
window.showPhotoModal = showPhotoModal;
</script>
@endpush