@extends('layouts.app')

@section('page-title', 'Edit Data Sekolah')

@section('content')
<div class="container-fluid">
    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #495057;">Edit Data Sekolah</h2>
            <p class="text-muted mb-0">Perbarui informasi data sekolah penerima MBG</p>
        </div>
        <div class="d-flex gap-2">
            @if(Route::has('sekolah.show'))
            <a href="{{ route('sekolah.show', $sekolah->id) }}" class="btn btn-lg shadow-sm" 
               style="background: var(--info-gradient); border: none; color: white;">
                <i class="bi bi-eye me-2"></i>Lihat Detail
            </a>
            @endif
            <a href="{{ route('sekolah.index') }}" class="btn btn-secondary btn-lg shadow-sm">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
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
            @if(Route::has('sekolah.show'))
            <li class="breadcrumb-item">
                <a href="{{ route('sekolah.show', $sekolah->id) }}" class="text-decoration-none fw-medium" style="color: #667eea;">
                    Detail
                </a>
            </li>
            @endif
            <li class="breadcrumb-item active fw-semibold" aria-current="page" style="color: #495057;">Edit Data</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-10">
            {{-- Current Data Preview --}}
            <div class="card border-0 shadow-sm mb-4 preview-card">
                <div class="card-header border-bottom-0 py-3 preview-card-header">
                    <h5 class="fw-bold mb-0" style="color: #495057;">
                        <i class="bi bi-info-circle me-2" style="color: #667eea;"></i>Data Saat Ini
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="preview-item">
                                <label class="preview-label">Sasaran</label>
                                <div class="preview-value">{{ $sekolah->sasaran ?? 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="preview-item">
                                <label class="preview-label">Kabupaten/Kota</label>
                                <div class="preview-value">{{ $sekolah->kabupaten_kota ?? 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="preview-item">
                                <label class="preview-label">Jumlah Distribusi</label>
                                <div class="preview-value">{{ number_format($sekolah->jumlah_distribusi ?? 0) }}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="preview-item">
                                <label class="preview-label">Terakhir Update</label>
                                <div class="preview-value">{{ $sekolah->updated_at ? $sekolah->updated_at->format('d/m/Y') : 'N/A' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Main Form Card --}}
            <div class="card border-0 shadow-sm data-card">
                <div class="card-header border-bottom-0 py-4 data-card-header">
                    <div class="d-flex align-items-center">
                        <div class="form-icon me-3">
                            <i class="bi bi-pencil-square text-white fs-3"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-1" style="color: #495057;">Form Edit Data Sekolah</h4>
                            <p class="text-muted mb-0 small">Perbarui informasi yang diperlukan</p>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    {{-- Alert Messages --}}
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm alert-custom danger mb-4" 
                             role="alert">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-exclamation-circle-fill me-2 mt-1"></i>
                                <div>
                                    <strong>Terdapat kesalahan pada form:</strong>
                                    <ul class="mb-0 mt-2">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('sekolah.update', $sekolah->id) }}" method="POST" id="editForm">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            {{-- Sasaran Field --}}
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" 
                                           name="sasaran" 
                                           id="sasaran" 
                                           class="form-control custom-input @error('sasaran') is-invalid @enderror" 
                                           value="{{ old('sasaran', $sekolah->sasaran ?? '') }}" 
                                           placeholder="Contoh: SD Negeri 1"
                                           required>
                                    <label for="sasaran">
                                        <i class="bi bi-bullseye me-2" style="color: #667eea;"></i>Sasaran <span class="text-danger">*</span>
                                    </label>
                                    @error('sasaran')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                    <div class="form-text">
                                        <i class="bi bi-info-circle me-1"></i>Nama sekolah atau institusi sasaran
                                    </div>
                                </div>
                            </div>

                            {{-- Kabupaten/Kota Field --}}
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" 
                                           name="kabupaten_kota" 
                                           id="kabupaten_kota" 
                                           class="form-control custom-input @error('kabupaten_kota') is-invalid @enderror" 
                                           value="{{ old('kabupaten_kota', $sekolah->kabupaten_kota ?? '') }}" 
                                           placeholder="Contoh: Medan"
                                           required>
                                    <label for="kabupaten_kota">
                                        <i class="bi bi-geo-alt me-2" style="color: #667eea;"></i>Kabupaten/Kota <span class="text-danger">*</span>
                                    </label>
                                    @error('kabupaten_kota')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                    <div class="form-text">
                                        <i class="bi bi-info-circle me-1"></i>Nama kabupaten atau kota lokasi sekolah
                                    </div>
                                </div>
                            </div>

                            {{-- Alamat Sekolah Field --}}
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea name="alamat_sekolah" 
                                              id="alamat_sekolah" 
                                              class="form-control custom-input @error('alamat_sekolah') is-invalid @enderror" 
                                              placeholder="Masukkan alamat lengkap sekolah"
                                              style="min-height: 120px;"
                                              required>{{ old('alamat_sekolah', $sekolah->alamat_sekolah ?? '') }}</textarea>
                                    <label for="alamat_sekolah">
                                        <i class="bi bi-building me-2" style="color: #667eea;"></i>Alamat Sekolah <span class="text-danger">*</span>
                                    </label>
                                    @error('alamat_sekolah')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                    <div class="form-text">
                                        <i class="bi bi-info-circle me-1"></i>Alamat lengkap lokasi sekolah termasuk jalan, kelurahan, kecamatan
                                    </div>
                                </div>
                            </div>

                            {{-- Jumlah Distribusi Field --}}
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="number" 
                                           name="jumlah_distribusi" 
                                           id="jumlah_distribusi" 
                                           class="form-control custom-input @error('jumlah_distribusi') is-invalid @enderror" 
                                           value="{{ old('jumlah_distribusi', $sekolah->jumlah_distribusi ?? '') }}" 
                                           min="1" 
                                           placeholder="100"
                                           required>
                                    <label for="jumlah_distribusi">
                                        <i class="bi bi-box-seam me-2" style="color: #667eea;"></i>Jumlah Distribusi <span class="text-danger">*</span>
                                    </label>
                                    @error('jumlah_distribusi')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                    <div class="form-text">
                                        <i class="bi bi-info-circle me-1"></i>Jumlah paket makanan yang akan didistribusikan
                                    </div>
                                </div>
                            </div>

                            {{-- Change Indicator --}}
                            <div class="col-md-6 d-flex align-items-center">
                                <div class="change-indicator w-100">
                                    <div class="d-flex align-items-center">
                                        <div class="change-icon me-3">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-1" style="color: #495057;">Status Perubahan</h6>
                                            <small class="text-muted">
                                                <span id="changeStatus">Tidak ada perubahan</span>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="row mt-5">
                            <div class="col-12">
                                <div class="form-actions">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('sekolah.index') }}" class="btn btn-secondary btn-lg shadow-sm">
                                                <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                                            </a>
                                            @if(Route::has('sekolah.show'))
                                            <a href="{{ route('sekolah.show', $sekolah->id) }}" class="btn btn-outline-secondary btn-lg">
                                                <i class="bi bi-eye me-2"></i>Lihat Detail
                                            </a>
                                            @endif
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button type="reset" class="btn btn-outline-secondary btn-lg" id="resetBtn">
                                                <i class="bi bi-arrow-clockwise me-2"></i>Reset Form
                                            </button>
                                            <button type="submit" class="btn btn-lg shadow-sm action-btn warning-btn" id="submitBtn">
                                                <i class="bi bi-check-circle me-2"></i>Update Data
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Help Card --}}
            <div class="card border-0 shadow-sm mt-4 help-card">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <div class="help-icon">
                                <i class="bi bi-lightbulb-fill"></i>
                            </div>
                        </div>
                        <div class="col-md-10">
                            <h6 class="fw-bold mb-2" style="color: #495057;">Tips Edit Data</h6>
                            <p class="text-muted mb-0">
                                Hanya ubah data yang perlu diperbaharui. Sistem akan otomatis mencatat waktu perubahan terakhir. 
                                Pastikan data yang diubah sudah sesuai dengan kondisi aktual sekolah.
                            </p>
                        </div>
                    </div>
                </div>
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

/* Data Card - matching other pages */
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

/* Preview Card */
.preview-card {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.02) 0%, rgba(118, 75, 162, 0.02) 100%);
    border: 1px solid rgba(102, 126, 234, 0.1);
}

.preview-card-header {
    background: rgba(102, 126, 234, 0.08);
    backdrop-filter: blur(10px);
}

.preview-item {
    background: rgba(255, 255, 255, 0.7);
    padding: 15px;
    border-radius: 8px;
    text-align: center;
    transition: all 0.2s ease;
}

.preview-item:hover {
    background: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.preview-label {
    font-size: 0.8rem;
    color: #6c757d;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 5px;
    display: block;
}

.preview-value {
    font-weight: 600;
    color: #495057;
    font-size: 0.95rem;
}

.form-icon {
    width: 60px;
    height: 60px;
    background: var(--warning-gradient);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 15px rgba(250, 112, 154, 0.3);
}

/* Custom Input Styling */
.custom-input {
    background: rgba(255, 255, 255, 0.9);
    border: 2px solid #e9ecef;
    border-radius: 10px;
    transition: all 0.3s ease;
    font-size: 0.95rem;
}

.custom-input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    background: white;
    transform: translateY(-1px);
}

.custom-input:hover {
    border-color: #667eea;
    transform: translateY(-1px);
}

.form-floating > label {
    font-weight: 500;
    color: #6c757d;
}

.form-floating > .custom-input:focus ~ label,
.form-floating > .custom-input:not(:placeholder-shown) ~ label {
    color: #667eea;
}

/* Form Text Styling */
.form-text {
    color: #8892b0;
    font-size: 0.85rem;
    margin-top: 0.5rem;
}

/* Alert Styling */
.alert-custom {
    border-radius: 10px;
    border: none;
}

.alert-custom.danger {
    background: var(--danger-gradient);
    color: white;
}

/* Change Indicator */
.change-indicator {
    background: rgba(250, 112, 154, 0.05);
    border: 1px solid rgba(250, 112, 154, 0.1);
    border-radius: 10px;
    padding: 20px;
    transition: all 0.2s ease;
}

.change-indicator.has-changes {
    background: rgba(67, 233, 123, 0.05);
    border-color: rgba(67, 233, 123, 0.2);
}

.change-indicator:hover {
    transform: translateY(-2px);
}

.change-icon {
    width: 40px;
    height: 40px;
    background: var(--info-gradient);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.change-indicator.has-changes .change-icon {
    background: var(--success-gradient);
}

/* Form Actions */
.form-actions {
    background: rgba(102, 126, 234, 0.02);
    border-radius: 10px;
    padding: 20px;
    border-top: 1px solid rgba(102, 126, 234, 0.1);
}

/* Action Buttons */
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

.warning-btn {
    background: var(--warning-gradient);
    color: white;
}

.warning-btn:hover {
    color: white;
}

/* Help Card */
.help-card {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.02) 0%, rgba(118, 75, 162, 0.02) 100%);
    border: 1px solid rgba(102, 126, 234, 0.1);
}

.help-icon {
    width: 60px;
    height: 60px;
    background: var(--warning-gradient);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    margin: 0 auto;
}

/* Breadcrumb */
.breadcrumb {
    background: rgba(102, 126, 234, 0.05) !important;
    backdrop-filter: blur(5px);
}

.breadcrumb-item + .breadcrumb-item::before {
    content: "›";
    font-size: 1.2em;
    color: #6c757d;
}

/* Invalid Feedback Enhancement */
.invalid-feedback {
    display: block;
    font-size: 0.875rem;
    color: #dc3545;
    font-weight: 500;
}

/* Loading State */
.btn.loading {
    pointer-events: none;
    opacity: 0.7;
}

/* Responsive Design */
@media (max-width: 768px) {
    .form-actions .d-flex {
        flex-direction: column;
        gap: 1rem !important;
    }
    
    .btn-lg {
        font-size: 0.95rem;
        padding: 0.75rem 1.5rem;
    }
    
    .form-icon {
        width: 50px;
        height: 50px;
    }
    
    .help-icon {
        width: 50px;
        height: 50px;
        font-size: 1.2rem;
    }
    
    .preview-item {
        margin-bottom: 1rem;
    }
}

/* Animations */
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

.preview-card, .data-card, .help-card {
    animation: slideIn 0.5s ease-out;
}

.data-card {
    animation-delay: 0.1s;
}

.help-card {
    animation-delay: 0.2s;
}

/* Focus states for accessibility */
.btn:focus,
.custom-input:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.25);
}

/* Form validation states */
.was-validated .form-control:valid {
    border-color: #28a745;
}

.was-validated .form-control:invalid {
    border-color: #dc3545;
}

/* Change detection highlighting */
.custom-input.changed {
    border-color: #fa709a;
    background: rgba(250, 112, 154, 0.05);
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editForm');
    const submitBtn = document.getElementById('submitBtn');
    const resetBtn = document.getElementById('resetBtn');
    const changeStatus = document.getElementById('changeStatus');
    const changeIndicator = document.querySelector('.change-indicator');

    // Store original values for change detection
    const originalValues = {
        sasaran: document.getElementById('sasaran').value,
        kabupaten_kota: document.getElementById('kabupaten_kota').value,
        alamat_sekolah: document.getElementById('alamat_sekolah').value,
        jumlah_distribusi: document.getElementById('jumlah_distribusi').value
    };

    let hasChanges = false;

    // Change detection function
    function detectChanges() {
        const currentValues = {
            sasaran: document.getElementById('sasaran').value,
            kabupaten_kota: document.getElementById('kabupaten_kota').value,
            alamat_sekolah: document.getElementById('alamat_sekolah').value,
            jumlah_distribusi: document.getElementById('jumlah_distribusi').value
        };

        const changedFields = [];
        hasChanges = false;

        Object.keys(originalValues).forEach(key => {
            if (originalValues[key] !== currentValues[key]) {
                hasChanges = true;
                changedFields.push(key);
                document.getElementById(key).classList.add('changed');
            } else {
                document.getElementById(key).classList.remove('changed');
            }
        });

        // Update change indicator
        if (hasChanges) {
            changeIndicator.classList.add('has-changes');
            changeStatus.textContent = `${changedFields.length} field(s) diubah`;
            changeStatus.style.color = '#28a745';
            submitBtn.disabled = false;
        } else {
            changeIndicator.classList.remove('has-changes');
            changeStatus.textContent = 'Tidak ada perubahan';
            changeStatus.style.color = '#6c757d';
            submitBtn.disabled = false; // Keep enabled for flexibility
        }
    }

    // Add change listeners to all form inputs
    const inputs = form.querySelectorAll('.custom-input');
    inputs.forEach(input => {
        input.addEventListener('input', detectChanges);
        input.addEventListener('change', detectChanges);
    });

    // Form submission with loading state
    form.addEventListener('submit', function(e) {
        if (form.checkValidity()) {
            submitBtn.disabled = true;
            submitBtn.classList.add('loading');
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Memperbarui...';
        }
    });

    // Reset button functionality
    resetBtn.addEventListener('click', function() {
        setTimeout(() => {
            const inputs = form.querySelectorAll('.custom-input');
            inputs.forEach(input => {
                input.classList.remove('is-invalid', 'changed');
            });
            detectChanges();
        }, 100);
    });

    // Real-time validation
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim()) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            }
        });

        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid') && this.value.trim()) {
                this.classList.remove('is-invalid');
            }
        });
    });

    // Number input formatting
    const jumlahDistribusi = document.getElementById('jumlah_distribusi');
    if (jumlahDistribusi) {
        jumlahDistribusi.addEventListener('input', function() {
            if (this.value < 1) {
                this.value = 1;
            }
        });
    }

    // Enhanced form animations
    const formGroups = document.querySelectorAll('.form-floating');
    formGroups.forEach((group, index) => {
        group.style.opacity = '0';
        group.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            group.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            group.style.opacity = '1';
            group.style.transform = 'translateY(0)';
        }, (index * 100) + 300); // Delay after preview card
    });

    // Auto-dismiss alerts
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Initial change detection
    detectChanges();
});
</script>
@endpush