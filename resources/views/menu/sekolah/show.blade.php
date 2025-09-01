@extends('layouts.app')

@section('page-title', 'Detail Data Sekolah')

@section('content')
<div class="container-fluid">
    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #495057;">Detail Data Sekolah</h2>
            <p class="text-muted mb-0">Informasi lengkap data sekolah</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('sekolah.edit', $sekolah->id) }}" class="btn btn-lg shadow-sm" 
               style="background: var(--warning-gradient); border: none; color: white;">
                <i class="bi bi-pencil-square me-2"></i>Edit Data
            </a>
            <a href="{{ route('sekolah.index') }}" class="btn btn-secondary btn-lg shadow-sm">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb bg-light px-4 py-3 rounded-3 shadow-sm border-0">
            <li class="breadcrumb-item">
                <a href="{{ route('sekolah.index') }}" class="text-decoration-none fw-medium" style="color: #667eea;">
                    <i class="bi bi-house-door me-2"></i>Data Sekolah
                </a>
            </li>
            <li class="breadcrumb-item active fw-semibold" aria-current="page" style="color: #495057;">Detail</li>
        </ol>
    </nav>

    {{-- Summary Cards Row --}}
    <div class="row g-3 mb-4">
        {{-- Primary Information Summary --}}
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 summary-card" 
                 style="background: var(--primary-gradient);">
                <div class="card-body text-white d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center mb-2">
                            <div class="summary-icon me-3">
                                <i class="bi bi-bullseye fs-3"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium opacity-75">Sasaran</p>
                                <h5 class="mb-0 fw-bold">{{ $sekolah->sasaran ?? 'N/A' }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Location Summary --}}
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 summary-card" 
                 style="background: var(--info-gradient);">
                <div class="card-body text-white d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center mb-2">
                            <div class="summary-icon me-3">
                                <i class="bi bi-geo-alt fs-3"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium opacity-75">Kabupaten/Kota</p>
                                <h6 class="mb-0 fw-bold">{{ $sekolah->kabupaten_kota_formatted ?? $sekolah->kabupaten_kota ?? 'N/A' }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Distribution Summary --}}
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 summary-card" 
                 style="background: var(--success-gradient);">
                <div class="card-body text-white d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center mb-2">
                            <div class="summary-icon me-3">
                                <i class="bi bi-box-seam fs-3"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium opacity-75">Total Distribusi</p>
                                <h5 class="mb-0 fw-bold">{{ number_format($sekolah->jumlah_distribusi ?? 0) }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Status Summary --}}
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 summary-card" 
                 style="background: var(--warning-gradient);">
                <div class="card-body text-white d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center mb-2">
                            <div class="summary-icon me-3">
                                <i class="bi bi-check-circle fs-3"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium opacity-75">Status</p>
                                <h6 class="mb-0 fw-bold">Aktif</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="row g-4">
        {{-- Primary Information Card --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 data-card">
                <div class="card-header border-bottom-0 py-3 data-card-header">
                    <h5 class="fw-bold mb-0" style="color: #495057;">
                        <i class="bi bi-bookmark-fill me-2" style="color: #667eea;"></i>Informasi Utama
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2" style="color: #6c757d;">
                            <i class="bi bi-bullseye me-2" style="color: #667eea;"></i>Sasaran
                        </label>
                        <div class="info-display">
                            <span class="badge px-3 py-2 fw-medium fs-6 sasaran-badge">
                                {{ $sekolah->sasaran ?? 'N/A' }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-medium mb-2" style="color: #6c757d;">
                            <i class="bi bi-geo-alt me-2" style="color: #667eea;"></i>Kabupaten/Kota
                        </label>
                        <div class="info-display">
                            <span class="fw-semibold text-dark">{{ $sekolah->kabupaten_kota_formatted ?? $sekolah->kabupaten_kota ?? 'N/A' }}</span>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-medium mb-2" style="color: #6c757d;">
                            <i class="bi bi-box-seam me-2" style="color: #667eea;"></i>Jumlah Distribusi
                        </label>
                        <div class="info-display">
                            <span class="badge px-3 py-2 fw-medium fs-5 distribusi-badge">
                                {{ number_format($sekolah->jumlah_distribusi ?? 0) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Timeline Information Card --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 data-card">
                <div class="card-header border-bottom-0 py-3 data-card-header">
                    <h5 class="fw-bold mb-0" style="color: #495057;">
                        <i class="bi bi-clock-history me-2" style="color: #667eea;"></i>Informasi Waktu
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="timeline">
                        <div class="timeline-item mb-4">
                            <div class="d-flex align-items-start">
                                <div class="timeline-marker me-3">
                                    <i class="bi bi-plus-lg text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <label class="form-label fw-medium mb-2" style="color: #6c757d;">Dibuat pada</label>
                                    <div class="info-display">
                                        <span class="fw-semibold text-dark">
                                            {{ $sekolah->created_at->translatedFormat('d F Y') }}
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i>{{ $sekolah->created_at->translatedFormat('H:i') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($sekolah->updated_at != $sekolah->created_at)
                        <div class="timeline-item">
                            <div class="d-flex align-items-start">
                                <div class="timeline-marker bg-warning me-3">
                                    <i class="bi bi-pencil text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <label class="form-label fw-medium mb-2" style="color: #6c757d;">Terakhir diupdate</label>
                                    <div class="info-display">
                                        <span class="fw-semibold text-dark">
                                            {{ $sekolah->updated_at->translatedFormat('d F Y') }}
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i>{{ $sekolah->updated_at->translatedFormat('H:i') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Address Information Card --}}
    <div class="card border-0 shadow-sm mt-4 data-card">
        <div class="card-header border-bottom-0 py-3 data-card-header">
            <h5 class="fw-bold mb-0" style="color: #495057;">
                <i class="bi bi-building me-2" style="color: #667eea;"></i>Alamat Sekolah
            </h5>
        </div>
        <div class="card-body p-4">
            <div class="row">
                <div class="col-lg-9">
                    <div class="address-display">
                        <h6 class="fw-bold text-dark mb-2">Alamat Lengkap:</h6>
                        <p class="mb-0 alamat-text">{{ $sekolah->alamat_sekolah ?? 'N/A' }}</p>
                        @if($sekolah->alamat_lengkap)
                            <hr class="my-3">
                            <small class="text-muted">{{ $sekolah->alamat_lengkap }}</small>
                        @endif
                    </div>
                </div>
                <div class="col-lg-3 d-flex align-items-center">
                    <div class="text-center w-100">
                        <div class="location-icon mb-3">
                            <i class="bi bi-geo-alt-fill text-white fs-2"></i>
                        </div>
                        <p class="text-muted mb-0 fw-medium">Lokasi Sekolah</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Action Buttons Card --}}
    <div class="card border-0 shadow-sm mt-4 data-card">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <a href="{{ route('sekolah.index') }}" class="btn btn-secondary btn-lg shadow-sm">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                </a>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('sekolah.edit', $sekolah->id) }}" 
                       class="btn btn-lg shadow-sm action-btn edit-btn">
                        <i class="bi bi-pencil-square me-2"></i>Edit Data
                    </a>
                    <button type="button" class="btn btn-lg shadow-sm action-btn delete-btn" 
                            onclick="confirmDelete('{{ $sekolah->sasaran ?? 'data ini' }}', '{{ route('sekolah.destroy', $sekolah->id) }}')">
                        <i class="bi bi-trash3-fill me-2"></i>Hapus Data
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow custom-modal">
            <div class="modal-header text-white modal-danger-header">
                <h5 class="modal-title fw-bold" id="deleteModalLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-3">
                    <div class="modal-icon mb-3">
                        <i class="bi bi-trash3-fill text-danger fs-2"></i>
                    </div>
                    <h6 class="fw-bold text-dark">Yakin ingin menghapus data ini?</h6>
                    <p class="text-muted mb-0" id="deleteMessage">Data yang dihapus tidak dapat dikembalikan.</p>
                </div>
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i>Batal
                </button>
                <form id="deleteForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn px-4 action-btn delete-btn">
                        <i class="bi bi-trash3-fill me-1"></i>Ya, Hapus
                    </button>
                </form>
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
}

/* Summary Cards - matching index.blade.php */
.summary-card {
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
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
    transform: translateY(-5px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.15) !important;
}

.summary-icon {
    width: 50px;
    height: 50px;
    background: rgba(255,255,255,0.2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(10px);
}

/* Data Card - matching index.blade.php */
.data-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.data-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.data-card-header {
    background: rgba(102, 126, 234, 0.05);
    backdrop-filter: blur(10px);
}

/* Information Display */
.info-display {
    background: rgba(102, 126, 234, 0.05);
    padding: 15px;
    border-radius: 10px;
    border-left: 4px solid #667eea;
    transition: all 0.2s ease;
}

.info-display:hover {
    background: rgba(102, 126, 234, 0.08);
    transform: translateX(2px);
}

/* Address Display */
.address-display {
    background: rgba(102, 126, 234, 0.05);
    padding: 20px;
    border-radius: 12px;
    border-left: 4px solid #667eea;
}

.alamat-text {
    line-height: 1.6;
    color: #495057;
    font-weight: 500;
}

/* Location Icon */
.location-icon {
    width: 80px;
    height: 80px;
    background: var(--primary-gradient);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
}

/* Timeline - Enhanced */
.timeline-marker {
    width: 40px;
    height: 40px;
    background: var(--success-gradient);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.timeline-item:not(:last-child) .timeline-marker::after {
    content: '';
    position: absolute;
    top: 100%;
    left: 50%;
    transform: translateX(-50%);
    width: 2px;
    height: 30px;
    background: linear-gradient(to bottom, #667eea, transparent);
}

/* Badges - matching index.blade.php */
.sasaran-badge {
    background: var(--primary-gradient);
    color: white;
    border-radius: 8px;
}

.distribusi-badge {
    background: var(--success-gradient);
    color: white;
    border-radius: 8px;
}

/* Action Buttons - matching index.blade.php */
.action-btn {
    border-radius: 8px;
    transition: all 0.2s ease;
    font-weight: 500;
    border: none;
}

.action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.edit-btn {
    background: var(--warning-gradient);
    color: white;
}

.edit-btn:hover {
    color: white;
}

.delete-btn {
    background: var(--danger-gradient);
    color: white;
}

.delete-btn:hover {
    color: white;
}

/* Modal - Enhanced */
.custom-modal {
    border-radius: 15px;
    overflow: hidden;
}

.modal-danger-header {
    background: var(--danger-gradient);
    border-radius: 15px 15px 0 0;
}

.modal-icon {
    width: 80px;
    height: 80px;
    background: rgba(255, 107, 107, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}

/* Breadcrumb - Enhanced */
.breadcrumb {
    background: rgba(102, 126, 234, 0.05) !important;
    backdrop-filter: blur(5px);
}

.breadcrumb-item + .breadcrumb-item::before {
    content: "›";
    font-size: 1.2em;
    color: #6c757d;
}

/* Responsive Design */
@media (max-width: 768px) {
    .summary-card {
        margin-bottom: 1rem;
    }
    
    .d-flex.gap-2 {
        flex-direction: column;
        gap: 0.5rem !important;
    }
    
    .btn-lg {
        font-size: 0.95rem;
        padding: 0.75rem 1.5rem;
    }
    
    .address-display {
        margin-bottom: 2rem;
    }
    
    .location-icon {
        width: 60px;
        height: 60px;
    }
}

/* Animations - matching index.blade.php */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.summary-card, .data-card {
    animation: slideIn 0.5s ease-out;
}

.summary-card:nth-child(1) { animation-delay: 0s; }
.summary-card:nth-child(2) { animation-delay: 0.1s; }
.summary-card:nth-child(3) { animation-delay: 0.2s; }
.summary-card:nth-child(4) { animation-delay: 0.3s; }

/* Success Alert Animation */
.alert-success-custom {
    background: var(--success-gradient);
    color: white;
    border: none;
    border-radius: 10px;
    animation: slideDown 0.5s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Focus states for accessibility */
.btn:focus,
.modal-content:focus-within {
    outline: none;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.25);
}

/* Button transitions */
.btn {
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.btn:hover {
    transform: translateY(-1px);
}

/* Card hover effects */
.card {
    transition: all 0.3s ease;
}
</style>
@endpush

@push('scripts')
<script>
function confirmDelete(namaSekolah, actionUrl) {
    // Update modal content
    document.getElementById('deleteMessage').textContent = 
        `Data "${namaSekolah}" akan dihapus secara permanen dan tidak dapat dikembalikan.`;
    
    // Update form action
    document.getElementById('deleteForm').action = actionUrl;
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Add smooth animations to cards
    const cards = document.querySelectorAll('.summary-card, .data-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // Handle success redirect with animation
    if (window.location.hash === '#updated') {
        setTimeout(() => {
            const alert = document.createElement('div');
            alert.className = 'alert alert-success-custom alert-dismissible fade show position-fixed';
            alert.style.top = '20px';
            alert.style.right = '20px';
            alert.style.zIndex = '9999';
            alert.style.minWidth = '300px';
            alert.innerHTML = `
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Data berhasil diperbarui!
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(alert);
            
            setTimeout(() => {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            }, 3000);
        }, 500);
        
        // Remove hash from URL
        history.replaceState(null, null, window.location.pathname);
    }

    // Enhanced hover effects
    document.querySelectorAll('.info-display, .address-display').forEach(element => {
        element.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(5px)';
        });
        
        element.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
        });
    });

    // Add loading state to forms
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                const originalText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Memproses...';
                
                // Reset after 10 seconds as fallback
                setTimeout(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }, 10000);
            }
        });
    });

    // Smooth scroll to top on page load
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});
</script>
@endpush