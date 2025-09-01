@extends('layouts.app')

@section('page-title', 'Detail Distribusi')

@push('styles')
<style>
    /* Menggunakan CSS variables yang konsisten dengan app.blade.php */
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --card-shadow: 0 5px 20px rgba(0,0,0,0.08);
        --border-radius: 15px;
        --transition: all 0.3s ease;
    }

    /* Page Header - Konsisten dengan app.blade.php */
    .page-header {
        background: var(--primary-gradient);
        border-radius: var(--border-radius);
        color: white;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: var(--card-shadow);
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -30px;
        right: -30px;
        width: 100px;
        height: 100px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }

    /* Main Card Container */
    .detail-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 2rem;
        box-shadow: var(--card-shadow);
        border: none;
        margin-bottom: 2rem;
    }

    /* Stats Cards - Optimized untuk 4 kolom */
    .stats-mini-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 1.5rem;
        text-align: center;
        box-shadow: var(--card-shadow);
        border: none;
        transition: var(--transition);
        height: 100%;
        position: relative;
        overflow: hidden;
        margin-bottom: 1.5rem;
    }

    .stats-mini-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--primary-gradient);
    }

    .stats-mini-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }

    .stats-mini-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        margin: 0 auto 1rem;
        color: white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .stats-mini-number {
        font-size: 1.8rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }

    .stats-mini-label {
        color: #6c757d;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Info Section - Enhanced styling */
    .info-section {
        border-left: 4px solid #667eea;
        padding: 2rem;
        margin-bottom: 2.5rem;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.02) 0%, rgba(118, 75, 162, 0.02) 100%);
        border-radius: 0 var(--border-radius) var(--border-radius) 0;
        position: relative;
    }

    .info-section::before {
        content: '';
        position: absolute;
        left: -4px;
        top: 20%;
        width: 4px;
        height: 60%;
        background: linear-gradient(180deg, #667eea, #764ba2);
        border-radius: 2px;
    }

    .info-section h5 {
        color: #667eea;
        font-weight: 700;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        font-size: 1.3rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-section h5 i {
        background: var(--primary-gradient);
        color: white;
        padding: 10px;
        border-radius: 10px;
        font-size: 1.1rem;
    }

    /* Detail rows - Enhanced design */
    .detail-row {
        display: flex;
        padding: 1.2rem 0;
        border-bottom: 1px solid rgba(102, 126, 234, 0.1);
        align-items: flex-start;
        transition: var(--transition);
    }

    .detail-row:hover {
        background: rgba(102, 126, 234, 0.03);
        border-radius: 10px;
        padding-left: 1rem;
        padding-right: 1rem;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 600;
        color: #495057;
        min-width: 220px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        gap: 1rem;
        font-size: 1rem;
    }

    .detail-label i {
        color: #667eea;
        width: 20px;
        text-align: center;
    }

    .detail-value {
        flex: 1;
        color: #212529;
        font-size: 1.1rem;
        line-height: 1.6;
    }

    /* Status Badge - Enhanced design */
    .status-badge {
        padding: 0.6rem 1.5rem;
        border-radius: 25px;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .status-rencana {
        background: linear-gradient(135deg, #6c757d, #495057);
        color: white;
    }

    .status-dalam-perjalanan {
        background: linear-gradient(135deg, #ffc107, #e0a800);
        color: #212529;
    }

    .status-selesai {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
    }

    /* Button styles - Konsisten dengan app.blade.php */
    .btn-modern {
        border-radius: 10px;
        font-weight: 500;
        padding: 0.7rem 1.5rem;
        transition: var(--transition);
        border: none;
        font-size: 0.95rem;
    }

    .btn-primary-modern {
        background: var(--primary-gradient);
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .btn-primary-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .btn-warning-modern {
        background: linear-gradient(135deg, #ffc107, #e0a800);
        color: #212529;
    }

    .btn-warning-modern:hover {
        background: linear-gradient(135deg, #e0a800, #d39e00);
        color: #212529;
        transform: translateY(-2px);
    }

    .btn-outline-light {
        border: 2px solid rgba(255,255,255,0.5);
        color: white;
        background: transparent;
    }

    .btn-outline-light:hover {
        background: rgba(255,255,255,0.1);
        border-color: white;
        color: white;
        transform: translateY(-2px);
    }

    /* Timeline - Compact version untuk main content */
    .timeline-compact {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
        border-radius: var(--border-radius);
        padding: 2rem;
        position: relative;
    }

    .timeline-compact h5 {
        color: #667eea;
        font-weight: 700;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        font-size: 1.3rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .timeline-compact h5 i {
        background: var(--primary-gradient);
        color: white;
        padding: 10px;
        border-radius: 10px;
        font-size: 1.1rem;
    }

    .timeline-steps {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        margin-bottom: 2rem;
    }

    .timeline-steps::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 3px;
        background: #e9ecef;
        z-index: 1;
    }

    .timeline-step {
        background: white;
        border: 3px solid #e9ecef;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        z-index: 2;
        transition: var(--transition);
    }

    .timeline-step.completed {
        background: var(--primary-gradient);
        border-color: #667eea;
        color: white;
    }

    .timeline-step.active {
        border-color: #ffc107;
        background: #ffc107;
        color: #212529;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.7); }
        70% { box-shadow: 0 0 0 10px rgba(255, 193, 7, 0); }
        100% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0); }
    }

    .timeline-labels {
        display: flex;
        justify-content: space-between;
        margin-top: 1rem;
    }

    .timeline-label {
        text-align: center;
        font-size: 0.85rem;
        font-weight: 600;
        color: #6c757d;
        flex: 1;
    }

    .timeline-label.completed {
        color: #667eea;
    }

    .timeline-label.active {
        color: #ffc107;
    }

    /* Progress bar - Enhanced */
    .progress-modern {
        height: 10px;
        background: #e9ecef;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
    }

    .progress-bar-modern {
        background: var(--primary-gradient);
        transition: width 1s ease;
        position: relative;
    }

    .progress-bar-modern::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        right: 0;
        background: linear-gradient(45deg, transparent 35%, rgba(255,255,255,0.3) 50%, transparent 65%);
        animation: shine 2s infinite;
    }

    @keyframes shine {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    /* Badge styles - Enhanced */
    .badge-modern {
        padding: 0.5rem 1.2rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .jenis-sasaran-badge {
        background: var(--primary-gradient);
        color: white;
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
    }

    .menu-badge {
        background: linear-gradient(135deg, #ff6b6b, #ee5a52);
        color: white;
        box-shadow: 0 2px 8px rgba(255, 107, 107, 0.3);
    }

    /* Modal styles */
    .modal-content {
        border: none;
        border-radius: var(--border-radius);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }

    /* Mobile responsive - Optimized untuk multi-column */
    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem;
            text-align: center;
        }
        
        .page-header .row {
            flex-direction: column;
            gap: 1rem;
        }

        .page-header .col-md-4 {
            text-align: center !important;
        }

        .detail-card {
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .info-section {
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .detail-row {
            flex-direction: column;
            gap: 0.5rem;
            padding: 1rem 0;
        }

        .detail-label {
            min-width: auto;
            font-size: 0.95rem;
        }

        .stats-mini-card {
            margin-bottom: 1rem;
        }

        .stats-mini-number {
            font-size: 1.5rem;
        }

        .timeline-steps {
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: center;
        }

        .timeline-labels {
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: center;
        }

        /* Ensure equal height cards on mobile */
        .col-lg-6 .detail-card {
            height: auto !important;
            margin-bottom: 2rem;
        }
    }

    /* Enhanced responsive untuk tablet */
    @media (max-width: 992px) and (min-width: 769px) {
        .detail-label {
            min-width: 180px;
            font-size: 0.9rem;
        }
        
        .detail-value {
            font-size: 1rem;
        }
    }

    /* Animation */
    .fade-in-up {
        animation: fadeInUp 0.6s ease-out;
    }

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

    /* Print styles - Simplified */
    @media print {
        .page-header .btn,
        .modal {
            display: none !important;
        }
        
        .detail-card, .stats-mini-card {
            box-shadow: none !important;
            border: 1px solid #dee2e6 !important;
            break-inside: avoid;
        }
        
        body {
            background: white !important;
        }
    }
</style>
@endpush

@section('content')
<!-- Page Header -->
<div class="page-header fade-in-up">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h1 class="mb-2">
                <i class="bi bi-eye me-3"></i>
                Detail Distribusi
            </h1>
            <p class="mb-0 opacity-75">{{ $distribusi->kode_distribusi }} - {{ $distribusi->nama_sekolah_lembaga }}</p>
        </div>
        <div class="col-md-4 text-end">
            <div class="d-flex gap-2 justify-content-end flex-wrap">
                @if($distribusi->status != 'selesai')
                    <a href="{{ route('distribusi.edit', $distribusi->id) }}" class="btn btn-warning-modern btn-modern">
                        <i class="bi bi-pencil me-2"></i>Edit
                    </a>
                @endif
                <a href="{{ route('distribusi.index') }}" class="btn btn-outline-light btn-modern">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
                <button type="button" class="btn btn-danger btn-modern" onclick="confirmDelete('{{ $distribusi->kode_distribusi }}', {{ $distribusi->id }})">
                    <i class="bi bi-trash me-2"></i>Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Stats Mini Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stats-mini-card fade-in-up" style="animation-delay: 0.1s;">
            <div class="stats-mini-icon" style="background: var(--primary-gradient);">
                <i class="bi bi-calendar-check"></i>
            </div>
            <div class="stats-mini-number">{{ $distribusi->tanggal_distribusi->format('d') }}</div>
            <div class="stats-mini-label">{{ $distribusi->tanggal_distribusi->format('M Y') }}</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stats-mini-card fade-in-up" style="animation-delay: 0.2s;">
            <div class="stats-mini-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <i class="bi bi-box-seam"></i>
            </div>
            <div class="stats-mini-number">{{ number_format($distribusi->jumlah_porsi_rencana) }}</div>
            <div class="stats-mini-label">Porsi Rencana</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stats-mini-card fade-in-up" style="animation-delay: 0.3s;">
            <div class="stats-mini-icon" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="stats-mini-number">{{ $distribusi->jumlah_porsi_aktual ? number_format($distribusi->jumlah_porsi_aktual) : '-' }}</div>
            <div class="stats-mini-label">Porsi Aktual</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stats-mini-card fade-in-up" style="animation-delay: 0.4s;">
            <div class="stats-mini-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <i class="bi bi-person"></i>
            </div>
            <div class="stats-mini-number">{{ $distribusi->total_porsi_diterima ?? 0 }}</div>
            <div class="stats-mini-label">Porsi Diterima</div>
        </div>
    </div>
</div>

<!-- Main Content - Multi Column Layout -->
<div class="row">
    <!-- Timeline Status - Full Width -->
    <div class="col-12 mb-4">
        <div class="detail-card timeline-compact fade-in-up" style="animation-delay: 0.5s;">
            <h5>
                <i class="bi bi-clock-history"></i>
                Status Distribusi
            </h5>
            
            <div class="timeline-steps">
                <div class="timeline-step completed">
                    <i class="bi bi-plus-circle"></i>
                </div>
                <div class="timeline-step {{ $distribusi->status == 'dalam_perjalanan' || $distribusi->status == 'selesai' ? 'completed' : 'active' }}">
                    <i class="bi bi-truck"></i>
                </div>
                <div class="timeline-step {{ $distribusi->status == 'selesai' ? 'completed' : '' }}">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
            
            <div class="timeline-labels">
                <div class="timeline-label completed">
                    <strong>Distribusi Dibuat</strong>
                    <br><small>{{ $distribusi->created_at->format('d M Y') }}</small>
                </div>
                <div class="timeline-label {{ $distribusi->status == 'dalam_perjalanan' || $distribusi->status == 'selesai' ? 'completed' : 'active' }}">
                    <strong>Dalam Perjalanan</strong>
                    <br><small>
                        @if($distribusi->status == 'dalam_perjalanan' || $distribusi->status == 'selesai')
                            Sedang Distribusi
                        @else
                            Menunggu
                        @endif
                    </small>
                </div>
                <div class="timeline-label {{ $distribusi->status == 'selesai' ? 'completed' : '' }}">
                    <strong>Selesai</strong>
                    <br><small>
                        @if($distribusi->status == 'selesai')
                            {{ $distribusi->updated_at->format('d M Y') }}
                        @else
                            Menunggu
                        @endif
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Left Column - Informasi Sasaran -->
    <div class="col-lg-6 mb-4">
        <div class="detail-card h-100 fade-in-up" style="animation-delay: 0.6s;">
            <div class="info-section">
                <h5>
                    <i class="bi bi-bullseye"></i>
                    Informasi Sasaran
                </h5>
                
                <div class="detail-row">
                    <div class="detail-label">
                        <i class="bi bi-tag-fill"></i>
                        Jenis Sasaran
                    </div>
                    <div class="detail-value">
                        <span class="badge badge-modern jenis-sasaran-badge">
                            @if($distribusi->jenis_sasaran == 'anak_sekolah')
                                <i class="bi bi-mortarboard-fill me-1"></i>
                                Anak Sekolah
                            @else
                                <i class="bi bi-person-hearts me-1"></i>
                                Balita, Bumil, Busui (3B)
                            @endif
                        </span>
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">
                        <i class="bi bi-building-fill"></i>
                        Nama Sekolah/Lembaga
                    </div>
                    <div class="detail-value">
                        <strong>{{ $distribusi->nama_sekolah_lembaga }}</strong>
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">
                        <i class="bi bi-geo-alt-fill"></i>
                        Alamat Tujuan
                    </div>
                    <div class="detail-value">
                        {{ $distribusi->alamat_tujuan }}
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">
                        <i class="bi bi-calendar3"></i>
                        Tanggal Distribusi
                    </div>
                    <div class="detail-value">
                        <strong>{{ $distribusi->tanggal_distribusi->setTimezone('Asia/Jakarta')->format('d F Y') }}</strong>
                        <small class="text-muted d-block mt-1">{{ $distribusi->created_at->setTimezone('Asia/Jakarta')->diffForHumans() }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column - Menu & Distribusi -->
    <div class="col-lg-6 mb-4">
        <div class="detail-card h-100 fade-in-up" style="animation-delay: 0.7s;">
            <div class="info-section">
                <h5>
                    <i class="bi bi-cup-hot-fill"></i>
                    Menu & Distribusi
                </h5>

                <div class="detail-row">
                    <div class="detail-label">
                        <i class="bi bi-clipboard-data"></i>
                        Jenis Menu
                    </div>
                    <div class="detail-value">
                        <span class="badge badge-modern menu-badge">
                            <i class="bi bi-award me-1"></i>
                            {{ $distribusi->jenis_menu }}
                        </span>
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">
                        <i class="bi bi-box2-heart"></i>
                        Porsi Rencana
                    </div>
                    <div class="detail-value">
                        <span class="fw-bold text-primary fs-3">{{ number_format($distribusi->jumlah_porsi_rencana) }}</span> 
                        <span class="text-muted">porsi</span>
                    </div>
                </div>

                @if($distribusi->jumlah_porsi_aktual)
                <div class="detail-row">
                    <div class="detail-label">
                        <i class="bi bi-check-square-fill"></i>
                        Porsi Aktual
                    </div>
                    <div class="detail-value">
                        <span class="fw-bold text-success fs-3">{{ number_format($distribusi->jumlah_porsi_aktual) }}</span> 
                        <span class="text-muted">porsi</span>
                        @if($distribusi->jumlah_porsi_rencana > 0)
                            @php
                                $percentage = round(($distribusi->jumlah_porsi_aktual / $distribusi->jumlah_porsi_rencana) * 100, 1);
                                $percentageColor = $percentage >= 100 ? 'success' : ($percentage >= 80 ? 'warning' : 'danger');
                            @endphp
                            <div class="mt-2">
                                <span class="badge bg-{{ $percentageColor }} text-white px-3 py-1">
                                    {{ $percentage }}% dari rencana
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
                @endif

                <div class="detail-row">
                    <div class="detail-label">
                        <i class="bi bi-person-badge-fill"></i>
                        Petugas Distribusi
                    </div>
                    <div class="detail-value">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-primary rounded-circle p-2">
                                <i class="bi bi-person text-white"></i>
                            </div>
                            <strong>{{ $distribusi->petugas_distribusi }}</strong>
                        </div>
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">
                        <i class="bi bi-flag-fill"></i>
                        Status
                    </div>
                    <div class="detail-value">
                        <span class="status-badge status-{{ $distribusi->status }}">
                            @switch($distribusi->status)
                                @case('rencana')
                                    <i class="bi bi-calendar-event"></i>
                                    Rencana
                                    @break
                                @case('dalam_perjalanan')
                                    <i class="bi bi-truck"></i>
                                    Dalam Perjalanan
                                    @break
                                @case('selesai')
                                    <i class="bi bi-check-circle-fill"></i>
                                    Selesai
                                    @break
                            @endswitch
                        </span>
                    </div>
                </div>

                @if($distribusi->catatan)
                <div class="detail-row">
                    <div class="detail-label">
                        <i class="bi bi-chat-text-fill"></i>
                        Catatan
                    </div>
                    <div class="detail-value">
                        <div class="p-3 bg-light rounded-3 border-start border-primary border-4">
                            <i class="bi bi-quote text-primary me-2"></i>
                            <em>{{ $distribusi->catatan }}</em>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Progress Distribusi - Full Width if exists -->
    @if($distribusi->jumlah_porsi_aktual && $distribusi->jumlah_porsi_rencana > 0)
    <div class="col-12">
        <div class="detail-card fade-in-up" style="animation-delay: 0.8s;">
            <div class="info-section">
                <h5>
                    <i class="bi bi-graph-up-arrow"></i>
                    Progress Distribusi
                </h5>
                
                @php
                    $progressPercent = min(100, round(($distribusi->jumlah_porsi_aktual / $distribusi->jumlah_porsi_rencana) * 100, 1));
                @endphp
                
                <div class="detail-row">
                    <div class="detail-label">
                        <i class="bi bi-speedometer2"></i>
                        Progress Keseluruhan
                    </div>
                    <div class="detail-value">
                        <div class="d-flex align-items-center gap-4">
                            <div class="flex-grow-1">
                                <div class="progress progress-modern">
                                    <div class="progress-bar progress-bar-modern" 
                                         role="progressbar" 
                                         style="width: {{ $progressPercent }}%"
                                         aria-valuenow="{{ $progressPercent }}" 
                                         aria-valuemin="0" 
                                         aria-valuemax="100">
                                    </div>
                                </div>
                                <div class="mt-2 d-flex justify-content-between text-small">
                                    <span class="text-muted">0</span>
                                    <span class="text-muted">{{ number_format($distribusi->jumlah_porsi_rencana) }}</span>
                                </div>
                            </div>
                            <div class="text-center">
                                <div class="fw-bold display-6 text-primary">{{ $progressPercent }}%</div>
                                <small class="text-muted text-uppercase">Complete</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
    // Enhanced animations for detail rows
    const detailRows = document.querySelectorAll('.detail-row');
    
    detailRows.forEach((row, index) => {
        row.style.animationDelay = `${0.1 * index}s`;
        row.row.classList.add('fade-in-up');
    });

    // Progress bar animation
    const progressBars = document.querySelectorAll('.progress-bar-modern');
    
    progressBars.forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0%';
        
        setTimeout(() => {
            bar.style.width = width;
        }, 1000);
    });

    // Timeline step animations
    const timelineSteps = document.querySelectorAll('.timeline-step');
    
    timelineSteps.forEach((step, index) => {
        setTimeout(() => {
            step.style.transform = 'scale(1.1)';
            setTimeout(() => {
                step.style.transform = 'scale(1)';
            }, 200);
        }, index * 300);
    });

    // Add hover effects for info sections
    const infoSections = document.querySelectorAll('.info-section');
    
    infoSections.forEach(section => {
        section.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(5px)';
        });
        
        section.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
        });
    });

    // Stats cards counter animation
    const statsNumbers = document.querySelectorAll('.stats-mini-number');
    
    statsNumbers.forEach(numberElement => {
        const targetNumber = parseInt(numberElement.textContent.replace(/,/g, ''));
        if (!isNaN(targetNumber) && targetNumber > 0) {
            let currentNumber = 0;
            const increment = Math.ceil(targetNumber / 50);
            const timer = setInterval(() => {
                currentNumber += increment;
                if (currentNumber >= targetNumber) {
                    currentNumber = targetNumber;
                    clearInterval(timer);
                }
                numberElement.textContent = currentNumber.toLocaleString();
            }, 30);
        }
    });

    // Smooth scroll for mobile timeline
    if (window.innerWidth <= 768) {
        const timelineContainer = document.querySelector('.timeline-steps');
        if (timelineContainer) {
            const activeStep = timelineContainer.querySelector('.active, .completed:last-of-type');
            if (activeStep) {
                activeStep.scrollIntoView({ behavior: 'smooth', inline: 'center' });
            }
        }
    }
});
</script>
@endpush

@endsection