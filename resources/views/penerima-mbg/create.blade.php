@extends('layouts.app')

@section('title', 'Tambah Penerimaan MBG')
@section('page-title', 'Tambah Penerimaan MBG')

@push('styles')
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --primary-color: #667eea;
        --primary-dark: #5a67d8;
        --success-color: #38a169;
        --warning-color: #ed8936;
        --danger-color: #e53e3e;
        --info-color: #3182ce;
        --gray-50: #f7fafc;
        --gray-100: #edf2f7;
        --gray-200: #e2e8f0;
        --gray-600: #718096;
        --gray-800: #2d3748;
        --border-radius: 12px;
        --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Page Header */
    .page-header {
        background: var(--primary-gradient);
        color: white;
        padding: 2rem 0;
        margin: -1.5rem -1.5rem 2rem -1.5rem;
        border-radius: 0 0 24px 24px;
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
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="rgba(255,255,255,0.1)"><polygon points="0,0 1000,0 1000,60 0,100"/></svg>');
        background-size: cover;
    }

    .page-header .container-fluid {
        position: relative;
        z-index: 1;
    }

    .page-header h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .page-header .breadcrumb {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        border-radius: 50px;
        padding: 0.5rem 1rem;
        margin-bottom: 0;
    }

    .page-header .breadcrumb-item a {
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        transition: var(--transition);
    }

    .page-header .breadcrumb-item a:hover {
        color: white;
    }

    .page-header .breadcrumb-item.active {
        color: white;
    }

    /* Modern Cards */
    .custom-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(20px);
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-lg);
        border: 1px solid rgba(255, 255, 255, 0.2);
        margin-bottom: 1.5rem;
        overflow: hidden;
        transition: var(--transition);
    }

    .custom-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .custom-card-header {
        background: var(--primary-gradient);
        color: white;
        padding: 1.5rem;
        border: none;
        margin: 0;
        position: relative;
    }

    .custom-card-header h5 {
        margin: 0;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .section-header {
        color: var(--primary-color);
        font-weight: 600;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid var(--gray-100);
        display: flex;
        align-items: center;
    }

    /* Form Styles */
    .form-label {
        font-weight: 600;
        color: var(--gray-800);
        margin-bottom: 0.5rem;
    }

    .form-control, .form-select {
        border: 1px solid var(--gray-200);
        border-radius: var(--border-radius);
        padding: 0.625rem 0.875rem;
        transition: all 0.15s ease;
        font-size: 0.95rem;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgb(79 70 229 / 0.1);
        outline: none;
    }

    .form-control.is-invalid, .form-select.is-invalid {
        border-color: var(--danger-color);
    }

    /* Modern Buttons */
    .btn-primary-custom {
        background: var(--primary-gradient);
        border: none;
        color: white;
        border-radius: var(--border-radius);
        padding: 0.875rem 2rem;
        font-weight: 600;
        font-size: 0.95rem;
        transition: var(--transition);
        box-shadow: var(--shadow-sm);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        color: white;
    }

    .btn-success-custom {
        background: var(--success-gradient);
        border: none;
        color: white;
        border-radius: var(--border-radius);
        padding: 0.875rem 2rem;
        font-weight: 600;
        font-size: 0.95rem;
        transition: var(--transition);
        box-shadow: var(--shadow-sm);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-success-custom:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        color: white;
    }

    .btn-outline-custom {
        border: 2px solid transparent;
        background: rgba(255, 255, 255, 0.9);
        color: var(--primary-color);
        border-radius: var(--border-radius);
        padding: 0.875rem 2rem;
        font-weight: 600;
        font-size: 0.95rem;
        transition: var(--transition);
        box-shadow: var(--shadow-sm);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        backdrop-filter: blur(10px);
    }

    .btn-outline-custom:hover {
        background: var(--primary-gradient);
        color: white;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    /* Info Alert */
    .info-alert {
        background: linear-gradient(135deg, #e0f2fe 0%, #b3e5fc 100%);
        border: 1px solid #29b6f6;
        border-radius: var(--border-radius-lg);
        padding: 1.25rem;
        margin-bottom: 1.5rem;
    }

    .info-alert h6 {
        color: #0277bd;
        margin-bottom: 1rem;
        font-weight: 600;
    }

    .info-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .info-item {
        margin-bottom: 0.5rem;
    }

    .info-item strong {
        color: #0277bd;
        font-weight: 600;
    }

    /* Success Alert */
    .success-alert {
        background: linear-gradient(135deg, #e8f5e8 0%, #c8e6c9 100%);
        border: 1px solid var(--success-color);
        border-radius: var(--border-radius-lg);
        padding: 1.25rem;
        margin-top: 1.5rem;
    }

    .success-alert h6 {
        color: var(--success-color);
        margin-bottom: 1rem;
        font-weight: 600;
    }

    .success-alert ul {
        margin-bottom: 0;
        padding-left: 1.25rem;
    }

    .success-alert li {
        margin-bottom: 0.5rem;
        color: #2e7d32;
    }

    /* Loading State */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.9);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    /* GPS Button */
    .gps-btn {
        background: var(--info-color);
        border: 1px solid var(--info-color);
        color: white;
        transition: all 0.2s ease;
    }

    .gps-btn:hover {
        background: #0369a1;
        border-color: #0369a1;
        color: white;
        transform: scale(1.05);
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .page-header {
            margin: -1rem -1rem 1.5rem -1rem;
            padding: 1.5rem 0;
        }
        
        .page-header h1 {
            font-size: 1.5rem;
        }
        
        .info-row {
            grid-template-columns: 1fr;
        }
        
        .custom-card-header h5 {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
        }
        
        .form-control, .form-select {
            font-size: 16px; /* Prevent zoom on iOS */
        }
        
        .btn-primary-custom,
        .btn-success-custom,
        .btn-outline-custom {
            padding: 0.75rem 1.5rem;
            font-size: 0.9rem;
            justify-content: center;
        }
        
        .d-flex.gap-2 {
            flex-direction: column;
            gap: 0.5rem !important;
        }
    }

    /* Animations */
    .fade-in {
        animation: fadeIn 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .slide-in {
        animation: slideInUp 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(40px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    /* Required Field Indicator */
    .required-indicator {
        color: var(--danger-color);
        font-weight: 600;
    }

    /* File Upload Area */
    .file-upload-area {
        border: 2px dashed var(--gray-200);
        border-radius: var(--border-radius-lg);
        padding: 2rem;
        text-align: center;
        transition: all 0.2s ease;
        cursor: pointer;
        background: var(--gray-50);
    }

    .file-upload-area:hover {
        border-color: var(--primary-color);
        background: rgba(79, 70, 229, 0.05);
    }

    .file-upload-area.dragover {
        border-color: var(--primary-color);
        background: rgba(79, 70, 229, 0.1);
    }

    /* Preview Image */
    .image-preview {
        max-width: 200px;
        max-height: 200px;
        border-radius: var(--border-radius);
        border: 2px solid var(--gray-200);
        margin-top: 1rem;
    }
</style>
@endpush

@section('content')
<!-- Page Header -->
<div class="page-header slide-in">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1>
                    <i class="bi bi-plus-circle me-3"></i>
                    Tambah Data Penerima
                </h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}">
                                <i class="bi bi-house"></i> Dashboard
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('penerima-mbg.index') }}">Penerima MBG</a>
                        </li>
                        <li class="breadcrumb-item active">Tambah Data</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-6 text-end">
                <a href="{{ route('penerima-mbg.index') }}" class="btn btn-outline-light">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show fade-in" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Terjadi Kesalahan!</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="custom-card fade-in">
                
                <form action="{{ route('penerima-mbg.store') }}" method="POST" enctype="multipart/form-data" id="penerimaanForm">
                    @csrf
                    <div class="card-body">
                        <!-- Pilih Distribusi -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="section-header">
                                    <i class="bi bi-link-45deg me-2"></i>Referensi Distribusi
                                </h6>
                                
                                <div class="mb-3">
                                    <label for="kode_distribusi" class="form-label">
                                        Pilih Distribusi <span class="required-indicator">*</span>
                                    </label>
                                    <select name="kode_distribusi" id="kode_distribusi" 
                                            class="form-select @error('kode_distribusi') is-invalid @enderror" required>
                                        <option value="">Pilih distribusi yang telah dilakukan</option>
                                        @forelse($distribusiList as $distribusi)
                                            <option value="{{ $distribusi->kode_distribusi }}" 
                                                    data-nama="{{ $distribusi->nama_sekolah_lembaga ?? '' }}"
                                                    data-pic="{{ $distribusi->pic_sekolah_lembaga ?? '' }}"
                                                    data-kontak="{{ $distribusi->kontak_pic ?? '' }}"
                                                    data-alamat="{{ $distribusi->alamat_tujuan ?? '' }}"
                                                    data-porsi="{{ $distribusi->jumlah_porsi_rencana ?? '0' }}"
                                                    data-menu="{{ $distribusi->jenis_menu ?? '' }}"
                                                    data-tanggal="{{ $distribusi->tanggal_distribusi ?? '' }}"
                                                    data-sasaran="{{ $distribusi->jenis_sasaran ?? '' }}"
                                                    {{ (old('kode_distribusi') == $distribusi->kode_distribusi || (isset($selectedDistribusi) && $selectedDistribusi->kode_distribusi == $distribusi->kode_distribusi)) ? 'selected' : '' }}>
                                                {{ $distribusi->kode_distribusi }} - {{ $distribusi->nama_sekolah_lembaga }} 
                                                @if(isset($distribusi->tanggal_distribusi_formatted))
                                                    ({{ $distribusi->tanggal_distribusi_formatted }})
                                                @elseif($distribusi->tanggal_distribusi)
                                                    ({{ \Carbon\Carbon::parse($distribusi->tanggal_distribusi)->format('d/m/Y') }})
                                                @endif
                                            </option>
                                        @empty
                                            <option value="" disabled>Tidak ada distribusi yang tersedia</option>
                                        @endforelse
                                    </select>
                                    @error('kode_distribusi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Hanya menampilkan distribusi yang belum memiliki data penerimaan atau yang sudah selesai
                                    </small>
                                </div>
                                
                                <!-- Info Distribusi -->
                                <div id="distribusiInfo" class="info-alert" style="display: none;">
                                    <h6><i class="bi bi-info-circle me-2"></i>Informasi Distribusi</h6>
                                    <div class="info-row">
                                        <div>
                                            <div class="info-item">
                                                <strong>Sekolah/Lembaga:</strong> <span id="infoNama">-</span>
                                            </div>
                                            <div class="info-item">
                                                <strong>PIC:</strong> <span id="infoPic">-</span>
                                            </div>
                                            <div class="info-item">
                                                <strong>Kontak:</strong> <span id="infoKontak">-</span>
                                            </div>
                                            <div class="info-item">
                                                <strong>Sasaran:</strong> <span id="infoSasaran">-</span>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="info-item">
                                                <strong>Menu:</strong> <span id="infoMenu">-</span>
                                            </div>
                                            <div class="info-item">
                                                <strong>Porsi Rencana:</strong> <span id="infoPorsi">-</span>
                                            </div>
                                            <div class="info-item">
                                                <strong>Tanggal Distribusi:</strong> <span id="infoTanggal">-</span>
                                            </div>
                                            <div class="info-item">
                                                <strong>Alamat:</strong> <span id="infoAlamat">-</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <!-- Data Penerima -->
                            <div class="col-lg-6">
                                <h6 class="section-header">
                                    <i class="bi bi-person me-2"></i>Data Penerima
                                </h6>
                                
                                <div class="mb-3">
                                    <label for="nama_penerima" class="form-label">
                                        Nama Penerima <span class="required-indicator">*</span>
                                    </label>
                                    <input type="text" name="nama_penerima" id="nama_penerima" 
                                           class="form-control @error('nama_penerima') is-invalid @enderror"
                                           value="{{ old('nama_penerima') }}" 
                                           placeholder="Nama lengkap penerima"
                                           required maxlength="255">
                                    @error('nama_penerima')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="jabatan_penerima" class="form-label">
                                        Jabatan Penerima <span class="required-indicator">*</span>
                                    </label>
                                    <input type="text" name="jabatan_penerima" id="jabatan_penerima" 
                                           class="form-control @error('jabatan_penerima') is-invalid @enderror"
                                           value="{{ old('jabatan_penerima') }}" 
                                           placeholder="Contoh: Kepala Sekolah, Kader Posyandu"
                                           required maxlength="255">
                                    @error('jabatan_penerima')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="petugas_distribusi" class="form-label">
                                        Petugas Distribusi <span class="required-indicator">*</span>
                                    </label>
                                    <input type="text" name="petugas_distribusi" id="petugas_distribusi" 
                                           class="form-control @error('petugas_distribusi') is-invalid @enderror"
                                           value="{{ old('petugas_distribusi', auth()->user()->name ?? '') }}" 
                                           placeholder="Nama petugas yang melakukan distribusi"
                                           required maxlength="255">
                                    @error('petugas_distribusi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Nama petugas/tim yang bertanggung jawab melakukan distribusi
                                    </small>
                                </div>
                            </div>
                            
                            <!-- Waktu & Lokasi Penerimaan -->
                            <div class="col-lg-6">
                                <h6 class="section-header">
                                    <i class="bi bi-clock me-2"></i>Waktu & Lokasi Penerimaan
                                </h6>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="tanggal_penerimaan" class="form-label">
                                            Tanggal Penerimaan <span class="required-indicator">*</span>
                                        </label>
                                        <input type="date" name="tanggal_penerimaan" id="tanggal_penerimaan" 
                                               class="form-control @error('tanggal_penerimaan') is-invalid @enderror"
                                               value="{{ old('tanggal_penerimaan', date('Y-m-d')) }}" 
                                               max="{{ date('Y-m-d') }}"
                                               required>
                                        @error('tanggal_penerimaan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">Tidak boleh lebih dari hari ini</small>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="waktu_penerimaan" class="form-label">
                                            Waktu Penerimaan <span class="required-indicator">*</span>
                                        </label>
                                        <input type="time" name="waktu_penerimaan" id="waktu_penerimaan" 
                                               class="form-control @error('waktu_penerimaan') is-invalid @enderror"
                                               value="{{ old('waktu_penerimaan', date('H:i')) }}" 
                                               required>
                                        @error('waktu_penerimaan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="lokasi_penerimaan" class="form-label">
                                        Lokasi Penerimaan <span class="required-indicator">*</span>
                                    </label>
                                    <textarea name="lokasi_penerimaan" id="lokasi_penerimaan" rows="3"
                                              class="form-control @error('lokasi_penerimaan') is-invalid @enderror"
                                              placeholder="Lokasi spesifik tempat penerimaan (ruang, gedung, dll)"
                                              required>{{ old('lokasi_penerimaan') }}</textarea>
                                    @error('lokasi_penerimaan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <!-- Foto Penerimaan -->
                        <div class="row">
                            <div class="col-12">
                                <h6 class="section-header">
                                    <i class="bi bi-camera me-2"></i>Foto Penerimaan
                                </h6>
                                
                                <div class="mb-3">
                                    <label for="foto_penerimaan" class="form-label">
                                        Upload Foto Penerimaan (Opsional)
                                    </label>
                                    <div class="file-upload-area" onclick="document.getElementById('foto_penerimaan').click()">
                                        <i class="bi bi-cloud-upload text-muted" style="font-size: 2rem;"></i>
                                        <p class="mb-2 text-muted">Klik untuk memilih foto atau drag & drop</p>
                                        <p class="small text-muted mb-0">Format: JPEG, PNG, JPG. Maksimal 2MB</p>
                                    </div>
                                    <input type="file" name="foto_penerimaan" id="foto_penerimaan" 
                                           class="form-control @error('foto_penerimaan') is-invalid @enderror d-none"
                                           accept="image/jpeg,image/png,image/jpg">
                                    @error('foto_penerimaan')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <div id="imagePreview" class="text-center" style="display: none;">
                                        <img id="previewImg" src="#" alt="Preview" class="image-preview">
                                        <div class="mt-2">
                                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeImage()">
                                                <i class="bi bi-trash me-1"></i>Hapus Foto
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Catatan -->
                        <div class="row">
                            <div class="col-12">
                                <h6 class="section-header">
                                    <i class="bi bi-chat-text me-2"></i>Catatan Tambahan
                                </h6>
                                
                                <div class="mb-3">
                                    <label for="catatan_penerima" class="form-label">Catatan Penerima</label>
                                    <textarea name="catatan_penerima" id="catatan_penerima" rows="4"
                                              class="form-control @error('catatan_penerima') is-invalid @enderror"
                                              placeholder="Catatan tambahan dari penerima (kondisi khusus, keterangan tambahan, dll)">{{ old('catatan_penerima') }}</textarea>
                                    @error('catatan_penerima')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-footer bg-light">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <a href="{{ route('penerima-mbg.index') }}" class="btn btn-outline-custom">
                                <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                            </a>
                            <div class="d-flex gap-2">
                                <button type="reset" class="btn btn-outline-custom">
                                    <i class="bi bi-arrow-clockwise me-2"></i>Reset Form
                                </button>
                                <button type="submit" class="btn btn-success-custom" id="submitBtn">
                                    <i class="bi bi-save me-2"></i>Simpan Penerimaan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Info Card -->
            <div class="success-alert fade-in">
                <h6>
                    <i class="bi bi-info-circle me-2"></i>Informasi Penting
                </h6>
                <ul>
                    <li>Kode penerimaan akan dibuat otomatis setelah data disimpan</li>
                    <li>Data akan masuk status "Pending" dan menunggu verifikasi</li>
                    <li>Data yang sudah terverifikasi tidak dapat diubah</li>
                    <li>Status distribusi akan otomatis diupdate menjadi "selesai"</li>
                    <li>Foto penerimaan akan disimpan dengan nama file unik</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="loading-overlay" style="display: none;">
    <div class="text-center">
        <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
            <span class="visually-hidden">Loading...</span>
        </div>
        <h5 class="text-primary">Menyimpan Data Penerimaan...</h5>
        <p class="text-muted">Harap tunggu, data sedang diproses.</p>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Loading Create Penerimaan MBG...');
    
    try {
        initializeFormHandlers();
        initializeDistribusiSelector();
        initializeFileUpload();
        initializeFormValidation();
        
        console.log('Create Penerimaan MBG loaded successfully');
    } catch (error) {
        console.error('Error loading Create Penerimaan MBG:', error);
        showErrorNotification('Terjadi kesalahan saat memuat form. Silakan refresh halaman.');
    }
});

function initializeFormHandlers() {
    // Form submission with loading state
    const form = document.getElementById('penerimaanForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            const loadingOverlay = document.getElementById('loadingOverlay');
            
            if (submitBtn && loadingOverlay) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
                loadingOverlay.style.display = 'flex';
            }
        });
    }
    
    // Auto-fill petugas distribusi with current user if available
    const petugasField = document.getElementById('petugas_distribusi');
    if (petugasField && !petugasField.value.trim()) {
        // Field already has default value from server-side
    }
}

function initializeDistribusiSelector() {
    const distribusiSelect = document.getElementById('kode_distribusi');
    const infoDiv = document.getElementById('distribusiInfo');
    
    if (!distribusiSelect || !infoDiv) return;
    
    distribusiSelect.addEventListener('change', function(e) {
        const option = e.target.options[e.target.selectedIndex];
        
        if (option.value && option.dataset.nama) {
            // Update info display
            document.getElementById('infoNama').textContent = option.dataset.nama || '-';
            document.getElementById('infoPic').textContent = option.dataset.pic || '-';
            document.getElementById('infoKontak').textContent = option.dataset.kontak || '-';
            document.getElementById('infoAlamat').textContent = option.dataset.alamat || '-';
            document.getElementById('infoPorsi').textContent = (option.dataset.porsi || '0') + ' porsi';
            document.getElementById('infoMenu').textContent = option.dataset.menu || '-';
            document.getElementById('infoTanggal').textContent = option.dataset.tanggal ? 
                formatDate(option.dataset.tanggal) : '-';
            document.getElementById('infoSasaran').textContent = formatSasaran(option.dataset.sasaran) || '-';
            
            // Auto-fill form fields with safety checks
            const namaField = document.getElementById('nama_penerima');
            const lokasiField = document.getElementById('lokasi_penerimaan');
            
            if (namaField && option.dataset.pic && !namaField.value.trim()) {
                namaField.value = option.dataset.pic;
            }
            
            if (lokasiField && option.dataset.alamat && !lokasiField.value.trim()) {
                lokasiField.value = option.dataset.alamat;
            }
            
            infoDiv.style.display = 'block';
        } else {
            infoDiv.style.display = 'none';
        }
    });
    
    // Trigger change event if there's a selected distribution
    if (distribusiSelect.value) {
        distribusiSelect.dispatchEvent(new Event('change'));
    }
}

function initializeFileUpload() {
    const fileInput = document.getElementById('foto_penerimaan');
    const uploadArea = document.querySelector('.file-upload-area');
    const previewDiv = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    
    if (!fileInput || !uploadArea) return;
    
    // File input change
    fileInput.addEventListener('change', function(e) {
        handleFileSelect(e.target.files[0]);
    });
    
    // Drag and drop functionality
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });
    
    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
    });
    
    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            const file = files[0];
            if (file.type.startsWith('image/')) {
                fileInput.files = files;
                handleFileSelect(file);
            } else {
                showErrorNotification('File harus berupa gambar (JPEG, PNG, JPG)');
            }
        }
    });
    
    function handleFileSelect(file) {
        if (!file) return;
        
        // Validate file type
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        if (!allowedTypes.includes(file.type)) {
            showErrorNotification('Format file tidak didukung. Gunakan JPEG, PNG, atau JPG.');
            fileInput.value = '';
            return;
        }
        
        // Validate file size (2MB)
        if (file.size > 2048 * 1024) {
            showErrorNotification('Ukuran file terlalu besar. Maksimal 2MB.');
            fileInput.value = '';
            return;
        }
        
        // Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
            if (previewImg && previewDiv) {
                previewImg.src = e.target.result;
                previewDiv.style.display = 'block';
                uploadArea.style.display = 'none';
            }
        };
        reader.readAsDataURL(file);
    }
}

function removeImage() {
    const fileInput = document.getElementById('foto_penerimaan');
    const uploadArea = document.querySelector('.file-upload-area');
    const previewDiv = document.getElementById('imagePreview');
    
    if (fileInput) fileInput.value = '';
    if (previewDiv) previewDiv.style.display = 'none';
    if (uploadArea) uploadArea.style.display = 'block';
}

function initializeFormValidation() {
    // Real-time validation
    const requiredFields = document.querySelectorAll('[required]');
    requiredFields.forEach(field => {
        field.addEventListener('blur', function() {
            validateField(this);
        });
        
        field.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                validateField(this);
            }
        });
    });
    
    // Date validation
    const tanggalField = document.getElementById('tanggal_penerimaan');
    if (tanggalField) {
        tanggalField.addEventListener('change', function() {
            const selectedDate = new Date(this.value);
            const today = new Date();
            today.setHours(23, 59, 59, 999);
            
            if (selectedDate > today) {
                this.setCustomValidity('Tanggal tidak boleh lebih dari hari ini');
                this.classList.add('is-invalid');
            } else {
                this.setCustomValidity('');
                this.classList.remove('is-invalid');
            }
        });
    }
}

function validateField(field) {
    if (field.checkValidity()) {
        field.classList.remove('is-invalid');
        field.classList.add('is-valid');
        return true;
    } else {
        field.classList.remove('is-valid');
        field.classList.add('is-invalid');
        return false;
    }
}

function formatDate(dateString) {
    if (!dateString) return '-';
    try {
        const date = new Date(dateString);
        return new Intl.DateTimeFormat('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(date);
    } catch (e) {
        return dateString;
    }
}

function formatSasaran(sasaran) {
    if (!sasaran) return '';
    
    const sasaranMap = {
        'anak_sekolah': 'Anak Sekolah',
        '3b': 'Balita, Bumil, Busui (3B)',
        'lansia': 'Lansia',
        'umum': 'Masyarakat Umum'
    };
    
    return sasaranMap[sasaran] || sasaran;
}

// Notification functions
function showSuccessNotification(message) {
    showNotification(message, 'success', 'bi-check-circle');
}

function showErrorNotification(message) {
    showNotification(message, 'danger', 'bi-x-circle');
}

function showNotification(message, type, icon) {
    try {
        // Remove existing notifications
        const existingAlerts = document.querySelectorAll('.position-fixed .alert');
        existingAlerts.forEach(alert => alert.remove());
        
        const alertDiv = document.createElement('div');
        alertDiv.className = 'position-fixed top-0 end-0 p-3';
        alertDiv.style.zIndex = '9999';
        alertDiv.innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show shadow" role="alert">
                <i class="bi ${icon} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        
        document.body.appendChild(alertDiv);
        
        // Auto-dismiss after 5 seconds
        setTimeout(() => {
            if (alertDiv && alertDiv.parentNode) {
                const alert = alertDiv.querySelector('.alert');
                if (alert && typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                    try {
                        new bootstrap.Alert(alert).close();
                    } catch (e) {
                        alertDiv.remove();
                    }
                } else {
                    alertDiv.remove();
                }
            }
        }, 5000);
        
    } catch (error) {
        console.error('Error showing notification:', error);
        alert(message);
    }
}

// Initialize session notifications
@if(session('success'))
    showSuccessNotification('{{ addslashes(session('success')) }}');
@endif

@if(session('error'))
    showErrorNotification('{{ addslashes(session('error')) }}');
@endif

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + S to save
    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
        e.preventDefault();
        const form = document.getElementById('penerimaanForm');
        if (form) {
            form.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
        }
    }
    
    // ESC to cancel/go back
    if (e.key === 'Escape') {
        const backBtn = document.querySelector('a[href*="index"]');
        if (backBtn && confirm('Yakin ingin kembali? Data yang belum disimpan akan hilang.')) {
            window.location.href = backBtn.href;
        }
    }
});

// Prevent accidental page leave
window.addEventListener('beforeunload', function(e) {
    const form = document.getElementById('penerimaanForm');
    if (form) {
        const formData = new FormData(form);
        let hasData = false;
        
        for (let [key, value] of formData.entries()) {
            if (key !== '_token' && value && value.toString().trim() !== '') {
                hasData = true;
                break;
            }
        }
        
        if (hasData) {
            e.preventDefault();
            e.returnValue = '';
        }
    }
});

// Export functions for external use
window.removeImage = removeImage;
window.showSuccessNotification = showSuccessNotification;
window.showErrorNotification = showErrorNotification;
</script>
@endpush