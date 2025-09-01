@extends('layouts.app')

@section('title', 'Tambah Daftar Menu - Sistem MBG')
@section('page-title', 'Tambah Menu Makanan Baru')

@push('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('daftar-menu.index') }}">Daftar Menu</a></li>
<li class="breadcrumb-item active">Tambah Menu</li>
@endpush

@section('content')
<!-- Header Section -->
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold text-dark">
            <i class="fas fa-plus-circle me-2 text-success"></i>
            Tambah Menu Makanan Baru
            @if(request('nama') && str_contains(request('nama'), 'Salinan'))
                <small class="badge bg-info ms-2">Mode Duplikasi</small>
            @endif
        </h4>
        <p class="text-muted mb-0">
            <i class="fas fa-info-circle me-1"></i>
            Lengkapi informasi menu makanan bergizi untuk distribusi MBG
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('daftar-menu.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali ke Daftar
        </a>
    </div>
</div>

<!-- Progress Indicator -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-light">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="fas fa-edit fa-sm"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">Langkah 1 dari 1</h6>
                            <small class="text-muted">Informasi Menu</small>
                        </div>
                    </div>
                    <div class="progress" style="width: 200px; height: 8px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(request('nama') && str_contains(request('nama'), 'Salinan'))
<div class="alert alert-info border-0 mb-4">
    <div class="d-flex align-items-start">
        <i class="fas fa-copy me-2 mt-1"></i>
        <div>
            <strong>Mode Duplikasi:</strong><br>
            <small>Anda sedang menduplikasi menu. Data telah diisi otomatis, silakan sesuaikan jika diperlukan.</small>
        </div>
    </div>
</div>
@endif

<!-- Main Form Card -->
<form action="{{ route('daftar-menu.store') }}" method="POST" enctype="multipart/form-data" id="menuForm">
    @csrf
    
    <div class="row">
        <!-- Left Column - Main Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-bold text-primary">
                        <i class="fas fa-hamburger me-2"></i>
                        Informasi Menu Utama
                    </h5>
                </div>
                <div class="card-body p-4">
                    <!-- Nama Menu -->
                    <div class="mb-4">
                        <label for="nama" class="form-label fw-bold">
                            <i class="fas fa-tag me-1 text-primary"></i>
                            Nama Menu
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control form-control-lg @error('nama') is-invalid @enderror" 
                               id="nama" 
                               name="nama" 
                               value="{{ old('nama', request('nama')) }}" 
                               required
                               placeholder="Contoh: Nasi Ayam Sayur Komplit"
                               maxlength="255">
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Berikan nama yang jelas dan menarik untuk menu makanan
                        </div>
                        @error('nama')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                        <div class="mt-1">
                            <small class="text-muted">
                                <span id="namaCount">{{ strlen(old('nama', request('nama', ''))) }}</span>/255 karakter
                            </small>
                        </div>
                    </div>
                    
                    <!-- Jenis Menu -->
                    <div class="mb-4">
                        <label for="jenis" class="form-label fw-bold">
                            <i class="fas fa-tags me-1 text-primary"></i>
                            Jenis Menu
                            <span class="text-danger">*</span>
                        </label>
                        <select class="form-select form-select-lg @error('jenis') is-invalid @enderror" id="jenis" name="jenis" required>
                            <option value="">-- Pilih Jenis Menu --</option>
                            @foreach(\App\Models\DaftarMenu::JENIS_OPTIONS as $jenis)
                                <option value="{{ $jenis }}" {{ old('jenis', request('jenis')) === $jenis ? 'selected' : '' }}>
                                    @switch($jenis)
                                        @case('siap_saji')
                                            🍱 Siap Saji - Menu yang sudah siap disantap
                                            @break
                                        @case('nasi_lauk')
                                            🍚 Nasi + Lauk - Menu nasi dengan lauk pauk
                                            @break
                                        @default
                                            {{ ucfirst(str_replace('_', ' ', $jenis)) }}
                                    @endswitch
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Pilih kategori yang paling sesuai dengan jenis menu yang akan dibuat
                        </div>
                        @error('jenis')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <!-- Komposisi Bahan -->
                    <div class="mb-4">
                        <label for="komposisi" class="form-label fw-bold">
                            <i class="fas fa-list-ul me-1 text-primary"></i>
                            Komposisi Bahan
                            <span class="text-danger">*</span>
                        </label>
                        <div class="position-relative">
                            <textarea class="form-control @error('komposisi') is-invalid @enderror" 
                                      id="komposisi" 
                                      name="komposisi" 
                                      rows="6" 
                                      required
                                      placeholder="Masukkan komposisi bahan, contoh:&#10;Nasi putih: 150g&#10;Ayam goreng: 50g&#10;Sayur bayam: 50g&#10;Tempe goreng: 25g&#10;Sambal: 10g"
                                      style="resize: vertical;">{{ old('komposisi', request('komposisi')) }}</textarea>
                            
                            <!-- Format Helper -->
                            <div class="position-absolute top-0 end-0 me-2 mt-2">
                                <button type="button" class="btn btn-sm btn-outline-info" 
                                        data-bs-toggle="tooltip" 
                                        title="Tips Format" 
                                        onclick="showFormatHelper()">
                                    <i class="fas fa-question-circle"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Format: <code>Nama Bahan: Jumlah</code> (satu bahan per baris)
                        </div>
                        
                        <!-- Format Example Card -->
                        <div class="card border-info mt-2" id="formatExample" style="display: none;">
                            <div class="card-body py-2">
                                <h6 class="card-title mb-2">
                                    <i class="fas fa-lightbulb text-warning me-1"></i>
                                    Contoh Format yang Benar:
                                </h6>
                                <div class="bg-light p-2 rounded small font-monospace">
                                    Nasi putih: 150g<br>
                                    Ayam goreng: 50g<br>
                                    Sayur bayam: 50g<br>
                                    Tempe goreng: 25g<br>
                                    Sambal: 10g
                                </div>
                                <small class="text-muted mt-2 d-block">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Sistem akan otomatis memformat saat Anda selesai mengetik
                                </small>
                            </div>
                        </div>
                        
                        @error('komposisi')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <!-- Keterangan -->
                    <div class="mb-4">
                        <label for="keterangan" class="form-label fw-bold">
                            <i class="fas fa-sticky-note me-1 text-primary"></i>
                            Keterangan Tambahan
                        </label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                  id="keterangan" 
                                  name="keterangan" 
                                  rows="3"
                                  maxlength="500"
                                  placeholder="Tambahkan keterangan khusus tentang menu, seperti alergen, cara penyajian, atau informasi penting lainnya (opsional)">{{ old('keterangan', request('keterangan')) }}</textarea>
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Informasi tambahan yang berguna untuk tim distribusi atau penerima menu
                        </div>
                        @error('keterangan')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                        <div class="mt-1">
                            <small class="text-muted">
                                <span id="keteranganCount">{{ strlen(old('keterangan', request('keterangan', ''))) }}</span>/500 karakter
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Column - Additional Settings -->
        <div class="col-lg-4">
            <!-- Photo Upload Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0 fw-bold text-primary">
                        <i class="fas fa-camera me-2"></i>
                        Foto Menu
                    </h6>
                </div>
                <div class="card-body p-4">
                    <!-- Upload Area -->
                    <div class="upload-area mb-3" id="uploadArea">
                        <input type="file" 
                               class="form-control @error('foto') is-invalid @enderror" 
                               id="foto" 
                               name="foto" 
                               accept="image/jpeg,image/png,image/jpg"
                               style="display: none;">
                        
                        <div class="upload-placeholder text-center p-4 border-2 border-dashed rounded" 
                             style="cursor: pointer; transition: all 0.3s ease;"
                             onclick="document.getElementById('foto').click()">
                            <div id="uploadContent">
                                <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                <h6 class="text-muted">Klik untuk upload foto</h6>
                                <p class="text-muted small mb-0">
                                    atau drag & drop file di sini<br>
                                    <small>JPG, PNG maksimal 2MB</small>
                                </p>
                            </div>
                        </div>
                        
                        <!-- Preview Area -->
                        <div id="imagePreview" style="display: none;">
                            <div class="position-relative">
                                <img id="previewImg" 
                                     src="" 
                                     alt="Preview" 
                                     class="img-fluid rounded shadow-sm" 
                                     style="max-height: 200px; width: 100%; object-fit: cover;">
                                <button type="button" 
                                        class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2"
                                        onclick="removeImage()"
                                        title="Hapus foto">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <div class="mt-2">
                                <small class="text-muted">
                                    <i class="fas fa-check-circle text-success me-1"></i>
                                    Foto siap diupload
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    @error('foto')
                        <div class="alert alert-danger border-0 small">
                            <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                </div>
            </div>
            
            <!-- Status Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0 fw-bold text-primary">
                        <i class="fas fa-toggle-on me-2"></i>
                        Status Menu
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <label for="status" class="form-label fw-bold mb-1">Status Publikasi</label>
                            <p class="text-muted small mb-0">Tentukan apakah menu langsung aktif</p>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   role="switch" 
                                   id="statusSwitch" 
                                   {{ old('status', 'active') === 'active' ? 'checked' : '' }}
                                   onchange="updateStatusValue()">
                        </div>
                    </div>
                    
                    <select class="form-select @error('status') is-invalid @enderror" 
                            id="status" 
                            name="status" 
                            required 
                            style="display: none;">
                        @foreach(\App\Models\DaftarMenu::STATUS_OPTIONS as $status)
                            <option value="{{ $status }}" {{ old('status', 'active') === $status ? 'selected' : '' }}>
                                {{ $status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                            </option>
                        @endforeach
                    </select>
                    
                    <div class="mt-3">
                        <div class="alert alert-info border-0 small" id="statusInfo">
                            <i class="fas fa-info-circle me-1"></i>
                            <span id="statusText">Menu akan langsung tersedia untuk distribusi setelah disimpan</span>
                        </div>
                    </div>
                    
                    @error('status')
                        <div class="invalid-feedback">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                </div>
            </div>
            
            <!-- Quick Stats Card -->
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body p-4 text-center">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-chart-bar text-primary me-2"></i>
                        Statistik Form
                    </h6>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="small text-muted">Kelengkapan</div>
                            <div class="progress mt-1" style="height: 6px;">
                                <div class="progress-bar bg-success" 
                                     role="progressbar" 
                                     style="width: 0%" 
                                     id="completionProgress"></div>
                            </div>
                            <small class="text-success fw-bold" id="completionText">0%</small>
                        </div>
                        <div class="col-6">
                            <div class="small text-muted">Estimasi Bahan</div>
                            <div class="h5 mb-0 text-primary fw-bold" id="ingredientCount">0</div>
                            <small class="text-muted">bahan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Form Actions -->
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <div class="text-muted small">
                    <i class="fas fa-info-circle me-1"></i>
                    Pastikan semua informasi sudah benar sebelum menyimpan
                </div>
                
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-secondary" onclick="resetForm()">
                        <i class="fas fa-undo me-1"></i>Reset Form
                    </button>
                    
                    <button type="button" class="btn btn-outline-primary" onclick="previewMenu()">
                        <i class="fas fa-eye me-1"></i>Preview
                    </button>
                    
                    <button type="submit" class="btn btn-success" id="submitBtn">
                        <i class="fas fa-save me-1"></i>
                        <span id="submitText">Simpan Menu</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="previewModalLabel">
                    <i class="fas fa-eye me-2"></i>Preview Menu
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div id="previewContent">
                    <!-- Preview content will be inserted here -->
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Tutup
                </button>
                <button type="button" class="btn btn-success" onclick="submitFormFromPreview()">
                    <i class="fas fa-save me-1"></i>Simpan Menu
                </button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .upload-area:hover .upload-placeholder {
        border-color: var(--bs-primary) !important;
        background-color: var(--bs-primary-bg-subtle);
    }
    
    .form-control, .form-select {
        border-radius: 8px;
        border: 2px solid var(--bs-border-color);
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 0.2rem rgba(var(--bs-primary-rgb), 0.25);
    }
    
    .card {
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
    }
    
    .btn {
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .progress {
        border-radius: 10px;
    }
    
    .alert {
        border-radius: 8px;
    }
    
    .form-check-input:checked {
        background-color: var(--bs-success);
        border-color: var(--bs-success);
    }
    
    .upload-placeholder {
        transition: all 0.3s ease;
        border-color: var(--bs-border-color) !important;
    }
    
    .fade-in {
        animation: fadeIn 0.6s ease forwards;
    }
    
    @keyframes fadeIn {
        from { 
            opacity: 0; 
            transform: translateY(20px); 
        }
        to { 
            opacity: 1; 
            transform: translateY(0); 
        }
    }
</style>
@endpush

@push('scripts')
<script>
let currentImageFile = null;

// Initialize form
document.addEventListener('DOMContentLoaded', function() {
    initializeForm();
    initializeCharacterCounters();
    initializeDragAndDrop();
    updateFormCompletion();
    
    // Show format helper if duplicating and has komposisi
    @if(request('komposisi'))
        updateIngredientCount();
        showFormatHelper();
    @endif
});

// Form initialization
function initializeForm() {
    // Add fade-in animation
    document.querySelectorAll('.card').forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('fade-in');
    });
    
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Add form change listeners
    document.getElementById('menuForm').addEventListener('input', updateFormCompletion);
    document.getElementById('menuForm').addEventListener('change', updateFormCompletion);
    
    // Initialize status display
    updateStatusValue();
}

// Character counters
function initializeCharacterCounters() {
    const namaInput = document.getElementById('nama');
    const keteranganInput = document.getElementById('keterangan');
    
    namaInput.addEventListener('input', function() {
        document.getElementById('namaCount').textContent = this.value.length;
    });
    
    keteranganInput.addEventListener('input', function() {
        document.getElementById('keteranganCount').textContent = this.value.length;
    });
}

// Drag and drop functionality
function initializeDragAndDrop() {
    const uploadArea = document.getElementById('uploadArea');
    const placeholder = uploadArea.querySelector('.upload-placeholder');
    
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, preventDefaults, false);
        document.body.addEventListener(eventName, preventDefaults, false);
    });
    
    ['dragenter', 'dragover'].forEach(eventName => {
        uploadArea.addEventListener(eventName, highlight, false);
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, unhighlight, false);
    });
    
    uploadArea.addEventListener('drop', handleDrop, false);
    
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    function highlight(e) {
        placeholder.style.borderColor = 'var(--bs-primary)';
        placeholder.style.backgroundColor = 'var(--bs-primary-bg-subtle)';
    }
    
    function unhighlight(e) {
        placeholder.style.borderColor = 'var(--bs-border-color)';
        placeholder.style.backgroundColor = 'transparent';
    }
    
    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        
        if (files.length > 0) {
            document.getElementById('foto').files = files;
            handleImagePreview({ target: { files: files } });
        }
    }
}

// Image preview functionality
document.getElementById('foto').addEventListener('change', handleImagePreview);

function handleImagePreview(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    const uploadContent = document.getElementById('uploadContent');
    
    if (file) {
        // Validate file
        if (file.size > 2 * 1024 * 1024) {
            showAlert('Ukuran file terlalu besar! Maksimal 2MB', 'error');
            e.target.value = '';
            return;
        }
        
        if (!['image/jpeg', 'image/png', 'image/jpg'].includes(file.type)) {
            showAlert('Format file tidak didukung! Gunakan JPG, PNG, atau JPEG', 'error');
            e.target.value = '';
            return;
        }
        
        // Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
            uploadContent.style.display = 'none';
            currentImageFile = file;
            updateFormCompletion();
        };
        reader.readAsDataURL(file);
    }
}

function removeImage() {
    document.getElementById('foto').value = '';
    document.getElementById('imagePreview').style.display = 'none';
    document.getElementById('uploadContent').style.display = 'block';
    currentImageFile = null;
    updateFormCompletion();
}

// Status toggle functionality
function updateStatusValue() {
    const switchElement = document.getElementById('statusSwitch');
    const statusSelect = document.getElementById('status');
    const statusText = document.getElementById('statusText');
    const statusInfo = document.getElementById('statusInfo');
    
    if (switchElement.checked) {
        statusSelect.value = 'active';
        statusText.textContent = 'Menu akan langsung tersedia untuk distribusi setelah disimpan';
        statusInfo.className = 'alert alert-success border-0 small';
    } else {
        statusSelect.value = 'inactive';
        statusText.textContent = 'Menu akan disimpan sebagai draft dan tidak tersedia untuk distribusi';
        statusInfo.className = 'alert alert-warning border-0 small';
    }
}

// Format helper
function showFormatHelper() {
    const formatExample = document.getElementById('formatExample');
    formatExample.style.display = 'block';
    formatExample.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function hideFormatHelper() {
    document.getElementById('formatExample').style.display = 'none';
}

// Auto-format komposisi input
document.getElementById('komposisi').addEventListener('blur', function(e) {
    let value = e.target.value.trim();
    if (value) {
        let lines = value.split('\n');
        let formatted = lines.map(line => {
            line = line.trim();
            if (line && !line.includes(':')) {
                let parts = line.split(' ');
                if (parts.length > 1) {
                    return parts[0] + ': ' + parts.slice(1).join(' ');
                }
            }
            return line;
        }).filter(line => line.length > 0);
        
        e.target.value = formatted.join('\n');
        updateFormCompletion();
        updateIngredientCount();
    }
});

// Update ingredient count
function updateIngredientCount() {
    const komposisi = document.getElementById('komposisi').value.trim();
    const ingredientCount = komposisi ? komposisi.split('\n').filter(line => line.trim().length > 0).length : 0;
    document.getElementById('ingredientCount').textContent = ingredientCount;
}

// Form completion tracking
function updateFormCompletion() {
    const requiredFields = ['nama', 'jenis', 'komposisi'];
    let completedFields = 0;
    let totalFields = requiredFields.length;
    
    requiredFields.forEach(fieldName => {
        const field = document.getElementById(fieldName);
        if (field && field.value.trim()) {
            completedFields++;
        }
    });
    
    // Add photo as optional but counted field
    totalFields++; // Include photo in total
    if (currentImageFile) {
        completedFields++;
    }
    
    const percentage = Math.round((completedFields / totalFields) * 100);
    
    document.getElementById('completionProgress').style.width = percentage + '%';
    document.getElementById('completionText').textContent = percentage + '%';
    
    updateIngredientCount();
    
    return percentage;
}

// Preview functionality
function previewMenu() {
    const nama = document.getElementById('nama').value.trim();
    const jenis = document.getElementById('jenis').value;
    const komposisi = document.getElementById('komposisi').value.trim();
    const keterangan = document.getElementById('keterangan').value.trim();
    const status = document.getElementById('status').value;
    
    if (!nama || !jenis || !komposisi) {
        showAlert('Harap lengkapi field yang wajib diisi terlebih dahulu', 'warning');
        return;
    }
    
    let jenisLabel = '';
    switch(jenis) {
        case 'siap_saji': jenisLabel = 'Siap Saji'; break;
        case 'nasi_lauk': jenisLabel = 'Nasi + Lauk'; break;
        default: jenisLabel = jenis;
    }
    
    const komposisiLines = komposisi.split('\n').filter(line => line.trim().length > 0);
    const komposisiHtml = komposisiLines.map(line => {
        const [bahan, jumlah] = line.split(':').map(s => s.trim());
        return `<tr><td>${bahan}</td><td><span class="badge bg-info">${jumlah || 'N/A'}</span></td></tr>`;
    }).join('');
    
    const previewHtml = `
        <div class="row">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h6 class="mb-0 fw-bold">Informasi Menu</h6>
                    </div>
                    <div class="card-body">
                        ${currentImageFile ? `
                            <img src="${document.getElementById('previewImg').src}" 
                                 class="img-fluid rounded mb-3" 
                                 style="max-height: 200px; width: 100%; object-fit: cover;">
                        ` : `
                            <div class="bg-light rounded mb-3 d-flex align-items-center justify-content-center" style="height: 200px;">
                                <div class="text-center text-muted">
                                    <i class="fas fa-image fa-3x mb-2"></i>
                                    <p class="mb-0">Tidak ada foto</p>
                                </div>
                            </div>
                        `}
                        <table class="table table-borderless">
                            <tr><td><strong>Nama:</strong></td><td>${nama}</td></tr>
                            <tr><td><strong>Jenis:</strong></td><td><span class="badge bg-primary">${jenisLabel}</span></td></tr>
                            <tr><td><strong>Status:</strong></td><td><span class="badge ${status === 'active' ? 'bg-success' : 'bg-warning'}">${status === 'active' ? 'Aktif' : 'Draft'}</span></td></tr>
                            ${keterangan ? `<tr><td><strong>Keterangan:</strong></td><td>${keterangan}</td></tr>` : ''}
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h6 class="mb-0 fw-bold">Komposisi Bahan (${komposisiLines.length})</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Bahan</th>
                                        <th>Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${komposisiHtml}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('previewContent').innerHTML = previewHtml;
    const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));
    previewModal.show();
}

function submitFormFromPreview() {
    const previewModal = bootstrap.Modal.getInstance(document.getElementById('previewModal'));
    previewModal.hide();
    document.getElementById('menuForm').submit();
}

// Form actions
function resetForm() {
    if (confirm('Yakin ingin mereset form? Semua data yang sudah diisi akan hilang.')) {
        document.getElementById('menuForm').reset();
        removeImage();
        hideFormatHelper();
        updateStatusValue();
        updateFormCompletion();
        
        // Reset character counters
        document.getElementById('namaCount').textContent = '0';
        document.getElementById('keteranganCount').textContent = '0';
        
        showAlert('Form telah direset', 'info');
    }
}

// Form submission
document.getElementById('menuForm').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');
    
    // Disable submit button and show loading
    submitBtn.disabled = true;
    submitText.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Menyimpan...';
    
    // Validate required fields
    const nama = document.getElementById('nama').value.trim();
    const jenis = document.getElementById('jenis').value;
    const komposisi = document.getElementById('komposisi').value.trim();
    
    if (!nama || !jenis || !komposisi) {
        e.preventDefault();
        submitBtn.disabled = false;
        submitText.innerHTML = '<i class="fas fa-save me-1"></i>Simpan Menu';
        showAlert('Harap lengkapi semua field yang wajib diisi', 'error');
        return;
    }
    
    // Show success message
    showAlert('Form sedang diproses...', 'info');
});

// Alert system
function showAlert(message, type = 'info') {
    const alertClass = type === 'error' ? 'danger' : type;
    const iconClass = type === 'error' ? 'exclamation-triangle' : 
                     type === 'success' ? 'check-circle' : 
                     type === 'warning' ? 'exclamation-triangle' : 'info-circle';
    
    const alertHtml = `
        <div class="alert alert-${alertClass} border-0 shadow-sm alert-dismissible fade show" role="alert">
            <i class="fas fa-${iconClass} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    // Remove existing alerts
    document.querySelectorAll('.alert').forEach(alert => {
        if (alert.classList.contains('alert-dismissible')) {
            alert.remove();
        }
    });
    
    // Add new alert at top of form
    const form = document.getElementById('menuForm');
    form.insertAdjacentHTML('afterbegin', alertHtml);
    
    // Auto dismiss after 5 seconds
    setTimeout(() => {
        const alert = document.querySelector('.alert-dismissible');
        if (alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 5000);
}

// Add event listener for komposisi changes
document.getElementById('komposisi').addEventListener('input', function() {
    updateIngredientCount();
    updateFormCompletion();
});
</script>
@endpush
@endsection