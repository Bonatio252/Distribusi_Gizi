@extends('layouts.app')

@section('title', 'Detail Penerima MBG - ' . $penerimaan->kode_penerimaan)
@section('page-title', 'Detail Penerima MBG')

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
    padding: 40px;
    border-radius: var(--border-radius);
    box-shadow: var(--card-shadow);
    position: relative;
    overflow: hidden;
    margin-bottom: 2rem;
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
    font-size: 2.5rem;
    font-weight: 700;
    margin: 0;
}

.reception-icon {
    width: 80px;
    height: 80px;
    background: rgba(255,255,255,0.2);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(15px);
    font-size: 2.5rem;
}

.status-badges {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.status-badge {
    background: rgba(255,255,255,0.2);
    border: 1px solid rgba(255,255,255,0.3);
    backdrop-filter: blur(10px);
    color: white;
    padding: 8px 16px;
    border-radius: 10px;
    font-weight: 500;
    font-size: 0.9rem;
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

/* Cards */
.custom-card {
    background: white;
    border-radius: var(--border-radius);
    box-shadow: var(--card-shadow);
    border: none;
    margin-bottom: 1.5rem;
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

.gradient-card-header {
    background: var(--primary-gradient);
    color: white;
    border: none;
}

.gradient-card-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%);
    pointer-events: none;
}

.success-card-header {
    background: var(--success-gradient);
    color: white;
    border: none;
}

.warning-card-header {
    background: var(--warning-gradient);
    color: white;
    border: none;
}

.danger-card-header {
    background: var(--danger-gradient);
    color: white;
    border: none;
}

    /* Status Badges */
    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
        border: 2px solid #fbbf24;
    }

    .status-terverifikasi {
        background: #d1fae5;
        color: #065f46;
        border: 2px solid #34d399;
    }

    .status-ditolak {
        background: #fee2e2;
        color: #991b1b;
        border: 2px solid #f87171;
    }

    /* Buttons */
    .btn-primary-custom {
        background: var(--primary-color);
        border: 1px solid var(--primary-color);
        color: white;
        border-radius: var(--border-radius);
        padding: 0.5rem 1rem;
        font-weight: 500;
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-primary-custom:hover {
        background: var(--primary-dark);
        border-color: var(--primary-dark);
        color: white;
        transform: translateY(-1px);
        text-decoration: none;
    }

    .btn-outline-custom {
        border: 1px solid var(--primary-color);
        color: var(--primary-color);
        background: transparent;
        border-radius: var(--border-radius);
        padding: 0.5rem 1rem;
        font-weight: 500;
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-outline-custom:hover {
        background: var(--primary-color);
        color: white;
        text-decoration: none;
    }

    /* Info Rows */
    .info-row {
        padding: 1rem 0;
        border-bottom: 1px solid var(--gray-100);
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-icon {
        width: 40px;
        height: 40px;
        background: var(--gray-100);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-color);
        flex-shrink: 0;
        font-size: 1.1rem;
    }

    .info-content {
        flex: 1;
    }

    .info-label {
        font-weight: 600;
        color: var(--gray-800);
        margin-bottom: 0.25rem;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }

    .info-value {
        color: var(--gray-600);
        font-size: 0.95rem;
        line-height: 1.4;
    }

    /* Photo Section */
    .photo-container {
        max-width: 300px;
        margin: 0 auto;
    }

    .photo-preview {
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-md);
        cursor: pointer;
        transition: transform 0.2s ease;
    }

    .photo-preview:hover {
        transform: scale(1.02);
    }

    .no-photo {
        width: 100%;
        height: 250px;
        background: var(--gray-100);
        border: 2px dashed var(--gray-200);
        border-radius: var(--border-radius);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: var(--gray-600);
    }

    .no-photo i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    /* Action Section */
    .action-section {
        background: var(--gray-50);
        border-radius: var(--border-radius-lg);
        padding: 1.5rem;
        margin-top: 2rem;
    }

    /* Timeline */
    .timeline {
        position: relative;
        padding-left: 2rem;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: var(--gray-200);
    }

    .timeline-item {
        position: relative;
        margin-bottom: 2rem;
        padding-left: 1rem;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -23px;
        top: 5px;
        width: 12px;
        height: 12px;
        background: var(--primary-color);
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 0 0 2px var(--primary-color);
    }

    .timeline-time {
        font-size: 0.75rem;
        color: var(--gray-600);
        font-weight: 500;
    }

    .timeline-content {
        margin-top: 0.25rem;
    }

    /* Alert Styles */
    .alert-custom {
        border-radius: var(--border-radius);
        border: none;
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
    }

    .alert-info-custom {
        background: #e0f2fe;
        color: #0277bd;
        border-left: 4px solid #0288d1;
    }

    .alert-warning-custom {
        background: #fff3e0;
        color: #ef6c00;
        border-left: 4px solid #ff9800;
    }

    .alert-danger-custom {
        background: #ffebee;
        color: #c62828;
        border-left: 4px solid #f44336;
    }

    .alert-success-custom {
        background: #e8f5e8;
        color: #2e7d32;
        border-left: 4px solid #4caf50;
    }

    /* Modal Enhancements */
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

    /* Loading Button */
    .btn-loading {
        pointer-events: none;
        opacity: 0.7;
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
        .detail-header {
            padding: 1.5rem 0;
            margin-bottom: 1.5rem;
        }
        
        .info-row {
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .info-icon {
            align-self: flex-start;
        }
        
        .action-section {
            padding: 1rem;
        }
        
        .btn-group-vertical .btn {
            margin-bottom: 0.5rem;
        }
        
        .timeline {
            padding-left: 1.5rem;
        }
        
        .timeline-item::before {
            left: -18px;
        }
    }

    /* Animation */
    .fade-in {
        animation: fadeIn 0.3s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="detail-header fade-in">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center mb-2">
                        <h1 class="h3 mb-0 me-3">{{ $penerimaan->kode_penerimaan }}</h1>
                        <span class="status-badge status-{{ $penerimaan->status_verifikasi }}">
                            @switch($penerimaan->status_verifikasi)
                                @case('pending')
                                    <i class="bi bi-hourglass-split"></i>Menunggu Verifikasi
                                    @break
                                @case('terverifikasi')
                                    <i class="bi bi-check-circle"></i>Terverifikasi
                                    @break
                                @case('ditolak')
                                    <i class="bi bi-x-circle"></i>Ditolak
                                    @break
                                @default
                                    <i class="bi bi-hourglass-split"></i>Pending
                            @endswitch
                        </span>
                    </div>
                    <p class="mb-0 opacity-90">
                        <i class="bi bi-calendar3 me-2"></i>{{ $penerimaan->tanggal_penerimaan_formatted }}
                        <span class="mx-2">•</span>
                        <i class="bi bi-clock me-2"></i>{{ $penerimaan->waktu_penerimaan_formatted }}
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('penerima-mbg.index') }}" class="btn btn-light btn-sm me-2">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                    @if($penerimaan->canBeEdited())
                        <a href="{{ route('penerima-mbg.edit', $penerimaan->id) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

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

    <div class="row">
        <!-- Main Information -->
        <div class="col-lg-8">
            <!-- Basic Information -->
            <div class="custom-card fade-in">
                <div class="custom-card-header gradient-card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-person-lines-fill me-2"></i>Informasi Penerimaan
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="info-row">
                        <div class="info-icon">
                            <i class="bi bi-person-badge"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Nama Penerima</div>
                            <div class="info-value">{{ $penerimaan->nama_penerima }}</div>
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-icon">
                            <i class="bi bi-briefcase"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Jabatan Penerima</div>
                            <div class="info-value">{{ $penerimaan->jabatan_penerima }}</div>
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-icon">
                            <i class="bi bi-person-check"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Petugas Distribusi</div>
                            <div class="info-value">{{ $penerimaan->petugas_distribusi }}</div>
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-icon">
                            <i class="bi bi-calendar3"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Tanggal Penerimaan</div>
                            <div class="info-value">{{ $penerimaan->tanggal_penerimaan_formatted }}</div>
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-icon">
                            <i class="bi bi-clock"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Waktu Penerimaan</div>
                            <div class="info-value">{{ $penerimaan->waktu_penerimaan_formatted }} WIB</div>
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Lokasi Penerimaan</div>
                            <div class="info-value">{{ $penerimaan->lokasi_penerimaan }}</div>
                        </div>
                    </div>
                    
                    @if($penerimaan->catatan_penerima)
                        <div class="info-row">
                            <div class="info-icon">
                                <i class="bi bi-sticky"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Catatan Penerima</div>
                                <div class="info-value">{{ $penerimaan->catatan_penerima }}</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Distribution Information -->
            @if($penerimaan->distribusi)
                <div class="custom-card fade-in">
                    <div class="custom-card-header success-card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-truck me-2"></i>Informasi Distribusi
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="info-row">
                            <div class="info-icon">
                                <i class="bi bi-hash"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Kode Distribusi</div>
                                <div class="info-value">{{ $penerimaan->kode_distribusi }}</div>
                            </div>
                        </div>
                        
                        <div class="info-row">
                            <div class="info-icon">
                                <i class="bi bi-building"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Nama Sekolah/Lembaga</div>
                                <div class="info-value">{{ $penerimaan->distribusi->nama_sekolah_lembaga }}</div>
                            </div>
                        </div>
                        
                        @if($penerimaan->distribusi->jenis_sasaran)
                            <div class="info-row">
                                <div class="info-icon">
                                    <i class="bi bi-people"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Jenis Sasaran</div>
                                    <div class="info-value">
                                        <span class="badge {{ $penerimaan->distribusi->jenis_sasaran == 'anak_sekolah' ? 'bg-info' : 'bg-success' }}">
                                            {{ $penerimaan->distribusi->jenis_sasaran == 'anak_sekolah' ? 'Anak Sekolah' : '3B (Bayi, Balita, Bumil)' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        @if($penerimaan->distribusi->jenis_menu)
                            <div class="info-row">
                                <div class="info-icon">
                                    <i class="bi bi-cup-hot"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Jenis Menu</div>
                                    <div class="info-value">{{ $penerimaan->distribusi->jenis_menu }}</div>
                                </div>
                            </div>
                        @endif
                        
                        @if($penerimaan->distribusi->tanggal_distribusi)
                            <div class="info-row">
                                <div class="info-icon">
                                    <i class="bi bi-calendar-event"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Tanggal Distribusi</div>
                                    <div class="info-value">
                                        {{ \Carbon\Carbon::parse($penerimaan->distribusi->tanggal_distribusi)->translatedFormat('d F Y') }}
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        @if($penerimaan->distribusi->status)
                            <div class="info-row">
                                <div class="info-icon">
                                    <i class="bi bi-flag"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Status Distribusi</div>
                                    <div class="info-value">
                                        <span class="badge bg-{{ $penerimaan->distribusi->status == 'selesai' ? 'success' : 'warning' }}">
                                            {{ ucfirst(str_replace('_', ' ', $penerimaan->distribusi->status)) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Verification Information -->
            <div class="custom-card fade-in">
                <div class="custom-card-header {{ $penerimaan->status_verifikasi == 'terverifikasi' ? 'success-card-header' : ($penerimaan->status_verifikasi == 'ditolak' ? 'danger-card-header' : 'warning-card-header') }}">
                    <h5 class="mb-0">
                        <i class="bi bi-shield-check me-2"></i>Status Verifikasi
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status Saat Ini</label>
                                <div>
                                    <span class="status-badge status-{{ $penerimaan->status_verifikasi }}">
                                        @switch($penerimaan->status_verifikasi)
                                            @case('pending')
                                                <i class="bi bi-hourglass-split"></i>Menunggu Verifikasi
                                                @break
                                            @case('terverifikasi')
                                                <i class="bi bi-check-circle"></i>Terverifikasi
                                                @break
                                            @case('ditolak')
                                                <i class="bi bi-x-circle"></i>Ditolak
                                                @break
                                        @endswitch
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        @if($penerimaan->verified_at)
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Tanggal Verifikasi</label>
                                    <div class="info-value">
                                        <i class="bi bi-calendar-check me-1"></i>
                                        {{ $penerimaan->verified_at->translatedFormat('d F Y') }}
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i>
                                            {{ $penerimaan->verified_at->format('H:i') }} WIB
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    @if($penerimaan->verifikator)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Diverifikasi Oleh</label>
                            <div class="info-value">
                                <i class="bi bi-person-check me-1"></i>
                                {{ $penerimaan->verifikator->name ?? 'Admin' }}
                            </div>
                        </div>
                    @endif
                    
                    @if($penerimaan->keterangan_verifikasi)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                @if($penerimaan->status_verifikasi == 'ditolak')
                                    Alasan Penolakan
                                @else
                                    Keterangan Verifikasi
                                @endif
                            </label>
                            <div class="alert alert-{{ $penerimaan->status_verifikasi == 'ditolak' ? 'danger' : 'info' }}-custom">
                                <i class="bi bi-info-circle me-2"></i>
                                {{ $penerimaan->keterangan_verifikasi }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Timeline -->
            <div class="custom-card fade-in">
                <div class="custom-card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history me-2"></i>Timeline Aktivitas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-time">{{ $penerimaan->created_at->format('d/m/Y H:i') }}</div>
                            <div class="timeline-content">
                                <strong>Data Penerimaan Dibuat</strong>
                                <p class="text-muted mb-0">Penerimaan MBG dengan kode {{ $penerimaan->kode_penerimaan }} berhasil dicatat dalam sistem.</p>
                            </div>
                        </div>
                        
                        @if($penerimaan->updated_at != $penerimaan->created_at)
                            <div class="timeline-item">
                                <div class="timeline-time">{{ $penerimaan->updated_at->format('d/m/Y H:i') }}</div>
                                <div class="timeline-content">
                                    <strong>Data Diperbarui</strong>
                                    <p class="text-muted mb-0">Informasi penerimaan telah diperbarui.</p>
                                </div>
                            </div>
                        @endif
                        
                        @if($penerimaan->verified_at)
                            <div class="timeline-item">
                                <div class="timeline-time">{{ $penerimaan->verified_at->format('d/m/Y H:i') }}</div>
                                <div class="timeline-content">
                                    <strong>
                                        @if($penerimaan->status_verifikasi == 'terverifikasi')
                                            Verifikasi Berhasil
                                        @elseif($penerimaan->status_verifikasi == 'ditolak')
                                            Verifikasi Ditolak
                                        @endif
                                    </strong>
                                    <p class="text-muted mb-0">
                                        Status verifikasi diubah menjadi <strong>{{ ucfirst($penerimaan->status_verifikasi) }}</strong>
                                        @if($penerimaan->verifikator)
                                            oleh {{ $penerimaan->verifikator->name }}.
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Photo Section -->
            <div class="custom-card fade-in">
                <div class="custom-card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-image me-2"></i>Foto Penerimaan
                    </h5>
                </div>
                <div class="card-body text-center">
                    @if($penerimaan->hasFoto())
                        <div class="photo-container">
                            <img src="{{ $penerimaan->foto_penerimaan_url }}" 
                                 alt="Foto Penerimaan" 
                                 class="photo-preview"
                                 onclick="showPhotoModal('{{ $penerimaan->foto_penerimaan_url }}', '{{ $penerimaan->kode_penerimaan }}')"
                                 title="Klik untuk memperbesar">
                            
                            <div class="mt-3 d-flex justify-content-center gap-2">
                                @if($penerimaan->hasFoto())
                                    <a href="{{ route('penerima-mbg.download-foto', $penerimaan->id) }}" 
                                       class="btn btn-outline-success btn-sm">
                                        <i class="bi bi-download me-1"></i>Download
                                    </a>
                                @endif
                                
                                @if($penerimaan->canBeEdited())
                                    <button type="button" class="btn btn-outline-danger btn-sm" 
                                            onclick="hapusFoto({{ $penerimaan->id }})">
                                        <i class="bi bi-trash me-1"></i>Hapus
                                    </button>
                                @endif
                            </div>
                            
                            @if($penerimaan->getFotoSizeFormatted())
                                <div class="mt-2">
                                    <small class="text-muted">
                                        <i class="bi bi-file-earmark me-1"></i>
                                        Ukuran: {{ $penerimaan->getFotoSizeFormatted() }}
                                    </small>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="no-photo">
                            <i class="bi bi-image"></i>
                            <p class="mb-0">Tidak ada foto penerimaan</p>
                            <small class="text-muted">Foto tidak tersedia untuk data ini</small>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="custom-card fade-in">
                <div class="custom-card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-lightning me-2"></i>Aksi Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($penerimaan->canBeVerified())
                            <div class="btn-group btn-group-sm">
                                <form action="{{ route('penerima-mbg.verifikasi', $penerimaan->id) }}" 
                                      method="POST" class="d-inline verification-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status_verifikasi" value="terverifikasi">
                                    <button type="submit" class="btn btn-success w-100" 
                                            onclick="return confirm('Verifikasi data penerimaan ini?')">
                                        <i class="bi bi-check-circle me-2"></i>Verifikasi Data
                                    </button>
                                </form>
                            </div>
                            
                            <button type="button" class="btn btn-danger w-100" 
                                    onclick="showRejectModal({{ $penerimaan->id }})">
                                <i class="bi bi-x-circle me-2"></i>Tolak Verifikasi
                            </button>
                        @elseif($penerimaan->status_verifikasi == 'terverifikasi')
                            <div class="alert alert-success-custom mb-3">
                                <i class="bi bi-check-circle me-2"></i>
                                <strong>Data Terverifikasi</strong><br>
                                <small>Data ini telah diverifikasi dan tidak dapat diubah.</small>
                            </div>
                        @elseif($penerimaan->status_verifikasi == 'ditolak')
                            <div class="alert alert-danger-custom mb-3">
                                <i class="bi bi-x-circle me-2"></i>
                                <strong>Data Ditolak</strong><br>
                                <small>Data dapat diperbaiki dan diajukan ulang.</small>
                            </div>
                            
                            <form action="{{ route('penerima-mbg.verifikasi', $penerimaan->id) }}" 
                                  method="POST" class="d-inline verification-form">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status_verifikasi" value="pending">
                                <button type="submit" class="btn btn-warning w-100" 
                                        onclick="return confirm('Reset status ke pending?')">
                                    <i class="bi bi-arrow-clockwise me-2"></i>Reset ke Pending
                                </button>
                            </form>
                        @endif
                        
                        @if($penerimaan->canBeEdited())
                            <a href="{{ route('penerima-mbg.edit', $penerimaan->id) }}" 
                               class="btn btn-primary-custom w-100">
                                <i class="bi bi-pencil me-2"></i>Edit Data
                            </a>
                        @endif
                        
                        @if($penerimaan->canBeDeleted())
                            <button type="button" class="btn btn-outline-danger w-100" 
                                    onclick="deletePenerimaan({{ $penerimaan->id }})">
                                <i class="bi bi-trash me-2"></i>Hapus Data
                            </button>
                        @endif
                        
                        <a href="{{ route('penerima-mbg.index') }}" class="btn btn-outline-custom w-100">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>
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
                <img id="photoModalImage" src="" alt="Foto Penerimaan" class="img-fluid w-100">
            </div>
            <div class="modal-footer">
                @if($penerimaan->hasFoto())
                    <a href="{{ route('penerima-mbg.download-foto', $penerimaan->id) }}" 
                       class="btn btn-success">
                        <i class="bi bi-download me-1"></i>Download Foto
                    </a>
                @endif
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
                <div class="bg-light p-3 rounded">
                    <div class="small">
                        <strong>Detail yang akan dihapus:</strong><br>
                        Kode: {{ $penerimaan->kode_penerimaan }}<br>
                        Penerima: {{ $penerimaan->nama_penerima }}<br>
                        Tanggal: {{ $penerimaan->tanggal_penerimaan_formatted }}
                    </div>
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

<!-- Hapus Foto Modal -->
<div class="modal fade custom-modal" id="hapusFotoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-image me-2"></i>Hapus Foto
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
                </div>
                <h6 class="text-center mb-3">Apakah Anda yakin ingin menghapus foto penerimaan ini?</h6>
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Perhatian:</strong> Foto yang dihapus tidak dapat dikembalikan.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x me-1"></i>Batal
                </button>
                <form id="hapusFotoForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Hapus Foto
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
    console.log('Initializing MBG Penerima Show...');
    
    // Initialize components
    initializeBootstrapComponents();
    initializeFormHandlers();
    showNotifications();
    
    console.log('MBG Penerima Show initialized successfully');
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
            
            isProcessing = true;
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.classList.add('btn-loading');
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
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

    // Handle hapus foto form
    const hapusFotoForm = document.getElementById('hapusFotoForm');
    if (hapusFotoForm) {
        hapusFotoForm.addEventListener('submit', function(e) {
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

    @if(session('warning'))
        showWarningNotification('{{ addslashes(session('warning')) }}');
    @endif

    @if(session('info'))
        showInfoNotification('{{ addslashes(session('info')) }}');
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

function hapusFoto(id) {
    if (isProcessing) return;
    
    const form = document.getElementById('hapusFotoForm');
    
    if (!form || !id) {
        showErrorNotification('Terjadi kesalahan sistem');
        return;
    }
    
    form.action = '{{ url("penerima-mbg") }}/' + id + '/hapus-foto';
    
    const modal = new bootstrap.Modal(document.getElementById('hapusFotoModal'));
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

function showWarningNotification(message) {
    showNotification(message, 'warning');
}

function showInfoNotification(message) {
    showNotification(message, 'info');
}

function showNotification(message, type) {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());
    
    const notification = document.createElement('div');
    notification.className = 'notification';
    notification.innerHTML = `
        <div class="alert alert-${type} alert-dismissible shadow">
            <i class="bi ${type === 'success' ? 'bi-check-circle' : type === 'danger' ? 'bi-x-circle' : type === 'warning' ? 'bi-exclamation-triangle' : 'bi-info-circle'} me-2"></i>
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
window.hapusFoto = hapusFoto;
window.showPhotoModal = showPhotoModal;
window.showSuccessNotification = showSuccessNotification;
window.showErrorNotification = showErrorNotification;
window.showWarningNotification = showWarningNotification;
window.showInfoNotification = showInfoNotification;
</script>
@endpush