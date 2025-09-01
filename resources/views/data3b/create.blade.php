@extends('layouts.app')

@section('page-title', 'Tambah Data 3B')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="card mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
        <div class="card-body text-white py-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-plus-circle-fill me-3" style="font-size: 3rem;"></i>
                        <div>
                            <nav aria-label="breadcrumb" class="mb-2">
                                <ol class="breadcrumb breadcrumb-light mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('data3b.index') }}" class="text-white-50">Data 3B</a>
                                    </li>
                                    <li class="breadcrumb-item active text-white" aria-current="page">Tambah Data</li>
                                </ol>
                            </nav>
                            <h2 class="mb-1 fw-bold">Tambah Data 3B</h2>
                            <p class="mb-0 opacity-75">
                                <i class="bi bi-info-circle me-2"></i>
                                Tambahkan data baru untuk program Balita, Busui, dan Bumil
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('data3b.index') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <div class="row">
        <!-- Main Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0 py-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-2 p-2 me-3">
                            <i class="bi bi-file-earmark-plus-fill"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Form Data 3B</h5>
                            <small class="text-muted">Lengkapi informasi program distribusi makanan bergizi</small>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-exclamation-triangle-fill me-2 mt-1"></i>
                                <div>
                                    <h6 class="alert-heading mb-1">Terjadi Kesalahan!</h6>
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('data3b.store') }}" method="POST" id="createForm">
                        @csrf
                        
                        <div class="row g-3">
                            <!-- Sasaran Field -->
                            <div class="col-md-6">
                                <label for="sasaran" class="form-label fw-bold">
                                    <i class="bi bi-person-hearts text-primary me-1"></i>
                                    Sasaran Program
                                    <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('sasaran') is-invalid @enderror" 
                                       id="sasaran" 
                                       name="sasaran" 
                                       required>
                                    <option value="">Pilih Sasaran Program</option>
                                    <option value="Balita (0-2 tahun)" {{ old('sasaran') == 'Balita (0-2 tahun)' ? 'selected' : '' }}>Balita (0-2 tahun)</option>
                                    <option value="Balita (2-5 tahun)" {{ old('sasaran') == 'Balita (2-5 tahun)' ? 'selected' : '' }}>Balita (2-5 tahun)</option>
                                    <option value="Busui (Ibu Menyusui)" {{ old('sasaran') == 'Busui (Ibu Menyusui)' ? 'selected' : '' }}>Busui (Ibu Menyusui)</option>
                                    <option value="Bumil (Ibu Hamil)" {{ old('sasaran') == 'Bumil (Ibu Hamil)' ? 'selected' : '' }}>Bumil (Ibu Hamil)</option>
                                </select>
                                @error('sasaran')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Kategori penerima manfaat</small>
                            </div>

                            <!-- Kabupaten/Kota Field -->
                            <div class="col-md-6">
                                <label for="kabupaten_kota" class="form-label fw-bold">
                                    <i class="bi bi-geo-alt-fill text-success me-1"></i>
                                    Kabupaten/Kota
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('kabupaten_kota') is-invalid @enderror" 
                                       id="kabupaten_kota" 
                                       name="kabupaten_kota" 
                                       value="{{ old('kabupaten_kota') }}"
                                       placeholder="Contoh: Kota Bandung, Kabupaten Bandung"
                                       required>
                                @error('kabupaten_kota')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Lokasi administratif</small>
                            </div>

                            <!-- Alamat Field -->
                            <div class="col-12">
                                <label for="alamat_3b" class="form-label fw-bold">
                                    <i class="bi bi-map text-info me-1"></i>
                                    Alamat Lengkap Distribusi
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="position-relative">
                                    <textarea class="form-control @error('alamat_3b') is-invalid @enderror" 
                                              id="alamat_3b" 
                                              name="alamat_3b" 
                                              rows="4"
                                              placeholder="Masukkan alamat lengkap dengan detail jalan, nomor, kecamatan, dan kode pos"
                                              maxlength="500"
                                              required>{{ old('alamat_3b') }}</textarea>
                                    <small class="position-absolute bottom-0 end-0 me-2 mb-2 text-muted bg-white px-1">
                                        <span id="addressCount">0</span>/500 karakter
                                    </small>
                                </div>
                                @error('alamat_3b')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Alamat detail lokasi penyaluran</small>
                            </div>

                            <!-- Jumlah Distribusi Field -->
                            <div class="col-md-6">
                                <label for="jumlah_distribusi" class="form-label fw-bold">
                                    <i class="bi bi-boxes text-warning me-1"></i>
                                    Jumlah Distribusi
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" 
                                           class="form-control @error('jumlah_distribusi') is-invalid @enderror" 
                                           id="jumlah_distribusi" 
                                           name="jumlah_distribusi" 
                                           value="{{ old('jumlah_distribusi') }}"
                                           placeholder="0"
                                           min="1"
                                           max="10000"
                                           required>
                                    <span class="input-group-text">porsi</span>
                                </div>
                                @error('jumlah_distribusi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Target porsi yang akan disalurkan (1-10.000)</small>
                            </div>

                            <!-- Info Field -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-calendar-plus text-secondary me-1"></i>
                                    Tanggal Dibuat
                                </label>
                                <div class="form-control-plaintext fw-semibold">
                                    {{ date('d M Y, H:i') }} WIB
                                </div>
                                <small class="form-text text-muted">Data akan tersimpan dengan timestamp saat ini</small>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                                    <small class="text-muted">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Semua field bertanda (*) wajib diisi
                                    </small>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('data3b.index') }}" class="btn btn-secondary btn-sm">
                                            <i class="bi bi-x-circle me-1"></i>
                                            Batal
                                        </a>
                                        <button type="submit" class="btn btn-primary btn-sm" id="submitBtn">
                                            <i class="bi bi-check-circle me-1"></i>
                                            <span>Simpan Data</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="col-lg-4 mt-4 mt-lg-0">
            <!-- Help Card -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-light border-0">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-question-circle me-2 text-primary"></i>
                        Panduan Pengisian
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="d-flex align-items-start">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3 flex-shrink-0">
                                    <i class="bi bi-emoji-smile text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-semibold">Sasaran Balita</h6>
                                    <small class="text-muted">Anak usia 0-5 tahun yang membutuhkan asupan gizi seimbang</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="d-flex align-items-start">
                                <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3 flex-shrink-0">
                                    <i class="bi bi-heart-pulse text-success"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-semibold">Sasaran Busui</h6>
                                    <small class="text-muted">Ibu menyusui yang memerlukan nutrisi tambahan untuk ASI berkualitas</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="d-flex align-items-start">
                                <div class="bg-info bg-opacity-10 rounded-circle p-2 me-3 flex-shrink-0">
                                    <i class="bi bi-person-hearts text-info"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-semibold">Sasaran Bumil</h6>
                                    <small class="text-muted">Ibu hamil yang membutuhkan asupan gizi lengkap</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-bar-chart me-2 text-success"></i>
                        Data Terkini
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3 text-center">
                        <div class="col-6">
                            <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                                <div class="h4 text-primary mb-1">{{ \App\Models\Data3B::count() }}</div>
                                <small class="text-muted">Total Data 3B</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-success bg-opacity-10 rounded-3 p-3">
                                <div class="h4 text-success mb-1">{{ number_format(\App\Models\Data3B::sum('jumlah_distribusi')) }}</div>
                                <small class="text-muted">Total Porsi</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character counter for address field
    const addressTextarea = document.getElementById('alamat_3b');
    const addressCount = document.getElementById('addressCount');

    if (addressTextarea && addressCount) {
        // Initialize counter
        addressCount.textContent = addressTextarea.value.length;
        
        addressTextarea.addEventListener('input', function() {
            const length = this.value.length;
            addressCount.textContent = length;
            
            // Color coding based on length
            if (length > 450) {
                addressCount.style.color = '#dc3545';
            } else if (length > 350) {
                addressCount.style.color = '#ffc107';
            } else {
                addressCount.style.color = '#6c757d';
            }
        });
    }

    // Form submission handling
    const createForm = document.getElementById('createForm');
    const submitBtn = document.getElementById('submitBtn');

    if (createForm && submitBtn) {
        createForm.addEventListener('submit', function(e) {
            // Show loading state
            submitBtn.disabled = true;
            const span = submitBtn.querySelector('span');
            if (span) {
                span.textContent = 'Menyimpan...';
            }
            
            // Add spinner
            const icon = submitBtn.querySelector('i');
            if (icon) {
                icon.className = 'spinner-border spinner-border-sm me-1';
            }
        });
    }

    // Real-time validation feedback
    const formControls = document.querySelectorAll('.form-control, .form-select');
    formControls.forEach(control => {
        control.addEventListener('blur', function() {
            if (this.hasAttribute('required') && !this.value.trim()) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            }
        });
        
        control.addEventListener('input', function() {
            if (this.classList.contains('is-invalid') && this.value.trim()) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            }
        });
    });

    // Number input validation
    const numberInput = document.getElementById('jumlah_distribusi');
    if (numberInput) {
        numberInput.addEventListener('input', function() {
            // Remove non-numeric characters
            this.value = this.value.replace(/[^0-9]/g, '');
            
            // Ensure it's within range
            const value = parseInt(this.value);
            if (value > 10000) {
                this.value = '10000';
            }
        });
    }

    // Auto dismiss alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
});
</script>

@endsection