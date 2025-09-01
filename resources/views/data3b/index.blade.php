@extends('layouts.app')

@section('page-title', 'Data 3B - Kelola Data Balita, Busui, dan Bumil')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="card mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
        <div class="card-body text-white py-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-person-hearts me-3" style="font-size: 3rem;"></i>
                        <div>
                            <h2 class="mb-1 fw-bold">Data 3B</h2>
                            <p class="mb-0 opacity-75">Kelola Data Balita, Busui, dan Bumil</p>
                            <small class="opacity-50">
                                <i class="bi bi-clock me-1"></i>Update: {{ date('d M Y, H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="d-flex gap-2 justify-content-md-end">
                        <a href="{{ route('data3b.export.excel') }}" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-download me-1"></i>
                            Export Excel
                        </a>
                        <a href="{{ route('data3b.create') }}" class="btn btn-light btn-sm fw-bold" style="color: #667eea;">
                            <i class="bi bi-plus-lg me-1"></i>
                            Tambah Data
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Simple Statistics Row -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="d-flex align-items-center justify-content-center mb-2">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                            <i class="bi bi-database-fill text-primary fs-4"></i>
                        </div>
                        <div class="text-start">
                            <h3 class="mb-0 fw-bold">{{ count($menus) }}</h3>
                            <small class="text-muted">Total Data</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="d-flex align-items-center justify-content-center mb-2">
                        <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                            <i class="bi bi-geo-alt-fill text-success fs-4"></i>
                        </div>
                        <div class="text-start">
                            <h3 class="mb-0 fw-bold">{{ collect($menus)->unique('kabupaten_kota')->count() }}</h3>
                            <small class="text-muted">Kab/Kota</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="d-flex align-items-center justify-content-center mb-2">
                        <div class="bg-warning bg-opacity-10 rounded-circle p-3 me-3">
                            <i class="bi bi-boxes text-warning fs-4"></i>
                        </div>
                        <div class="text-start">
                            <h3 class="mb-0 fw-bold">{{ number_format(collect($menus)->sum('jumlah_distribusi')) }}</h3>
                            <small class="text-muted">Total Porsi</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="d-flex align-items-center justify-content-center mb-2">
                        <div class="bg-info bg-opacity-10 rounded-circle p-3 me-3">
                            <i class="bi bi-people-fill text-info fs-4"></i>
                        </div>
                        <div class="text-start">
                            <h3 class="mb-0 fw-bold">{{ count($menus) }}</h3>
                            <small class="text-muted">Program 3B</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-light border-0 py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-table me-2 text-primary"></i>
                        Daftar Data 3B
                    </h5>
                    <small class="text-muted">{{ count($menus) }} data tersedia</small>
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-2 justify-content-md-end">
                        <div class="input-group" style="max-width: 250px;">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" id="searchInput" placeholder="Cari data...">
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-funnel me-1"></i>Filter
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#" data-filter="all">Semua</a></li>
                                <li><a class="dropdown-item" href="#" data-filter="balita">Balita</a></li>
                                <li><a class="dropdown-item" href="#" data-filter="busui">Busui</a></li>
                                <li><a class="dropdown-item" href="#" data-filter="bumil">Bumil</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Alert Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mx-3 mt-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mx-3 mt-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">Sasaran Program</th>
                            <th class="px-4 py-3">Kabupaten/Kota</th>
                            <th class="px-4 py-3">Alamat</th>
                            <th class="px-4 py-3 text-center">Jumlah Distribusi</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menus as $index => $menu)
                        <tr class="table-row">
                            <td class="px-4 py-3">
                                <span class="badge bg-primary rounded-pill">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="d-flex align-items-center">
                                    @php
                                        $firstWord = strtolower(explode(' ', $menu->sasaran)[0]);
                                        $badgeColor = $firstWord == 'balita' ? 'primary' : ($firstWord == 'busui' ? 'success' : 'info');
                                        $icon = $firstWord == 'balita' ? 'bi-emoji-smile' : ($firstWord == 'busui' ? 'bi-heart-pulse' : 'bi-person-hearts');
                                    @endphp
                                    <span class="badge bg-{{ $badgeColor }} bg-opacity-10 text-{{ $badgeColor }} p-2 me-3">
                                        <i class="bi {{ $icon }}"></i>
                                    </span>
                                    <div>
                                        <div class="fw-semibold">{{ $menu->sasaran }}</div>
                                        <small class="text-muted">Program 3B</small>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-geo-alt text-muted me-2"></i>
                                    {{ $menu->kabupaten_kota }}
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-truncate" style="max-width: 200px;" title="{{ $menu->alamat_3b }}">
                                    {{ Str::limit($menu->alamat_3b, 40) }}
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="fw-bold text-primary">{{ number_format($menu->jumlah_distribusi) }}</span>
                                <small class="text-muted d-block">porsi</small>
                            </td>
                            <td class="px-4 py-3">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('data3b.show', $menu->id) }}" class="btn btn-outline-info" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('data3b.edit', $menu->id) }}" class="btn btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('data3b.destroy', $menu->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Hapus" 
                                                onclick="return confirm('Yakin hapus data {{ $menu->sasaran }}?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="mb-4">
                                    <i class="bi bi-inbox display-1 text-muted"></i>
                                </div>
                                <h5 class="text-muted">Belum ada Data 3B</h5>
                                <p class="text-muted mb-4">Mulai dengan menambahkan data distribusi untuk Balita, Busui, dan Bumil</p>
                                <a href="{{ route('data3b.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-lg me-2"></i>
                                    Tambah Data Pertama
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Simple search functionality
    const searchInput = document.getElementById('searchInput');
    const tableRows = document.querySelectorAll('.table-row');

    searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        
        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });

    // Simple filter functionality
    const filterItems = document.querySelectorAll('[data-filter]');
    
    filterItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const filter = this.dataset.filter;
            
            tableRows.forEach(row => {
                if (filter === 'all') {
                    row.style.display = '';
                } else {
                    const sasaran = row.textContent.toLowerCase();
                    row.style.display = sasaran.includes(filter) ? '' : 'none';
                }
            });
            
            // Update dropdown text
            const dropdownButton = document.querySelector('.dropdown-toggle');
            dropdownButton.innerHTML = `<i class="bi bi-funnel me-1"></i>${this.textContent}`;
        });
    });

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