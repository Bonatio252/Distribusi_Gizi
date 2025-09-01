@extends('layouts.app')

@section('title', 'Tambah Distribusi MBG')
@section('page-title', 'Tambah Distribusi MBG')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-plus me-2 text-primary"></i>
                    Tambah Data Distribusi MBG
                </h5>
                <a href="{{ route('distribusi.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
            
            <form action="{{ route('distribusi.store') }}" method="POST" id="distribusiForm">
                @csrf
                <div class="card-body">
                    <div class="row">
                        <!-- Informasi Sasaran -->
                        <div class="col-lg-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-bullseye me-2"></i>Informasi Sasaran
                            </h6>
                            
                            <div class="mb-3">
                                <label for="jenis_sasaran" class="form-label">Jenis Sasaran <span class="text-danger">*</span></label>
                                <select name="jenis_sasaran" id="jenis_sasaran" class="form-select @error('jenis_sasaran') is-invalid @enderror" required>
                                    <option value="">Pilih Jenis Sasaran</option>
                                    <option value="anak_sekolah" {{ old('jenis_sasaran') == 'anak_sekolah' ? 'selected' : '' }}>
                                        Anak Sekolah
                                    </option>
                                    <option value="3b" {{ old('jenis_sasaran') == '3b' ? 'selected' : '' }}>
                                        3B (Balita, Bumil, Busui)
                                    </option>
                                </select>
                                @error('jenis_sasaran')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Data Sasaran Dropdown -->
                            <div class="mb-3">
                                <label for="data_sasaran" class="form-label">Pilih dari Data Existing (Opsional)</label>
                                <select id="data_sasaran" class="form-select" disabled>
                                    <option value="">Pilih jenis sasaran terlebih dahulu</option>
                                </select>
                                <small class="text-muted">Pilih dari data yang sudah ada atau isi manual di bawah</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="nama_sekolah_lembaga" class="form-label">Nama Sekolah/Lembaga <span class="text-danger">*</span></label>
                                <input type="text" name="nama_sekolah_lembaga" id="nama_sekolah_lembaga" 
                                       class="form-control @error('nama_sekolah_lembaga') is-invalid @enderror"
                                       value="{{ old('nama_sekolah_lembaga') }}" 
                                       placeholder="Contoh: SDN Menteng 01 / Posyandu Melati"
                                       required>
                                @error('nama_sekolah_lembaga')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="alamat_tujuan" class="form-label">Alamat Tujuan <span class="text-danger">*</span></label>
                                <textarea name="alamat_tujuan" id="alamat_tujuan" rows="3"
                                          class="form-control @error('alamat_tujuan') is-invalid @enderror"
                                          placeholder="Alamat lengkap tujuan distribusi"
                                          required>{{ old('alamat_tujuan') }}</textarea>
                                @error('alamat_tujuan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="tanggal_distribusi" class="form-label">Tanggal Distribusi <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_distribusi" id="tanggal_distribusi" 
                                       class="form-control @error('tanggal_distribusi') is-invalid @enderror"
                                       value="{{ old('tanggal_distribusi', date('Y-m-d')) }}" 
                                       required>
                                @error('tanggal_distribusi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Menu & Distribusi -->
                        <div class="col-lg-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-utensils me-2"></i>Menu & Distribusi
                            </h6>

                            <!-- Menu Dropdown -->
                            <div class="mb-3">
                                <label for="menu_dropdown" class="form-label">Pilih Menu dari Daftar (Opsional)</label>
                                <select id="menu_dropdown" class="form-select">
                                    <option value="">-- Pilih Menu --</option>
                                    @foreach($menuList as $menu)
                                        <option value="{{ $menu->nama }}" data-komposisi="{{ json_encode($menu->komposisi) }}">
                                            {{ $menu->nama }} ({{ ucfirst(str_replace('_', ' ', $menu->jenis)) }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Pilih menu dari daftar atau isi manual di bawah</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="jenis_menu" class="form-label">Jenis Menu <span class="text-danger">*</span></label>
                                <input type="text" name="jenis_menu" id="jenis_menu" 
                                       class="form-control @error('jenis_menu') is-invalid @enderror"
                                       value="{{ old('jenis_menu') }}" 
                                       placeholder="Contoh: Nasi Ayam Sayur / Bubur Kacang Hijau"
                                       required>
                                @error('jenis_menu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Komposisi Menu (Read-only) -->
                            <div class="mb-3" id="komposisi_section" style="display: none;">
                                <label class="form-label">Komposisi Menu</label>
                                <div id="komposisi_display" class="form-control" style="background-color: #f8f9fa; height: auto; min-height: 60px;"></div>
                                <small class="text-muted">Komposisi menu yang dipilih dari daftar</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="jumlah_porsi_rencana" class="form-label">Jumlah Porsi <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="jumlah_porsi_rencana" id="jumlah_porsi_rencana" 
                                           class="form-control @error('jumlah_porsi_rencana') is-invalid @enderror"
                                           value="{{ old('jumlah_porsi_rencana') }}" 
                                           min="1" placeholder="0"
                                           required>
                                    <span class="input-group-text">porsi</span>
                                </div>
                                @error('jumlah_porsi_rencana')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="petugas_distribusi" class="form-label">Petugas Distribusi <span class="text-danger">*</span></label>
                                <input type="text" name="petugas_distribusi" id="petugas_distribusi" 
                                       class="form-control @error('petugas_distribusi') is-invalid @enderror"
                                       value="{{ old('petugas_distribusi') }}" 
                                       placeholder="Nama petugas/tim yang bertugas"
                                       required>
                                @error('petugas_distribusi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('distribusi.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Distribusi
                        </button>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Info Card -->
        <div class="card mt-4 border-info">
            <div class="card-body">
                <h6 class="text-info mb-3">
                    <i class="fas fa-info-circle me-2"></i>Informasi Penting
                </h6>
                <ul class="mb-0">
                    <li>Kode distribusi akan dibuat otomatis setelah data disimpan</li>
                    <li>Status awal distribusi adalah "Rencana"</li>
                    <li>Data dapat diubah selama belum ada penerimaan yang tercatat</li>
                    <li>Anda dapat memilih dari data sekolah/3B yang sudah ada atau mengisi manual</li>
                    <li>Menu dapat dipilih dari daftar menu aktif atau diisi manual</li>
                    <li>Setelah distribusi selesai, pihak penerima dapat menginput data penerimaan</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Data untuk dropdown
    const sekolahData = @json($sekolahList);
    const data3bData = @json($data3bList);

    // Dynamic behavior based on jenis_sasaran
    document.getElementById('jenis_sasaran').addEventListener('change', function(e) {
        const namaField = document.getElementById('nama_sekolah_lembaga');
        const alamatField = document.getElementById('alamat_tujuan');
        const dataSasaranDropdown = document.getElementById('data_sasaran');
        const jumlahPorsiField = document.getElementById('jumlah_porsi_rencana');
        
        // Clear existing values
        namaField.value = '';
        alamatField.value = '';
        jumlahPorsiField.value = '';
        
        // Clear dropdown
        dataSasaranDropdown.innerHTML = '<option value="">-- Pilih Data --</option>';
        
        if (e.target.value === 'anak_sekolah') {
            namaField.placeholder = 'Contoh: SDN Menteng 01';
            alamatField.placeholder = 'Alamat lengkap sekolah';
            
            dataSasaranDropdown.disabled = false;
            
            // Populate with sekolah data
            sekolahData.forEach(function(sekolah) {
                const option = document.createElement('option');
                option.value = JSON.stringify({
                    nama: sekolah.sasaran,
                    alamat: sekolah.alamat_sekolah,
                    jumlah: sekolah.jumlah_distribusi
                });
                option.textContent = sekolah.sasaran + ' - ' + sekolah.alamat_sekolah.substring(0, 50) + '...';
                dataSasaranDropdown.appendChild(option);
            });
            
        } else if (e.target.value === '3b') {
            namaField.placeholder = 'Contoh: Posyandu Melati RW 05';
            alamatField.placeholder = 'Alamat lengkap posyandu/lembaga';
            
            dataSasaranDropdown.disabled = false;
            
            // Populate with 3b data
            data3bData.forEach(function(data3b) {
                const option = document.createElement('option');
                option.value = JSON.stringify({
                    nama: data3b.sasaran,
                    alamat: data3b.alamat_3b,
                    jumlah: data3b.jumlah_distribusi
                });
                option.textContent = data3b.sasaran + ' - ' + data3b.alamat_3b.substring(0, 50) + '...';
                dataSasaranDropdown.appendChild(option);
            });
            
        } else {
            namaField.placeholder = 'Nama sekolah atau lembaga tujuan';
            alamatField.placeholder = 'Alamat lengkap tujuan distribusi';
            dataSasaranDropdown.disabled = true;
        }
    });

    // Handle data sasaran selection
    document.getElementById('data_sasaran').addEventListener('change', function(e) {
        if (e.target.value) {
            try {
                const selectedData = JSON.parse(e.target.value);
                document.getElementById('nama_sekolah_lembaga').value = selectedData.nama;
                document.getElementById('alamat_tujuan').value = selectedData.alamat;
                document.getElementById('jumlah_porsi_rencana').value = selectedData.jumlah;
            } catch (error) {
                console.error('Error parsing selected data:', error);
            }
        }
    });

    // Handle menu selection
    document.getElementById('menu_dropdown').addEventListener('change', function(e) {
        const jenisMenuField = document.getElementById('jenis_menu');
        const komposisiSection = document.getElementById('komposisi_section');
        const komposisiDisplay = document.getElementById('komposisi_display');
        
        if (e.target.value) {
            jenisMenuField.value = e.target.value;
            
            // Show komposisi if available
            const selectedOption = e.target.options[e.target.selectedIndex];
            const komposisi = selectedOption.getAttribute('data-komposisi');
            
            if (komposisi && komposisi !== 'null') {
                try {
                    const komposisiData = JSON.parse(komposisi);
                    let komposisiHtml = '';
                    
                    for (const [key, value] of Object.entries(komposisiData)) {
                        komposisiHtml += `<strong>${key}:</strong> ${value}<br>`;
                    }
                    
                    komposisiDisplay.innerHTML = komposisiHtml;
                    komposisiSection.style.display = 'block';
                } catch (error) {
                    komposisiSection.style.display = 'none';
                }
            } else {
                komposisiSection.style.display = 'none';
            }
        } else {
            jenisMenuField.value = '';
            komposisiSection.style.display = 'none';
        }
    });

    // Form validation
    document.getElementById('distribusiForm').addEventListener('submit', function(e) {
        const requiredFields = ['jenis_sasaran', 'nama_sekolah_lembaga', 'alamat_tujuan', 'tanggal_distribusi', 'jenis_menu', 'jumlah_porsi_rencana', 'petugas_distribusi'];
        let isValid = true;
        
        requiredFields.forEach(function(fieldName) {
            const field = document.getElementById(fieldName);
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Mohon lengkapi semua field yang wajib diisi');
        }
    });
</script>
@endpush