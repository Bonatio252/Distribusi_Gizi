@extends('layouts.app')

@section('title', 'Edit Data Penerima MBG - ' . ($penerimaan->nama_penerima ?? 'Data tidak ditemukan'))
@section('page-title', 'Edit Data Penerima MBG')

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
    .form-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(20px);
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-md);
        border: 1px solid rgba(255, 255, 255, 0.2);
        margin-bottom: 1.5rem;
        transition: var(--transition);
        overflow: hidden;
    }

    .form-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .form-card-header {
        background: var(--primary-gradient);
        color: white;
        padding: 1.25rem 1.5rem;
        margin: 0;
        border-bottom: 1px solid rgba(255,255,255,0.2);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .form-card-header.header-success { background: var(--success-gradient); }
    .form-card-header.header-warning { background: var(--warning-gradient); }
    .form-card-header.header-info { background: var(--info-gradient); }

    .form-card-body {
        padding: 1.5rem;
        background: rgba(255, 255, 255, 0.95);
    }

    .form-label {
        font-weight: 600;
        color: var(--gray-800);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-label .required { color: var(--danger-color); font-weight: 700; }

    .form-control, .form-select {
        border: 2px solid var(--gray-200);
        border-radius: var(--border-radius);
        padding: 0.75rem 1rem;
        transition: all 0.2s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgb(79 70 229 / 0.1);
        outline: none;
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
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: var(--shadow-sm);
        text-decoration: none;
    }

    .btn-primary-custom:hover {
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
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: var(--shadow-sm);
        text-decoration: none;
        backdrop-filter: blur(10px);
    }

    .btn-outline-custom:hover {
        background: var(--primary-gradient);
        color: white;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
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
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: var(--shadow-sm);
        text-decoration: none;
    }

    .btn-success-custom:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        color: white;
    }

    /* Action Bar */
    .action-bar {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-lg);
        padding: 1.25rem 1.5rem;
        margin-bottom: 2rem;
        border: 1px solid rgba(255, 255, 255, 0.2);
        position: sticky;
        top: 20px;
        z-index: 100;
    }

    .char-counter {
        font-size: 0.75rem;
        color: var(--gray-600);
        text-align: right;
        margin-top: 0.25rem;
    }

    .char-counter.over-limit { color: var(--danger-color); font-weight: 600; }

    .map-container {
        height: 300px;
        border-radius: var(--border-radius);
        overflow: hidden;
        border: 2px solid var(--gray-200);
        background: var(--gray-100);
        margin-top: 1rem;
    }

    .location-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .location-full {
        grid-column: 1 / -1;
    }

    .coordinate-input-group {
        display: flex;
        align-items: stretch;
        border-radius: var(--border-radius);
        overflow: hidden;
        border: 2px solid var(--gray-200);
    }

    .coordinate-input-group input {
        border: none;
        border-radius: 0;
    }

    .coordinate-input-group .btn {
        border-radius: 0;
        border-left: 1px solid var(--gray-200);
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
        
        .action-bar {
            position: static;
            margin-bottom: 1rem;
            padding: 1rem;
        }
        
        .action-bar .d-flex {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }
        
        .form-card-body {
            padding: 1rem;
        }
        
        .location-grid {
            grid-template-columns: 1fr;
        }
        
        .btn-primary-custom,
        .btn-outline-custom,
        .btn-success-custom {
            padding: 0.75rem 1.5rem;
            font-size: 0.9rem;
            justify-content: center;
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

    /* Form Enhancements */
    .form-control:focus,
    .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .was-validated .form-control:valid {
        border-color: var(--success-color);
    }

    .was-validated .form-control:invalid {
        border-color: var(--danger-color);
    }

    .badge {
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-weight: 600;
        letter-spacing: 0.5px;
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
                    <i class="bi bi-pencil-square me-3"></i>
                    Edit Data Penerima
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
                        <li class="breadcrumb-item active">Edit Data</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-6 text-end">
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('penerima-mbg.show', $penerimaan->id) }}" class="btn btn-outline-light">
                        <i class="bi bi-eye me-2"></i>Lihat Detail
                    </a>
                    <a href="{{ route('penerima-mbg.index') }}" class="btn btn-outline-light">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Error!</strong> Terdapat kesalahan dalam pengisian form.
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif


    <!-- Main Form -->
    <form method="POST" action="{{ route('penerima-mbg.update', $penerimaan->id) }}" 
          id="editForm" class="needs-validation" novalidate>
        @csrf
        @method('PUT')

        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-8">
                <!-- Basic Information -->
                <div class="form-card fade-in">
                    <div class="form-card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-person-badge me-2"></i>
                            Informasi Dasar Penerima
                        </h5>
                    </div>
                    <div class="form-card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kode_penerimaan" class="form-label">
                                    <i class="bi bi-qr-code"></i>
                                    Kode Penerimaan
                                    <span class="required">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="kode_penerimaan" 
                                       name="kode_penerimaan" 
                                       value="{{ old('kode_penerimaan', $penerimaan->kode_penerimaan) }}" 
                                       required 
                                       maxlength="50"
                                       placeholder="Contoh: MBG-2024-001">
                                <div class="form-text">
                                    <i class="bi bi-info-circle"></i>
                                    Kode unik untuk identifikasi penerimaan
                                </div>
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle"></i>
                                    Kode penerimaan wajib diisi dan maksimal 50 karakter.
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="nama_penerima" class="form-label">
                                    <i class="bi bi-person-fill"></i>
                                    Nama Lengkap Penerima
                                    <span class="required">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="nama_penerima" 
                                       name="nama_penerima" 
                                       value="{{ old('nama_penerima', $penerimaan->nama_penerima) }}" 
                                       required 
                                       maxlength="100"
                                       placeholder="Nama lengkap penerima">
                                <div class="invalid-feedback">
                                    Nama penerima wajib diisi.
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="jabatan_penerima" class="form-label">
                                    <i class="bi bi-briefcase"></i>
                                    Jabatan
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="jabatan_penerima" 
                                       name="jabatan_penerima" 
                                       value="{{ old('jabatan_penerima', $penerimaan->jabatan_penerima) }}" 
                                       maxlength="50"
                                       placeholder="Jabatan/Posisi">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="petugas_distribusi" class="form-label">
                                    <i class="bi bi-user"></i>
                                    Petugas Distribusi
                                </label>
                                <div class="input-group">
                                    <input type="tel" 
                                           class="form-control" 
                                           id="petugas_distribusi" 
                                           name="petugas_distribusi" 
                                           value="{{ old('petugas_distribusi', $penerimaan->petugas_distribusi) }}" 
                                           placeholder="81234567890">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Time & Location Information -->
                <div class="form-card fade-in">
                    <div class="form-card-header header-success">
                        <h5 class="mb-0">
                            <i class="bi bi-geo-alt-fill me-2"></i>
                            Waktu & Lokasi Penerimaan
                        </h5>
                    </div>
                    <div class="form-card-body">
                        <div class="location-grid">
                            <div>
                                <label for="tanggal_penerimaan" class="form-label">
                                    <i class="bi bi-calendar3"></i>
                                    Tanggal Penerimaan
                                    <span class="required">*</span>
                                </label>
                                <input type="date" 
                                       class="form-control" 
                                       id="tanggal_penerimaan" 
                                       name="tanggal_penerimaan" 
                                       value="{{ old('tanggal_penerimaan', $penerimaan->tanggal_penerimaan ? $penerimaan->tanggal_penerimaan->format('Y-m-d') : '') }}" 
                                       required
                                       max="{{ date('Y-m-d') }}">
                                <div class="invalid-feedback">
                                    Tanggal penerimaan wajib diisi.
                                </div>
                            </div>

                            <div>
                                <label for="waktu_penerimaan" class="form-label">
                                    <i class="bi bi-clock"></i>
                                    Waktu Penerimaan
                                    <span class="required">*</span>
                                </label>
                                <input type="time" 
                                       class="form-control" 
                                       id="waktu_penerimaan" 
                                       name="waktu_penerimaan" 
                                       value="{{ old('waktu_penerimaan', $penerimaan->waktu_penerimaan ? $penerimaan->waktu_penerimaan->format('H:i') : '') }}" 
                                       required>
                                <div class="invalid-feedback">
                                    Waktu penerimaan wajib diisi.
                                </div>
                            </div>

                            <div class="location-full">
                                <label for="lokasi_penerimaan" class="form-label">
                                    <i class="bi bi-geo-alt"></i>
                                    Alamat Lokasi Penerimaan
                                    <span class="required">*</span>
                                </label>
                                <textarea class="form-control" 
                                          id="lokasi_penerimaan" 
                                          name="lokasi_penerimaan" 
                                          required 
                                          rows="3"
                                          maxlength="500"
                                          placeholder="Alamat lengkap lokasi penerimaan...">{{ old('lokasi_penerimaan', $penerimaan->lokasi_penerimaan) }}</textarea>
                                <div class="char-counter">
                                    <span id="lokasi-char-count">0</span>/500 karakter
                                </div>
                                <div class="invalid-feedback">
                                    Alamat lokasi penerimaan wajib diisi.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Information -->
                <div class="form-card fade-in">
                    <div class="form-card-header header-info">
                        <h5 class="mb-0">
                            <i class="bi bi-chat-text me-2"></i>
                            Informasi Tambahan
                        </h5>
                    </div>
                    <div class="form-card-body">
                        <div class="mb-3">
                            <label for="catatan_penerima" class="form-label">
                                <i class="bi bi-journal-text"></i>
                                Catatan Penerima
                            </label>
                            <textarea class="form-control" 
                                      id="catatan_penerima" 
                                      name="catatan_penerima" 
                                      rows="4"
                                      maxlength="1000"
                                      placeholder="Catatan tambahan mengenai penerimaan...">{{ old('catatan_penerima', $penerimaan->catatan_penerima) }}</textarea>
                            <div class="char-counter">
                                <span id="catatan-char-count">0</span>/1000 karakter
                            </div>
                        </div>

                        @if(isset($penerimaan->status_verifikasi) && in_array($penerimaan->status_verifikasi, ['terverifikasi', 'ditolak']))
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>Informasi:</strong> Data ini sudah diverifikasi. Perubahan akan mereset status verifikasi menjadi "Pending".
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-4">
                <!-- Current Status -->
                <div class="form-card fade-in">
                    <div class="form-card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Status Saat Ini
                        </h5>
                    </div>
                    <div class="form-card-body">
                        <div class="text-center mb-3">
                            <span class="badge bg-{{ $penerimaan->status_verifikasi === 'terverifikasi' ? 'success' : ($penerimaan->status_verifikasi === 'ditolak' ? 'danger' : 'warning') }} fs-6 px-3 py-2">
                                @switch($penerimaan->status_verifikasi ?? 'pending')
                                    @case('pending')
                                        <i class="bi bi-hourglass-split me-2"></i>Pending Verifikasi
                                        @break
                                    @case('terverifikasi')
                                        <i class="bi bi-check-circle me-2"></i>Terverifikasi
                                        @break
                                    @case('ditolak')
                                        <i class="bi bi-x-circle me-2"></i>Ditolak
                                        @break
                                    @default
                                        <i class="bi bi-hourglass-split me-2"></i>Pending Verifikasi
                                @endswitch
                            </span>
                        </div>
                        
                        @if(isset($penerimaan->keterangan_verifikasi) && $penerimaan->keterangan_verifikasi)
                            <div class="alert alert-{{ $penerimaan->status_verifikasi === 'ditolak' ? 'danger' : 'info' }} small">
                                <strong>Keterangan:</strong><br>
                                {{ $penerimaan->keterangan_verifikasi }}
                            </div>
                        @endif
                        
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="small text-muted">Dibuat</div>
                                <div class="fw-semibold">{{ $penerimaan->created_at->format('d/m/Y') }}</div>
                            </div>
                            <div class="col-6">
                                <div class="small text-muted">Diubah</div>
                                <div class="fw-semibold">{{ $penerimaan->updated_at->format('d/m/Y') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="form-card fade-in mt-4">
            <div class="form-card-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="confirmEdit" required>
                            <label class="form-check-label" for="confirmEdit">
                                <i class="bi bi-shield-check me-2"></i>
                                Saya menyatakan bahwa data yang diinput sudah benar dan sesuai dengan kondisi sebenarnya
                                <span class="required">*</span>
                            </label>
                            <div class="invalid-feedback">
                                Anda harus menyetujui pernyataan ini untuk melanjutkan.
                            </div>
                        </div>
                        
                        <div class="small text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            Dengan mengklik "Update Data", Anda mengonfirmasi bahwa semua informasi yang dimasukkan adalah akurat dan valid.
                            @if(in_array($penerimaan->status_verifikasi ?? 'pending', ['terverifikasi', 'ditolak']))
                                Status verifikasi akan direset menjadi "Pending" setelah update.
                            @endif
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success-custom" id="submitBtn">
                                <i class="bi bi-check-circle"></i>
                                Update Data Penerimaan
                            </button>
                            
                            <div class="btn-group">
                                <a href="{{ route('penerima-mbg.show', $penerimaan->id) }}" class="btn btn-outline-custom">
                                    <i class="bi bi-x"></i>Batal
                                </a>
                                <button type="button" class="btn btn-outline-custom" onclick="resetForm()">
                                    <i class="bi bi-arrow-clockwise"></i>Reset
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
// Store original form data
const originalFormData = {
    kode_penerimaan: '{{ old("kode_penerimaan", $penerimaan->kode_penerimaan ?? "") }}',
    nama_penerima: '{{ old("nama_penerima", $penerimaan->nama_penerima ?? "") }}',
    jabatan_penerima: '{{ old("jabatan_penerima", $penerimaan->jabatan_penerima ?? "") }}',
    kontak_penerima: '{{ old("kontak_penerima", $penerimaan->kontak_penerima ?? "") }}',
    tanggal_penerimaan: '{{ old("tanggal_penerimaan", $penerimaan->tanggal_penerimaan ? $penerimaan->tanggal_penerimaan->format("Y-m-d") : "") }}',
    waktu_penerimaan: '{{ old("waktu_penerimaan", $penerimaan->waktu_penerimaan ? $penerimaan->waktu_penerimaan->format("H:i") : "") }}',
    lokasi_penerimaan: '{{ old("lokasi_penerimaan", $penerimaan->lokasi_penerimaan ?? "") }}',
    koordinat_lokasi: '{{ old("koordinat_lokasi", $penerimaan->koordinat_lokasi ?? "") }}',
    catatan_penerima: '{{ old("catatan_penerima", $penerimaan->catatan_penerima ?? "") }}'
};

document.addEventListener('DOMContentLoaded', function() {
    initializeForm();
    initializeLocationHandlers();
    initializeCharCounters();
    
    // Show session messages
    @if(session('success'))
        showNotification('{{ addslashes(session('success')) }}', 'success');
    @endif
    @if(session('error'))
        showNotification('{{ addslashes(session('error')) }}', 'danger');
    @endif
    @if(session('warning'))
        showNotification('{{ addslashes(session('warning')) }}', 'warning');
    @endif
});

function initializeForm() {
    const form = document.getElementById('editForm');
    if (!form) return;
    
    form.addEventListener('submit', function(e) {
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
            showNotification('Mohon lengkapi semua field yang wajib diisi.', 'danger');
        } else {
            const submitBtn = document.getElementById('submitBtn');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
            }
        }
        form.classList.add('was-validated');
    });
}

function initializeLocationHandlers() {
    const getCurrentLocationBtn = document.getElementById('getCurrentLocation');
    const koordinatInput = document.getElementById('koordinat_lokasi');
    const mapPreview = document.getElementById('mapPreview');
    
    if (getCurrentLocationBtn) {
        getCurrentLocationBtn.addEventListener('click', function() {
            if (!navigator.geolocation) {
                showNotification('Geolocation tidak didukung oleh browser ini.', 'danger');
                return;
            }
            
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
            
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude.toFixed(6);
                    const lng = position.coords.longitude.toFixed(6);
                    koordinatInput.value = `${lat}, ${lng}`;
                    
                    updateMapPreview(lat, lng);
                    showNotification('Koordinat berhasil didapatkan dari GPS.', 'success');
                    
                    getCurrentLocationBtn.disabled = false;
                    getCurrentLocationBtn.innerHTML = '<i class="bi bi-crosshair"></i>';
                },
                function(error) {
                    showNotification('Gagal mendapatkan lokasi dari GPS.', 'danger');
                    getCurrentLocationBtn.disabled = false;
                    getCurrentLocationBtn.innerHTML = '<i class="bi bi-crosshair"></i>';
                }
            );
        });
    }
    
    if (koordinatInput) {
        koordinatInput.addEventListener('input', function() {
            const value = this.value.trim();
            if (value) {
                const coords = value.split(',');
                if (coords.length === 2) {
                    const lat = parseFloat(coords[0].trim());
                    const lng = parseFloat(coords[1].trim());
                    
                    if (!isNaN(lat) && !isNaN(lng) && 
                        lat >= -90 && lat <= 90 && 
                        lng >= -180 && lng <= 180) {
                        updateMapPreview(lat, lng);
                    }
                }
            }
        });
        
        if (koordinatInput.value) {
            koordinatInput.dispatchEvent(new Event('input'));
        }
    }
    
    function updateMapPreview(lat, lng) {
        if (!mapPreview) return;
        
        const embedUrl = `https://maps.google.com/maps?q=${lat},${lng}&t=&z=15&ie=UTF8&iwloc=&output=embed`;
        mapPreview.innerHTML = `
            <iframe width="100%" height="100%" frameborder="0" scrolling="no" 
                    src="${embedUrl}" style="border-radius: var(--border-radius);">
            </iframe>
        `;
        mapPreview.style.display = 'block';
    }
}

function initializeCharCounters() {
    const lokasiInput = document.getElementById('lokasi_penerimaan');
    const lokasiCounter = document.getElementById('lokasi-char-count');
    
    if (lokasiInput && lokasiCounter) {
        function updateLokasiCount() {
            const count = lokasiInput.value.length;
            lokasiCounter.textContent = count;
            lokasiCounter.parentElement.classList.toggle('over-limit', count > 500);
        }
        
        lokasiInput.addEventListener('input', updateLokasiCount);
        updateLokasiCount();
    }
    
    const catatanInput = document.getElementById('catatan_penerima');
    const catatanCounter = document.getElementById('catatan-char-count');
    
    if (catatanInput && catatanCounter) {
        function updateCatatanCount() {
            const count = catatanInput.value.length;
            catatanCounter.textContent = count;
            catatanCounter.parentElement.classList.toggle('over-limit', count > 1000);
        }
        
        catatanInput.addEventListener('input', updateCatatanCount);
        updateCatatanCount();
    }
}

window.resetForm = function() {
    if (!confirm('Reset form ke data asli? Semua perubahan akan hilang.')) {
        return;
    }
    
    const form = document.getElementById('editForm');
    if (form) {
        Object.keys(originalFormData).forEach(fieldName => {
            const field = form.querySelector(`[name="${fieldName}"]`);
            if (field) {
                field.value = originalFormData[fieldName];
            }
        });
        
        form.classList.remove('was-validated');
        form.querySelectorAll('.is-valid, .is-invalid').forEach(field => {
            field.classList.remove('is-valid', 'is-invalid');
        });
        
        const mapPreview = document.getElementById('mapPreview');
        if (mapPreview) {
            mapPreview.style.display = 'none';
        }
        
        showNotification('Form berhasil direset ke data asli.', 'success');
    }
};

function showNotification(message, type) {
    const existingAlerts = document.querySelectorAll('.position-fixed .alert');
    existingAlerts.forEach(alert => alert.remove());
    
    const iconMap = {
        'success': 'bi-check-circle',
        'danger': 'bi-x-circle', 
        'warning': 'bi-exclamation-triangle',
        'info': 'bi-info-circle'
    };
    
    const alertDiv = document.createElement('div');
    alertDiv.className = 'position-fixed top-0 end-0 p-3';
    alertDiv.style.zIndex = '9999';
    alertDiv.innerHTML = `
        <div class="alert alert-${type} alert-dismissible fade show shadow" role="alert">
            <i class="bi ${iconMap[type]} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        if (alertDiv && alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}
</script>
@endpush