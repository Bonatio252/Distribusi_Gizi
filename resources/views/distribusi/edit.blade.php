@extends('layouts.app')

@section('page-title', 'Edit Distribusi')

@push('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px;
        color: white;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }

    .form-card {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        border: none;
        margin-bottom: 2rem;
    }

    .section-header {
        color: #667eea;
        font-weight: 600;
        border-bottom: 2px solid #f1f3f4;
        padding-bottom: 1rem;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-control, .form-select {
        border-radius: 10px;
        border: 2px solid #e9ecef;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
    }

    .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.75rem;
    }

    .btn-modern {
        border-radius: 10px;
        font-weight: 500;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
        border: none;
        position: relative;
        overflow: hidden;
    }

    .btn-primary-modern {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-primary-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .btn-outline-primary-modern {
        border: 2px solid #667eea;
        color: #667eea;
        background: transparent;
    }

    .btn-outline-primary-modern:hover {
        background: #667eea;
        color: white;
        transform: translateY(-2px);
    }

    .btn-secondary-modern {
        background: #6c757d;
        color: white;
    }

    .btn-secondary-modern:hover {
        background: #5a6268;
        color: white;
        transform: translateY(-2px);
    }

    .alert-modern {
        border: none;
        border-radius: 10px;
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
    }

    .info-card {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
        border-radius: 10px;
        padding: 1rem 1.5rem;
        margin-bottom: 2rem;
        border: none;
    }

    .warning-card {
        background: white;
        border: 2px solid #ffc107;
        border-radius: 15px;
        padding: 1.5rem;
        margin-top: 2rem;
    }

    .warning-card h6 {
        color: #856404;
    }

    .komposisi-display {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 1rem;
        min-height: 60px;
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .input-group-text {
        background: #f8f9fa;
        border: 2px solid #e9ecef;
        border-radius: 0 10px 10px 0;
        font-weight: 500;
    }

    .required-field::after {
        content: ' *';
        color: #dc3545;
        font-weight: bold;
    }

    .dropdown-hint {
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 0.25rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem;
            text-align: center;
        }
        
        .form-card {
            padding: 1.5rem;
        }

        .section-header {
            font-size: 1.1rem;
        }
    }
</style>
@endpush

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h1 class="mb-2">
                <i class="bi bi-pencil-square me-3"></i>
                Edit Distribusi
            </h1>
            <p class="mb-0 opacity-75">Perbarui data distribusi makanan bergizi - {{ $distribusi->kode_distribusi }}</p>
        </div>
        <div class="col-md-4 text-end">
            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('distribusi.show', $distribusi->id) }}" class="btn btn-light btn-modern">
                    <i class="bi bi-eye me-2"></i>
                    Lihat Detail
                </a>
                <a href="{{ route('distribusi.index') }}" class="btn btn-outline-light btn-modern">
                    <i class="bi bi-arrow-left me-2"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Alert Messages -->
@if($errors->any())
    <div class="alert alert-danger alert-modern alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success alert-modern alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-modern alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Kode Distribusi Info -->
<div class="info-card">
    <div class="d-flex align-items-center">
        <i class="bi bi-info-circle me-3" style="font-size: 1.5rem;"></i>
        <div>
            <h6 class="mb-1">Kode Distribusi: {{ $distribusi->kode_distribusi }}</h6>
            <small class="opacity-75">Kode distribusi tidak dapat diubah setelah dibuat</small>
        </div>
    </div>
</div>

<!-- Form Card -->
<div class="form-card">
    <form action="{{ route('distribusi.update', $distribusi->id) }}" method="POST" id="distribusiForm">
        @csrf
        @method('PUT')
        
        <div class="row">
            <!-- Informasi Sasaran -->
            <div class="col-lg-6">
                <div class="section-header">
                    <i class="bi bi-bullseye"></i>
                    Informasi Sasaran
                </div>
                
                <div class="mb-4">
                    <label for="jenis_sasaran" class="form-label required-field">Jenis Sasaran</label>
                    <select name="jenis_sasaran" id="jenis_sasaran" class="form-select @error('jenis_sasaran') is-invalid @enderror" required>
                        <option value="">Pilih Jenis Sasaran</option>
                        <option value="anak_sekolah" {{ old('jenis_sasaran', $distribusi->jenis_sasaran) == 'anak_sekolah' ? 'selected' : '' }}>
                            Anak Sekolah
                        </option>
                        <option value="3b" {{ old('jenis_sasaran', $distribusi->jenis_sasaran) == '3b' ? 'selected' : '' }}>
                            Balita, Bumil, Busui (3B)
                        </option>
                    </select>
                    @error('jenis_sasaran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Data Sasaran Dropdown -->
                <div class="mb-4">
                    <label for="data_sasaran" class="form-label">Pilih dari Data Existing</label>
                    <select id="data_sasaran" class="form-select">
                        <option value="">-- Pilih Data Tersimpan --</option>
                    </select>
                    <div class="dropdown-hint">
                        <i class="bi bi-lightbulb"></i>
                        Pilih dari data yang sudah ada atau edit manual di bawah
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="nama_sekolah_lembaga" class="form-label required-field">Nama Sekolah/Lembaga</label>
                    <input type="text" name="nama_sekolah_lembaga" id="nama_sekolah_lembaga" 
                           class="form-control @error('nama_sekolah_lembaga') is-invalid @enderror"
                           value="{{ old('nama_sekolah_lembaga', $distribusi->nama_sekolah_lembaga) }}" 
                           placeholder="Contoh: SDN Menteng 01 / Posyandu Melati"
                           required>
                    @error('nama_sekolah_lembaga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label for="alamat_tujuan" class="form-label required-field">Alamat Tujuan</label>
                    <textarea name="alamat_tujuan" id="alamat_tujuan" rows="3"
                              class="form-control @error('alamat_tujuan') is-invalid @enderror"
                              placeholder="Alamat lengkap tujuan distribusi"
                              required>{{ old('alamat_tujuan', $distribusi->alamat_tujuan) }}</textarea>
                    @error('alamat_tujuan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label for="tanggal_distribusi" class="form-label required-field">Tanggal Distribusi</label>
                    <input type="date" name="tanggal_distribusi" id="tanggal_distribusi" 
                           class="form-control @error('tanggal_distribusi') is-invalid @enderror"
                           value="{{ old('tanggal_distribusi', $distribusi->tanggal_distribusi ? $distribusi->tanggal_distribusi->format('Y-m-d') : '') }}" 
                           required>
                    @error('tanggal_distribusi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <!-- Menu & Distribusi -->
            <div class="col-lg-6">
                <div class="section-header">
                    <i class="bi bi-cup-hot"></i>
                    Menu & Distribusi
                </div>

                <!-- Menu Dropdown -->
                <div class="mb-4">
                    <label for="menu_dropdown" class="form-label">Pilih Menu dari Daftar</label>
                    <select id="menu_dropdown" class="form-select">
                        <option value="">-- Pilih Menu Tersimpan --</option>
                        @if(isset($menuList))
                            @foreach($menuList as $menu)
                                <option value="{{ $menu->nama }}" 
                                        data-komposisi="{{ isset($menu->komposisi) ? json_encode($menu->komposisi) : '{}' }}"
                                        {{ $menu->nama == $distribusi->jenis_menu ? 'selected' : '' }}>
                                    {{ $menu->nama }} 
                                    @if(isset($menu->jenis))
                                        ({{ ucfirst(str_replace('_', ' ', $menu->jenis)) }})
                                    @endif
                                </option>
                            @endforeach
                        @endif
                    </select>
                    <div class="dropdown-hint">
                        <i class="bi bi-lightbulb"></i>
                        Pilih menu dari daftar atau edit manual di bawah
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="jenis_menu" class="form-label required-field">Jenis Menu</label>
                    <input type="text" name="jenis_menu" id="jenis_menu" 
                           class="form-control @error('jenis_menu') is-invalid @enderror"
                           value="{{ old('jenis_menu', $distribusi->jenis_menu) }}" 
                           placeholder="Contoh: Nasi Ayam Sayur / Bubur Kacang Hijau"
                           required>
                    @error('jenis_menu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Komposisi Menu (Read-only) -->
                <div class="mb-4" id="komposisi_section" style="display: none;">
                    <label class="form-label">Komposisi Menu</label>
                    <div id="komposisi_display" class="komposisi-display"></div>
                    <div class="dropdown-hint">
                        <i class="bi bi-info-circle"></i>
                        Komposisi menu yang dipilih dari daftar
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="jumlah_porsi_rencana" class="form-label required-field">Jumlah Porsi Rencana</label>
                    <div class="input-group">
                        <input type="number" name="jumlah_porsi_rencana" id="jumlah_porsi_rencana" 
                               class="form-control @error('jumlah_porsi_rencana') is-invalid @enderror"
                               value="{{ old('jumlah_porsi_rencana', $distribusi->jumlah_porsi_rencana) }}" 
                               min="1" placeholder="0"
                               required>
                        <span class="input-group-text">porsi</span>
                    </div>
                    @error('jumlah_porsi_rencana')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="jumlah_porsi_aktual" class="form-label">Jumlah Porsi Aktual</label>
                    <div class="input-group">
                        <input type="number" name="jumlah_porsi_aktual" id="jumlah_porsi_aktual" 
                               class="form-control @error('jumlah_porsi_aktual') is-invalid @enderror"
                               value="{{ old('jumlah_porsi_aktual', $distribusi->jumlah_porsi_aktual) }}" 
                               min="0" placeholder="Kosongkan jika belum dilakukan distribusi">
                        <span class="input-group-text">porsi</span>
                    </div>
                    <div class="dropdown-hint">
                        <i class="bi bi-info-circle"></i>
                        Diisi setelah distribusi selesai dilakukan
                    </div>
                    @error('jumlah_porsi_aktual')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label for="petugas_distribusi" class="form-label required-field">Petugas Distribusi</label>
                    <input type="text" name="petugas_distribusi" id="petugas_distribusi" 
                           class="form-control @error('petugas_distribusi') is-invalid @enderror"
                           value="{{ old('petugas_distribusi', $distribusi->petugas_distribusi) }}" 
                           placeholder="Nama petugas/tim yang bertugas"
                           required>
                    @error('petugas_distribusi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="status" class="form-label required-field">Status</label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="rencana" {{ old('status', $distribusi->status) == 'rencana' ? 'selected' : '' }}>
                            Rencana
                        </option>
                        <option value="dalam_perjalanan" {{ old('status', $distribusi->status) == 'dalam_perjalanan' ? 'selected' : '' }}>
                            Dalam Perjalanan
                        </option>
                        <option value="selesai" {{ old('status', $distribusi->status) == 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="catatan" class="form-label">Catatan</label>
                    <textarea name="catatan" id="catatan" rows="3"
                              class="form-control @error('catatan') is-invalid @enderror"
                              placeholder="Catatan tambahan untuk distribusi ini">{{ old('catatan', $distribusi->catatan) }}</textarea>
                    @error('catatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
        
        <!-- Form Actions -->
        <div class="d-flex justify-content-between align-items-center mt-4 pt-4 border-top">
            <a href="{{ route('distribusi.index') }}" class="btn btn-secondary-modern">
                <i class="bi bi-x-lg me-2"></i>Batal
            </a>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-primary-modern" onclick="resetForm()">
                    <i class="bi bi-arrow-clockwise me-2"></i>Reset
                </button>
                <button type="submit" class="btn btn-primary-modern" id="submitBtn">
                    <i class="bi bi-check-lg me-2"></i>Update Distribusi
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Warning Card -->
<div class="warning-card">
    <h6 class="mb-3">
        <i class="bi bi-exclamation-triangle me-2"></i>Informasi Penting
    </h6>
    <div class="row">
        <div class="col-md-6">
            <ul class="mb-0">
                <li>Data distribusi hanya dapat diedit jika belum ada data penerimaan terkait</li>
                <li>Perubahan status akan mempengaruhi workflow distribusi selanjutnya</li>
            </ul>
        </div>
        <div class="col-md-6">
            <ul class="mb-0">
                <li>Pastikan semua data sudah benar sebelum menyimpan perubahan</li>
                <li>Kode distribusi ({{ $distribusi->kode_distribusi }}) tidak dapat diubah</li>
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Data untuk dropdown (akan diisi dari controller jika tersedia)
    const sekolahData = @json($sekolahList ?? []);
    const data3bData = @json($data3bList ?? []);

    // Initialize form berdasarkan existing data
    document.addEventListener('DOMContentLoaded', function() {
        const currentJenisSasaran = document.getElementById('jenis_sasaran').value;
        if (currentJenisSasaran) {
            loadDataSasaran(currentJenisSasaran);
        }

        // Check if current menu has komposisi
        const menuDropdown = document.getElementById('menu_dropdown');
        const selectedOption = menuDropdown.options[menuDropdown.selectedIndex];
        if (selectedOption.value) {
            showKomposisi(selectedOption);
        }

        // Allow any date for historical data entry
    });

    // Dynamic behavior based on jenis_sasaran
    document.getElementById('jenis_sasaran').addEventListener('change', function(e) {
        loadDataSasaran(e.target.value);
    });

    function loadDataSasaran(jenisSasaran) {
        const dataSasaranDropdown = document.getElementById('data_sasaran');
        const namaField = document.getElementById('nama_sekolah_lembaga');
        const alamatField = document.getElementById('alamat_tujuan');
        
        // Clear dropdown
        dataSasaranDropdown.innerHTML = '<option value="">-- Pilih Data Tersimpan --</option>';
        
        if (jenisSasaran === 'anak_sekolah') {
            namaField.placeholder = 'Contoh: SDN Menteng 01';
            alamatField.placeholder = 'Alamat lengkap sekolah';
            
            dataSasaranDropdown.disabled = false;
            
            // Populate with sekolah data
            if (sekolahData && sekolahData.length > 0) {
                sekolahData.forEach(function(sekolah) {
                    const option = document.createElement('option');
                    option.value = JSON.stringify({
                        nama: sekolah.sasaran || sekolah.nama,
                        alamat: sekolah.alamat_sekolah || sekolah.alamat,
                        jumlah: sekolah.jumlah_distribusi || 0
                    });
                    option.textContent = `${sekolah.sasaran || sekolah.nama} - ${(sekolah.alamat_sekolah || sekolah.alamat || '').substring(0, 50)}...`;
                    dataSasaranDropdown.appendChild(option);
                });
            }
            
        } else if (jenisSasaran === '3b') {
            namaField.placeholder = 'Contoh: Posyandu Melati RW 05';
            alamatField.placeholder = 'Alamat lengkap posyandu/lembaga';
            
            dataSasaranDropdown.disabled = false;
            
            // Populate with 3b data
            if (data3bData && data3bData.length > 0) {
                data3bData.forEach(function(data3b) {
                    const option = document.createElement('option');
                    option.value = JSON.stringify({
                        nama: data3b.sasaran || data3b.nama,
                        alamat: data3b.alamat_3b || data3b.alamat,
                        jumlah: data3b.jumlah_distribusi || 0
                    });
                    option.textContent = `${data3b.sasaran || data3b.nama} - ${(data3b.alamat_3b || data3b.alamat || '').substring(0, 50)}...`;
                    dataSasaranDropdown.appendChild(option);
                });
            }
            
        } else {
            namaField.placeholder = 'Nama sekolah atau lembaga tujuan';
            alamatField.placeholder = 'Alamat lengkap tujuan distribusi';
            dataSasaranDropdown.disabled = true;
        }
    }

    // Handle data sasaran selection
    document.getElementById('data_sasaran').addEventListener('change', function(e) {
        if (e.target.value) {
            try {
                const selectedData = JSON.parse(e.target.value);
                document.getElementById('nama_sekolah_lembaga').value = selectedData.nama;
                document.getElementById('alamat_tujuan').value = selectedData.alamat;
                if (selectedData.jumlah > 0) {
                    document.getElementById('jumlah_porsi_rencana').value = selectedData.jumlah;
                }
            } catch (error) {
                console.error('Error parsing selected data:', error);
            }
        }
    });

    // Handle menu selection
    document.getElementById('menu_dropdown').addEventListener('change', function(e) {
        const jenisMenuField = document.getElementById('jenis_menu');
        
        if (e.target.value) {
            jenisMenuField.value = e.target.value;
            const selectedOption = e.target.options[e.target.selectedIndex];
            showKomposisi(selectedOption);
        } else {
            jenisMenuField.value = '';
            hideKomposisi();
        }
    });

    function showKomposisi(selectedOption) {
        const komposisiSection = document.getElementById('komposisi_section');
        const komposisiDisplay = document.getElementById('komposisi_display');
        
        const komposisi = selectedOption.getAttribute('data-komposisi');
        
        if (komposisi && komposisi !== 'null' && komposisi !== '{}') {
            try {
                const komposisiData = JSON.parse(komposisi);
                let komposisiHtml = '';
                
                if (typeof komposisiData === 'object' && komposisiData !== null) {
                    for (const [key, value] of Object.entries(komposisiData)) {
                        komposisiHtml += `<div class="d-flex justify-content-between mb-2">
                            <strong>${key}:</strong> <span>${value}</span>
                        </div>`;
                    }
                }
                
                if (komposisiHtml) {
                    komposisiDisplay.innerHTML = komposisiHtml;
                    komposisiSection.style.display = 'block';
                } else {
                    hideKomposisi();
                }
            } catch (error) {
                console.error('Error parsing komposisi:', error);
                hideKomposisi();
            }
        } else {
            hideKomposisi();
        }
    }

    function hideKomposisi() {
        const komposisiSection = document.getElementById('komposisi_section');
        komposisiSection.style.display = 'none';
    }

    // Reset form function
    function resetForm() {
        if (confirm('Apakah Anda yakin ingin mereset semua perubahan? Semua data yang belum disimpan akan hilang.')) {
            // Reset form to original values
            document.getElementById('distribusiForm').reset();
            
            // Restore original values
            document.getElementById('jenis_sasaran').value = '{{ old('jenis_sasaran', $distribusi->jenis_sasaran) }}';
            document.getElementById('nama_sekolah_lembaga').value = '{{ old('nama_sekolah_lembaga', $distribusi->nama_sekolah_lembaga) }}';
            document.getElementById('alamat_tujuan').value = '{{ old('alamat_tujuan', $distribusi->alamat_tujuan) }}';
            document.getElementById('tanggal_distribusi').value = '{{ old('tanggal_distribusi', $distribusi->tanggal_distribusi ? $distribusi->tanggal_distribusi->format('Y-m-d') : '') }}';
            document.getElementById('jenis_menu').value = '{{ old('jenis_menu', $distribusi->jenis_menu) }}';
            document.getElementById('jumlah_porsi_rencana').value = '{{ old('jumlah_porsi_rencana', $distribusi->jumlah_porsi_rencana) }}';
            document.getElementById('jumlah_porsi_aktual').value = '{{ old('jumlah_porsi_aktual', $distribusi->jumlah_porsi_aktual) }}';
            document.getElementById('petugas_distribusi').value = '{{ old('petugas_distribusi', $distribusi->petugas_distribusi) }}';
            document.getElementById('status').value = '{{ old('status', $distribusi->status) }}';
            document.getElementById('catatan').value = '{{ old('catatan', $distribusi->catatan) }}';
            
            hideKomposisi();
            
            // Reload data sasaran
            const currentJenisSasaran = document.getElementById('jenis_sasaran').value;
            if (currentJenisSasaran) {
                loadDataSasaran(currentJenisSasaran);
            }
        }
    }

    // Form validation
    document.getElementById('distribusiForm').addEventListener('submit', function(e) {
        let isValid = true;
        const requiredFields = [
            'jenis_sasaran', 'nama_sekolah_lembaga', 'alamat_tujuan', 
            'tanggal_distribusi', 'jenis_menu', 'jumlah_porsi_rencana', 
            'petugas_distribusi', 'status'
        ];
        
        // Clear previous validation states
        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        
        requiredFields.forEach(function(fieldName) {
            const field = document.getElementById(fieldName);
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            }
        });

        // Validate jumlah porsi
        const porsiRencana = parseInt(document.getElementById('jumlah_porsi_rencana').value) || 0;
        
        if (porsiRencana < 1) {
            document.getElementById('jumlah_porsi_rencana').classList.add('is-invalid');
            isValid = false;
        }

        // No date validation for historical data entry
        
        if (!isValid) {
            e.preventDefault();
            
            // Show error message
            const errorAlert = document.createElement('div');
            errorAlert.className = 'alert alert-danger alert-modern alert-dismissible fade show';
            errorAlert.innerHTML = `
                <i class="bi bi-exclamation-circle me-2"></i>
                <strong>Mohon perbaiki kesalahan berikut:</strong>
                <ul class="mb-0 mt-2">
                    <li>Pastikan semua field wajib telah diisi</li>
                    <li>Jumlah porsi rencana minimal 1</li>
                    <li>Tanggal distribusi tidak boleh sebelum hari ini</li>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            // Insert at top of form
            const form = document.getElementById('distribusiForm');
            form.parentNode.insertBefore(errorAlert, form);
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                if (errorAlert.parentNode) {
                    errorAlert.remove();
                }
            }, 5000);
        } else {
            // Show loading state
            const submitBtn = document.getElementById('submitBtn');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
            }
        }
    });

    // Add real-time validation
    document.getElementById('jumlah_porsi_rencana').addEventListener('input', function(e) {
        if (parseInt(e.target.value) < 1 && e.target.value !== '') {
            e.target.classList.add('is-invalid');
        } else {
            e.target.classList.remove('is-invalid');
        }
    });

    // Date validation removed to allow historical data entry

    // Auto-dismiss alerts after 5 seconds
    document.querySelectorAll('.alert-dismissible').forEach(alert => {
        setTimeout(() => {
            if (alert && alert.classList.contains('show')) {
                const closeBtn = alert.querySelector('.btn-close');
                if (closeBtn) {
                    closeBtn.click();
                }
            }
        }, 5000);
    });
</script>
@endpush