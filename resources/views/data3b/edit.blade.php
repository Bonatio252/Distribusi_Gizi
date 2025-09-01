@extends('layouts.app')

@section('page-title', 'Edit Data 3B')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 bg-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    @php
                                        $firstWord = strtolower(explode(' ', $menu->sasaran)[0]);
                                        $icon = $firstWord == 'balita' ? 'bi-emoji-smile-fill' : 
                                               ($firstWord == 'busui' ? 'bi-heart-pulse-fill' : 'bi-person-hearts');
                                    @endphp
                                    <i class="bi {{ $icon }} fs-1"></i>
                                </div>
                                <div>
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb breadcrumb-light mb-2">
                                            <li class="breadcrumb-item">
                                                <a href="{{ route('data3b.index') }}" class="text-white-50">Data 3B</a>
                                            </li>
                                            <li class="breadcrumb-item">
                                                <a href="{{ route('data3b.show', $menu->id) }}" class="text-white-50">Detail</a>
                                            </li>
                                            <li class="breadcrumb-item active text-white" aria-current="page">Edit</li>
                                        </ol>
                                    </nav>
                                    <h1 class="h2 mb-1">Edit Data 3B</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="bi bi-pencil-square me-2"></i>
                                        Perbarui informasi untuk {{ $menu->sasaran }} di {{ $menu->kabupaten_kota }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 text-lg-end">
                            <div class="d-flex gap-2 justify-content-lg-end">
                                <a href="{{ route('data3b.show', $menu->id) }}" class="btn btn-light btn-sm">
                                    <i class="bi bi-eye me-1"></i>
                                    Lihat Detail
                                </a>
                                <a href="{{ route('data3b.index') }}" class="btn btn-outline-light btn-sm">
                                    <i class="bi bi-arrow-left me-1"></i>
                                    Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <div class="row">
        <!-- Main Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div class="bg-primary text-white rounded-2 p-2">
                                <i class="bi bi-pencil-square"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-1">Form Edit Data 3B</h5>
                            <small class="text-muted">Perbarui informasi program distribusi makanan bergizi</small>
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

                    <form action="{{ route('data3b.update', $menu->id) }}" method="POST" id="editForm">
                        @csrf
                        @method('PUT')
                        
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
                                    <option value="Balita (0-2 tahun)" {{ old('sasaran', $menu->sasaran) == 'Balita (0-2 tahun)' ? 'selected' : '' }}>Balita (0-2 tahun)</option>
                                    <option value="Balita (2-5 tahun)" {{ old('sasaran', $menu->sasaran) == 'Balita (2-5 tahun)' ? 'selected' : '' }}>Balita (2-5 tahun)</option>
                                    <option value="Busui (Ibu Menyusui)" {{ old('sasaran', $menu->sasaran) == 'Busui (Ibu Menyusui)' ? 'selected' : '' }}>Busui (Ibu Menyusui)</option>
                                    <option value="Bumil (Ibu Hamil)" {{ old('sasaran', $menu->sasaran) == 'Bumil (Ibu Hamil)' ? 'selected' : '' }}>Bumil (Ibu Hamil)</option>
                                </select>
                                @error('sasaran')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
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
                                       value="{{ old('kabupaten_kota', $menu->kabupaten_kota) }}"
                                       placeholder="Contoh: Kota Bandung, Kabupaten Bandung"
                                       required>
                                @error('kabupaten_kota')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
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
                                              required>{{ old('alamat_3b', $menu->alamat_3b) }}</textarea>
                                    <small class="position-absolute bottom-0 end-0 me-2 mb-2 text-muted">
                                        <span id="addressCount">{{ strlen($menu->alamat_3b) }}</span>/500 karakter
                                    </small>
                                </div>
                                @error('alamat_3b')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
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
                                           value="{{ old('jumlah_distribusi', $menu->jumlah_distribusi) }}"
                                           placeholder="0"
                                           min="1"
                                           max="10000"
                                           required>
                                    <span class="input-group-text">porsi</span>
                                </div>
                                @error('jumlah_distribusi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Info Terakhir Diubah -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-clock-history text-secondary me-1"></i>
                                    Terakhir Diubah
                                </label>
                                <div class="form-control-plaintext">
                                    {{ $menu->updated_at->format('d M Y, H:i') }} WIB
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                                    <small class="text-muted">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Perubahan akan disimpan ke database
                                    </small>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('data3b.show', $menu->id) }}" class="btn btn-info btn-sm">
                                            <i class="bi bi-eye me-1"></i>
                                            Lihat Detail
                                        </a>
                                        <a href="{{ route('data3b.index') }}" class="btn btn-secondary btn-sm">
                                            <i class="bi bi-x-circle me-1"></i>
                                            Batal
                                        </a>
                                        <button type="submit" class="btn btn-primary btn-sm" id="submitBtn">
                                            <i class="bi bi-check-circle me-1"></i>
                                            <span>Perbarui Data</span>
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
        <div class="col-lg-4">
            <!-- Current Data Preview -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-light border-0">
                    <h6 class="mb-0">
                        <i class="bi bi-eye me-2"></i>
                        Data Saat Ini
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6">
                            <small class="text-muted">Sasaran:</small>
                            <div class="fw-bold">{{ $menu->sasaran }}</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Lokasi:</small>
                            <div class="fw-bold">{{ $menu->kabupaten_kota }}</div>
                        </div>
                        <div class="col-12 mt-2">
                            <small class="text-muted">Distribusi:</small>
                            <div class="fw-bold text-primary">{{ number_format($menu->jumlah_distribusi) }} porsi</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h6 class="mb-0">
                        <i class="bi bi-bar-chart me-2"></i>
                        Statistik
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
                                <div class="h4 text-success mb-1">{{ \App\Models\Data3B::where('kabupaten_kota', $menu->kabupaten_kota)->count() }}</div>
                                <small class="text-muted">Data di {{ Str::limit($menu->kabupaten_kota, 15) }}</small>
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
    const editForm = document.getElementById('editForm');
    const submitBtn = document.getElementById('submitBtn');

    if (editForm && submitBtn) {
        editForm.addEventListener('submit', function(e) {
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
});
</script>

@endsection