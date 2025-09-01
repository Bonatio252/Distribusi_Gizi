<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Distribusi Makanan Bergizi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        
        .header h2 {
            margin: 5px 0 0 0;
            font-size: 14px;
            color: #666;
        }
        
        .info {
            margin-bottom: 20px;
        }
        
        .info p {
            margin: 5px 0;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .table th,
        .table td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        
        .table th {
            background-color: #f5f5f5;
            font-weight: bold;
            text-align: center;
        }
        
        .table td {
            font-size: 11px;
        }
        
        .status {
            padding: 3px 8px;
            border-radius: 3px;
            color: white;
            font-size: 10px;
            font-weight: bold;
        }
        
        .status-rencana { background-color: #6c757d; }
        .status-dalam_perjalanan { background-color: #ffc107; color: black; }
        .status-selesai { background-color: #28a745; }
        
        .footer {
            margin-top: 30px;
            text-align: right;
        }
        
        .footer p {
            margin: 5px 0;
        }
        
        .summary {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        
        .summary-item {
            display: inline-block;
            margin-right: 30px;
            margin-bottom: 5px;
        }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DISTRIBUSI MAKANAN BERGIZI</h1>
        <h2>Project Gizi - Sistem Manajemen Distribusi</h2>
    </div>

    <div class="info">
        <p><strong>Periode Laporan:</strong> 
            @if($filters['tanggal_mulai'] && $filters['tanggal_akhir'])
                {{ \Carbon\Carbon::parse($filters['tanggal_mulai'])->format('d M Y') }} - {{ \Carbon\Carbon::parse($filters['tanggal_akhir'])->format('d M Y') }}
            @elseif($filters['tanggal_mulai'])
                Mulai {{ \Carbon\Carbon::parse($filters['tanggal_mulai'])->format('d M Y') }}
            @elseif($filters['tanggal_akhir'])
                Sampai {{ \Carbon\Carbon::parse($filters['tanggal_akhir'])->format('d M Y') }}
            @else
                Semua Data
            @endif
        </p>
        <p><strong>Jenis Sasaran:</strong> {{ $filters['jenis_sasaran'] ? ucfirst(str_replace('_', ' ', $filters['jenis_sasaran'])) : 'Semua' }}</p>
        <p><strong>Status:</strong> {{ $filters['status'] ? ucfirst(str_replace('_', ' ', $filters['status'])) : 'Semua' }}</p>
        <p><strong>Tanggal Cetak:</strong> {{ now()->format('d M Y H:i') }} WIB</p>
    </div>

    <div class="summary">
        <h3 style="margin-top: 0;">Ringkasan Data</h3>
        <div class="summary-item"><strong>Total Distribusi:</strong> {{ $distribusi->count() }}</div>
        <div class="summary-item"><strong>Total Porsi Rencana:</strong> {{ number_format($distribusi->sum('jumlah_porsi_rencana')) }}</div>
        <div class="summary-item"><strong>Total Porsi Aktual:</strong> {{ number_format($distribusi->sum('jumlah_porsi_aktual')) }}</div>
        <div class="summary-item"><strong>Selesai:</strong> {{ $distribusi->where('status', 'selesai')->count() }}</div>
        <div class="summary-item"><strong>Dalam Proses:</strong> {{ $distribusi->whereIn('status', ['rencana', 'dalam_perjalanan'])->count() }}</div>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">Kode Distribusi</th>
                <th width="10%">Tanggal</th>
                <th width="8%">Sasaran</th>
                <th width="20%">Tujuan</th>
                <th width="15%">Jenis Menu</th>
                <th width="8%">Porsi Rencana</th>
                <th width="8%">Porsi Aktual</th>
                <th width="10%">Petugas</th>
                <th width="8%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($distribusi as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->kode_distribusi }}</td>
                <td class="text-center">{{ $item->tanggal_distribusi->format('d/m/Y') }}</td>
                <td class="text-center">{{ ucfirst(str_replace('_', ' ', $item->jenis_sasaran)) }}</td>
                <td>
                    <strong>{{ $item->nama_sekolah_lembaga }}</strong><br>
                    <small>{{ Str::limit($item->alamat_tujuan, 50) }}</small>
                </td>
                <td>{{ $item->jenis_menu }}</td>
                <td class="text-center">{{ number_format($item->jumlah_porsi_rencana) }}</td>
                <td class="text-center">{{ $item->jumlah_porsi_aktual ? number_format($item->jumlah_porsi_aktual) : '-' }}</td>
                <td>{{ $item->petugas_distribusi }}</td>
                <td class="text-center">
                    <span class="status status-{{ $item->status }}">
                        {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="10" class="text-center">Tidak ada data distribusi</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($distribusi->count() > 0)
    <div class="summary">
        <h3 style="margin-top: 0;">Analisis Data</h3>
        @php
            $totalRencana = $distribusi->sum('jumlah_porsi_rencana');
            $totalAktual = $distribusi->sum('jumlah_porsi_aktual');
            $persentaseRealisasi = $totalRencana > 0 ? round(($totalAktual / $totalRencana) * 100, 2) : 0;
            
            $distribusiPerSasaran = $distribusi->groupBy('jenis_sasaran');
        @endphp
        
        <div class="summary-item"><strong>Persentase Realisasi:</strong> {{ $persentaseRealisasi }}%</div>
        <div class="summary-item"><strong>Selisih Porsi:</strong> {{ number_format($totalAktual - $totalRencana) }}</div>
        
        <h4>Distribusi per Jenis Sasaran:</h4>
        @foreach($distribusiPerSasaran as $sasaran => $items)
        <div class="summary-item">
            <strong>{{ ucfirst(str_replace('_', ' ', $sasaran)) }}:</strong> 
            {{ $items->count() }} distribusi ({{ number_format($items->sum('jumlah_porsi_rencana')) }} porsi)
        </div>
        @endforeach
    @endif

    <div class="footer">
        <p>{{ now()->format('d F Y') }}</p>
        <p style="margin-top: 50px;">
            <strong>(__________________)</strong><br>
            Administrator
        </p>
    </div>
</body>
</html>