@extends('layouts.app')

@section('title', 'Edit Menu - Sistem MBG')
@section('page-title', 'Edit Menu Makanan')

@push('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('daftar-menu.index') }}">Daftar Menu</a></li>
<li class="breadcrumb-item"><a href="{{ route('daftar-menu.show', $daftarmenu) }}">{{ Str::limit($daftarmenu->nama, 30) }}</a></li>
<li class="breadcrumb-item active">Edit</li>
@endpush

@section('content')
<!-- Header Section -->
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold text-dark">
            <i class="fas fa-edit me-2 text-warning"></i>
            Edit Menu: {{ Str::limit($daftarmenu->nama, 40) }}
        </h4>
        <p class="text-muted mb-0">
            <i class="fas fa-info-circle me-1"></i>
            Perbarui informasi menu makanan bergizi untuk distribusi MBG
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('daftar-menu.show', $daftarmenu) }}" class="btn btn-outline-info">
            <i class="fas fa-eye me-1"></i>Lihat Detail
        </a>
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
                        <div class="rounded-circle bg-warning text-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="fas fa-edit fa-sm"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">Mode Edit</h6>
                            <small class="text-muted">Memperbarui Menu: {{ $daftarmenu->nama }}</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-muted small">
                            <i class="fas fa-calendar me-1"></i>
                            Dibuat: {{ $daftarmenu->created_at->format('d M Y') }}
                        </div>
                        <div class="progress" style="width: 200px; height: 8px;">
                            <div class="progress-bar bg-warning" role="progressbar" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Form Card -->
<form action="{{ route('daftar-menu.update', $daftarmenu) }}" method="POST" enctype="multipart/form-data" id="menuForm">
    @csrf
    @method('PUT')
    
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
                               value="{{ old('nama', $daftarmenu->nama) }}" 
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
                                <span id="namaCount">{{ strlen($daftarmenu->nama) }}</span>/255 karakter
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
                                <option value="{{ $jenis }}" {{ old('jenis', $daftarmenu->jenis) === $jenis ? 'selected' : '' }}>
                                    @switch($jenis)
                                        @case('siap_saji')
                                            🍱 Siap Saji - Menu yang sudah siap disantap
                                            @break
                                        @case('nasi_lauk')
                                            🍚 Nasi + Lauk - Menu nasi dengan lauk pauk
                                            @break
                                        @case('buah')
                                            🍎 Buah - Menu buah-buahan segar
                                            @break
                                        @default
                                            {{ ucfirst(str_replace('_', ' ', $jenis)) }}
                                    @endswitch
                                </option>
                            @endforeach
                        </select>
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
                                      placeholder="Masukkan komposisi bahan, contoh:&#10;Nasi putih: 150g&#10;Ayam goreng: 50g"
                                      style="resize: vertical;">{{ old('komposisi', $daftarmenu->komposisi_string) }}</textarea>
                            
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
                                  placeholder="Tambahkan keterangan khusus tentang menu (opsional)">{{ old('keterangan', $daftarmenu->keterangan) }}</textarea>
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
                                <span id="keteranganCount">{{ strlen($daftarmenu->keterangan ?? '') }}</span>/500 karakter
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
                    <!-- Current Photo -->
                    @if($daftarmenu->hasPhoto())
                        <div class="current-photo mb-3">
                            <label class="form-label small fw-bold text-muted">Foto Saat Ini:</label>
                            <div class="position-relative">
                                <img src="{{ $daftarmenu->foto_url }}" 
                                     alt="{{ $daftarmenu->nama }}" 
                                     class="img-fluid rounded shadow-sm" 
                                     style="max-height: 200px; width: 100%; object-fit: cover;"
                                     id="currentPhoto">
                                <button type="button" 
                                        class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2"
                                        onclick="confirmDeletePhoto()"
                                        title="Hapus foto saat ini">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            <small class="text-muted d-block mt-2">
                                <i class="fas fa-info-circle me-1"></i>
                                Upload foto baru untuk mengganti foto ini
                            </small>
                        </div>
                    @endif
                    
                    <!-- Upload Area -->
                    <div class="upload-area" id="uploadArea">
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
                                <i class="fas fa-{{ $daftarmenu->hasPhoto() ? 'sync-alt' : 'cloud-upload-alt' }} fa-3x text-muted mb-3"></i>
                                <h6 class="text-muted">{{ $daftarmenu->hasPhoto() ? 'Klik untuk ganti foto' : 'Klik untuk upload foto' }}</h6>
                                <p class="text-muted small mb-0">
                                    atau drag & drop file di sini<br>
                                    <small>JPG, PNG maksimal 2MB</small>
                                </p>
                            </div>
                        </div>
                        
                        <!-- Preview Area for New Photo -->
                        <div id="imagePreview" style="display: none;">
                            <label class="form-label small fw-bold text-success">Foto Baru:</label>
                            <div class="position-relative">
                                <img id="previewImg" 
                                     src="" 
                                     alt="Preview" 
                                     class="img-fluid rounded shadow-sm" 
                                     style="max-height: 200px; width: 100%; object-fit: cover;">
                                <button type="button" 
                                        class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2"
                                        onclick="removeNewImage()"
                                        title="Hapus foto baru">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <small class="text-success d-block mt-2">
                                <i class="fas fa-check-circle me-1"></i>
                                Foto baru siap diupload
                            </small>
                        </div>
                    </div>
                    
                    @error('foto')
                        <div class="alert alert-danger border-0 small mt-2">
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
                            <p class="text-muted small mb-0">Tentukan ketersediaan menu</p>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   role="switch" 
                                   id="statusSwitch" 
                                   {{ old('status', $daftarmenu->status) === 'active' ? 'checked' : '' }}
                                   onchange="updateStatusValue()">
                        </div>
                    </div>
                    
                    <select class="form-select @error('status') is-invalid @enderror" 
                            id="status" 
                            name="status" 
                            required 
                            style="display: none;">
                        @foreach(\App\Models\DaftarMenu::STATUS_OPTIONS as $status)
                            <option value="{{ $status }}" {{ old('status', $daftarmenu->status) === $status ? 'selected' : '' }}>
                                {{ $status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                            </option>
                        @endforeach
                    </select>
                    
                    <div class="mt-3">
                        <div class="alert alert-info border-0 small" id="statusInfo">
                            <i class="fas fa-info-circle me-1"></i>
                            <span id="statusText">{{ $daftarmenu->status === 'active' ? 'Menu saat ini aktif dan tersedia untuk distribusi' : 'Menu saat ini tidak aktif dan tidak tersedia untuk distribusi' }}</span>
                        </div>
                    </div>
                    
                    @error('status')
                        <div class="invalid-feedback">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                </div>
            </div>
            
            <!-- Menu History Card -->
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-history text-primary me-2"></i>
                        Riwayat Menu
                    </h6>
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small text-muted">Dibuat:</span>
                                <span class="small fw-bold">{{ $daftarmenu->created_at->format('d M Y H:i') }}</span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small text-muted">Terakhir Edit:</span>
                                <span class="small fw-bold">{{ $daftarmenu->updated_at->format('d M Y H:i') }}</span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small text-muted">Total Bahan:</span>
                                <span class="small fw-bold text-primary" id="ingredientCount">{{ count($daftarmenu->komposisi ?? []) }}</span>
                            </div>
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
                    Pastikan semua perubahan sudah sesuai sebelum menyimpan
                </div>
                
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-info" onclick="previewMenu()">
                        <i class="fas fa-eye me-1"></i>Preview
                    </button>
                    
                    <button type="button" class="btn btn-outline-secondary" onclick="resetChanges()">
                        <i class="fas fa-undo me-1"></i>Reset
                    </button>
                    
                    <button type="submit" class="btn btn-warning" id="submitBtn">
                        <i class="fas fa-save me-1"></i>
                        <span id="submitText">Update Menu</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Hidden field for photo deletion -->
    <input type="hidden" name="delete_foto" id="deleteFotoInput" value="0">
</form>

<!-- Delete Photo Confirmation Modal -->
<div class="modal fade" id="deletePhotoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0">
            <div class="modal-header border-0 bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>Hapus Foto Menu
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p>Yakin ingin menghapus foto menu <strong>{{ $daftarmenu->nama }}</strong>?</p>
                <div class="alert alert-warning border-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Foto yang dihapus tidak dapat dikembalikan. Menu akan tampil tanpa foto.
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" onclick="deleteCurrentPhoto()">
                    <i class="fas fa-trash me-1"></i>Hapus Foto
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">
                    <i class="fas fa-eye me-2"></i>Preview Perubahan Menu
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
                <button type="button" class="btn btn-warning" onclick="submitFormFromPreview()">
                    <i class="fas fa-save me-1"></i>Update Menu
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
    
    .current-photo img {
        transition: all 0.3s ease;
    }
    
    .current-photo:hover img {
        opacity: 0.8;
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
let originalData = {};

// Initialize form
document.addEventListener('DOMContentLoaded', function() {
    initializeForm();
    initializeCharacterCounters();
    initializeDragAndDrop();
    storeOriginalData();
});

// Store original data for reset functionality
function storeOriginalData() {
    originalData = {
        nama: document.getElementById('nama').value,
        jenis: document.getElementById('jenis').value,
        komposisi: document.getElementById('komposisi').value,
        keterangan: document.getElementById('keterangan').value,
        status: document.getElementById('status').value
    };
}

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
    
    // Update initial status display
    updateStatusValue();
    updateIngredientCount();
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
            currentImageFile = file;
        };
        reader.readAsDataURL(file);
    }
}

function removeNewImage() {
    document.getElementById('foto').value = '';
    document.getElementById('imagePreview').style.display = 'none';
    currentImageFile = null;
}

// Photo deletion functionality
function confirmDeletePhoto() {
    const deleteModal = new bootstrap.Modal(document.getElementById('deletePhotoModal'));
    deleteModal.show();
}

function deleteCurrentPhoto() {
    // Submit form with delete_foto flag
    const form = document.getElementById('menuForm');
    document.getElementById('deleteFotoInput').value = '1';
    
    // Hide the delete modal
    const deleteModal = bootstrap.Modal.getInstance(document.getElementById('deletePhotoModal'));
    deleteModal.hide();
    
    // Submit form
    form.submit();
}

// Status toggle functionality
function updateStatusValue() {
    const switchElement = document.getElementById('statusSwitch');
    const statusSelect = document.getElementById('status');
    const statusText = document.getElementById('statusText');
    const statusInfo = document.getElementById('statusInfo');
    
    if (switchElement.checked) {
        statusSelect.value = 'active';
        statusText.textContent = 'Menu akan aktif dan tersedia untuk distribusi';
        statusInfo.className = 'alert alert-success border-0 small';
    } else {
        statusSelect.value = 'inactive';
        statusText.textContent = 'Menu akan dinonaktifkan dan tidak tersedia untuk distribusi';
        statusInfo.className = 'alert alert-warning border-0 small';
    }
}

// Format helper
function showFormatHelper() {
    const formatExample = document.getElementById('formatExample');
    if (formatExample.style.display === 'none') {
        formatExample.style.display = 'block';
        formatExample.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    } else {
        formatExample.style.display = 'none';
    }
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
        updateIngredientCount();
    }
});

// Update ingredient count
function updateIngredientCount() {
    const komposisi = document.getElementById('komposisi').value.trim();
    const ingredientCount = komposisi ? komposisi.split('\n').filter(line => line.trim().length > 0).length : 0;
    document.getElementById('ingredientCount').textContent = ingredientCount;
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
        case 'buah': jenisLabel = 'Buah'; break;
        default: jenisLabel = jenis;
    }
    
    const komposisiLines = komposisi.split('\n').filter(line => line.trim().length > 0);
    const komposisiHtml = komposisiLines.map(line => {
        const [bahan, jumlah] = line.split(':').map(s => s.trim());
        return `<tr><td>${bahan}</td><td><span class="badge bg-info">${jumlah}</span></td></tr>`;
    }).join('');
    
    // Determine which image to show
    let imageHtml = '';
    if (currentImageFile) {
        imageHtml = `<img src="${document.getElementById('previewImg').src}" class="img-fluid rounded mb-3" style="max-height: 200px; width: 100%; object-fit: cover;">`;
    } else if (document.getElementById('currentPhoto') && document.getElementById('currentPhoto').style.display !== 'none' && document.getElementById('deleteFotoInput').value === '0') {
        imageHtml = `<img src="{{ $daftarmenu->foto_url }}" class="img-fluid rounded mb-3" style="max-height: 200px; width: 100%; object-fit: cover;">`;
    } else {
        imageHtml = `
            <div class="bg-light rounded mb-3 d-flex align-items-center justify-content-center" style="height: 200px;">
                <div class="text-center text-muted">
                    <i class="fas fa-image fa-3x mb-2"></i>
                    <p class="mb-0">Tidak ada foto</p>
                </div>
            </div>
        `;
    }
    
    const previewHtml = `
        <div class="row">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h6 class="mb-0 fw-bold">Informasi Menu</h6>
                    </div>
                    <div class="card-body">
                        ${imageHtml}
                        <table class="table table-borderless">
                            <tr><td><strong>Nama:</strong></td><td>${nama}</td></tr>
                            <tr><td><strong>Jenis:</strong></td><td><span class="badge bg-primary">${jenisLabel}</span></td></tr>
                            <tr><td><strong>Status:</strong></td><td><span class="badge ${status === 'active' ? 'bg-success' : 'bg-warning'}">${status === 'active' ? 'Aktif' : 'Tidak Aktif'}</span></td></tr>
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

// Reset changes
function resetChanges() {
    if (confirm('Yakin ingin mengembalikan semua perubahan ke data asli? Semua perubahan yang belum disimpan akan hilang.')) {
        // Reset form fields
        Object.keys(originalData).forEach(key => {
            const element = document.getElementById(key);
            if (element) {
                element.value = originalData[key];
            }
        });
        
        // Reset status switch
        document.getElementById('statusSwitch').checked = originalData.status === 'active';
        updateStatusValue();
        
        // Reset image
        removeNewImage();
        document.getElementById('deleteFotoInput').value = '0';
        
        // Show current photo if it was hidden
        const currentPhoto = document.getElementById('currentPhoto');
        if (currentPhoto) {
            currentPhoto.style.display = 'block';
        }
        
        // Reset counters
        document.getElementById('namaCount').textContent = originalData.nama.length;
        document.getElementById('keteranganCount').textContent = (originalData.keterangan || '').length;
        updateIngredientCount();
        
        // Hide format example
        document.getElementById('formatExample').style.display = 'none';
        
        showAlert('Form telah direset ke data asli', 'info');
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
        submitText.innerHTML = '<i class="fas fa-save me-1"></i>Update Menu';
        showAlert('Harap lengkapi semua field yang wajib diisi', 'error');
        return;
    }
    
    // Show success message
    showAlert('Perubahan sedang disimpan...', 'info');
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
    document.querySelectorAll('.alert-dismissible').forEach(alert => {
        alert.remove();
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

// Add event listener for komposisi changes to update ingredient count
document.getElementById('komposisi').addEventListener('input', updateIngredientCount);
</script>
@endpush
@endsection