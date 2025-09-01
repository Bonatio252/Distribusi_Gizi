@extends('layouts.app')

@section('title', 'Upload Foto Penerimaan - Kurir MBG')

@push('styles')
<style>
    :root {
        --kurir-primary: #ff6b35;
        --kurir-secondary: #f7931e;
        --kurir-success: #2ecc71;
        --kurir-warning: #f39c12;
        --kurir-danger: #e74c3c;
        --kurir-info: #3498db;
        --kurir-dark: #2c3e50;
        --kurir-gradient: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%);
    }

    .kurir-header {
        background: var(--kurir-gradient);
        color: white;
        padding: 2rem 0;
        margin: -1.5rem -1.5rem 2rem -1.5rem;
        border-radius: 0 0 20px 20px;
        position: relative;
        overflow: hidden;
    }

    .kurir-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .kurir-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        border: none;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .kurir-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.12);
    }

    .kurir-stats {
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }

    .stat-item {
        text-align: center;
        padding: 1rem;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        backdrop-filter: blur(10px);
    }

    .stat-number {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 0.9rem;
        opacity: 0.9;
    }

    .kurir-filter {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        border: 1px solid #e9ecef;
    }

    .form-control, .form-select {
        border-radius: 10px;
        border: 2px solid #e5e7eb;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--kurir-primary);
        box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.1);
    }

    .btn-kurir-primary {
        background: var(--kurir-gradient);
        border: none;
        color: white;
        border-radius: 10px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-kurir-primary:hover {
        background: linear-gradient(135deg, #e55a2b 0%, #db831a 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(255, 107, 53, 0.3);
    }

    .penerima-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border-left: 4px solid var(--kurir-primary);
        transition: all 0.3s ease;
    }

    .penerima-card:hover {
        transform: translateX(5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    .penerima-info {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
    }

    .penerima-name {
        font-size: 1.1rem;
        font-weight: bold;
        color: var(--kurir-dark);
        margin-bottom: 0.25rem;
    }

    .penerima-code {
        background: var(--kurir-primary);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .penerima-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 0.5rem;
        margin-bottom: 1rem;
    }

    .detail-item {
        display: flex;
        align-items: center;
        color: #6c757d;
        font-size: 0.9rem;
    }

    .detail-item i {
        margin-right: 0.5rem;
        width: 16px;
        color: var(--kurir-primary);
    }

    .status-foto {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .status-foto.ada-foto {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .status-foto.belum-foto {
        background: #fff3cd;
        color: #856404;
        border: 1px solid #ffeaa7;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        justify-content: flex-end;
    }

    .btn-action {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-view {
        background: #e3f2fd;
        color: #1976d2;
    }

    .btn-view:hover {
        background: #bbdefb;
    }

    .btn-camera {
        background: var(--kurir-gradient);
        color: white;
    }

    .btn-camera:hover {
        background: linear-gradient(135deg, #e55a2b 0%, #db831a 100%);
        transform: translateY(-2px);
    }

    .btn-edit {
        background: #fff3e0;
        color: #f57c00;
    }

    .btn-edit:hover {
        background: #ffe0b2;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
        color: #6c757d;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        color: #dee2e6;
    }

    .modal-kurir .modal-content {
        border-radius: 15px;
        border: none;
        overflow: hidden;
    }

    .modal-kurir .modal-header {
        background: var(--kurir-gradient);
        color: white;
        border-bottom: none;
    }

    .pagination {
        justify-content: center;
        margin-top: 2rem;
    }

    .page-link {
        border-radius: 8px;
        margin: 0 2px;
        border: 1px solid #dee2e6;
        color: var(--kurir-primary);
    }

    .page-link:hover {
        background-color: var(--kurir-primary);
        border-color: var(--kurir-primary);
        color: white;
    }

    .page-item.active .page-link {
        background-color: var(--kurir-primary);
        border-color: var(--kurir-primary);
    }

    /* Update pagination to match custom styling */
    .pagination {
        gap: 0.5rem;
    }

    .pagination .page-item .page-link {
        border: none;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        font-weight: 500;
        color: #6c757d;
        background-color: #f8f9fa;
        transition: all 0.3s ease;
        min-width: 45px;
        text-align: center;
    }

    .pagination .page-item .page-link:hover {
        background: var(--kurir-gradient);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(255, 107, 53, 0.4);
    }

    .pagination .page-item.active .page-link {
        background: var(--kurir-gradient);
        color: white;
        border: none;
        box-shadow: 0 4px 15px rgba(255, 107, 53, 0.4);
    }

    .pagination .page-item.disabled .page-link {
        background-color: transparent;
        color: #dee2e6;
        cursor: default;
    }

    .pagination .page-item.disabled .page-link:hover {
        background-color: transparent;
        transform: none;
        box-shadow: none;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Modern Header -->
    <div class="kurir-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-6 fw-bold mb-2">
                        <i class="fas fa-camera me-3"></i>Upload Foto Penerimaan
                    </h1>
                    <p class="lead mb-0 opacity-90">
                        Dokumentasi foto distribusi MBG untuk verifikasi
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('kurir.dashboard') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-arrow-left me-2"></i>Dashboard Kurir
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    @if($penerimaMbg->total() > 0)
    <div class="kurir-stats">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">{{ $penerimaMbg->total() }}</div>
                <div class="stat-label">
                    <i class="fas fa-users me-1"></i>Total Penerima
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $penerimaMbg->where('foto_penerimaan', '!=', null)->count() }}</div>
                <div class="stat-label">
                    <i class="fas fa-check-circle me-1"></i>Sudah Foto
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $penerimaMbg->where('foto_penerimaan', null)->count() }}</div>
                <div class="stat-label">
                    <i class="fas fa-camera me-1"></i>Belum Foto
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ round(($penerimaMbg->where('foto_penerimaan', '!=', null)->count() / $penerimaMbg->total()) * 100) }}%</div>
                <div class="stat-label">
                    <i class="fas fa-chart-pie me-1"></i>Progress
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Enhanced Filter -->
    <div class="kurir-filter">
        <form method="GET" action="{{ route('kurir.penerima-mbg.index') }}" class="row g-3">
            <div class="col-12">
                <h5 class="mb-3">
                    <i class="fas fa-filter me-2 text-primary"></i>Filter & Pencarian
                </h5>
            </div>
            <div class="col-md-4">
                <label for="search" class="form-label fw-semibold">
                    <i class="fas fa-search me-1"></i>Pencarian
                </label>
                <input type="text" class="form-control" id="search" name="search" 
                       placeholder="Nama penerima, kode, atau lokasi..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label for="status_foto" class="form-label fw-semibold">
                    <i class="fas fa-camera me-1"></i>Status Foto
                </label>
                <select class="form-select" id="status_foto" name="status_foto">
                    <option value="">Semua Status</option>
                    <option value="belum" {{ request('status_foto') == 'belum' ? 'selected' : '' }}>
                        <i class="fas fa-exclamation-triangle"></i> Belum Ada Foto
                    </option>
                    <option value="sudah" {{ request('status_foto') == 'sudah' ? 'selected' : '' }}>
                        <i class="fas fa-check-circle"></i> Sudah Ada Foto
                    </option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="tanggal" class="form-label fw-semibold">
                    <i class="fas fa-calendar me-1"></i>Tanggal Penerimaan
                </label>
                <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ request('tanggal') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex flex-column gap-2">
                    <button type="submit" class="btn btn-kurir-primary">
                        <i class="fas fa-search me-1"></i>Filter
                    </button>
                    <a href="{{ route('kurir.penerima-mbg.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-undo me-1"></i>Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Modern Card Layout -->
    <div class="row">
        @if($penerimaMbg->count() > 0)
            @foreach($penerimaMbg as $penerima)
            <div class="col-12">
                <div class="penerima-card">
                    <!-- Header Info -->
                    <div class="penerima-info">
                        <div>
                            <div class="penerima-name">{{ $penerima->nama_penerima }}</div>
                            <div class="text-muted small">{{ $penerima->jabatan_penerima }}</div>
                        </div>
                        <div class="penerima-code">{{ $penerima->kode_penerimaan }}</div>
                    </div>

                    <!-- Details Grid -->
                    <div class="penerima-details">
                        <div class="detail-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>{{ Str::limit($penerima->lokasi_penerimaan, 50) }}</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-calendar"></i>
                            <span>{{ \Carbon\Carbon::parse($penerima->tanggal_penerimaan)->format('d M Y') }}</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>{{ \Carbon\Carbon::parse($penerima->waktu_penerimaan)->format('H:i') }}</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-truck"></i>
                            <span>{{ $penerima->petugas_distribusi ?? 'Belum ditentukan' }}</span>
                        </div>
                    </div>

                    <!-- Status & Actions -->
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            @if($penerima->foto_penerimaan)
                                <div class="status-foto ada-foto">
                                    <i class="fas fa-check-circle me-2"></i>Foto Sudah Diupload
                                </div>
                            @else
                                <div class="status-foto belum-foto">
                                    <i class="fas fa-exclamation-triangle me-2"></i>Belum Ada Foto
                                </div>
                            @endif
                        </div>
                        
                        <div class="action-buttons">
                            <!-- View Button -->
                            <a href="{{ route('kurir.penerima-mbg.show', $penerima->id) }}" 
                               class="btn-action btn-view" title="Lihat Detail">
                                <i class="fas fa-eye me-1"></i>Detail
                            </a>
                            
                            <!-- Upload/Edit Photo Button -->
                            @if(!$penerima->foto_penerimaan)
                                <button type="button" class="btn-action btn-camera" 
                                        onclick="showUploadModal({{ $penerima->id }}, '{{ addslashes($penerima->nama_penerima) }}')"
                                        title="Upload Foto">
                                    <i class="fas fa-camera me-1"></i>Upload Foto
                                </button>
                            @else
                                <button type="button" class="btn-action btn-edit" 
                                        onclick="showUpdateModal({{ $penerima->id }}, '{{ addslashes($penerima->nama_penerima) }}')"
                                        title="Update Foto">
                                    <i class="fas fa-sync me-1"></i>Update Foto
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            <!-- Enhanced Pagination -->
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div class="mb-2 mb-md-0">
                        <p class="text-muted mb-0">
                            <i class="fas fa-info-circle me-1"></i>
                            Menampilkan <strong>{{ $penerimaMbg->firstItem() }}</strong> - <strong>{{ $penerimaMbg->lastItem() }}</strong> 
                            dari <strong>{{ $penerimaMbg->total() }}</strong> penerima MBG
                        </p>
                    </div>
                    <div>
                        {{ $penerimaMbg->appends(request()->query())->links('custom.simple-pagination') }}
                    </div>
                </div>
            </div>

        @else
            <!-- Enhanced Empty State -->
            <div class="col-12">
                <div class="empty-state">
                    <i class="fas fa-camera-retro"></i>
                    <h4 class="mt-3 mb-2">Tidak Ada Data Penerima MBG</h4>
                    <p class="mb-4">
                        @if(request()->hasAny(['search', 'status_foto', 'tanggal']))
                            Tidak ada data yang sesuai dengan filter pencarian Anda.
                            <br>Coba ubah kriteria pencarian atau hapus filter.
                        @else
                            Belum ada data penerima MBG yang perlu difoto.
                            <br>Data akan muncul setelah ada distribusi yang selesai.
                        @endif
                    </p>
                    @if(request()->hasAny(['search', 'status_foto', 'tanggal']))
                        <a href="{{ route('kurir.penerima-mbg.index') }}" class="btn btn-kurir-primary">
                            <i class="fas fa-undo me-2"></i>Hapus Semua Filter
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Enhanced Upload Modal -->
<div class="modal fade modal-kurir" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-camera me-2"></i>Upload Foto Penerimaan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="uploadForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <!-- Penerima Info -->
                    <div class="alert alert-info border-0 mb-4" style="background: linear-gradient(135deg, #e3f2fd, #bbdefb);">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-user-circle fa-2x text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="alert-heading mb-1">Penerima MBG</h6>
                                <p class="mb-0 fw-bold text-primary" id="penerimaNama"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Photo Upload -->
                    <div class="mb-4">
                        <label for="foto_penerimaan" class="form-label fw-semibold">
                            <i class="fas fa-image me-2"></i>Foto Penerimaan <span class="text-danger">*</span>
                        </label>
                        <input type="file" class="form-control" id="foto_penerimaan" name="foto_penerimaan" 
                               accept="image/jpeg,image/png,image/jpg,image/gif" required>
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Format yang didukung: JPG, PNG, GIF. Maksimal 2MB. 
                            Pastikan foto terlihat jelas dan menampilkan proses penerimaan.
                        </div>
                    </div>

                    <!-- Preview Area -->
                    <div class="mb-4 d-none" id="imagePreview">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-eye me-2"></i>Preview Foto
                        </label>
                        <div class="text-center">
                            <img id="previewImg" src="" alt="Preview" class="img-fluid rounded border" 
                                 style="max-height: 200px; max-width: 100%;">
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="mb-3">
                        <label for="catatan_kurir" class="form-label fw-semibold">
                            <i class="fas fa-sticky-note me-2"></i>Catatan Tambahan
                        </label>
                        <textarea class="form-control" id="catatan_kurir" name="catatan_kurir" rows="3" 
                                  placeholder="Tambahkan catatan tentang kondisi penerimaan, kendala, atau informasi penting lainnya..."></textarea>
                        <div class="form-text">
                            <i class="fas fa-lightbulb me-1"></i>
                            Catatan ini akan membantu proses verifikasi
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-kurir-primary">
                        <i class="fas fa-upload me-2"></i>Upload Foto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentPenerimaId = null;

function showUploadModal(id, nama) {
    currentPenerimaId = id;
    document.getElementById('penerimaNama').textContent = nama;
    document.getElementById('uploadForm').reset();
    
    // Reset modal state
    document.querySelector('#uploadModal .modal-title').innerHTML = '<i class="fas fa-camera me-2"></i>Upload Foto Penerimaan';
    document.querySelector('#uploadModal button[type="submit"]').innerHTML = '<i class="fas fa-upload me-2"></i>Upload Foto';
    document.getElementById('imagePreview').classList.add('d-none');
    
    new bootstrap.Modal(document.getElementById('uploadModal')).show();
}

function showUpdateModal(id, nama) {
    showUploadModal(id, nama);
    document.querySelector('#uploadModal .modal-title').innerHTML = '<i class="fas fa-sync me-2"></i>Update Foto Penerimaan';
    document.querySelector('#uploadModal button[type="submit"]').innerHTML = '<i class="fas fa-sync me-2"></i>Update Foto';
}

// Image preview functionality
document.getElementById('foto_penerimaan').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    
    if (file) {
        // Validate file size (2MB max)
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file terlalu besar! Maksimal 2MB.');
            this.value = '';
            preview.classList.add('d-none');
            return;
        }
        
        // Validate file type
        if (!file.type.startsWith('image/')) {
            alert('File harus berupa gambar!');
            this.value = '';
            preview.classList.add('d-none');
            return;
        }
        
        // Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    } else {
        preview.classList.add('d-none');
    }
});

// Enhanced form submission
document.getElementById('uploadForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const cancelBtn = this.querySelector('button[data-bs-dismiss]');
    const originalText = submitBtn.innerHTML;
    
    // Disable buttons and show loading
    submitBtn.disabled = true;
    cancelBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mengupload...';
    
    // Remove any existing alerts in modal
    const existingAlerts = document.querySelectorAll('.modal-body .alert');
    existingAlerts.forEach(alert => alert.remove());
    
    fetch(`/kurir/penerima-mbg/${currentPenerimaId}/upload-foto`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message in modal
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success border-0 mb-3';
            alertDiv.style.background = 'linear-gradient(135deg, #d4edda, #c3e6cb)';
            alertDiv.innerHTML = `
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle fa-2x me-3 text-success"></i>
                    <div>
                        <h6 class="alert-heading mb-1">Berhasil!</h6>
                        <p class="mb-0">${data.message}</p>
                    </div>
                </div>
            `;
            document.querySelector('.modal-body').insertBefore(alertDiv, document.querySelector('.modal-body').firstChild);
            
            // Auto close and reload after 2 seconds
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('uploadModal')).hide();
                location.reload();
            }, 2000);
        } else {
            throw new Error(data.message || 'Terjadi kesalahan');
        }
    })
    .catch(error => {
        // Show error message in modal
        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-danger border-0 mb-3';
        alertDiv.style.background = 'linear-gradient(135deg, #f8d7da, #f5c6cb)';
        alertDiv.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle fa-2x me-3 text-danger"></i>
                <div>
                    <h6 class="alert-heading mb-1">Error!</h6>
                    <p class="mb-0">${error.message}</p>
                </div>
            </div>
        `;
        document.querySelector('.modal-body').insertBefore(alertDiv, document.querySelector('.modal-body').firstChild);
    })
    .finally(() => {
        // Re-enable buttons
        submitBtn.disabled = false;
        cancelBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
});

// Auto dismiss page alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => {
        const alerts = document.querySelectorAll('.container-fluid > .alert');
        alerts.forEach(alert => {
            const closeBtn = alert.querySelector('.btn-close');
            if (closeBtn) {
                closeBtn.click();
            } else {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }
        });
    }, 5000);
    
    // Smooth scroll for long cards
    const cards = document.querySelectorAll('.penerima-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(5px) scale(1.01)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0) scale(1)';
        });
    });
});

// Enhanced search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            // Add search icon animation
            this.style.backgroundImage = 'url("data:image/svg+xml,%3csvg xmlns=\'http://www.w3.org/2000/svg\' fill=\'%23999\' viewBox=\'0 0 16 16\'%3e%3cpath d=\'M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z\'%3e%3c/path%3e%3c/svg%3e")';
            this.style.backgroundRepeat = 'no-repeat';
            this.style.backgroundPosition = 'right 12px center';
            this.style.backgroundSize = '16px';
            this.style.paddingRight = '40px';
        });
    }
});
</script>
@endpush