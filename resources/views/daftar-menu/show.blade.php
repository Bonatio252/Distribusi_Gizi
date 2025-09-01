@extends('layouts.app')

@section('title', 'Detail Menu - Sistem MBG')
@section('page-title', 'Detail Menu: ' . $daftarmenu->nama)

@push('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('daftar-menu.index') }}">Daftar Menu</a></li>
<li class="breadcrumb-item active">{{ Str::limit($daftarmenu->nama, 30) }}</li>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header fade-in-up mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center mb-3">
                    <div class="menu-icon me-4">
                        <i class="bi bi-card-text"></i>
                    </div>
                    <div>
                        <h1 class="mb-2">{{ $daftarmenu->nama }}</h1>
                        <p class="mb-0 opacity-75">Detail lengkap menu makanan bergizi untuk program MBG</p>
                    </div>
                </div>
                <div class="status-badges">
                    <span class="status-badge {{ $daftarmenu->status === 'active' ? 'status-active' : 'status-inactive' }}">
                        <i class="bi bi-{{ $daftarmenu->status === 'active' ? 'check-circle' : 'x-circle' }} me-2"></i>
                        {{ $daftarmenu->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                    <span class="type-badge">
                        <i class="bi bi-{{ $daftarmenu->jenis === 'siap_saji' ? 'cup-hot' : 'bowl-hot' }} me-2"></i>
                        @switch($daftarmenu->jenis)
                            @case('siap_saji')
                                Siap Saji
                                @break
                            @case('nasi_lauk')
                                Nasi + Lauk
                                @break
                            @default
                                {{ ucfirst(str_replace('_', ' ', $daftarmenu->jenis)) }}
                        @endswitch
                    </span>
                </div>
            </div>
            <div class="col-md-4 text-end">
                <div class="d-flex gap-2 justify-content-end flex-wrap">
                    <a href="{{ route('daftar-menu.edit', $daftarmenu->id) }}" class="btn btn-light">
                        <i class="bi bi-pencil-square me-2"></i>
                        Edit Menu
                    </a>
                    <a href="{{ route('daftar-menu.index') }}" class="btn btn-outline-light">
                        <i class="bi bi-arrow-left me-2"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="row g-3 mb-4">
        <div class="col-lg-4 col-md-6">
            <div class="stats-card ingredients-card">
                <div class="card-body text-white d-flex align-items-center">
                    <div class="stats-icon me-3">
                        <i class="bi bi-list-ul fs-2"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">{{ is_array($daftarmenu->komposisi) ? count($daftarmenu->komposisi) : 0 }}</h3>
                        <p class="mb-0 opacity-75">Bahan Makanan</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="stats-card created-card">
                <div class="card-body text-white d-flex align-items-center">
                    <div class="stats-icon me-3">
                        <i class="bi bi-calendar-plus fs-2"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">{{ $daftarmenu->created_at ? $daftarmenu->created_at->format('d M Y') : 'N/A' }}</h6>
                        <p class="mb-0 opacity-75">{{ $daftarmenu->created_at ? $daftarmenu->created_at->diffForHumans() : 'Tidak ada data' }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-12">
            <div class="stats-card updated-card">
                <div class="card-body text-white d-flex align-items-center">
                    <div class="stats-icon me-3">
                        <i class="bi bi-clock-history fs-2"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">{{ $daftarmenu->updated_at ? $daftarmenu->updated_at->format('d M Y') : 'N/A' }}</h6>
                        <p class="mb-0 opacity-75">{{ $daftarmenu->updated_at ? $daftarmenu->updated_at->diffForHumans() : 'Tidak ada update' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

<div class="row">
    <!-- Left Column - Menu Information -->
    <div class="col-lg-6 mb-4">
        <!-- Main Menu Card -->
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0 fw-bold text-primary d-flex align-items-center justify-content-between">
                    <span>
                        <i class="fas fa-hamburger me-2"></i>
                        Informasi Menu
                    </span>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('daftar-menu.edit', $daftarmenu->id) }}">
                                <i class="fas fa-edit me-2 text-warning"></i>Edit Menu
                            </a></li>
                            <li><a class="dropdown-item" href="#" onclick="toggleMenuStatus()">
                                <i class="fas fa-toggle-{{ $daftarmenu->status === 'active' ? 'off' : 'on' }} me-2 text-{{ $daftarmenu->status === 'active' ? 'warning' : 'success' }}"></i>
                                {{ $daftarmenu->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                            </a></li>
                            @if($daftarmenu->foto)
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="#" onclick="deletePhoto()">
                                    <i class="fas fa-trash me-2"></i>Hapus Foto
                                </a></li>
                            @endif
                        </ul>
                    </div>
                </h5>
            </div>
            <div class="card-body p-0">
                <!-- Photo Section -->
                <div class="position-relative">
                    @if($daftarmenu->foto)
                        <img src="{{ Storage::url($daftarmenu->foto) }}" 
                             alt="{{ $daftarmenu->nama }}" 
                             class="img-fluid w-100" 
                             style="height: 300px; object-fit: cover;"
                             id="menuPhoto">
                        <div class="position-absolute bottom-0 start-0 end-0 bg-gradient-dark text-white p-3">
                            <div class="d-flex justify-content-between align-items-end">
                                <div>
                                    <h6 class="mb-1 fw-bold">{{ $daftarmenu->nama }}</h6>
                                    <small class="opacity-75">
                                        <i class="fas fa-camera me-1"></i>
                                        Foto menu makanan
                                    </small>
                                </div>
                                <button class="btn btn-sm btn-light" onclick="viewFullImage()">
                                    <i class="fas fa-expand-alt"></i>
                                </button>
                            </div>
                        </div>
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 300px;">
                            <div class="text-center text-muted">
                                <i class="fas fa-image fa-4x mb-3 opacity-50"></i>
                                <h6 class="text-muted">Tidak ada foto</h6>
                                <a href="{{ route('daftar-menu.edit', $daftarmenu->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-plus me-1"></i>Tambah Foto
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
                
                <!-- Details Table -->
                <div class="p-4">
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <td width="35%" class="text-muted fw-bold">
                                        <i class="fas fa-tag me-2 text-primary"></i>Nama Menu:
                                    </td>
                                    <td>
                                        <span class="fw-bold">{{ $daftarmenu->nama }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted fw-bold">
                                        <i class="fas fa-tags me-2 text-primary"></i>Jenis Menu:
                                    </td>
                                    <td>
                                        <span class="badge {{ $daftarmenu->jenis === 'siap_saji' ? 'bg-warning' : 'bg-primary' }} fs-6">
                                            <i class="fas {{ $daftarmenu->jenis === 'siap_saji' ? 'fa-utensils' : 'fa-rice' }} me-1"></i>
                                            @switch($daftarmenu->jenis)
                                                @case('siap_saji')
                                                    Siap Saji
                                                    @break
                                                @case('nasi_lauk')
                                                    Nasi + Lauk
                                                    @break
                                                @default
                                                    {{ ucfirst(str_replace('_', ' ', $daftarmenu->jenis)) }}
                                            @endswitch
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted fw-bold">
                                        <i class="fas fa-toggle-on me-2 text-primary"></i>Status:
                                    </td>
                                    <td>
                                        <span class="badge {{ $daftarmenu->status === 'active' ? 'bg-success' : 'bg-warning' }} fs-6" id="statusBadge">
                                            <i class="fas fa-{{ $daftarmenu->status === 'active' ? 'check' : 'times' }} me-1"></i>
                                            {{ $daftarmenu->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </td>
                                </tr>
                                @if($daftarmenu->created_at)
                                <tr>
                                    <td class="text-muted fw-bold">
                                        <i class="fas fa-calendar-plus me-2 text-primary"></i>Dibuat:
                                    </td>
                                    <td>
                                        <span class="fw-bold">{{ $daftarmenu->created_at->format('d M Y H:i') }}</span>
                                        <small class="text-muted">({{ $daftarmenu->created_at->diffForHumans() }})</small>
                                    </td>
                                </tr>
                                @endif
                                @if($daftarmenu->updated_at)
                                <tr>
                                    <td class="text-muted fw-bold">
                                        <i class="fas fa-calendar-edit me-2 text-primary"></i>Terakhir Update:
                                    </td>
                                    <td>
                                        <span class="fw-bold">{{ $daftarmenu->updated_at->format('d M Y H:i') }}</span>
                                        <small class="text-muted">({{ $daftarmenu->updated_at->diffForHumans() }})</small>
                                    </td>
                                </tr>
                                @endif
                                @if($daftarmenu->keterangan)
                                <tr>
                                    <td class="text-muted fw-bold align-top">
                                        <i class="fas fa-sticky-note me-2 text-primary"></i>Keterangan:
                                    </td>
                                    <td>
                                        <div class="bg-light p-3 rounded">
                                            <i class="fas fa-quote-left text-muted me-1"></i>
                                            {{ $daftarmenu->keterangan }}
                                            <i class="fas fa-quote-right text-muted ms-1"></i>
                                        </div>
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Right Column - Composition & Actions -->
    <div class="col-lg-6 mb-4">
        <!-- Composition Card -->
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-primary">
                        <i class="fas fa-list-ul me-2"></i>
                        Komposisi Bahan
                    </h5>
                    <span class="badge bg-info">{{ is_array($daftarmenu->komposisi) ? count($daftarmenu->komposisi) : 0 }} Bahan</span>
                </div>
            </div>
            <div class="card-body">
                @if(is_array($daftarmenu->komposisi) && count($daftarmenu->komposisi) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="60%">
                                        <i class="fas fa-seedling me-1"></i>Nama Bahan
                                    </th>
                                    <th width="35%">
                                        <i class="fas fa-weight me-1"></i>Jumlah
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $index = 1; @endphp
                                @foreach($daftarmenu->komposisi as $bahan => $jumlah)
                                    <tr class="ingredient-row">
                                        <td class="text-center">
                                            <span class="badge bg-secondary rounded-circle">{{ $index }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ingredient-icon me-2">
                                                    <i class="fas fa-circle text-primary" style="font-size: 8px;"></i>
                                                </div>
                                                <span class="fw-bold">{{ $bahan }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info fs-6">{{ $jumlah }}</span>
                                        </td>
                                    </tr>
                                    @php $index++; @endphp
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        <div class="alert alert-info border-0">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-info-circle me-2 mt-1"></i>
                                <div>
                                    <strong>Informasi Porsi:</strong><br>
                                    <small>Komposisi di atas adalah untuk <strong>1 porsi menu</strong>. Sesuaikan jumlah bahan sesuai kebutuhan distribusi.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-list-slash fa-4x mb-3 opacity-50"></i>
                        <h6>Tidak ada komposisi bahan</h6>
                        <p class="text-muted mb-3">Menu ini belum memiliki komposisi bahan yang tercatat</p>
                        <a href="{{ route('daftar-menu.edit', $daftarmenu->id) }}" class="btn btn-outline-primary">
                            <i class="fas fa-plus me-1"></i>Tambah Komposisi
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

    <!-- Quick Actions Card -->
    <div class="actions-card">
        <div class="card-header">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-lightning me-2"></i>
                Aksi Cepat
            </h5>
        </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-2 col-sm-4 col-6">
                <a href="{{ route('daftar-menu.edit', $daftarmenu->id) }}" 
                   class="btn btn-outline-warning w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                    <i class="fas fa-edit fa-2x mb-2"></i>
                    <span class="small fw-bold">Edit Menu</span>
                </a>
            </div>
            
            <div class="col-md-2 col-sm-4 col-6">
                <button type="button" 
                        class="btn btn-outline-{{ $daftarmenu->status === 'active' ? 'warning' : 'success' }} w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3" 
                        onclick="toggleMenuStatus()">
                    <i class="fas fa-toggle-{{ $daftarmenu->status === 'active' ? 'off' : 'on' }} fa-2x mb-2"></i>
                    <span class="small fw-bold">{{ $daftarmenu->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}</span>
                </button>
            </div>
            
            
            <div class="col-md-2 col-sm-4 col-6">
                <button type="button" 
                        class="btn btn-outline-danger w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3" 
                        onclick="deleteMenu()">
                    <i class="fas fa-trash fa-2x mb-2"></i>
                    <span class="small fw-bold">Hapus</span>
                </button>
            </div>
        </div>
    </div>
    </div>

</div> <!-- End container-fluid -->

<!-- Modals -->
@if($daftarmenu->foto)
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0">
            <div class="modal-header border-0 bg-dark text-white">
                <h5 class="modal-title">
                    <i class="fas fa-image me-2"></i>{{ $daftarmenu->nama }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <img src="{{ Storage::url($daftarmenu->foto) }}" 
                     class="img-fluid w-100" 
                     alt="{{ $daftarmenu->nama }}"
                     style="max-height: 70vh; object-fit: contain;">
            </div>
        </div>
    </div>
</div>
@endif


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

.menu-icon {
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

.status-badge,
.type-badge {
    background: rgba(255,255,255,0.2);
    border: 1px solid rgba(255,255,255,0.3);
    backdrop-filter: blur(10px);
    color: white;
    padding: 8px 16px;
    border-radius: 10px;
    font-weight: 500;
    font-size: 0.9rem;
}

.status-active {
    background: rgba(67, 233, 123, 0.3);
    border-color: rgba(67, 233, 123, 0.5);
}

.status-inactive {
    background: rgba(255, 107, 107, 0.3);
    border-color: rgba(255, 107, 107, 0.5);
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

.ingredients-card {
    background: var(--success-gradient);
}

.created-card {
    background: var(--info-gradient);
}

.updated-card {
    background: var(--warning-gradient);
}

/* Action Cards */
.actions-card {
    background: white;
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--card-shadow);
    transition: var(--transition);
    border: none;
}

.actions-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

.actions-card .card-header {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.05) 100%);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(102, 126, 234, 0.1);
    padding: 1.5rem 2rem;
}

.action-btn {
    background: white;
    border: 1px solid rgba(102, 126, 234, 0.1);
    border-radius: 12px;
    padding: 20px;
    text-decoration: none;
    color: inherit;
    transition: var(--transition);
    display: flex;
    align-items: center;
    height: 100%;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.action-btn:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    color: inherit;
    text-decoration: none;
}

.action-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 16px;
    transition: var(--transition);
}

.edit-btn .action-icon {
    background: linear-gradient(135deg, rgba(255, 193, 7, 0.15) 0%, rgba(255, 152, 0, 0.1) 100%);
    color: #f57c00;
}

.edit-btn:hover .action-icon {
    background: var(--warning-gradient);
    color: white;
}

.toggle-btn.activate .action-icon {
    background: linear-gradient(135deg, rgba(40, 167, 69, 0.15) 0%, rgba(25, 135, 84, 0.1) 100%);
    color: #28a745;
}

.toggle-btn.activate:hover .action-icon {
    background: var(--success-gradient);
    color: white;
}

.toggle-btn.deactivate .action-icon {
    background: linear-gradient(135deg, rgba(255, 193, 7, 0.15) 0%, rgba(255, 152, 0, 0.1) 100%);
    color: #f57c00;
}

.toggle-btn.deactivate:hover .action-icon {
    background: var(--warning-gradient);
    color: white;
}

.delete-btn .action-icon {
    background: linear-gradient(135deg, rgba(220, 53, 69, 0.15) 0%, rgba(220, 53, 69, 0.1) 100%);
    color: #dc3545;
}

.delete-btn:hover .action-icon {
    background: var(--danger-gradient);
    color: white;
}

/* Card Styling */
.card {
    border-radius: var(--border-radius);
    transition: var(--transition);
    border: none;
    box-shadow: var(--card-shadow);
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

.btn {
    border-radius: 10px;
    font-weight: 500;
    transition: var(--transition);
}

.ingredient-row {
    transition: var(--transition);
}

.ingredient-row:hover {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.02) 100%);
    transform: translateX(5px);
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

.fade-in-up {
    animation: fadeInUp 0.6s ease-out;
}

.stats-card {
    animation: fadeInUp 0.6s ease-out;
}

.stats-card:nth-child(1) { animation-delay: 0.1s; }
.stats-card:nth-child(2) { animation-delay: 0.2s; }
.stats-card:nth-child(3) { animation-delay: 0.3s; }

/* Responsive */
@media (max-width: 768px) {
    .page-header h1 {
        font-size: 2rem;
    }
    
    .menu-icon {
        width: 60px;
        height: 60px;
        font-size: 2rem;
    }
    
    .action-btn {
        padding: 16px;
    }
    
    .action-icon {
        width: 50px;
        height: 50px;
        margin-right: 12px;
    }
}
</style>
@endpush

@push('scripts')
<script>
// Menu data with safe fallbacks
const daftarmenu = {
    id: {{ $daftarmenu->id ?? 0 }},
    nama: @json($daftarmenu->nama ?? ''),
    jenis: @json($daftarmenu->jenis ?? ''),
    status: @json($daftarmenu->status ?? 'inactive'),
    komposisi: @json($daftarmenu->komposisi ?? []),
    keterangan: @json($daftarmenu->keterangan ?? ''),
    foto: @json($daftarmenu->foto ?? null)
};

// Toggle menu status
function toggleMenuStatus() {
    if (!daftarmenu.id) {
        alert('Error: Data menu tidak valid');
        return;
    }
    
    const isActive = daftarmenu.status === 'active';
    const newStatus = isActive ? 'inactive' : 'active';
    
    if (confirm(`Yakin ingin ${isActive ? 'menonaktifkan' : 'mengaktifkan'} menu ini?`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `{{ route('daftar-menu.index') }}/${daftarmenu.id}`;
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PUT';
        
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = newStatus;
        
        // Copy current data to maintain them
        const namaInput = document.createElement('input');
        namaInput.type = 'hidden';
        namaInput.name = 'nama';
        namaInput.value = daftarmenu.nama;
        
        const jenisInput = document.createElement('input');
        jenisInput.type = 'hidden';
        jenisInput.name = 'jenis';
        jenisInput.value = daftarmenu.jenis;
        
        // Convert komposisi back to string format
        const komposisiInput = document.createElement('input');
        komposisiInput.type = 'hidden';
        komposisiInput.name = 'komposisi';
        let komposisiString = '';
        if (daftarmenu.komposisi && typeof daftarmenu.komposisi === 'object') {
            komposisiString = Object.entries(daftarmenu.komposisi)
                .map(([bahan, jumlah]) => `${bahan}: ${jumlah}`)
                .join('\n');
        }
        komposisiInput.value = komposisiString;
        
        form.appendChild(csrfInput);
        form.appendChild(methodInput);
        form.appendChild(statusInput);
        form.appendChild(namaInput);
        form.appendChild(jenisInput);
        form.appendChild(komposisiInput);
        
        if (daftarmenu.keterangan) {
            const keteranganInput = document.createElement('input');
            keteranganInput.type = 'hidden';
            keteranganInput.name = 'keterangan';
            keteranganInput.value = daftarmenu.keterangan;
            form.appendChild(keteranganInput);
        }
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Delete menu
function deleteMenu() {
    if (!daftarmenu.id) {
        alert('Error: Data menu tidak valid');
        return;
    }
    
    if (confirm('Yakin ingin menghapus menu ini? Tindakan ini tidak dapat dibatalkan.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `{{ route('daftar-menu.index') }}/${daftarmenu.id}`;
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        form.appendChild(csrfInput);
        form.appendChild(methodInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

// View full image
function viewFullImage() {
    if (daftarmenu.foto) {
        const modal = new bootstrap.Modal(document.getElementById('imageModal'));
        modal.show();
    }
}

// Share menu
function shareMenu() {
    const modal = new bootstrap.Modal(document.getElementById('shareModal'));
    modal.show();
}

function copyToClipboard() {
    const shareLink = document.getElementById('shareLink');
    shareLink.select();
    document.execCommand('copy');
    alert('Link berhasil disalin!');
}

function shareViaWhatsApp() {
    if (!daftarmenu.id) return;
    
    const jenisLabel = getJenisLabel(daftarmenu.jenis);
    const statusLabel = daftarmenu.status === 'active' ? 'Aktif' : 'Tidak Aktif';
    const text = `Menu Makanan Bergizi: ${daftarmenu.nama}\n\nJenis: ${jenisLabel}\nStatus: ${statusLabel}\n\nLihat detail: ${document.getElementById('shareLink').value}`;
    window.open(`https://wa.me/?text=${encodeURIComponent(text)}`, '_blank');
}

function shareViaEmail() {
    if (!daftarmenu.id) return;
    
    const subject = `Menu Makanan Bergizi: ${daftarmenu.nama}`;
    const body = `Informasi menu: ${daftarmenu.nama}\nDetail: ${document.getElementById('shareLink').value}`;
    window.location.href = `mailto:?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
}

// Print composition
function printComposition() {
    if (!daftarmenu.id) return;
    
    const printWindow = window.open('', '_blank');
    let compositionRows = '';
    
    if (daftarmenu.komposisi && typeof daftarmenu.komposisi === 'object') {
        let index = 1;
        Object.entries(daftarmenu.komposisi).forEach(([bahan, jumlah]) => {
            compositionRows += `<tr><td>${index}</td><td>${bahan}</td><td>${jumlah}</td></tr>`;
            index++;
        });
    }
    
    const jenisLabel = getJenisLabel(daftarmenu.jenis);
    const statusLabel = daftarmenu.status === 'active' ? 'Aktif' : 'Tidak Aktif';
    
    const printContent = `
        <html>
        <head>
            <title>Komposisi Menu: ${daftarmenu.nama}</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .header { text-align: center; margin-bottom: 30px; }
                .info { margin-bottom: 20px; }
                table { border-collapse: collapse; width: 100%; margin-top: 20px; }
                th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
                th { background-color: #f8f9fa; font-weight: bold; }
                .footer { margin-top: 30px; text-align: center; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>Komposisi Menu Makanan Bergizi</h1>
                <h2>${daftarmenu.nama}</h2>
            </div>
            <div class="info">
                <p><strong>Jenis Menu:</strong> ${jenisLabel}</p>
                <p><strong>Status:</strong> ${statusLabel}</p>
                ${daftarmenu.keterangan ? `<p><strong>Keterangan:</strong> ${daftarmenu.keterangan}</p>` : ''}
            </div>
            <table>
                <thead>
                    <tr>
                        <th width="10%">No</th>
                        <th width="60%">Nama Bahan</th>
                        <th width="30%">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    ${compositionRows || '<tr><td colspan="3" style="text-align: center;">Tidak ada komposisi bahan</td></tr>'}
                </tbody>
            </table>
            <div class="footer">
                <p>Dicetak pada: ${new Date().toLocaleString('id-ID')}</p>
                <p>Sistem MBG - Makanan Bergizi</p>
            </div>
        </body>
        </html>
    `;
    
    printWindow.document.write(printContent);
    printWindow.document.close();
    printWindow.print();
}

// Duplicate menu
function duplicateMenu() {
    if (!daftarmenu.id) return;
    
    let komposisiString = '';
    if (daftarmenu.komposisi && typeof daftarmenu.komposisi === 'object') {
        komposisiString = Object.entries(daftarmenu.komposisi)
            .map(([bahan, jumlah]) => `${bahan}: ${jumlah}`)
            .join('\n');
    }
    
    const params = new URLSearchParams({
        nama: `Salinan ${daftarmenu.nama}`,
        jenis: daftarmenu.jenis || '',
        komposisi: komposisiString,
        keterangan: daftarmenu.keterangan || ''
    });
    
    window.location.href = `{{ route('daftar-menu.create') }}?${params.toString()}`;
}

// Delete photo
function deletePhoto() {
    if (!daftarmenu.id) {
        alert('Error: Data menu tidak valid');
        return;
    }
    
    if (confirm('Yakin ingin menghapus foto menu?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `{{ route('daftar-menu.index') }}/${daftarmenu.id}`;
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PUT';
        
        const deletePhotoInput = document.createElement('input');
        deletePhotoInput.type = 'hidden';
        deletePhotoInput.name = 'delete_foto';
        deletePhotoInput.value = '1';
        
        // Copy current data to maintain them
        const namaInput = document.createElement('input');
        namaInput.type = 'hidden';
        namaInput.name = 'nama';
        namaInput.value = daftarmenu.nama;
        
        const jenisInput = document.createElement('input');
        jenisInput.type = 'hidden';
        jenisInput.name = 'jenis';
        jenisInput.value = daftarmenu.jenis;
        
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = daftarmenu.status;
        
        // Convert komposisi back to string format
        const komposisiInput = document.createElement('input');
        komposisiInput.type = 'hidden';
        komposisiInput.name = 'komposisi';
        let komposisiString = '';
        if (daftarmenu.komposisi && typeof daftarmenu.komposisi === 'object') {
            komposisiString = Object.entries(daftarmenu.komposisi)
                .map(([bahan, jumlah]) => `${bahan}: ${jumlah}`)
                .join('\n');
        }
        komposisiInput.value = komposisiString;
        
        form.appendChild(csrfInput);
        form.appendChild(methodInput);
        form.appendChild(deletePhotoInput);
        form.appendChild(namaInput);
        form.appendChild(jenisInput);
        form.appendChild(statusInput);
        form.appendChild(komposisiInput);
        
        if (daftarmenu.keterangan) {
            const keteranganInput = document.createElement('input');
            keteranganInput.type = 'hidden';
            keteranganInput.name = 'keterangan';
            keteranganInput.value = daftarmenu.keterangan;
            form.appendChild(keteranganInput);
        }
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Helper function to get jenis label
function getJenisLabel(jenis) {
    switch(jenis) {
        case 'siap_saji': return 'Siap Saji';
        case 'nasi_lauk': return 'Nasi + Lauk';
        default: return jenis ? jenis.charAt(0).toUpperCase() + jenis.slice(1).replace('_', ' ') : '';
    }
}

// Safety checks on page load
document.addEventListener('DOMContentLoaded', function() {
    // Check if menu data is valid
    if (!daftarmenu.id) {
        console.warn('Menu data is invalid or missing ID');
        
        // Disable action buttons if no valid ID
        const actionButtons = document.querySelectorAll('[onclick*="toggleMenuStatus"], [onclick*="deleteMenu"], [onclick*="deletePhoto"]');
        actionButtons.forEach(button => {
            button.disabled = true;
            button.title = 'Data menu tidak valid';
            button.classList.add('disabled');
        });
    }
});
</script>
@endpush

@endsection