<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Distribusi;
use App\Models\PenerimaMBG;
use App\Models\Sekolah;
use App\Models\Data3B;
use App\Models\DaftarMenu;
use App\Exports\DistribusiExport;
use App\Exports\PenerimaMBGExport;
use App\Exports\SekolahExport;
use App\Exports\Data3BExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class LaporanController extends Controller
{
    /**
     * Halaman utama laporan terpusat
     */
    public function index()
    {
        try {
            $stats = [
                'total_distribusi' => Distribusi::count(),
                'total_penerima' => PenerimaMBG::count(),
                'total_sekolah' => Sekolah::count(),
                'total_data_3b' => Data3B::count(),
                'total_menu' => DaftarMenu::count(),
                
                // Statistics this month
                'distribusi_bulan_ini' => Distribusi::whereMonth('created_at', Carbon::now()->month)
                                                   ->whereYear('created_at', Carbon::now()->year)
                                                   ->count(),
                'penerima_bulan_ini' => PenerimaMBG::whereMonth('created_at', Carbon::now()->month)
                                                  ->whereYear('created_at', Carbon::now()->year)
                                                  ->count(),
                'terverifikasi_bulan_ini' => PenerimaMBG::where('status_verifikasi', 'terverifikasi')
                                                       ->whereMonth('updated_at', Carbon::now()->month)
                                                       ->whereYear('updated_at', Carbon::now()->year)
                                                       ->count(),
                'pending_verifikasi' => PenerimaMBG::where('status_verifikasi', 'pending')->count(),
            ];

            return view('laporan.index', compact('stats'));
            
        } catch (\Exception $e) {
            Log::error('Error in laporan index: ' . $e->getMessage());
            return redirect()->route('dashboard')->with('error', 'Terjadi kesalahan saat memuat halaman laporan.');
        }
    }

    /**
     * Export Laporan Distribusi ke PDF
     */
    public function distribusiPDF(Request $request)
    {
        try {
            $query = Distribusi::with('penerimaMBG');
            $filters = [];

            // Apply filters
            if ($request->filled('tanggal_mulai')) {
                $query->whereDate('tanggal_distribusi', '>=', $request->tanggal_mulai);
                $filters['tanggal_mulai'] = $request->tanggal_mulai;
            }
            
            if ($request->filled('tanggal_akhir')) {
                $query->whereDate('tanggal_distribusi', '<=', $request->tanggal_akhir);
                $filters['tanggal_akhir'] = $request->tanggal_akhir;
            }

            if ($request->filled('jenis_sasaran')) {
                $query->where('jenis_sasaran', $request->jenis_sasaran);
                $filters['jenis_sasaran'] = $request->jenis_sasaran;
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
                $filters['status'] = $request->status;
            }

            $distribusi = $query->orderBy('tanggal_distribusi', 'desc')->get();

            $pdf = Pdf::loadView('laporan.pdf.distribusi', compact('distribusi', 'filters'));
            $pdf->setPaper('A4', 'landscape');

            $filename = 'Laporan_Distribusi_' . date('Y-m-d_H-i-s') . '.pdf';
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            Log::error('Error exporting Distribusi PDF: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat export PDF distribusi: ' . $e->getMessage());
        }
    }

    /**
     * Export Laporan Distribusi ke Excel
     */
    public function distribusiExcel(Request $request)
    {
        try {
            // Log start of export
            Log::info('Starting Distribusi Excel export');
            
            $query = Distribusi::with('penerimaMBG');
            $filters = [];

            // Apply filters
            if ($request->filled('tanggal_mulai')) {
                $query->whereDate('tanggal_distribusi', '>=', $request->tanggal_mulai);
                $filters['tanggal_mulai'] = $request->tanggal_mulai;
                Log::info('Applied tanggal_mulai filter: ' . $request->tanggal_mulai);
            }
            
            if ($request->filled('tanggal_akhir')) {
                $query->whereDate('tanggal_distribusi', '<=', $request->tanggal_akhir);
                $filters['tanggal_akhir'] = $request->tanggal_akhir;
                Log::info('Applied tanggal_akhir filter: ' . $request->tanggal_akhir);
            }

            if ($request->filled('jenis_sasaran')) {
                $query->where('jenis_sasaran', $request->jenis_sasaran);
                $filters['jenis_sasaran'] = $request->jenis_sasaran;
                Log::info('Applied jenis_sasaran filter: ' . $request->jenis_sasaran);
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
                $filters['status'] = $request->status;
                Log::info('Applied status filter: ' . $request->status);
            }

            $distribusi = $query->orderBy('tanggal_distribusi', 'desc')->get();
            Log::info('Found ' . $distribusi->count() . ' Distribusi records');

            // Check if data exists
            if ($distribusi->isEmpty()) {
                return redirect()->back()->with('error', 'Tidak ada data distribusi untuk diexport dengan filter yang dipilih.');
            }

            // Create export instance
            $export = new DistribusiExport($distribusi, $filters);
            Log::info('DistribusiExport instance created');

            $filename = 'Laporan_Distribusi_' . date('Y-m-d_H-i-s') . '.xlsx';
            Log::info('Attempting Excel download with filename: ' . $filename);

            // Direct PhpSpreadsheet approach as fallback
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Laporan Distribusi');
            
            // Add headers
            $headers = $export->headings();
            $sheet->fromArray($headers, null, 'A1');
            
            // Add data
            $data = [];
            foreach ($export->collection() as $item) {
                $data[] = $export->map($item);
            }
            $sheet->fromArray($data, null, 'A2');
            
            // Style header
            $headerStyle = [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'color' => ['rgb' => '4472C4']],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
            ];
            $sheet->getStyle('A1:' . chr(65 + count($headers) - 1) . '1')->applyFromArray($headerStyle);
            
            // Auto-size columns with specific widths
            $columnWidths = [
                'A' => 5,   // No
                'B' => 20,  // Kode Distribusi  
                'C' => 12,  // Tanggal
                'D' => 15,  // Jenis Sasaran
                'E' => 25,  // Nama Sekolah
                'F' => 30,  // Alamat
                'G' => 20,  // Jenis Menu
                'H' => 12,  // Porsi Rencana
                'I' => 12,  // Porsi Aktual
                'J' => 20,  // Petugas
                'K' => 12,  // Status
                'L' => 25,  // Catatan
                'M' => 15,  // Created
                'N' => 15   // Updated
            ];
            
            foreach ($columnWidths as $col => $width) {
                $sheet->getColumnDimension($col)->setWidth($width);
            }
            
            Log::info('Spreadsheet created, preparing download');
            
            // Create temporary file
            $tempFile = tempnam(sys_get_temp_dir(), 'distribusi_export_') . '.xlsx';
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save($tempFile);
            
            Log::info('File saved to: ' . $tempFile);
            
            // Return download response
            return response()->download($tempFile, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])->deleteFileAfterSend(true);
            
        } catch (\PhpOffice\PhpSpreadsheet\Exception $e) {
            Log::error('PhpSpreadsheet error in Distribusi Excel export: ' . $e->getMessage());
            Log::error('File: ' . $e->getFile() . ':' . $e->getLine());
            return redirect()->back()->with('error', 'Error dalam pembuatan file Excel: ' . $e->getMessage());
        } catch (\Exception $e) {
            Log::error('General error in Distribusi Excel export: ' . $e->getMessage());
            Log::error('File: ' . $e->getFile() . ':' . $e->getLine());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat export Excel distribusi: ' . $e->getMessage());
        }
    }

    /**
     * Export Laporan Penerima MBG ke PDF
     */
    public function penerimaPDF(Request $request)
    {
        try {
            $query = PenerimaMBG::with(['distribusi', 'verifikator']);
            $filters = [];

            // Apply filters
            if ($request->filled('tanggal_mulai')) {
                $query->whereDate('tanggal_penerimaan', '>=', $request->tanggal_mulai);
                $filters['tanggal_mulai'] = $request->tanggal_mulai;
            }
            
            if ($request->filled('tanggal_akhir')) {
                $query->whereDate('tanggal_penerimaan', '<=', $request->tanggal_akhir);
                $filters['tanggal_akhir'] = $request->tanggal_akhir;
            }

            if ($request->filled('status_verifikasi')) {
                $query->where('status_verifikasi', $request->status_verifikasi);
                $filters['status_verifikasi'] = $request->status_verifikasi;
            }

            $penerimaan = $query->orderBy('tanggal_penerimaan', 'desc')->get();

            $pdf = Pdf::loadView('laporan.pdf.penerima-mbg', compact('penerimaan', 'filters'));
            $pdf->setPaper('A4', 'landscape');

            $filename = 'Laporan_Penerima_MBG_' . date('Y-m-d_H-i-s') . '.pdf';
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            Log::error('Error exporting Penerima PDF: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat export PDF penerima: ' . $e->getMessage());
        }
    }

    /**
     * Export Laporan Penerima MBG ke Excel
     */
    public function penerimaExcel(Request $request)
    {
        try {
            // Log start of export
            Log::info('Starting Penerima MBG Excel export');
            
            $query = PenerimaMBG::with(['distribusi', 'verifikator']);
            $filters = [];

            // Apply filters
            if ($request->filled('tanggal_mulai')) {
                $query->whereDate('tanggal_penerimaan', '>=', $request->tanggal_mulai);
                $filters['tanggal_mulai'] = $request->tanggal_mulai;
                Log::info('Applied tanggal_mulai filter: ' . $request->tanggal_mulai);
            }
            
            if ($request->filled('tanggal_akhir')) {
                $query->whereDate('tanggal_penerimaan', '<=', $request->tanggal_akhir);
                $filters['tanggal_akhir'] = $request->tanggal_akhir;
                Log::info('Applied tanggal_akhir filter: ' . $request->tanggal_akhir);
            }

            if ($request->filled('status_verifikasi')) {
                $query->where('status_verifikasi', $request->status_verifikasi);
                $filters['status_verifikasi'] = $request->status_verifikasi;
                Log::info('Applied status_verifikasi filter: ' . $request->status_verifikasi);
            }

            $penerimaan = $query->orderBy('tanggal_penerimaan', 'desc')->get();
            Log::info('Found ' . $penerimaan->count() . ' Penerima MBG records');

            // Check if data exists
            if ($penerimaan->isEmpty()) {
                return redirect()->back()->with('error', 'Tidak ada data penerima MBG untuk diexport dengan filter yang dipilih.');
            }

            // Create export instance
            $export = new PenerimaMBGExport($penerimaan, $filters);
            Log::info('PenerimaMBGExport instance created');

            $filename = 'Laporan_Penerima_MBG_' . date('Y-m-d_H-i-s') . '.xlsx';
            Log::info('Attempting Excel download with filename: ' . $filename);

            // Direct PhpSpreadsheet approach as fallback
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Laporan Penerima MBG');
            
            // Add headers
            $headers = $export->headings();
            $sheet->fromArray($headers, null, 'A1');
            
            // Add data
            $data = [];
            foreach ($export->collection() as $item) {
                $data[] = $export->map($item);
            }
            $sheet->fromArray($data, null, 'A2');
            
            // Style header
            $headerStyle = [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'color' => ['rgb' => '28a745']],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
            ];
            $sheet->getStyle('A1:' . chr(65 + count($headers) - 1) . '1')->applyFromArray($headerStyle);
            
            // Auto-size columns with specific widths
            $columnWidths = [
                'A' => 5,   // No
                'B' => 18,  // Kode Penerimaan  
                'C' => 18,  // Kode Distribusi
                'D' => 20,  // Nama Penerima
                'E' => 15,  // Jabatan
                'F' => 18,  // Petugas
                'G' => 12,  // Tanggal
                'H' => 10,  // Waktu
                'I' => 25,  // Lokasi
                'J' => 12,  // Status
                'K' => 25,  // Keterangan
                'L' => 15,  // Verifikator
                'M' => 15,  // Tgl Verifikasi
                'N' => 25,  // Catatan
                'O' => 8,   // Ada Foto
                'P' => 15   // Created
            ];
            
            foreach ($columnWidths as $col => $width) {
                $sheet->getColumnDimension($col)->setWidth($width);
            }
            
            Log::info('Spreadsheet created, preparing download');
            
            // Create temporary file
            $tempFile = tempnam(sys_get_temp_dir(), 'penerima_mbg_export_') . '.xlsx';
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save($tempFile);
            
            Log::info('File saved to: ' . $tempFile);
            
            // Return download response
            return response()->download($tempFile, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])->deleteFileAfterSend(true);
            
        } catch (\PhpOffice\PhpSpreadsheet\Exception $e) {
            Log::error('PhpSpreadsheet error in Penerima MBG Excel export: ' . $e->getMessage());
            Log::error('File: ' . $e->getFile() . ':' . $e->getLine());
            return redirect()->back()->with('error', 'Error dalam pembuatan file Excel: ' . $e->getMessage());
        } catch (\Exception $e) {
            Log::error('General error in Penerima MBG Excel export: ' . $e->getMessage());
            Log::error('File: ' . $e->getFile() . ':' . $e->getLine());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat export Excel penerima MBG: ' . $e->getMessage());
        }
    }

    /**
     * Export Data Sekolah ke Excel
     */
    public function sekolahExcel()
    {
        try {
            // Log start of export
            Log::info('Starting Sekolah Excel export');
            
            $sekolah = Sekolah::orderBy('created_at', 'desc')->get();
            Log::info('Found ' . $sekolah->count() . ' Sekolah records');
            
            // Check if data exists
            if ($sekolah->isEmpty()) {
                return redirect()->back()->with('error', 'Tidak ada data sekolah untuk diexport.');
            }
            
            // Create export instance
            $export = new SekolahExport($sekolah);
            Log::info('SekolahExport instance created');
            
            $filename = 'Laporan_Data_Sekolah_' . date('Y-m-d_H-i-s') . '.xlsx';
            Log::info('Attempting Excel download with filename: ' . $filename);
            
            // Direct PhpSpreadsheet approach as fallback
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Data Sekolah');
            
            // Add headers
            $headers = $export->headings();
            $sheet->fromArray($headers, null, 'A1');
            
            // Add data
            $data = [];
            foreach ($export->collection() as $item) {
                $data[] = $export->map($item);
            }
            $sheet->fromArray($data, null, 'A2');
            
            // Style header
            $headerStyle = [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'color' => ['rgb' => '17a2b8']],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
            ];
            $sheet->getStyle('A1:' . chr(65 + count($headers) - 1) . '1')->applyFromArray($headerStyle);
            
            // Auto-size columns
            foreach (range('A', chr(65 + count($headers) - 1)) as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
            
            Log::info('Spreadsheet created, preparing download');
            
            // Create temporary file
            $tempFile = tempnam(sys_get_temp_dir(), 'sekolah_export_') . '.xlsx';
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save($tempFile);
            
            Log::info('File saved to: ' . $tempFile);
            
            // Return download response
            return response()->download($tempFile, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])->deleteFileAfterSend(true);
            
        } catch (\PhpOffice\PhpSpreadsheet\Exception $e) {
            Log::error('PhpSpreadsheet error in Sekolah Excel export: ' . $e->getMessage());
            Log::error('File: ' . $e->getFile() . ':' . $e->getLine());
            return redirect()->back()->with('error', 'Error dalam pembuatan file Excel: ' . $e->getMessage());
        } catch (\Maatwebsite\Excel\Exceptions\LaravelExcelException $e) {
            Log::error('Laravel Excel error in Sekolah Excel export: ' . $e->getMessage());
            Log::error('File: ' . $e->getFile() . ':' . $e->getLine());
            return redirect()->back()->with('error', 'Error dalam export Excel: ' . $e->getMessage());
        } catch (\Exception $e) {
            Log::error('General error in Sekolah Excel export: ' . $e->getMessage());
            Log::error('File: ' . $e->getFile() . ':' . $e->getLine());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat export Excel sekolah: ' . $e->getMessage());
        }
    }

    /**
     * Export Data 3B ke Excel
     */
    public function data3bExcel()
    {
        try {
            // Log start of export
            Log::info('Starting Data3B Excel export');
            
            $data3b = Data3B::orderBy('created_at', 'desc')->get();
            Log::info('Found ' . $data3b->count() . ' Data3B records');
            
            // Check if data exists
            if ($data3b->isEmpty()) {
                return redirect()->back()->with('error', 'Tidak ada data 3B untuk diexport.');
            }
            
            // Create export instance
            $export = new Data3BExport($data3b);
            Log::info('Data3BExport instance created');
            
            $filename = 'Laporan_Data_3B_' . date('Y-m-d_H-i-s') . '.xlsx';
            Log::info('Attempting Excel download with filename: ' . $filename);
            
            // Direct PhpSpreadsheet approach as fallback
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Data 3B');
            
            // Add headers
            $headers = $export->headings();
            $sheet->fromArray($headers, null, 'A1');
            
            // Add data
            $data = [];
            foreach ($export->collection() as $item) {
                $data[] = $export->map($item);
            }
            $sheet->fromArray($data, null, 'A2');
            
            // Style header
            $headerStyle = [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'color' => ['rgb' => 'fd7e14']],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
            ];
            $sheet->getStyle('A1:' . chr(65 + count($headers) - 1) . '1')->applyFromArray($headerStyle);
            
            // Auto-size columns
            foreach (range('A', chr(65 + count($headers) - 1)) as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
            
            Log::info('Spreadsheet created, preparing download');
            
            // Create temporary file
            $tempFile = tempnam(sys_get_temp_dir(), 'data3b_export_') . '.xlsx';
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save($tempFile);
            
            Log::info('File saved to: ' . $tempFile);
            
            // Return download response
            return response()->download($tempFile, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])->deleteFileAfterSend(true);
            
        } catch (\PhpOffice\PhpSpreadsheet\Exception $e) {
            Log::error('PhpSpreadsheet error in Data3B Excel export: ' . $e->getMessage());
            Log::error('File: ' . $e->getFile() . ':' . $e->getLine());
            return redirect()->back()->with('error', 'Error dalam pembuatan file Excel: ' . $e->getMessage());
        } catch (\Maatwebsite\Excel\Exceptions\LaravelExcelException $e) {
            Log::error('Laravel Excel error in Data3B Excel export: ' . $e->getMessage());
            Log::error('File: ' . $e->getFile() . ':' . $e->getLine());
            return redirect()->back()->with('error', 'Error dalam export Excel: ' . $e->getMessage());
        } catch (\Exception $e) {
            Log::error('General error in Data3B Excel export: ' . $e->getMessage());
            Log::error('File: ' . $e->getFile() . ':' . $e->getLine());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat export Excel Data 3B: ' . $e->getMessage());
        }
    }

}