@extends('layouts.app')

@section('title', 'Detail Penerima MBG')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="page-header d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="page-title">Detail Penerima MBG</h1>
                    <p class="page-subtitle">{{ $penerima->kode_penerimaan }}</p>
                </div>
                <a href="{{ route('kurir.penerima-mbg.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Detail Information -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Informasi Penerimaan</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="40%"><strong>Kode Penerimaan:</strong></td>
                                    <td><code>{{ $penerima->kode_penerimaan }}</code></td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Penerima:</strong></td>
                                    <td>{{ $penerima->nama_penerima }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Jabatan:</strong></td>
                                    <td>{{ $penerima->jabatan_penerima }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Petugas Distribusi:</strong></td>
                                    <td>{{ $penerima->petugas_distribusi }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="40%"><strong>Tanggal Penerimaan:</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($penerima->tanggal_penerimaan)->format('d F Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Waktu Penerimaan:</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($penerima->waktu_penerimaan)->format('H:i') }} WIB</td>
                                </tr>
                                <tr>
                                    <td><strong>Status Verifikasi:</strong></td>
                                    <td>
                                        @if($penerima->status_verifikasi == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($penerima->status_verifikasi == 'terverifikasi')
                                            <span class="badge bg-success">Terverifikasi</span>
                                        @else
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Status Foto:</strong></td>
                                    <td>
                                        @if($penerima->foto_penerimaan)
                                            <span class="badge bg-success">
                                                <i class="fas fa-check me-1"></i>Sudah Upload
                                            </span>
                                        @else
                                            <span class="badge bg-warning">
                                                <i class="fas fa-camera me-1"></i>Belum Upload
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <h6><strong>Lokasi Penerimaan:</strong></h6>
                            <p class="text-muted">{{ $penerima->lokasi_penerimaan }}</p>
                        </div>
                    </div>

                    @if($penerima->catatan_penerima)
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6><strong>Catatan:</strong></h6>
                            <p class="text-muted">{{ $penerima->catatan_penerima }}</p>
                        </div>
                    </div>
                    @endif

                    @if($penerima->verified_at)
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6><strong>Informasi Verifikasi:</strong></h6>
                            <p class="text-muted mb-1">
                                Diverifikasi pada: {{ \Carbon\Carbon::parse($penerima->verified_at)->format('d F Y, H:i') }} WIB
                            </p>
                            @if($penerima->keterangan_verifikasi)
                            <p class="text-muted mb-0">
                                Keterangan: {{ $penerima->keterangan_verifikasi }}
                            </p>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Photo Section -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Foto Dokumentasi</h5>
                    @if(!$penerima->foto_penerimaan)
                        <button type="button" class="btn btn-sm btn-primary" 
                                onclick="showUploadModal({{ $penerima->id }}, '{{ $penerima->nama_penerima }}')">
                            <i class="fas fa-camera me-1"></i>Upload
                        </button>
                    @else
                        <button type="button" class="btn btn-sm btn-warning" 
                                onclick="showUpdateModal({{ $penerima->id }}, '{{ $penerima->nama_penerima }}')">
                            <i class="fas fa-edit me-1"></i>Update
                        </button>
                    @endif
                </div>
                <div class="card-body text-center">
                    @if($penerima->foto_penerimaan)
                        <img src="{{ asset('storage/dokumentasi_penerimaan/' . $penerima->foto_penerimaan) }}" 
                             alt="Foto Penerimaan" 
                             class="img-fluid rounded shadow-sm"
                             style="max-height: 300px; cursor: pointer;"
                             onclick="showImageModal('{{ asset('storage/dokumentasi_penerimaan/' . $penerima->foto_penerimaan) }}')">
                        <p class="mt-2 text-muted small">
                            <i class="fas fa-info-circle me-1"></i>Klik gambar untuk memperbesar
                        </p>
                    @else
                        <div class="py-5">
                            <i class="fas fa-camera fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted">Belum ada foto dokumentasi</h6>
                            <p class="text-muted small">Upload foto untuk melengkapi dokumentasi penerimaan</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Foto Penerimaan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="uploadForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Penerima:</label>
                        <p class="fw-bold" id="penerimaNama"></p>
                    </div>
                    <div class="mb-3">
                        <label for="foto_penerimaan" class="form-label">Foto Penerimaan <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="foto_penerimaan" name="foto_penerimaan" 
                               accept="image/jpeg,image/png,image/jpg,image/gif" required>
                        <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
                    </div>
                    <div class="mb-3">
                        <label for="catatan_kurir" class="form-label">Catatan Tambahan</label>
                        <textarea class="form-control" id="catatan_kurir" name="catatan_kurir" rows="3" 
                                  placeholder="Catatan optional tentang penerimaan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload me-2"></i>Upload Foto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Foto Dokumentasi Penerimaan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Foto Penerimaan" class="img-fluid">
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.page-header {
    margin-bottom: 30px;
}
.page-title {
    margin-bottom: 5px;
    color: #2c3e50;
}
.page-subtitle {
    color: #6c757d;
    margin-bottom: 0;
}
.card {
    border: none;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}
.table-borderless td {
    padding: 0.5rem 0;
    border: none;
}
.table-borderless td:first-child {
    color: #6c757d;
}
</style>
@endpush

@push('scripts')
<script>
let currentPenerimaId = {{ $penerima->id }};

function showUploadModal(id, nama) {
    currentPenerimaId = id;
    document.getElementById('penerimaNama').textContent = nama;
    document.getElementById('uploadForm').reset();
    new bootstrap.Modal(document.getElementById('uploadModal')).show();
}

function showUpdateModal(id, nama) {
    showUploadModal(id, nama);
    document.querySelector('#uploadModal .modal-title').textContent = 'Update Foto Penerimaan';
    document.querySelector('#uploadModal button[type="submit"]').innerHTML = '<i class="fas fa-sync me-2"></i>Update Foto';
}

function showImageModal(src) {
    document.getElementById('modalImage').src = src;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}

document.getElementById('uploadForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Disable button and show loading
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mengupload...';
    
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
            // Show success message
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show';
            alertDiv.innerHTML = `
                <i class="fas fa-check-circle me-2"></i>
                ${data.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.querySelector('.container-fluid').insertBefore(alertDiv, document.querySelector('.container-fluid').firstChild);
            
            // Close modal and reload page
            bootstrap.Modal.getInstance(document.getElementById('uploadModal')).hide();
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            throw new Error(data.message || 'Terjadi kesalahan');
        }
    })
    .catch(error => {
        // Show error message
        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-danger alert-dismissible fade show';
        alertDiv.innerHTML = `
            <i class="fas fa-exclamation-triangle me-2"></i>
            ${error.message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.querySelector('.modal-body').insertBefore(alertDiv, document.querySelector('.modal-body').firstChild);
    })
    .finally(() => {
        // Re-enable button
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
});
</script>
@endpush