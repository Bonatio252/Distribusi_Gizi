<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Distribusi {{ $nama_bulan }} {{ $tahun }}</title>
    <style>
        /* Reset CSS */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
            background: #fff;
        }

        /* Header Styles */
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px 0;
            border-bottom: 3px solid #667eea;
        }

        .header h1 {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .header h2 {
            font-size: 14px;
            color: #667eea;
            margin-bottom: 3px;
        }

        .header p {
            font-size: 11px;
            color: #666;
        }

        /* Info Section */
        .info-section {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .info-left, .info-right {
            display: table-cell;
            vertical-align: top;
            width: 50%;
        }

        .info-item {
            margin-bottom: 8px;
            font-size: 11px;
        }

        .info-label {
            font-weight: bold;
            color: #2c3e50;
            display: inline-block;
            width: 120px;
        }

        .info-value {
            color: #495057;
        }

        /* Table Styles */
        .table-container {
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 10px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px 6px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #495057;
            text-align: center;
            font-size: 10px;
        }

        /* Column widths */
        .col-no { width: 4%; text-align: center; }
        .col-kode { width: 12%; }
        .col-tanggal { width: 9%; text-align: center; }
        .col-sasaran { width: 10%; text-align: center; }
        .col-tujuan { width: 20%; }
        .col-menu { width: 12%; text-align: center; }
        .col-porsi { width: 7%; text-align: center; }
        .col-status { width: 10%; text-align: center; }
        .col-petugas { width: 16%; }

        /* Row Styles */
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tbody tr:hover {
            background-color: #f1f3f4;
        }

        /* Status Badge */
        .status-badge {
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
            text-align: center;
            display: inline-block;
            min-width: 60px;
        }

        .status-rencana {
            background-color: #e9ecef;
            color: #495057;
        }

        .status-dalam-perjalanan {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-selesai {
            background-color: #d1edff;
            color: #0c63e4;
        }

        /* Sasaran Badge */
        .sasaran-badge {
            padding: 2px 6px;
            border-radius: 8px;
            font-size: 9px;
            font-weight: bold;
            text-align: center;
            display: inline-block;
        }

        .sasaran-anak {
            background-color: #e3f2fd;
            color: #1565c0;
        }

        .sasaran-3b {
            background-color: #fce4ec;
            color: #c2185b;
        }

        /* Summary Section */
        .summary {
            margin-top: 30px;
            padding: 15px;
            background-color: #f8f9fa;
            border-left: 4px solid #667eea;
        }

        .summary h3 {
            font-size: 12px;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .summary-grid {
            display: table;
            width: 100%;
        }

        .summary-item {
            display: table-cell;
            text-align: center;
            padding: 0 15px;
        }

        .summary-number {
            font-size: 16px;
            font-weight: bold;
            color: #667eea;
            display: block;
        }

        .summary-label {
            font-size: 10px;
            color: #6c757d;
            margin-top: 3px;
        }

        /* Footer */
        .footer {
            margin-top: 40px;
            text-align: right;
            font-size: 10px;
            color: #6c757d;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #6c757d;
        }

        .empty-state h3 {
            font-size: 14px;
            margin-bottom: 10px;
            color: #495057;
        }

        /* Page Break */
        @media print {
            .page-break {
                page-break-before: always;
            }
        }

        /* Responsive adjustments for PDF */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .text-small { font-size: 9px; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>LAPORAN DISTRIBUSI MAKANAN BERGIZI</h1>
        <h2>Periode: {{ $nama_bulan }} {{ $tahun }}</h2>
        <p>Dicetak pada: {{ $tanggal_cetak }}</p>
    </div>

    <!-- Info Section -->
    <div class="info-section">
        <div class="info-left">
            <div class="info-item">
                <span class="info-label">Periode Laporan:</span>
                <span class="info-value">{{ $nama_bulan }} {{ $tahun }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Total Distribusi:</span>
                <span class="info-value">{{ number_format($total_distribusi) }} kegiatan</span>
            </div>
        </div>
        <div class="info-right">
            <div class="info-item">
                <span class="info-label">Total Porsi:</span>
                <span class="info-value">{{ number_format($total_porsi) }} porsi</span>
            </div>
            <div class="info-item">
                <span class="info-label">Tanggal Cetak:</span>
                <span class="info-value">{{ $tanggal_cetak }}</span>
            </div>
        </div>
    </div>

    <!-- Table Container -->
    <div class="table-container">
        @if($distribusi->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th class="col-kode">Kode Distribusi</th>
                        <th class="col-tanggal">Tanggal</th>
                        <th class="col-sasaran">Jenis Sasaran</th>
                        <th class="col-tujuan">Tujuan</th>
                        <th class="col-menu">Menu</th>
                        <th class="col-porsi">Porsi</th>
                        <th class="col-status">Status</th>
                        <th class="col-petugas">Petugas Distribusi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($distribusi as $index => $item)
                        <tr>
                            <td class="col-no text-center">{{ $index + 1 }}</td>
                            <td class="col-kode font-bold">{{ $item->kode_distribusi ?? '-' }}</td>
                            <td class="col-tanggal text-center">
                                {{ $item->tanggal_distribusi ? \Carbon\Carbon::parse($item->tanggal_distribusi)->format('d/m/Y') : '-' }}
                            </td>
                            <td class="col-sasaran text-center">
                                @if(($item->jenis_sasaran ?? '') == 'anak_sekolah')
                                    <span class="sasaran-badge sasaran-anak">Anak Sekolah</span>
                                @else
                                    <span class="sasaran-badge sasaran-3b">3B</span>
                                @endif
                            </td>
                            <td class="col-tujuan">
                                <div class="font-bold">{{ $item->nama_sekolah_lembaga ?? '-' }}</div>
                                <div class="text-small" style="color: #6c757d; margin-top: 2px;">
                                    {{ Str::limit($item->alamat_tujuan ?? '-', 40) }}
                                </div>
                            </td>
                            <td class="col-menu text-center">{{ $item->jenis_menu ?? '-' }}</td>
                            <td class="col-porsi text-center font-bold">{{ number_format($item->jumlah_porsi_rencana ?? 0) }}</td>
                            <td class="col-status text-center">
                                @php
                                    $statusClass = 'status-rencana';
                                    $statusText = 'Rencana';
                                    
                                    switch($item->status ?? 'rencana') {
                                        case 'dalam_perjalanan':
                                            $statusClass = 'status-dalam-perjalanan';
                                            $statusText = 'Dalam Perjalanan';
                                            break;
                                        case 'selesai':
                                            $statusClass = 'status-selesai';
                                            $statusText = 'Selesai';
                                            break;
                                    }
                                @endphp
                                <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                            </td>
                            <td class="col-petugas">{{ $item->petugas_distribusi ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">
                <h3>Tidak Ada Data Distribusi</h3>
                <p>Tidak ada data distribusi untuk periode {{ $nama_bulan }} {{ $tahun }}</p>
            </div>
        @endif
    </div>

    <!-- Summary Section -->
    @if($distribusi->count() > 0)
        <div class="summary">
            <h3>Ringkasan Laporan</h3>
            <div class="summary-grid">
                <div class="summary-item">
                    <span class="summary-number">{{ number_format($total_distribusi) }}</span>
                    <div class="summary-label">Total Kegiatan Distribusi</div>
                </div>
                <div class="summary-item">
                    <span class="summary-number">{{ number_format($total_porsi) }}</span>
                    <div class="summary-label">Total Porsi Disalurkan</div>
                </div>
                <div class="summary-item">
                    <span class="summary-number">{{ number_format($distribusi->where('status', 'selesai')->count()) }}</span>
                    <div class="summary-label">Distribusi Selesai</div>
                </div>
                <div class="summary-item">
                    <span class="summary-number">{{ number_format($distribusi->where('jenis_sasaran', 'anak_sekolah')->count()) }}</span>
                    <div class="summary-label">Distribusi Anak Sekolah</div>
                </div>
                <div class="summary-item">
                    <span class="summary-number">{{ number_format($distribusi->where('jenis_sasaran', '3b')->count()) }}</span>
                    <div class="summary-label">Distribusi 3B</div>
                </div>
            </div>
        </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p>Laporan ini dicetak secara otomatis dari sistem pada {{ $tanggal_cetak }}</p>
        <p>© {{ date('Y') }} - Sistem Distribusi Makanan Bergizi</p>
    </div>
</body>
</html>