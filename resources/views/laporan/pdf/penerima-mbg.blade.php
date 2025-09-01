<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penerima MBG</title>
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
        
        .status-pending { background-color: #ffc107; color: black; }
        .status-terverifikasi { background-color: #28a745; }
        .status-ditolak { background-color: #dc3545; }
        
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
        <h1>LAPORAN PENERIMA MAKANAN BERGIZI (MBG)</h1>
        <h2>Project Gizi - Sistem Manajemen Penerimaan</h2>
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
        <p><strong>Status Verifikasi:</strong> {{ $filters['status_verifikasi'] ? ucfirst($filters['status_verifikasi']) : 'Semua' }}</p>
        <p><strong>Tanggal Cetak:</strong> {{ now()->format('d M Y H:i') }} WIB</p>
    </div>

    <div class="summary">
        <h3 style="margin-top: 0;">Ringkasan Data</h3>
        <div class="summary-item"><strong>Total Penerimaan:</strong> {{ $penerimaan->count() }}</div>
        <div class="summary-item"><strong>Terverifikasi:</strong> {{ $penerimaan->where('status_verifikasi', 'terverifikasi')->count() }}</div>
        <div class="summary-item"><strong>Pending:</strong> {{ $penerimaan->where('status_verifikasi', 'pending')->count() }}</div>
        <div class="summary-item"><strong>Ditolak:</strong> {{ $penerimaan->where('status_verifikasi', 'ditolak')->count() }}</div>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="12%">Kode Penerimaan</th>
                <th width="12%">Kode Distribusi</th>
                <th width="10%">Tanggal</th>
                <th width="15%">Penerima</th>
                <th width="12%">Jabatan</th>
                <th width="12%">Petugas</th>
                <th width="15%">Lokasi</th>
                <th width="8%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penerimaan as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->kode_penerimaan }}</td>
                <td>{{ $item->kode_distribusi }}</td>
                <td class="text-center">{{ $item->tanggal_penerimaan->format('d/m/Y') }}</td>
                <td>{{ $item->nama_penerima }}</td>
                <td>{{ $item->jabatan_penerima }}</td>
                <td>{{ $item->petugas_distribusi }}</td>
                <td>{{ Str::limit($item->lokasi_penerimaan, 30) }}</td>
                <td class="text-center">
                    <span class="status status-{{ $item->status_verifikasi }}">
                        {{ ucfirst($item->status_verifikasi) }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">Tidak ada data penerimaan</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($penerimaan->count() > 0)
    <div class="summary">
        <h3 style="margin-top: 0;">Statistik Penerimaan</h3>
        @php
            $totalPenerimaan = $penerimaan->count();
            $terverifikasi = $penerimaan->where('status_verifikasi', 'terverifikasi')->count();
            $pending = $penerimaan->where('status_verifikasi', 'pending')->count();
            $ditolak = $penerimaan->where('status_verifikasi', 'ditolak')->count();
            
            $persentaseVerifikasi = $totalPenerimaan > 0 ? round(($terverifikasi / $totalPenerimaan) * 100, 2) : 0;
            $persentasePending = $totalPenerimaan > 0 ? round(($pending / $totalPenerimaan) * 100, 2) : 0;
        @endphp
        
        <div class="summary-item"><strong>Persentase Terverifikasi:</strong> {{ $persentaseVerifikasi }}%</div>
        <div class="summary-item"><strong>Persentase Pending:</strong> {{ $persentasePending }}%</div>
        <div class="summary-item"><strong>Tingkat Penolakan:</strong> {{ $totalPenerimaan > 0 ? round(($ditolak / $totalPenerimaan) * 100, 2) : 0 }}%</div>
        
        <h4>Distribusi per Bulan:</h4>
        @php
            $penerimaanPerBulan = $penerimaan->groupBy(function($item) {
                return $item->tanggal_penerimaan->format('Y-m');
            });
        @endphp
        @foreach($penerimaanPerBulan as $bulan => $items)
        <div class="summary-item">
            <strong>{{ \Carbon\Carbon::parse($bulan)->format('M Y') }}:</strong> 
            {{ $items->count() }} penerimaan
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