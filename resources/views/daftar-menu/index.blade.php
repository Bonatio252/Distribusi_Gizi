@extends('layouts.app')

@section('title', 'Daftar Menu Makanan - Sistem MBG')
@section('page-title', 'Daftar Menu Makanan')

@push('breadcrumb')
<li class="breadcrumb-item">Manajemen Menu</li>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header fade-in-up mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="mb-2">
                    <i class="bi bi-card-list me-3"></i>
                    Daftar Menu Makanan
                </h1>
                <p class="mb-0 opacity-75">Kelola daftar menu makanan bergizi untuk program Makanan Bergizi Gratis (MBG)</p>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('daftar-menu.create') }}" class="btn btn-light btn-lg">
                    <i class="bi bi-plus-circle me-2"></i>
                    Tambah Menu Baru
                </a>
            </div>
        </div>
    </div>
    
    <!-- Filter Section -->
    <div class="filter-section mb-4 p-4 rounded-4 shadow-sm">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-medium mb-2" style="color: #495057;">
                    <i class="bi bi-search me-2"></i>Pencarian
                </label>
                <div class="search-box">
                    <input type="text" class="form-control search-input" 
                           id="searchMenu" placeholder="Cari nama menu makanan..." 
                           onkeyup="searchMenus()">
                    <button class="btn clear-btn" type="button" onclick="clearSearch()" 
                            id="clearSearchBtn" style="display: none;">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium mb-2" style="color: #495057;">
                    <i class="bi bi-funnel me-2"></i>Filter Cepat
                </label>
                <div class="d-flex gap-2 flex-wrap">
                    <div class="filter-checkbox">
                        <input class="form-check-input" type="checkbox" value="siap_saji" id="filterSiapSaji" onchange="updateFilters()">
                        <label class="form-check-label" for="filterSiapSaji">
                            <i class="bi bi-cup-hot me-1"></i>Siap Saji
                        </label>
                    </div>
                    <div class="filter-checkbox">
                        <input class="form-check-input" type="checkbox" value="nasi_lauk" id="filterNasiLauk" onchange="updateFilters()">
                        <label class="form-check-label" for="filterNasiLauk">
                            <i class="bi bi-bowl-hot me-1"></i>Nasi + Lauk
                        </label>
                    </div>
                    <div class="filter-checkbox">
                        <input class="form-check-input" type="checkbox" value="active" id="filterActive" onchange="updateFilters()">
                        <label class="form-check-label" for="filterActive">
                            <i class="bi bi-check-circle me-1"></i>Aktif
                        </label>
                    </div>
                    <div class="filter-checkbox">
                        <input class="form-check-input" type="checkbox" value="inactive" id="filterInactive" onchange="updateFilters()">
                        <label class="form-check-label" for="filterInactive">
                            <i class="bi bi-x-circle me-1"></i>Non-Aktif
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <div class="filter-count mt-3" id="filterCount" style="display: none;">
            <span class="badge bg-primary">0 filter aktif</span>
            <button class="btn btn-link btn-sm ms-2" onclick="clearFilters()">
                <i class="bi bi-arrow-clockwise me-1"></i>Reset Filter
            </button>
        </div>
    </div>
</div>

    <!-- Enhanced Statistics Cards -->
    @if($daftarmenus && $daftarmenus->count() > 0)
    <div class="row g-3 mb-4">
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="stats-card total-card">
                <div class="card-body text-white d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center mb-2">
                            <div class="stats-icon me-3">
                                <i class="bi bi-card-list fs-3"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium opacity-75">Total Menu</p>
                                <h3 class="mb-0 fw-bold">{{ number_format($daftarmenus->total()) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="stats-card active-card">
                <div class="card-body text-white d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center mb-2">
                            <div class="stats-icon me-3">
                                <i class="bi bi-check-circle fs-3"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium opacity-75">Menu Aktif</p>
                                <h3 class="mb-0 fw-bold">{{ number_format($daftarmenus->where('status', 'active')->count()) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="stats-card inactive-card">
                <div class="card-body text-white d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center mb-2">
                            <div class="stats-icon me-3">
                                <i class="bi bi-x-circle fs-3"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium opacity-75">Non-Aktif</p>
                                <h3 class="mb-0 fw-bold">{{ number_format($daftarmenus->where('status', 'inactive')->count()) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Main Content -->
    <div class="menu-grid-card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="m-0 fw-bold">
                    <i class="bi bi-grid me-2"></i>
                    Menu Makanan Bergizi
                </h5>
                <div class="d-flex align-items-center gap-3">
                    <div class="result-count">
                        Total: <span class="fw-bold" id="totalCount">{{ $daftarmenus->total() ?? 0 }}</span> menu
                        <span id="filteredCount" style="display: none;">
                            | Ditampilkan: <span class="fw-bold">0</span>
                        </span>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#" onclick="bulkAction('activate')">
                                <i class="bi bi-check-circle me-2 text-success"></i>Aktifkan Semua
                            </a></li>
                            <li><a class="dropdown-item" href="#" onclick="bulkAction('deactivate')">
                                <i class="bi bi-x-circle me-2 text-warning"></i>Nonaktifkan Semua
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#" onclick="exportData()">
                                <i class="bi bi-download me-2 text-primary"></i>Export Data
                            </a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    
    <div class="card-body p-4">
        <!-- Card View -->
        <div id="cardViewContainer" class="row">
            @forelse($daftarmenus as $menu)
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 mb-4 menu-item" 
                 data-name="{{ strtolower($menu->nama) }}" 
                 data-jenis="{{ $menu->jenis }}" 
                 data-status="{{ $menu->status }}"
                 data-created="{{ $menu->created_at->format('Y-m-d') }}"
                 data-menu-id="{{ $menu->id }}">
                <div class="card h-100 shadow-sm border-0 menu-card">
                    <!-- Menu Image -->
                    <div class="position-relative overflow-hidden">
                        @if($menu->foto && Storage::exists($menu->foto))
                            <img src="{{ Storage::url($menu->foto) }}" class="card-img-top" 
                                 style="height: 200px; object-fit: cover;" alt="{{ $menu->nama }}">
                        @else
                            <div class="card-img-top bg-gradient-light d-flex align-items-center justify-content-center" 
                                 style="height: 200px;">
                                <div class="text-center text-muted">
                                    <i class="fas fa-hamburger fa-3x mb-2"></i>
                                    <p class="small mb-0">Tidak ada foto</p>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Status Badge -->
                        <div class="position-absolute top-0 end-0 p-2">
                            <span class="badge {{ $menu->status === 'active' ? 'bg-success' : 'bg-warning' }} rounded-pill shadow-sm">
                                <i class="fas fa-{{ $menu->status === 'active' ? 'check' : 'times' }} me-1"></i>
                                {{ $menu->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </div>
                        
                        <!-- Quick Actions Overlay -->
                        <div class="position-absolute bottom-0 start-0 end-0 bg-dark bg-opacity-75 p-2 quick-actions" style="transform: translateY(100%); transition: transform 0.3s ease;">
                            <div class="btn-group btn-group-sm w-100" role="group">
                                <a href="{{ route('daftar-menu.show', $menu->id) }}" 
                                   class="btn btn-light" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('daftar-menu.edit', $menu->id) }}" 
                                   class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-{{ $menu->status === 'active' ? 'secondary' : 'success' }}" 
                                        onclick="toggleMenuStatus('{{ $menu->id }}', '{{ $menu->status }}')" 
                                        title="{{ $menu->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    <i class="fas fa-toggle-{{ $menu->status === 'active' ? 'off' : 'on' }}"></i>
                                </button>
                                <button type="button" class="btn btn-danger" 
                                        onclick="deleteMenu('{{ $menu->id }}', '{{ $menu->nama }}')" 
                                        title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Card Body -->
                    <div class="card-body d-flex flex-column">
                        <div class="mb-2">
                            <h6 class="card-title mb-1 fw-bold" title="{{ $menu->nama }}">
                                {{ Str::limit($menu->nama, 25) }}
                            </h6>
                            <span class="badge {{ $menu->jenis === 'siap_saji' ? 'bg-warning' : ($menu->jenis === 'nasi_lauk' ? 'bg-primary' : 'bg-success') }} rounded-pill small">
                                <i class="fas {{ $menu->jenis === 'siap_saji' ? 'fa-utensils' : ($menu->jenis === 'nasi_lauk' ? 'fa-rice' : 'fa-apple-alt') }} me-1"></i>
                                @switch($menu->jenis)
                                    @case('siap_saji')
                                        Siap Saji
                                        @break
                                    @case('nasi_lauk')
                                        Nasi + Lauk
                                        @break
                                    @case('buah')
                                        Buah
                                        @break
                                    @default
                                        {{ ucfirst(str_replace('_', ' ', $menu->jenis)) }}
                                @endswitch
                            </span>
                        </div>
                        
                        @if($menu->keterangan)
                            <p class="card-text text-muted small mb-3" style="font-size: 0.85rem; line-height: 1.4;">
                                {{ Str::limit($menu->keterangan, 80) }}
                            </p>
                        @endif
                        
                        <!-- Card Footer Info -->
                        <div class="mt-auto">
                            <div class="row text-muted small g-0">
                                <div class="col-6">
                                    <i class="fas fa-list me-1 text-primary"></i>
                                    {{ is_array($menu->komposisi) ? count($menu->komposisi) : (is_string($menu->komposisi) ? count(explode("\n", trim($menu->komposisi))) : 0) }} bahan
                                </div>
                                <div class="col-6 text-end">
                                    <i class="fas fa-calendar me-1 text-success"></i>
                                    {{ $menu->created_at->format('d M Y') }}
                                </div>
                            </div>
                            
                            <!-- Main Action Button -->
                            <div class="d-grid mt-3">
                                <a href="{{ route('daftar-menu.show', $menu->id) }}" 
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i>Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12" id="emptyState">
                <div class="text-center text-muted py-5">
                    <div class="mb-4">
                        <i class="fas fa-hamburger fa-4x text-muted opacity-50"></i>
                    </div>
                    <h5 class="text-muted mb-3">Belum ada menu makanan</h5>
                    <p class="text-muted mb-4">
                        Silakan tambahkan menu makanan pertama untuk distribusi MBG
                    </p>
                    <a href="{{ route('daftar-menu.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Tambah Menu Pertama
                    </a>
                </div>
            </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        @if($daftarmenus->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $daftarmenus->withQueryString()->links('custom.simple-pagination') }}
            </div>
        @endif
    </div>
    </div>

</div> <!-- End container-fluid -->

<!-- Modals -->
<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Yakin ingin menghapus menu <strong id="deleteMenuName"></strong>?</p>
                <div class="alert alert-warning border-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Tindakan ini tidak dapat dibatalkan dan akan menghapus semua data terkait menu ini.
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                    <i class="fas fa-trash me-1"></i>Hapus Menu
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Loading Modal -->
<div class="modal fade" id="loadingModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0">
            <div class="modal-body text-center py-4">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mb-0">Memproses...</p>
            </div>
        </div>
    </div>
</div>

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

/* Filter Section */
.filter-section {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.03) 0%, rgba(118, 75, 162, 0.02) 100%);
    border: 1px solid rgba(102, 126, 234, 0.1);
    backdrop-filter: blur(10px);
}

.search-box {
    position: relative;
}

.search-input {
    border: 1px solid rgba(102, 126, 234, 0.2);
    border-radius: 12px;
    padding: 12px 45px 12px 16px;
    transition: var(--transition);
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(5px);
}

.search-input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    transform: translateY(-1px);
    background: white;
}

.clear-btn {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: rgba(102, 126, 234, 0.1);
    color: #667eea;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition);
}

.clear-btn:hover {
    background: rgba(102, 126, 234, 0.2);
    transform: translateY(-50%) scale(1.1);
}

.filter-checkbox {
    background: rgba(255, 255, 255, 0.7);
    border: 1px solid rgba(102, 126, 234, 0.1);
    border-radius: 10px;
    padding: 8px 16px;
    transition: var(--transition);
    cursor: pointer;
}

.filter-checkbox:hover {
    background: rgba(102, 126, 234, 0.05);
    border-color: rgba(102, 126, 234, 0.2);
    transform: translateY(-1px);
}

.filter-checkbox input:checked + label {
    color: #667eea;
    font-weight: 600;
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
    font-size: 1.8rem;
}

.total-card {
    background: var(--primary-gradient);
}

.active-card {
    background: var(--success-gradient);
}

.inactive-card {
    background: var(--warning-gradient);
}

/* Main Content */
.menu-grid-card {
    background: white;
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--card-shadow);
    transition: var(--transition);
}

.menu-grid-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

.menu-grid-card .card-header {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.05) 100%);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(102, 126, 234, 0.1);
    padding: 1.5rem 2rem;
}

.result-count {
    color: #6c757d;
    font-size: 0.9rem;
}

/* Menu Cards */
.menu-card {
    transition: var(--transition);
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--card-shadow);
    border: none;
}

.menu-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.menu-card:hover .quick-actions {
    transform: translateY(0);
}

.quick-actions {
    transform: translateY(100%);
    transition: transform 0.3s ease;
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

.menu-grid-card {
    animation: fadeInLeft 0.6s ease-out;
}

.stats-card:nth-child(1) { animation-delay: 0.1s; }
.stats-card:nth-child(2) { animation-delay: 0.2s; }
.stats-card:nth-child(3) { animation-delay: 0.3s; }

/* Responsive */
@media (max-width: 768px) {
    .page-header h1 {
        font-size: 1.8rem;
    }
    
    .page-header .btn {
        padding: 10px 20px;
    }
    
    .filter-section {
        padding: 20px;
    }
    
    .filter-checkbox {
        padding: 6px 12px;
        font-size: 0.875rem;
    }
    
    .stats-icon {
        width: 50px;
        height: 50px;
        font-size: 1.5rem;
    }
    
    .menu-card {
        margin-bottom: 1.5rem;
    }
    
    .menu-grid-card .card-header {
        padding: 1rem 1.5rem;
    }
}

/* Smooth transitions */
* {
    transition: all 0.2s ease;
}

.btn {
    border-radius: 10px;
    font-weight: 500;
}

.btn:hover {
    transform: translateY(-1px);
}

.card {
    border-radius: var(--border-radius);
}

.badge {
    font-weight: 500;
    border-radius: 8px;
}

.alert {
    border-radius: var(--border-radius);
}

.menu-item.hidden {
    display: none !important;
}

.dropdown-menu {
    border: none;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    border-radius: 12px;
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
    transition: var(--transition);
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

@push('scripts')
<script>
let currentFilters = {
    jenis: [],
    status: [],
    search: ''
};

let pendingDeleteId = null;

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Initialize animations
    initializeAnimations();
    
    // Initialize tooltips
    initializeTooltips();
    
    // Load saved preferences
    loadUserPreferences();
    
    // Safety check for all menu items
    validateMenuData();
});

// Safety function to validate menu data
function validateMenuData() {
    const menuItems = document.querySelectorAll('.menu-item');
    menuItems.forEach(item => {
        const menuId = item.getAttribute('data-menu-id');
        if (!menuId || menuId === '0') {
            console.warn('Menu item found without valid ID:', item);
            // Disable action buttons for invalid items
            const actionButtons = item.querySelectorAll('[onclick*="toggleMenuStatus"], [onclick*="deleteMenu"]');
            actionButtons.forEach(button => {
                button.disabled = true;
                button.title = 'Data menu tidak valid';
                button.classList.add('disabled');
            });
        }
    });
}

// Search Functions
function searchMenus() {
    const searchInput = document.getElementById('searchMenu');
    const clearBtn = document.getElementById('clearSearchBtn');
    
    if (!searchInput) return;
    
    const searchTerm = searchInput.value.toLowerCase().trim();
    currentFilters.search = searchTerm;
    
    // Show/hide clear button
    if (clearBtn) {
        clearBtn.style.display = searchTerm ? 'block' : 'none';
    }
    
    applyCurrentFilters();
}

function clearSearch() {
    const searchInput = document.getElementById('searchMenu');
    const clearBtn = document.getElementById('clearSearchBtn');
    
    if (searchInput) {
        searchInput.value = '';
    }
    if (clearBtn) {
        clearBtn.style.display = 'none';
    }
    
    currentFilters.search = '';
    applyCurrentFilters();
}

// Filter Functions
// Filter Functions - PERBAIKAN
function updateFilters() {
    // Langsung terapkan filter setiap kali checkbox berubah
    applyFilters();
}

function applyFilters() {
    // Get selected filters
    currentFilters.jenis = [];
    currentFilters.status = [];
    
    // Collect jenis filters - PERBAIKAN: gunakan ID yang sesuai dengan HTML
    const jenisCheckboxes = [
        { id: 'filterSiapSaji', value: 'siap_saji' },
        { id: 'filterNasiLauk', value: 'nasi_lauk' }
    ];
    
    jenisCheckboxes.forEach(item => {
        const checkbox = document.getElementById(item.id);
        if (checkbox && checkbox.checked) {
            currentFilters.jenis.push(item.value);
        }
    });
    
    // Collect status filters
    const statusCheckboxes = [
        { id: 'filterActive', value: 'active' },
        { id: 'filterInactive', value: 'inactive' }
    ];
    
    statusCheckboxes.forEach(item => {
        const checkbox = document.getElementById(item.id);
        if (checkbox && checkbox.checked) {
            currentFilters.status.push(item.value);
        }
    });
    
    // Terapkan filter
    applyCurrentFilters();
    updateFilterBadge();
    updateActiveFiltersDisplay();
}

// Apply current filters and search - DIPERBAIKI
function applyCurrentFilters() {
    const searchTerm = currentFilters.search;
    const jenisFilters = currentFilters.jenis;
    const statusFilters = currentFilters.status;
    
    const menuItems = document.querySelectorAll('.menu-item');
    
    let visibleCount = 0;
    
    menuItems.forEach(item => {
        let isVisible = true;
        
        // Search filter
        if (searchTerm) {
            const menuName = item.getAttribute('data-name');
            if (!menuName || !menuName.includes(searchTerm)) {
                isVisible = false;
            }
        }
        
        // Jenis filter
        if (jenisFilters.length > 0) {
            const menuJenis = item.getAttribute('data-jenis');
            if (!jenisFilters.includes(menuJenis)) {
                isVisible = false;
            }
        }
        
        // Status filter
        if (statusFilters.length > 0) {
            const menuStatus = item.getAttribute('data-status');
            if (!statusFilters.includes(menuStatus)) {
                isVisible = false;
            }
        }
        
        // Tampilkan atau sembunyikan item
        if (isVisible) {
            item.style.display = '';
            item.classList.remove('hidden');
            visibleCount++;
        } else {
            item.style.display = 'none';
            item.classList.add('hidden');
        }
    });
    
    // Update count display
    updateCountDisplay(visibleCount, menuItems.length);
    
    // Show empty state if needed
    showEmptyStateIfNeeded(visibleCount, searchTerm, jenisFilters, statusFilters);
    
    console.log('Filter applied:', {
        search: searchTerm,
        jenis: jenisFilters,
        status: statusFilters,
        visible: visibleCount,
        total: menuItems.length
    });
}

// Clear filters - DIPERBAIKI
function clearFilters() {
    // Uncheck all filter checkboxes dengan ID yang benar
    const checkboxIds = [
        'filterSiapSaji',
        'filterNasiLauk', 
        'filterActive',
        'filterInactive'
    ];
    
    checkboxIds.forEach(id => {
        const checkbox = document.getElementById(id);
        if (checkbox) {
            checkbox.checked = false;
        }
    });
    
    currentFilters.jenis = [];
    currentFilters.status = [];
    
    applyCurrentFilters();
    updateFilterBadge();
    updateActiveFiltersDisplay();
}

function updateFilterBadge() {
    const filterCount = currentFilters.jenis.length + currentFilters.status.length;
    const badge = document.getElementById('filterCount');
    
    if (badge) {
        if (filterCount > 0) {
            badge.textContent = filterCount;
            badge.style.display = 'inline-block';
        } else {
            badge.style.display = 'none';
        }
    }
}

function updateActiveFiltersDisplay() {
    const activeFiltersDiv = document.getElementById('activeFiltersDisplay');
    const activeFiltersList = document.getElementById('activeFiltersList');
    
    if (!activeFiltersDiv || !activeFiltersList) return;
    
    let filters = [];
    
    // Add jenis filters
    currentFilters.jenis.forEach(jenis => {
        let label = getJenisLabel(jenis);
        filters.push(`<span class="badge bg-primary me-1">${label}</span>`);
    });
    
    // Add status filters
    currentFilters.status.forEach(status => {
        let label = status === 'active' ? 'Aktif' : 'Tidak Aktif';
        let badgeClass = status === 'active' ? 'bg-success' : 'bg-warning';
        filters.push(`<span class="badge ${badgeClass} me-1">${label}</span>`);
    });
    
    if (filters.length > 0) {
        activeFiltersList.innerHTML = filters.join('');
        activeFiltersDiv.style.display = 'block';
    } else {
        activeFiltersDiv.style.display = 'none';
    }
}


function updateCountDisplay(visibleCount, totalCount) {
    const filteredCountSpan = document.getElementById('filteredCount');
    
    if (filteredCountSpan) {
        if (visibleCount < totalCount) {
            const countSpan = filteredCountSpan.querySelector('.fw-bold');
            if (countSpan) {
                countSpan.textContent = visibleCount;
            }
            filteredCountSpan.style.display = 'inline';
        } else {
            filteredCountSpan.style.display = 'none';
        }
    }
}

function showEmptyStateIfNeeded(visibleCount, searchTerm, jenisFilters, statusFilters) {
    let emptyStateId = 'cardEmptyState';
    let existingEmptyState = document.getElementById(emptyStateId);
    
    if (visibleCount === 0) {
        if (!existingEmptyState) {
            const emptyDiv = document.createElement('div');
            emptyDiv.id = emptyStateId;
            emptyDiv.className = 'col-12';
            
            let emptyMessage = '';
            let emptyIcon = 'fa-search';
            
            if (searchTerm) {
                emptyMessage = `Tidak ada menu yang sesuai dengan pencarian "<strong>${searchTerm}</strong>"`;
            } else if (jenisFilters.length > 0 || statusFilters.length > 0) {
                emptyMessage = 'Tidak ada menu yang sesuai dengan filter yang dipilih';
                emptyIcon = 'fa-filter';
            } else {
                emptyMessage = 'Belum ada menu makanan';
                emptyIcon = 'fa-hamburger';
            }
            
            emptyDiv.innerHTML = `
                <div class="text-center text-muted py-5">
                    <i class="fas ${emptyIcon} fa-4x mb-3 opacity-50"></i>
                    <h5>Menu tidak ditemukan</h5>
                    <p>${emptyMessage}</p>
                    <div class="d-flex gap-2 justify-content-center">
                        ${searchTerm || jenisFilters.length > 0 || statusFilters.length > 0 ? 
                            '<button class="btn btn-outline-secondary" onclick="clearAllFilters()"><i class="fas fa-times me-1"></i>Reset Filter</button>' : ''}
                        <a href="{{ route('daftar-menu.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Tambah Menu
                        </a>
                    </div>
                </div>
            `;
            
            const container = document.getElementById('cardViewContainer');
            if (container) {
                container.appendChild(emptyDiv);
            }
        }
    } else if (existingEmptyState) {
        existingEmptyState.remove();
    }
}


// Action Functions with improved safety
function toggleMenuStatus(menuId, currentStatus) {
    if (!menuId || menuId === '0') {
        showToast('Error: ID menu tidak valid', 'error');
        return;
    }
    
    const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
    const actionText = newStatus === 'active' ? 'mengaktifkan' : 'menonaktifkan';
    
    if (confirm(`Yakin ingin ${actionText} menu ini?`)) {
        showLoading();
        
        // Create form for status toggle
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `{{ route('daftar-menu.index') }}/${menuId}`;
        
        // Add CSRF token
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        // Add method override
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PUT';
        
        // Add status change flag
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'toggle_status';
        statusInput.value = newStatus;
        
        form.appendChild(csrfToken);
        form.appendChild(methodInput);
        form.appendChild(statusInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

function deleteMenu(menuId, menuName) {
    if (!menuId || menuId === '0') {
        showToast('Error: ID menu tidak valid', 'error');
        return;
    }
    
    pendingDeleteId = menuId;
    const deleteMenuNameElement = document.getElementById('deleteMenuName');
    if (deleteMenuNameElement) {
        deleteMenuNameElement.textContent = menuName || 'Menu ini';
    }
    
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();
}

function confirmDelete() {
    if (pendingDeleteId && pendingDeleteId !== '0') {
        showLoading();
        
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `{{ route('daftar-menu.index') }}/${pendingDeleteId}`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        form.appendChild(csrfToken);
        form.appendChild(methodInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

function bulkAction(action) {
    const visibleItems = document.querySelectorAll('.menu-item:not(.hidden)');
    
    if (visibleItems.length === 0) {
        showToast('Tidak ada menu yang dapat diproses', 'warning');
        return;
    }
    
    const actionText = action === 'activate' ? 'mengaktifkan' : 'menonaktifkan';
    
    if (confirm(`Yakin ingin ${actionText} ${visibleItems.length} menu yang ditampilkan?`)) {
        showToast(`Sedang memproses ${actionText} ${visibleItems.length} menu...`, 'info');
        
        // Implementation for bulk actions would go here
        // This is a placeholder - you'd need to implement the backend endpoint
    }
}

function exportData() {
    showToast('Sedang mempersiapkan export data...', 'info');
    // Implementation for export would go here
}

// Utility Functions
function showLoading() {
    const loadingModalElement = document.getElementById('loadingModal');
    if (loadingModalElement) {
        const loadingModal = new bootstrap.Modal(loadingModalElement);
        loadingModal.show();
    }
}

function hideLoading() {
    const loadingModalElement = document.getElementById('loadingModal');
    if (loadingModalElement) {
        const loadingModal = bootstrap.Modal.getInstance(loadingModalElement);
        if (loadingModal) {
            loadingModal.hide();
        }
    }
}

function showToast(message, type = 'success') {
    // Create toast element
    const iconMap = {
        success: 'fa-check',
        error: 'fa-exclamation-triangle',
        warning: 'fa-exclamation-triangle',
        info: 'fa-info-circle'
    };
    
    const bgMap = {
        success: 'bg-success',
        error: 'bg-danger',
        warning: 'bg-warning',
        info: 'bg-info'
    };
    
    const toastHtml = `
        <div class="toast align-items-center text-white ${bgMap[type] || bgMap.success} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas ${iconMap[type] || iconMap.success} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    
    // Add to toast container or create one
    let toastContainer = document.querySelector('.toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        document.body.appendChild(toastContainer);
    }
    
    const toastElement = document.createElement('div');
    toastElement.innerHTML = toastHtml;
    toastContainer.appendChild(toastElement.firstElementChild);
    
    const toast = new bootstrap.Toast(toastElement.firstElementChild);
    toast.show();
    
    // Remove element after it's hidden
    toastElement.firstElementChild.addEventListener('hidden.bs.toast', function() {
        this.remove();
    });
}

function initializeAnimations() {
    // Add fade-in animation to cards
    const cards = document.querySelectorAll('.menu-card, .card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('fade-in');
    });
}

function initializeTooltips() {
    // Initialize Bootstrap tooltips if available
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
}

function saveUserPreferences() {
    const preferences = {
        filters: currentFilters
    };
    
    try {
        localStorage.setItem('menuPreferences', JSON.stringify(preferences));
    } catch (e) {
        console.warn('Unable to save preferences:', e);
    }
}

function loadUserPreferences() {
    try {
        const saved = localStorage.getItem('menuPreferences');
        if (saved) {
            const preferences = JSON.parse(saved);
            
            // Apply filters
            if (preferences.filters) {
                currentFilters = { ...currentFilters, ...preferences.filters };
                
                // Set filter checkboxes
                preferences.filters.jenis?.forEach(jenis => {
                    const filterName = 'filter' + jenis.charAt(0).toUpperCase() + jenis.slice(1).replace('_', '');
                    const checkbox = document.getElementById(filterName);
                    if (checkbox) checkbox.checked = true;
                });
                
                preferences.filters.status?.forEach(status => {
                    const filterName = 'filter' + status.charAt(0).toUpperCase() + status.slice(1);
                    const checkbox = document.getElementById(filterName);
                    if (checkbox) checkbox.checked = true;
                });
                
                // Apply search
                if (preferences.filters.search) {
                    const searchInput = document.getElementById('searchMenu');
                    if (searchInput) {
                        searchInput.value = preferences.filters.search;
                    }
                }
            }
            
            // Apply all filters
            setTimeout(() => {
                applyCurrentFilters();
                updateFilterBadge();
                updateActiveFiltersDisplay();
            }, 100);
        }
    } catch (e) {
        console.warn('Error loading user preferences:', e);
    }
}

// Helper function to get jenis label
function getJenisLabel(jenis) {
    switch(jenis) {
        case 'siap_saji': return 'Siap Saji';
        case 'nasi_lauk': return 'Nasi + Lauk';
        case 'buah': return 'Buah';
        default: return jenis ? jenis.charAt(0).toUpperCase() + jenis.slice(1).replace('_', ' ') : '';
    }
}
</script>
@endpush

@endsection