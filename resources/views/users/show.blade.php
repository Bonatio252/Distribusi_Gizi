@extends('layouts.app')

@section('page-title', 'Detail User')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">Detail User</h1>
                    <p class="text-muted mb-0">Informasi lengkap user: <strong>{{ $user->name }}</strong></p>
                </div>
                <div class="btn-group">
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
                        <i class="bi bi-pencil-fill me-2"></i>
                        Edit User
                    </a>
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- User Profile Section -->
    <div class="row">
        <div class="col-md-4">
            <!-- User Card -->
            <div class="card">
                <div class="card-body text-center">
                    <div class="user-avatar-large mb-3">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <h4 class="card-title">{{ $user->name }}</h4>
                    <p class="text-muted mb-3">{{ '@' . $user->username }}</p>
                    
                    @if($user->role === 'admin')
                        <span class="badge bg-success fs-6 mb-3">
                            <i class="bi bi-shield-fill-check me-1"></i>
                            Administrator
                        </span>
                    @else
                        <span class="badge bg-warning text-dark fs-6 mb-3">
                            <i class="bi bi-truck me-1"></i>
                            Kurir
                        </span>
                    @endif
                    
                    <div class="row text-center mt-3">
                        <div class="col">
                            <div class="fw-bold text-primary fs-5">
                                {{ $user->created_at->diffInDays(now()) }}
                            </div>
                            <small class="text-muted">Hari Bergabung</small>
                        </div>
                        <div class="col">
                            <div class="fw-bold text-success fs-5">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                            <small class="text-muted">Status Aktif</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-lightning-fill me-2"></i>
                        Tindakan Cepat
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-outline-warning btn-sm">
                            <i class="bi bi-pencil-fill me-2"></i>
                            Edit Informasi
                        </a>
                        <button type="button" 
                                class="btn btn-outline-info btn-sm"
                                data-bs-toggle="modal" 
                                data-bs-target="#resetPasswordModal">
                            <i class="bi bi-key-fill me-2"></i>
                            Reset Password
                        </button>
                        @if($user->id !== auth()->id())
                        <button type="button" 
                                class="btn btn-outline-danger btn-sm"
                                onclick="confirmDelete({{ $user->id }}, '{{ $user->name }}')">
                            <i class="bi bi-trash-fill me-2"></i>
                            Hapus User
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <!-- User Information -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Informasi User
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="info-label">
                                    <i class="bi bi-person-fill me-2"></i>
                                    Nama Lengkap
                                </label>
                                <div class="info-value">{{ $user->name }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="info-label">
                                    <i class="bi bi-at me-2"></i>
                                    Username
                                </label>
                                <div class="info-value"><code>{{ $user->username }}</code></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="info-label">
                                    <i class="bi bi-shield-fill me-2"></i>
                                    Role
                                </label>
                                <div class="info-value">
                                    @if($user->role === 'admin')
                                        <span class="badge bg-success">Administrator</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Kurir</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="info-label">
                                    <i class="bi bi-calendar-fill me-2"></i>
                                    Tanggal Bergabung
                                </label>
                                <div class="info-value">
                                    {{ $user->created_at->format('d F Y, H:i') }}
                                    <small class="text-muted d-block">{{ $user->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="info-label">
                                    <i class="bi bi-arrow-clockwise me-2"></i>
                                    Terakhir Diupdate
                                </label>
                                <div class="info-value">
                                    {{ $user->updated_at->format('d F Y, H:i') }}
                                    <small class="text-muted d-block">{{ $user->updated_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="info-label">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    Status Akun
                                </label>
                                <div class="info-value">
                                    <span class="badge bg-success fs-6">Aktif</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Role Permissions -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-key-fill me-2"></i>
                        Hak Akses
                    </h5>
                </div>
                <div class="card-body">
                    @if($user->role === 'admin')
                        <div class="alert alert-success">
                            <h6 class="alert-heading">
                                <i class="bi bi-shield-fill-check me-2"></i>
                                Administrator
                            </h6>
                            <ul class="mb-0">
                                <li>Akses penuh ke dashboard admin</li>
                                <li>Mengelola data sekolah dan 3B</li>
                                <li>Mengelola daftar menu</li>
                                <li>Mengelola penjadwalan distribusi</li>
                                <li>Mengelola data penerima MBG</li>
                                <li>Melihat dan mengexport laporan</li>
                                <li>Mengelola user dan kurir</li>
                            </ul>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <h6 class="alert-heading">
                                <i class="bi bi-truck me-2"></i>
                                Kurir
                            </h6>
                            <ul class="mb-0">
                                <li>Akses ke dashboard kurir</li>
                                <li>Upload foto penerimaan MBG</li>
                                <li>Melihat daftar penerima yang belum difoto</li>
                                <li>Mengelola dokumentasi distribusi</li>
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reset Password Modal -->
<div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-labelledby="resetPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="resetPasswordModalLabel">
                    <i class="bi bi-key-fill me-2"></i>
                    Reset Password
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('users.reset-password', $user) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="mb-3">Reset password untuk user: <strong>{{ $user->name }}</strong></p>
                    
                    <div class="mb-3">
                        <label for="new_password" class="form-label">Password Baru *</label>
                        <input type="password" 
                               class="form-control" 
                               id="new_password" 
                               name="new_password" 
                               required
                               placeholder="Masukkan password baru">
                        <div class="form-text">Password minimal 8 karakter</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru *</label>
                        <input type="password" 
                               class="form-control" 
                               id="new_password_confirmation" 
                               name="new_password_confirmation" 
                               required
                               placeholder="Ulangi password baru">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info">Reset Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-1">Anda yakin ingin menghapus user:</p>
                <p class="fw-bold mb-1" id="deleteUserName"></p>
                <p class="text-danger mb-0"><small>Tindakan ini tidak dapat dibatalkan!</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.user-avatar-large {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 2rem;
    margin: 0 auto;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.info-item {
    margin-bottom: 1.5rem;
}

.info-label {
    font-weight: 600;
    color: #6c757d;
    font-size: 0.9rem;
    margin-bottom: 0.25rem;
    display: block;
}

.info-value {
    font-size: 1rem;
    color: #495057;
    font-weight: 500;
}

.card {
    border: none;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    transition: all 0.3s ease;
}

.card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.alert-success {
    border-left: 4px solid #28a745;
    background-color: rgba(40, 167, 69, 0.1);
    border-color: rgba(40, 167, 69, 0.2);
}

.alert-warning {
    border-left: 4px solid #ffc107;
    background-color: rgba(255, 193, 7, 0.1);
    border-color: rgba(255, 193, 7, 0.2);
}

.btn {
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
}
</style>
@endpush

@push('scripts')
<script>
function confirmDelete(userId, userName) {
    document.getElementById('deleteUserName').textContent = userName;
    document.getElementById('deleteForm').action = '/users/' + userId;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

document.addEventListener('DOMContentLoaded', function() {
    // Password confirmation validation for reset password modal
    const newPassword = document.getElementById('new_password');
    const confirmPassword = document.getElementById('new_password_confirmation');
    
    function validatePassword() {
        if (confirmPassword.value !== newPassword.value) {
            confirmPassword.setCustomValidity('Password tidak cocok');
        } else {
            confirmPassword.setCustomValidity('');
        }
    }
    
    if (newPassword && confirmPassword) {
        newPassword.addEventListener('change', validatePassword);
        confirmPassword.addEventListener('keyup', validatePassword);
    }
});
</script>
@endpush