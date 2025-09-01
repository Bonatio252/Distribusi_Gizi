@extends('layouts.app')

@section('title', 'Dashboard Kurir')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <h1 class="page-title">Dashboard Kurir</h1>
                <p class="page-subtitle">Selamat datang, {{ auth()->user()->name }}</p>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title mb-0">Total Penerima</h5>
                            <h2 class="mb-0">{{ $totalPenerima }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-people-fill" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title mb-0">Belum Foto</h5>
                            <h2 class="mb-0">{{ $belumFoto }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-camera-fill" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title mb-0">Sudah Foto</h5>
                            <h2 class="mb-0">{{ $sudahFoto }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-check-circle-fill" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title mb-0">Hari Ini</h5>
                            <h2 class="mb-0">{{ $hariIni }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-calendar-day-fill" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Verifikasi Cards -->
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card border-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-warning mb-1">
                                <i class="bi bi-hourglass-split me-1"></i>
                                Menunggu Verifikasi
                            </h6>
                            <h3 class="mb-0 text-warning">{{ $pendingVerifikasi }}</h3>
                            <small class="text-muted">Foto menunggu review admin</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-clock-history text-warning" style="font-size: 2.5rem; opacity: 0.7;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-success mb-1">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                Terverifikasi
                            </h6>
                            <h3 class="mb-0 text-success">{{ $terverifikasi }}</h3>
                            <small class="text-muted">Foto telah disetujui admin</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-shield-check text-success" style="font-size: 2.5rem; opacity: 0.7;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-danger">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-danger mb-1">
                                <i class="bi bi-x-circle-fill me-1"></i>
                                Ditolak
                            </h6>
                            <h3 class="mb-0 text-danger">{{ $ditolak }}</h3>
                            <small class="text-muted">Foto perlu diupload ulang</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-exclamation-triangle text-danger" style="font-size: 2.5rem; opacity: 0.7;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Menu Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <a href="{{ route('kurir.penerima-mbg.index') }}" class="btn btn-primary btn-lg btn-block">
                                <i class="bi bi-camera-fill me-2"></i>
                                Upload Foto Penerimaan
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('kurir.penerima-mbg.index', ['status_foto' => 'belum']) }}" class="btn btn-warning btn-lg btn-block">
                                <i class="bi bi-camera me-2"></i>
                                Penerima Belum Foto
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('kurir.penerima-mbg.index', ['status_verifikasi' => 'ditolak']) }}" class="btn btn-danger btn-lg btn-block">
                                <i class="bi bi-x-circle-fill me-2"></i>
                                Foto Ditolak
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Information -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Progress Upload Foto</h5>
                </div>
                <div class="card-body">
                    @php
                        $percentage = $totalPenerima > 0 ? ($sudahFoto / $totalPenerima) * 100 : 0;
                    @endphp
                    <div class="progress mb-3" style="height: 30px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $percentage }}%" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                            {{ number_format($percentage, 1) }}%
                        </div>
                    </div>
                    <p class="mb-0">
                        <strong>{{ $sudahFoto }}</strong> dari <strong>{{ $totalPenerima }}</strong> penerima sudah memiliki foto dokumentasi
                    </p>
                </div>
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
    transition: all 0.3s ease;
}
.card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}
.btn-block {
    display: block;
    width: 100%;
}
.progress {
    border-radius: 10px;
}
.progress-bar {
    font-weight: bold;
    font-size: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
@endpush