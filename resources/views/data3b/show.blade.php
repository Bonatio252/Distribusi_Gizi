@extends('layouts.app')

@section('page-title', 'Detail Data 3B')

@section('content')
<div class="container-fluid">
    <!-- Modern Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="detail-header-card">
                <div class="header-background">
                    <div class="bg-pattern"></div>
                    <div class="gradient-overlay"></div>
                </div>
                <div class="header-content">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <div class="detail-title-section">
                                <div class="detail-icon-wrapper">
                                    <div class="icon-glow"></div>
                                    @php
                                        $firstWord = strtolower(explode(' ', $menu->sasaran)[0]);
                                        $icon = $firstWord == 'balita' ? 'bi-emoji-smile-fill' : 
                                               ($firstWord == 'busui' ? 'bi-heart-pulse-fill' : 'bi-person-hearts');
                                        $color = $firstWord == 'balita' ? '#4facfe' : 
                                               ($firstWord == 'busui' ? '#fa709a' : '#a8edea');
                                    @endphp
                                    <i class="bi {{ $icon }}" style="color: {{ $color }}"></i>
                                </div>
                                <div class="title-info">
                                    <div class="breadcrumb-modern">
                                        <a href="{{ route('data3b.index') }}" class="breadcrumb-link">Data 3B</a>
                                        <span class="breadcrumb-separator">
                                            <i class="bi bi-chevron-right"></i>
                                        </span>
                                        <span class="breadcrumb-current">Detail</span>
                                    </div>
                                    <h1 class="detail-main-title">{{ $menu->sasaran }}</h1>
                                    <p class="detail-subtitle">
                                        <i class="bi bi-geo-alt me-2"></i>{{ $menu->kabupaten_kota }}
                                        <span class="mx-3">•</span>
                                        <i class="bi bi-calendar-event me-2"></i>{{ $menu->created_at->format('d M Y') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 text-lg-end">
                            <div class="action-buttons-header">
                                <a href="{{ route('data3b.index') }}" class="btn-header-action secondary">
                                    <i class="bi bi-arrow-left me-2"></i>
                                    <span>Kembali</span>
                                </a>
                                <a href="{{ route('data3b.edit', $menu->id) }}" class="btn-header-action primary">
                                    <i class="bi bi-pencil me-2"></i>
                                    <span>Edit Data</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Detail Section -->
    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Main Information Card -->
            <div class="detail-info-card mb-4">
                <div class="info-header">
                    <div class="info-title">
                        <div class="info-icon">
                            <i class="bi bi-info-circle-fill"></i>
                        </div>
                        <h4>Informasi Detail</h4>
                    </div>
                    <div class="info-badge">
                        <span class="status-badge active">Aktif</span>
                    </div>
                </div>
                
                <div class="info-content">
                    <div class="info-grid">
                        <div class="info-item featured">
                            <div class="info-label">
                                <i class="bi bi-person-hearts"></i>
                                <span>Sasaran Program</span>
                            </div>
                            <div class="info-value primary">
                                {{ $menu->sasaran }}
                            </div>
                            <div class="info-description">
                                Program distribusi makanan bergizi
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-geo-alt-fill"></i>
                                <span>Kabupaten/Kota</span>
                            </div>
                            <div class="info-value">
                                {{ $menu->kabupaten_kota }}
                            </div>
                        </div>

                        <div class="info-item wide">
                            <div class="info-label">
                                <i class="bi bi-map"></i>
                                <span>Alamat Distribusi</span>
                            </div>
                            <div class="info-value">
                                {{ $menu->alamat_3b }}
                            </div>
                            <div class="location-map">
                                <a href="https://maps.google.com/?q={{ urlencode($menu->alamat_3b . ', ' . $menu->kabupaten_kota) }}" target="_blank" class="map-link">
                                    <i class="bi bi-map me-1"></i>Lihat di Maps
                                </a>
                            </div>
                        </div>

                        <div class="info-item highlight">
                            <div class="info-label">
                                <i class="bi bi-boxes"></i>
                                <span>Jumlah Distribusi</span>
                            </div>
                            <div class="info-value-large">
                                {{ number_format($menu->jumlah_distribusi) }}
                                <span class="unit">porsi</span>
                            </div>
                            <div class="progress-visual">
                                <div class="progress-bar" style="width: 100%"></div>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-calendar-plus"></i>
                                <span>Tanggal Dibuat</span>
                            </div>
                            <div class="info-value">
                                {{ $menu->created_at->format('d M Y, H:i') }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-arrow-clockwise"></i>
                                <span>Terakhir Diperbarui</span>
                            </div>
                            <div class="info-value">
                                {{ $menu->updated_at->format('d M Y, H:i') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Timeline Activity -->
            <div class="activity-card">
                <div class="activity-header">
                    <h5>
                        <i class="bi bi-clock-history me-2"></i>
                        Riwayat Aktivitas
                    </h5>
                </div>
                <div class="activity-timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker create"></div>
                        <div class="timeline-content">
                            <h6>Data Dibuat</h6>
                            <p>Data 3B untuk {{ $menu->sasaran }} berhasil ditambahkan ke sistem</p>
                            <span class="timeline-date">{{ $menu->created_at->format('d M Y, H:i') }}</span>
                        </div>
                    </div>
                    @if($menu->created_at != $menu->updated_at)
                    <div class="timeline-item">
                        <div class="timeline-marker update"></div>
                        <div class="timeline-content">
                            <h6>Data Diperbarui</h6>
                            <p>Informasi data telah dimodifikasi</p>
                            <span class="timeline-date">{{ $menu->updated_at->format('d M Y, H:i') }}</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Quick Stats -->
            <div class="quick-stats-card mb-4">
                <div class="stats-header">
                    <h5>
                        <i class="bi bi-graph-up-arrow me-2"></i>
                        Statistik Cepat
                    </h5>
                </div>
                <div class="stats-content">
                    <div class="stat-item primary">
                        <div class="stat-icon">
                            <i class="bi bi-boxes"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-number">{{ number_format($menu->jumlah_distribusi) }}</div>
                            <div class="stat-label">Total Porsi</div>
                        </div>
                        <div class="stat-chart">
                            <div class="mini-chart-bar" style="height: 80%"></div>
                            <div class="mini-chart-bar" style="height: 100%"></div>
                            <div class="mini-chart-bar" style="height: 60%"></div>
                        </div>
                    </div>

                    <div class="stat-divider"></div>

                    <div class="stat-summary">
                        <div class="summary-item">
                            <i class="bi bi-calendar-check text-success"></i>
                            <span>Data Aktif</span>
                        </div>
                        <div class="summary-item">
                            <i class="bi bi-shield-check text-info"></i>
                            <span>Terverifikasi</span>
                        </div>
                        <div class="summary-item">
                            <i class="bi bi-clock text-warning"></i>
                            <span>{{ $menu->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Panel -->
            <div class="action-panel-card mb-4">
                <div class="panel-header">
                    <h5>
                        <i class="bi bi-gear me-2"></i>
                        Panel Aksi
                    </h5>
                </div>
                <div class="action-list">
                    <a href="{{ route('data3b.edit', $menu->id) }}" class="action-item edit">
                        <div class="action-icon">
                            <i class="bi bi-pencil-square"></i>
                        </div>
                        <div class="action-info">
                            <div class="action-title">Edit Data</div>
                            <div class="action-desc">Ubah informasi data 3B</div>
                        </div>
                        <div class="action-arrow">
                            <i class="bi bi-chevron-right"></i>
                        </div>
                    </a>

                    <a href="{{ route('data3b.index') }}" class="action-item view">
                        <div class="action-icon">
                            <i class="bi bi-list-ul"></i>
                        </div>
                        <div class="action-info">
                            <div class="action-title">Lihat Semua</div>
                            <div class="action-desc">Kembali ke daftar data 3B</div>
                        </div>
                        <div class="action-arrow">
                            <i class="bi bi-chevron-right"></i>
                        </div>
                    </a>

                    <div class="action-divider"></div>

                    <form action="{{ route('data3b.destroy', $menu->id) }}" method="POST" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="action-item delete" onclick="confirmDelete()">
                            <div class="action-icon">
                                <i class="bi bi-trash3"></i>
                            </div>
                            <div class="action-info">
                                <div class="action-title">Hapus Data</div>
                                <div class="action-desc">Hapus permanent dari sistem</div>
                            </div>
                            <div class="action-arrow">
                                <i class="bi bi-chevron-right"></i>
                            </div>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Related Data -->
            <div class="related-card">
                <div class="related-header">
                    <h6>
                        <i class="bi bi-link-45deg me-2"></i>
                        Informasi Terkait
                    </h6>
                </div>
                <div class="related-content">
                    <div class="related-item">
                        <i class="bi bi-geo-alt-fill text-primary"></i>
                        <div>
                            <div class="related-title">Lokasi</div>
                            <div class="related-value">{{ $menu->kabupaten_kota }}</div>
                        </div>
                    </div>
                    <div class="related-item">
                        <i class="bi bi-tag-fill text-success"></i>
                        <div>
                            <div class="related-title">Kategori</div>
                            <div class="related-value">Program 3B</div>
                        </div>
                    </div>
                    <div class="related-item">
                        <i class="bi bi-calendar-event text-info"></i>
                        <div>
                            <div class="related-title">Dibuat</div>
                            <div class="related-value">{{ $menu->created_at->format('M Y') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Detail Header Styles */
.detail-header-card {
    position: relative;
    border-radius: 24px;
    overflow: hidden;
    background: white;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    border: 1px solid rgba(0,0,0,0.05);
}

.header-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-pattern {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: 
        radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255,255,255,0.15) 0%, transparent 50%),
        radial-gradient(circle at 40% 80%, rgba(255,255,255,0.1) 0%, transparent 50%);
}

.gradient-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(102,126,234,0.9) 0%, rgba(118,75,162,0.9) 100%);
}

.header-content {
    position: relative;
    z-index: 2;
    padding: 40px;
}

.detail-title-section {
    display: flex;
    align-items: center;
    gap: 25px;
}

.detail-icon-wrapper {
    width: 80px;
    height: 80px;
    background: rgba(255,255,255,0.15);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
}

.icon-glow {
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 20px;
    background: radial-gradient(circle, rgba(255,255,255,0.3) 0%, transparent 70%);
}

.detail-icon-wrapper i {
    font-size: 2.5rem;
    z-index: 2;
    position: relative;
}

.breadcrumb-modern {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
    font-size: 0.9rem;
}

.breadcrumb-link {
    color: rgba(255,255,255,0.8);
    text-decoration: none;
    transition: color 0.3s ease;
}

.breadcrumb-link:hover {
    color: white;
}

.breadcrumb-separator {
    color: rgba(255,255,255,0.6);
    margin: 0 10px;
}

.breadcrumb-current {
    color: white;
    font-weight: 500;
}

.detail-main-title {
    font-size: 2.2rem;
    font-weight: 700;
    color: white;
    margin: 0 0 10px 0;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

.detail-subtitle {
    color: rgba(255,255,255,0.85);
    font-size: 1rem;
    margin: 0;
    display: flex;
    align-items: center;
}

.action-buttons-header {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.btn-header-action {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.btn-header-action.secondary {
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.3);
    color: white;
}

.btn-header-action.secondary:hover {
    background: rgba(255,255,255,0.2);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

.btn-header-action.primary {
    background: white;
    color: #667eea;
    border: none;
    box-shadow: 0 4px 15px rgba(255,255,255,0.3);
}

.btn-header-action.primary:hover {
    background: #f8f9ff;
    color: #5a67d8;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255,255,255,0.4);
}

/* Detail Info Card */
.detail-info-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    border: 1px solid rgba(0,0,0,0.05);
    overflow: hidden;
}

.info-header {
    background: linear-gradient(135deg, #f8f9ff 0%, #f0f4ff 100%);
    padding: 25px 30px;
    border-bottom: 1px solid rgba(0,0,0,0.06);
    display: flex;
    justify-content: between;
    align-items: center;
}

.info-title {
    display: flex;
    align-items: center;
    gap: 15px;
}

.info-icon {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
}

.info-title h4 {
    color: #2d3748;
    font-weight: 700;
    margin: 0;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
}

.status-badge.active {
    background: linear-gradient(135deg, #48bb78, #38a169);
    color: white;
}

.info-content {
    padding: 30px;
}

.info-grid {
    display: grid;
    gap: 25px;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
}

.info-item {
    padding: 20px;
    background: #f8fafc;
    border-radius: 16px;
    border: 1px solid rgba(0,0,0,0.06);
    transition: all 0.3s ease;
}

.info-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.info-item.featured {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
}

.info-item.wide {
    grid-column: span 2;
}

.info-item.highlight {
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    color: white;
}

.info-label {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 12px;
    opacity: 0.8;
}

.info-value {
    font-size: 1.1rem;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 8px;
}

.info-item.featured .info-value,
.info-item.highlight .info-value {
    color: white;
}

.info-value.primary {
    font-size: 1.3rem;
    font-weight: 700;
}

.info-value-large {
    font-size: 2rem;
    font-weight: 700;
    display: flex;
    align-items: baseline;
    gap: 8px;
}

.info-value-large .unit {
    font-size: 1rem;
    font-weight: 500;
    opacity: 0.8;
}

.info-description {
    font-size: 0.85rem;
    opacity: 0.7;
    margin: 0;
}

.location-map {
    margin-top: 10px;
}

.map-link {
    display: inline-flex;
    align-items: center;
    padding: 6px 12px;
    background: rgba(102,126,234,0.1);
    color: #667eea;
    text-decoration: none;
    border-radius: 8px;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.map-link:hover {
    background: rgba(102,126,234,0.2);
    color: #5a67d8;
}

.progress-visual {
    height: 4px;
    background: rgba(255,255,255,0.3);
    border-radius: 2px;
    overflow: hidden;
    margin-top: 10px;
}

.progress-bar {
    height: 100%;
    background: white;
    border-radius: 2px;
    transition: width 0.8s ease;
}

/* Activity Timeline */
.activity-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    border: 1px solid rgba(0,0,0,0.05);
    overflow: hidden;
}

.activity-header {
    background: linear-gradient(135deg, #f8f9ff 0%, #f0f4ff 100%);
    padding: 20px 30px;
    border-bottom: 1px solid rgba(0,0,0,0.06);
}

.activity-header h5 {
    margin: 0;
    color: #2d3748;
    font-weight: 600;
}

.activity-timeline {
    padding: 30px;
}

.timeline-item {
    display: flex;
    align-items: flex-start;
    gap: 20px;
    position: relative;
    padding-bottom: 25px;
}

.timeline-item:not(:last-child)::after {
    content: '';
    position: absolute;
    left: 15px;
    top: 35px;
    bottom: -25px;
    width: 2px;
    background: linear-gradient(to bottom, #e2e8f0, transparent);
}

.timeline-marker {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    color: white;
    flex-shrink: 0;
}

.timeline-marker.create {
    background: linear-gradient(135deg, #48bb78, #38a169);
}

.timeline-marker.update {
    background: linear-gradient(135deg, #4facfe, #00f2fe);
}

.timeline-marker::before {
    content: '';
    font-family: 'bootstrap-icons';
    font-size: 0.9rem;
}

.timeline-marker.create::before {
    content: '\f62c'; /* bi-plus */
}

.timeline-marker.update::before {
    content: '\f4ca'; /* bi-pencil */
}

.timeline-content h6 {
    margin: 0 0 5px 0;
    color: #2d3748;
    font-weight: 600;
}

.timeline-content p {
    margin: 0 0 8px 0;
    color: #4a5568;
    font-size: 0.9rem;
}

.timeline-date {
    font-size: 0.8rem;
    color: #718096;
}

/* Sidebar Cards */
.quick-stats-card,
.action-panel-card,
.related-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    border: 1px solid rgba(0,0,0,0.05);
    overflow: hidden;
}

.stats-header,
.panel-header,
.related-header {
    background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
    padding: 20px 25px;
    border-bottom: 1px solid rgba(0,0,0,0.06);
}

.stats-header h5,
.panel-header h5,
.related-header h6 {
    margin: 0;
    color: #2d3748;
    font-weight: 600;
}

.stats-content {
    padding: 25px;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 16px;
    color: white;
}

.stat-icon {
    width: 50px;
    height: 50px;
    background: rgba(255,255,255,0.15);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    backdrop-filter: blur(10px);
}

.stat-info {
    flex: 1;
}

.stat-number {
    font-size: 1.8rem;
    font-weight: 700;
    line-height: 1;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 0.9rem;
    opacity: 0.8;
}

.stat-chart {
    display: flex;
    align-items: end;
    gap: 3px;
}

.mini-chart-bar {
    width: 4px;
    background: rgba(255,255,255,0.4);
    border-radius: 2px;
    min-height: 20px;
}

.stat-divider {
    height: 1px;
    background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
    margin: 20px 0;
}

.stat-summary {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.summary-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.9rem;
    color: #4a5568;
}

/* Action Panel */
.action-list {
    padding: 20px;
}

.action-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px 20px;
    border-radius: 12px;
    text-decoration: none;
    transition: all 0.3s ease;
    border: none;
    background: transparent;
    width: 100%;
    cursor: pointer;
}

.action-item:hover {
    background: #f8fafc;
    transform: translateX(5px);
}

.action-item.delete:hover {
    background: #fed7d7;
    color: #c53030;
}

.action-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
}

.action-item.edit .action-icon {
    background: linear-gradient(135deg, #fa709a, #fee140);
    color: white;
}

.action-item.view .action-icon {
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    color: white;
}

.action-item.delete .action-icon {
    background: linear-gradient(135deg, #ff6b6b, #ffa500);
    color: white;
}

.action-info {
    flex: 1;
    text-align: left;
}

.action-title {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 3px;
}

.action-desc {
    font-size: 0.85rem;
    color: #718096;
}

.action-arrow {
    color: #a0aec0;
    transition: all 0.3s ease;
}

.action-item:hover .action-arrow {
    color: #4a5568;
    transform: translateX(3px);
}

.action-divider {
    height: 1px;
    background: #e2e8f0;
    margin: 15px 0;
}

/* Related Content */
.related-content {
    padding: 20px 25px;
}

.related-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 10px 0;
}

.related-item i {
    font-size: 1.1rem;
}

.related-title {
    font-size: 0.85rem;
    color: #718096;
    margin-bottom: 2px;
}

.related-value {
    font-weight: 600;
    color: #2d3748;
}

/* Responsive Design */
@media (max-width: 768px) {
    .header-content {
        padding: 30px 25px;
    }
    
    .detail-title-section {
        flex-direction: column;
        text-align: center;
        gap: 20px;
    }
    
    .detail-main-title {
        font-size: 1.8rem;
    }
    
    .action-buttons-header {
        justify-content: center;
        width: 100%;
    }
    
    .btn-header-action {
        flex: 1;
        justify-content: center;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .info-item.wide {
        grid-column: span 1;
    }
}

@media (max-width: 576px) {
    .detail-icon-wrapper {
        width: 60px;
        height: 60px;
    }
    
    .detail-icon-wrapper i {
        font-size: 2rem;
    }
    
    .info-content,
    .stats-content,
    .activity-timeline {
        padding: 20px;
    }
    
    .stat-item {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
}
</style>

<script>
function confirmDelete() {
    if (confirm('Yakin ingin menghapus data {{ $menu->sasaran }}? Tindakan ini tidak dapat dibatalkan.')) {
        document.querySelector('.delete-form').submit();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Animate progress bars
    const progressBars = document.querySelectorAll('.progress-bar');
    progressBars.forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0%';
        setTimeout(() => {
            bar.style.width = width;
        }, 500);
    });
    
    // Animate chart bars
    const chartBars = document.querySelectorAll('.mini-chart-bar');
    chartBars.forEach((bar, index) => {
        const height = bar.style.height;
        bar.style.height = '20px';
        setTimeout(() => {
            bar.style.height = height;
        }, 600 + (index * 100));
    });
});
</script>
@endsection