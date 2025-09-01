@extends('layouts.app')

@section('page-title', 'Data Sekolah')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="page-header fade-in-up mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="mb-2">
                    <i class="bi bi-mortarboard-fill me-3"></i>
                    Data Sekolah
                </h1>
                <p class="mb-0 opacity-75">Kelola data sekolah penerima Makanan Bergizi Gratis (MBG)</p>
            </div>
            <div class="col-md-4 text-end">
                <div class="d-flex gap-2 justify-content-end flex-wrap">
                    <a href="{{ route('laporan.index') }}" class="btn btn-outline-light">
                        <i class="bi bi-file-earmark-bar-graph me-1"></i>
                        Laporan
                    </a>
                    <a href="{{ route('sekolah.create') }}" class="btn btn-light">
                        <i class="bi bi-plus-circle me-2"></i>
                        Tambah Sekolah
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Summary Cards --}}
    @if($sekolahs && $sekolahs->count() > 0)
    <div class="row g-3 mb-4">
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 summary-card" 
                 style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center mb-2">
                            <div class="summary-icon me-3">
                                <i class="bi bi-mortarboard-fill fs-3"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium opacity-75">Total Sekolah</p>
                                <h3 class="mb-0 fw-bold">{{ number_format($sekolahs->count()) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 summary-card" 
                 style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body text-white d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center mb-2">
                            <div class="summary-icon me-3">
                                <i class="bi bi-box-seam fs-3"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium opacity-75">Total Distribusi</p>
                                <h3 class="mb-0 fw-bold">{{ number_format($sekolahs->sum('jumlah_distribusi')) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 summary-card" 
                 style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <div class="card-body text-white d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center mb-2">
                            <div class="summary-icon me-3">
                                <i class="bi bi-geo-alt fs-3"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium opacity-75">Kabupaten/Kota</p>
                                <h3 class="mb-0 fw-bold">{{ $sekolahs->pluck('kabupaten_kota')->unique()->filter()->count() }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Main Data Card --}}
    <div class="card border-0 shadow-sm data-card">
        <div class="card-header border-bottom-0 py-3 data-card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0" style="color: #495057;">Daftar Sekolah</h5>
                <div class="d-flex align-items-center">
                    <span class="badge px-3 py-2 data-count-badge">
                        {{ $sekolahs ? $sekolahs->count() : 0 }} Data
                    </span>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            {{-- Alert Messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mx-4 mt-4 border-0 shadow-sm alert-custom success" 
                     role="alert">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mx-4 mt-4 border-0 shadow-sm alert-custom danger" 
                     role="alert">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-exclamation-circle-fill me-2"></i>
                        {{ session('error') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Filters --}}
            @if($sekolahs && $sekolahs->count() > 0)
            <div class="p-4 border-bottom filter-section">
                <div class="row g-3">
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <label class="form-label fw-medium mb-2" style="color: #495057;">Filter Kabupaten/Kota</label>
                        <select class="form-select border-0 shadow-sm custom-select" id="filterKabupaten" onchange="filterTable()">
                            <option value="">Semua Kabupaten/Kota</option>
                            @foreach($sekolahs->pluck('kabupaten_kota')->unique()->filter() as $kabupaten)
                                <option value="{{ $kabupaten }}">{{ $kabupaten }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <label class="form-label fw-medium mb-2" style="color: #495057;">Cari Alamat</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 search-icon">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" class="form-control border-0 shadow-sm custom-input" 
                                   id="searchInput" placeholder="Ketik alamat sekolah..." 
                                   onkeyup="filterTable()">
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-hover mb-0 custom-table" id="sekolahTable">
                    <thead class="table-header">
                        <tr class="border-0">
                            <th class="fw-semibold py-3 px-4" style="width: 8%;">No</th>
                            <th class="fw-semibold py-3" style="width: 25%;">Sasaran</th>
                            <th class="fw-semibold py-3" style="width: 25%;">Kabupaten/Kota</th>
                            <th class="fw-semibold py-3" style="width: 27%;">Alamat Sekolah</th>
                            <th class="fw-semibold py-3 text-center" style="width: 10%;">Distribusi</th>
                            <th class="fw-semibold py-3 text-center" style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sekolahs as $index => $sekolah)
                        <tr class="border-bottom table-row">
                            <td class="px-4 py-3 fw-medium text-muted">{{ $index + 1 }}</td>
                            <td class="py-3">
                                <span class="badge px-3 py-2 fw-normal sasaran-badge">
                                    {{ $sekolah->sasaran ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="py-3 fw-medium" style="color: #495057;">{{ $sekolah->kabupaten_kota ?? 'N/A' }}</td>
                            <td class="py-3">
                                <div class="text-wrap fw-medium alamat-text">
                                    {{ $sekolah->alamat_sekolah ?? 'N/A' }}
                                </div>
                            </td>
                            <td class="py-3 text-center">
                                <span class="badge px-3 py-2 fw-medium fs-6 distribusi-badge">
                                    {{ number_format($sekolah->jumlah_distribusi ?? 0) }}
                                </span>
                            </td>
                            <td class="py-3">
                                <div class="d-flex justify-content-center gap-2 action-buttons">
                                    @if(Route::has('sekolah.show'))
                                    <a href="{{ route('sekolah.show', $sekolah->id) }}" 
                                       class="btn btn-sm text-white shadow-sm action-btn view-btn"
                                       title="Lihat Detail" data-bs-toggle="tooltip">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @endif
                                    <a href="{{ route('sekolah.edit', $sekolah->id) }}" 
                                       class="btn btn-sm shadow-sm text-white action-btn edit-btn"
                                       title="Edit Data" data-bs-toggle="tooltip">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('sekolah.destroy', $sekolah->id) }}" 
                                          method="POST" class="d-inline" 
                                          onsubmit="return confirmDelete('{{ $sekolah->sasaran ?? 'data ini' }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm shadow-sm text-white action-btn delete-btn" 
                                                title="Hapus Data" data-bs-toggle="tooltip">
                                            <i class="bi bi-trash3-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center empty-state">
                                    <div class="empty-icon mb-3">
                                        <i class="bi bi-inbox fs-1"></i>
                                    </div>
                                    <h5 class="mb-2 empty-title">Belum ada data sekolah</h5>
                                    <p class="mb-3 empty-subtitle">Mulai dengan menambahkan data sekolah pertama</p>
                                    <a href="{{ route('sekolah.create') }}" class="btn empty-action-btn">
                                        <i class="bi bi-plus-circle me-2"></i>Tambah Data Sekolah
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

@endsection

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
    border-radius: 10px;
    font-weight: 500;
    padding: 10px 20px;
    transition: var(--transition);
}

.page-header .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}

/* Summary Cards */
.summary-card {
    transition: var(--transition);
    position: relative;
    overflow: hidden;
    border-radius: var(--border-radius) !important;
    box-shadow: var(--card-shadow) !important;
}

.summary-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%);
    pointer-events: none;
}

.summary-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 15px 40px rgba(0,0,0,0.2) !important;
}

.summary-icon {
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

/* Data Card */
.data-card {
    background: white;
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--card-shadow);
    transition: var(--transition);
}

.data-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

.data-card-header {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.05) 100%);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(102, 126, 234, 0.1);
}

.data-count-badge {
    background: var(--primary-gradient);
    color: white;
    border-radius: 10px;
    font-weight: 600;
    box-shadow: 0 3px 10px rgba(102, 126, 234, 0.3);
}

/* Alerts */
.alert-custom {
    border-radius: 10px;
    border-left: 4px solid transparent;
}

.alert-custom.success {
    background: var(--success-gradient);
    color: white;
    border-left-color: #00c851;
}

.alert-custom.danger {
    background: var(--warning-gradient);
    color: white;
    border-left-color: #dc3545;
}

/* Filters */
.filter-section {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.03) 0%, rgba(118, 75, 162, 0.02) 100%);
    border-bottom: 1px solid rgba(102, 126, 234, 0.08);
}

.custom-select, .custom-input {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    transition: var(--transition);
    border-radius: 10px;
    border: 1px solid rgba(102, 126, 234, 0.1);
}

.custom-select:focus, .custom-input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    transform: translateY(-2px);
    background: white;
}

.custom-select:hover, .custom-input:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.15);
    border-color: rgba(102, 126, 234, 0.3);
}

.search-icon {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.12) 0%, rgba(118, 75, 162, 0.08) 100%);
    color: #667eea;
    border-radius: 10px 0 0 10px;
    border: 1px solid rgba(102, 126, 234, 0.1);
    border-right: none;
}

/* Table */
.custom-table {
    background: white;
}

.table-header {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.06) 0%, rgba(118, 75, 162, 0.03) 100%);
}

.table-header th {
    color: #495057 !important;
    font-weight: 600;
    border: none;
    font-size: 0.95rem;
    letter-spacing: 0.3px;
}

.table-row {
    background: rgba(255, 255, 255, 0.95);
    transition: var(--transition);
    border-bottom: 1px solid rgba(102, 126, 234, 0.05);
}

.table-row:hover {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.04) 100%) !important;
    transform: translateX(3px);
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.1);
}

/* Badges */
.sasaran-badge {
    background: var(--primary-gradient);
    color: white;
    border-radius: 10px;
    font-weight: 500;
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
    border: none;
}

.distribusi-badge {
    background: var(--success-gradient);
    color: white;
    border-radius: 10px;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(67, 233, 123, 0.3);
    border: none;
}

.alamat-text {
    max-width: 350px;
    line-height: 1.4;
    color: #495057;
}

/* Action Buttons */
.action-buttons {
    gap: 6px;
}

.action-btn {
    border-radius: 10px;
    transition: var(--transition);
    min-width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    font-size: 0.9rem;
    position: relative;
    overflow: hidden;
}

.action-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.action-btn:hover::before {
    opacity: 1;
}

.action-btn:hover {
    transform: translateY(-3px) scale(1.1);
    box-shadow: 0 8px 20px rgba(0,0,0,0.25);
}

.view-btn {
    background: var(--info-gradient);
    box-shadow: 0 3px 10px rgba(79, 172, 254, 0.3);
}

.edit-btn {
    background: var(--warning-gradient);
    box-shadow: 0 3px 10px rgba(250, 112, 154, 0.3);
}

.delete-btn {
    background: var(--danger-gradient);
    box-shadow: 0 3px 10px rgba(255, 107, 107, 0.3);
}

/* Empty State */
.empty-state {
    padding: 40px 20px;
}

.empty-icon {
    width: 80px;
    height: 80px;
    background: rgba(102, 126, 234, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #667eea;
}

.empty-title {
    color: #495057;
    font-weight: 600;
}

.empty-subtitle {
    color: #6c757d;
}

.empty-action-btn {
    background: var(--primary-gradient);
    border: none;
    color: white;
    border-radius: 8px;
    padding: 12px 24px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.empty-action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    color: white;
}

/* Responsive */
@media (max-width: 768px) {
    .summary-card {
        margin-bottom: 1rem;
    }
    
    .alamat-text {
        max-width: 200px;
        font-size: 0.9rem;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 4px;
    }
    
    .action-btn {
        min-width: 32px;
        height: 32px;
    }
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

.summary-card {
    animation: fadeInUp 0.6s ease-out;
}

.data-card {
    animation: fadeInLeft 0.6s ease-out;
}

.summary-card:nth-child(1) { animation-delay: 0.1s; }
.summary-card:nth-child(2) { animation-delay: 0.2s; }
.summary-card:nth-child(3) { animation-delay: 0.3s; }

/* Smooth transitions */
* {
    transition: all 0.2s ease;
}

.btn {
    border-radius: 8px;
    font-weight: 500;
}

.btn:hover {
    transform: translateY(-1px);
}

/* Focus states for accessibility */
.btn:focus,
.form-select:focus,
.form-control:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.25);
}
</style>
@endpush

@push('scripts')
<script>
// Enhanced filter function
function filterTable() {
    const filterKabupaten = document.getElementById('filterKabupaten').value.toLowerCase();
    const searchInput = document.getElementById('searchInput').value.toLowerCase();
    const table = document.getElementById('sekolahTable');
    const tbody = table.querySelector('tbody');
    const rows = tbody.getElementsByTagName('tr');

    let visibleRows = 0;

    for (let i = 0; i < rows.length; i++) {
        const row = rows[i];
        
        if (row.cells.length <= 1) {
            continue;
        }

        const kabupaten = row.cells[2] ? row.cells[2].textContent.toLowerCase() : '';
        const alamat = row.cells[3] ? row.cells[3].textContent.toLowerCase() : '';

        const matchKabupaten = filterKabupaten === '' || kabupaten.includes(filterKabupaten);
        const matchSearch = searchInput === '' || alamat.includes(searchInput);

        if (matchKabupaten && matchSearch) {
            row.style.display = '';
            visibleRows++;
            if (row.cells[0]) {
                row.cells[0].textContent = visibleRows;
            }
        } else {
            row.style.display = 'none';
        }
    }

    updateResultCount(visibleRows);
}

function updateResultCount(count) {
    const badge = document.querySelector('.data-count-badge');
    if (badge) {
        badge.textContent = `${count} Data`;
    }
}

function confirmDelete(namaSekolah) {
    return confirm(`Yakin ingin menghapus data "${namaSekolah}"?\n\nData yang dihapus tidak dapat dikembalikan.`);
}

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Reset filters
    const filterKabupaten = document.getElementById('filterKabupaten');
    const searchInput = document.getElementById('searchInput');
    
    if (filterKabupaten) filterKabupaten.value = '';
    if (searchInput) searchInput.value = '';

    // Smooth scroll for new data
    if (window.location.hash === '#new') {
        setTimeout(() => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }, 100);
    }

    // Add loading animation to cards
    const cards = document.querySelectorAll('.summary-card, .data-card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });
});
</script>
@endpush