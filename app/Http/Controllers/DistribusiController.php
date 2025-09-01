<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Distribusi;
use App\Models\PenerimaMBG;
use App\Models\DaftarMenu;
use App\Models\Sekolah;
use App\Models\Data3B;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\View;
use App\Exports\DistribusiExport;
use Maatwebsite\Excel\Facades\Excel;

class DistribusiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = Distribusi::with('penerimaMBG');

            // Filter berdasarkan tanggal
            if ($request->filled('tanggal_mulai') && $request->tanggal_mulai != '') {
                $query->whereDate('tanggal_distribusi', '>=', $request->tanggal_mulai);
            }
            
            if ($request->filled('tanggal_akhir') && $request->tanggal_akhir != '') {
                $query->whereDate('tanggal_distribusi', '<=', $request->tanggal_akhir);
            }

            // Filter berdasarkan jenis sasaran
            if ($request->filled('jenis_sasaran') && $request->jenis_sasaran != '') {
                $query->where('jenis_sasaran', $request->jenis_sasaran);
            }

            // Filter berdasarkan status
            if ($request->filled('status') && $request->status != '') {
                $query->where('status', $request->status);
            }

            // Search
            if ($request->filled('search') && $request->search != '') {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('kode_distribusi', 'like', "%{$search}%")
                      ->orWhere('nama_sekolah_lembaga', 'like', "%{$search}%")
                      ->orWhere('petugas_distribusi', 'like', "%{$search}%");
                });
            }

            $distribusi = $query->orderBy('tanggal_distribusi', 'desc')
                               ->paginate(15);

            // Tambah status badge untuk setiap item
            foreach ($distribusi as $item) {
                $item->status_badge = $item->status_badge;
                $item->can_be_edited = $item->canBeEdited();
                $item->can_be_deleted = $item->canBeDeleted();
            }

            // Statistik untuk dashboard mini
            $stats = [
                'total_hari_ini' => Distribusi::whereDate('tanggal_distribusi', today())->count(),
                'total_bulan_ini' => Distribusi::whereMonth('tanggal_distribusi', now()->month)
                                              ->whereYear('tanggal_distribusi', now()->year)
                                              ->count(),
                'total_porsi_bulan_ini' => Distribusi::whereMonth('tanggal_distribusi', now()->month)
                                                     ->whereYear('tanggal_distribusi', now()->year)
                                                     ->sum('jumlah_porsi_rencana') ?? 0,
                'pending_verifikasi' => PenerimaMBG::where('status_verifikasi', 'pending')->count(),
            ];

            // Preserve filter parameters for pagination
            $distribusi->appends($request->all());

            return view('distribusi.index', compact('distribusi', 'stats'));
            
        } catch (\Exception $e) {
            Log::error('Error in distribusi index', ['error' => $e->getMessage()]);
            
            return redirect()->route('dashboard')
                           ->with('error', 'Terjadi kesalahan saat memuat data distribusi: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            $menuList = DaftarMenu::where('status', 'active')
                                 ->orderBy('nama')
                                 ->get();

            $sekolahList = Sekolah::orderBy('sasaran')->get();
            $data3bList = Data3B::orderBy('sasaran')->get();

            return view('distribusi.create', compact('menuList', 'sekolahList', 'data3bList'));
            
        } catch (\Exception $e) {
            Log::error('Error in distribusi create', ['error' => $e->getMessage()]);
            
            return redirect()->route('distribusi.index')
                           ->with('error', 'Terjadi kesalahan saat memuat form: ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'jenis_sasaran' => 'required|in:anak_sekolah,3b',
                'nama_sekolah_lembaga' => 'required|string|max:255',
                'alamat_tujuan' => 'required|string',
                'tanggal_distribusi' => 'required|date',
                'jenis_menu' => 'required|string|max:255',
                'jumlah_porsi_rencana' => 'required|integer|min:1',
                'petugas_distribusi' => 'required|string|max:255',
            ]);

            // Generate kode distribusi otomatis (akan dihandle di model boot method)
            $validated['status'] = 'rencana';

            $distribusi = Distribusi::create($validated);

            return redirect()->route('distribusi.index')
                            ->with('success', "Data distribusi {$distribusi->kode_distribusi} berhasil ditambahkan.");
                            
        } catch (\Exception $e) {
            Log::error('Error storing distribusi', [
                'data' => $request->all(),
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $distribusi = Distribusi::with(['penerimaMBG.verifikator'])->findOrFail($id);
            
            return view('distribusi.show', compact('distribusi'));
            
        } catch (\Exception $e) {
            Log::error('Error showing distribusi', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->route('distribusi.index')
                           ->with('error', 'Data distribusi tidak ditemukan.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $distribusi = Distribusi::findOrFail($id);
            
            // Check apakah distribusi dapat diedit
            if (!$distribusi->canBeEdited()) {
                return redirect()->route('distribusi.show', $id)
                               ->with('error', 'Data distribusi tidak dapat diubah karena sudah ada data penerimaan atau status tidak memungkinkan.');
            }

            $menuList = DaftarMenu::where('status', 'active')
                                 ->orderBy('nama')
                                 ->get();

            $sekolahList = Sekolah::orderBy('sasaran')->get();
            $data3bList = Data3B::orderBy('sasaran')->get();

            return view('distribusi.edit', compact('distribusi', 'menuList', 'sekolahList', 'data3bList'));
            
        } catch (\Exception $e) {
            Log::error('Error editing distribusi', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->route('distribusi.index')
                           ->with('error', 'Data distribusi tidak ditemukan.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $distribusi = Distribusi::findOrFail($id);

            // Check apakah distribusi dapat diedit
            if (!$distribusi->canBeEdited()) {
                return redirect()->route('distribusi.show', $id)
                               ->with('error', 'Data distribusi tidak dapat diubah karena sudah ada data penerimaan atau status tidak memungkinkan.');
            }

            $validated = $request->validate([
                'jenis_sasaran' => 'required|in:anak_sekolah,3b',
                'nama_sekolah_lembaga' => 'required|string|max:255',
                'alamat_tujuan' => 'required|string',
                'tanggal_distribusi' => 'required|date',
                'jenis_menu' => 'required|string|max:255',
                'jumlah_porsi_rencana' => 'required|integer|min:1',
                'petugas_distribusi' => 'required|string|max:255',
                'status' => 'required|in:rencana,dalam_perjalanan,selesai',
            ]);

            $distribusi->update($validated);

            return redirect()->route('distribusi.index')
                            ->with('success', "Data distribusi {$distribusi->kode_distribusi} berhasil diperbarui.");
                            
        } catch (\Exception $e) {
            Log::error('Error updating distribusi', [
                'id' => $id,
                'data' => $request->all(),
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     * PERBAIKAN UTAMA: Lebih robust dan informatif
     */
    public function destroy($id)
    {
        try {
            $distribusi = Distribusi::findOrFail($id);
            $kode_distribusi = $distribusi->kode_distribusi;

            Log::info('Attempting to delete distribusi', [
                'id' => $id,
                'kode_distribusi' => $kode_distribusi,
                'status' => $distribusi->status
            ]);

            // Gunakan method canBeDeleted yang sudah diperbaiki
            if (!$distribusi->canBeDeleted()) {
                $reason = $distribusi->hasPenerimaan() ? 
                    'sudah ada data penerimaan' : 
                    'status tidak memungkinkan';
                    
                Log::warning('Delete blocked', [
                    'id' => $id,
                    'reason' => $reason
                ]);
                
                return redirect()->route('distribusi.index')
                               ->with('error', "Data distribusi tidak dapat dihapus karena {$reason}.");
            }

            // Coba hapus normal terlebih dahulu
            $deleted = $distribusi->delete();

            if ($deleted) {
                Log::info('Distribusi deleted successfully', [
                    'id' => $id,
                    'kode_distribusi' => $kode_distribusi
                ]);
                
                return redirect()->route('distribusi.index')
                               ->with('success', "Data distribusi {$kode_distribusi} berhasil dihapus.");
            } else {
                Log::warning('Delete returned false', ['id' => $id]);
                
                return redirect()->route('distribusi.index')
                               ->with('error', 'Gagal menghapus data distribusi.');
            }
                           
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('Database error when deleting distribusi', [
                'id' => $id,
                'error_code' => $e->getCode(),
                'error_message' => $e->getMessage()
            ]);
            
            // Handle foreign key constraint errors
            if (strpos($e->getMessage(), 'foreign key constraint') !== false || $e->getCode() === '23000') {
                return redirect()->route('distribusi.index')
                               ->with('error', 'Data distribusi tidak dapat dihapus karena masih memiliki relasi dengan data lain.');
            }
            
            return redirect()->route('distribusi.index')
                           ->with('error', 'Terjadi kesalahan database saat menghapus data.');
                           
        } catch (\Exception $e) {
            Log::error('General error when deleting distribusi', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('distribusi.index')
                           ->with('error', 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage());
        }
    }

    /**
     * Force delete distribusi (untuk admin)
     * Method tambahan jika diperlukan
     */
    public function forceDestroy($id)
    {
        try {
            $distribusi = Distribusi::findOrFail($id);
            $kode_distribusi = $distribusi->kode_distribusi;
            
            Log::info('Force deleting distribusi', [
                'id' => $id,
                'kode_distribusi' => $kode_distribusi
            ]);

            // Gunakan method forceDeleteWithRelations dari model
            $deleted = $distribusi->forceDeleteWithRelations();

            if ($deleted) {
                return redirect()->route('distribusi.index')
                               ->with('success', "Data distribusi {$kode_distribusi} berhasil dihapus paksa.");
            } else {
                return redirect()->route('distribusi.index')
                               ->with('error', 'Gagal menghapus data distribusi.');
            }
                           
        } catch (\Exception $e) {
            Log::error('Error force deleting distribusi', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->route('distribusi.index')
                           ->with('error', 'Terjadi kesalahan saat force delete: ' . $e->getMessage());
        }
    }

    /**
     * Update status distribusi
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            $distribusi = Distribusi::findOrFail($id);
            
            $validated = $request->validate([
                'status' => 'required|in:rencana,dalam_perjalanan,selesai',
            ]);

            $oldStatus = $distribusi->status;
            $distribusi->update($validated);
            
            Log::info('Status updated', [
                'id' => $id,
                'old_status' => $oldStatus,
                'new_status' => $validated['status']
            ]);

            return redirect()->back()
                            ->with('success', 'Status distribusi berhasil diperbarui.');
                            
        } catch (\Exception $e) {
            Log::error('Error updating status', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()
                           ->with('error', 'Terjadi kesalahan saat memperbarui status: ' . $e->getMessage());
        }
    }

    /**
     * Dashboard distribusi
     */
    public function dashboard()
    {
        try {
            $today = Carbon::today();

            $stats = [
                'distribusi_hari_ini' => Distribusi::whereDate('tanggal_distribusi', $today)->count(),
                'distribusi_bulan_ini' => Distribusi::whereMonth('tanggal_distribusi', $today->month)
                                                   ->whereYear('tanggal_distribusi', $today->year)
                                                   ->count(),
                'total_porsi_bulan_ini' => Distribusi::whereMonth('tanggal_distribusi', $today->month)
                                                    ->whereYear('tanggal_distribusi', $today->year)
                                                    ->sum('jumlah_porsi_rencana') ?? 0,
                'pending_penerimaan' => Distribusi::where('status', '!=', 'selesai')->count(),
            ];

            $distribusiHariIni = Distribusi::with('penerimaMBG')
                                         ->whereDate('tanggal_distribusi', $today)
                                         ->orderBy('created_at')
                                         ->get();

            $chartData = $this->getDistribusiChartData();

            return view('distribusi.dashboard', compact('stats', 'distribusiHariIni', 'chartData'));
            
        } catch (\Exception $e) {
            Log::error('Error in distribusi dashboard', ['error' => $e->getMessage()]);
            
            return redirect()->route('dashboard')
                           ->with('error', 'Terjadi kesalahan saat memuat dashboard distribusi.');
        }
    }

    /**
     * Generate chart data untuk dashboard (Data bulanan 12 bulan terakhir)
     */
    private function getDistribusiChartData()
    {
        try {
            $labels = [];
            $distribusiData = [];
            $porsiData = [];

            // Generate data 12 bulan terakhir
            for ($i = 11; $i >= 0; $i--) {
                $currentDate = Carbon::now()->subMonths($i);
                $month = $currentDate->month;
                $year = $currentDate->year;
                
                // Label bulan dalam bahasa Indonesia
                $monthNames = [
                    1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                    5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
                    9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
                ];
                
                $labels[] = $monthNames[$month] . ' ' . $year;
                
                // Hitung jumlah distribusi per bulan
                $distribusiCount = Distribusi::whereMonth('tanggal_distribusi', $month)
                                          ->whereYear('tanggal_distribusi', $year)
                                          ->count();
                
                // Hitung total porsi per bulan
                $porsiCount = Distribusi::whereMonth('tanggal_distribusi', $month)
                                      ->whereYear('tanggal_distribusi', $year)
                                      ->sum('jumlah_porsi_rencana') ?? 0;
                
                $distribusiData[] = $distribusiCount;
                $porsiData[] = $porsiCount;
            }

            return [
                'labels' => $labels,
                'distribusi' => $distribusiData,
                'porsi' => $porsiData,
            ];
            
        } catch (\Exception $e) {
            Log::error('Error generating chart data', ['error' => $e->getMessage()]);
            
            return [
                'labels' => [],
                'distribusi' => [],
                'porsi' => [],
            ];
        }
    }

    /**
     * Generate PDF Report untuk Distribusi
     */
    public function generatePDF(Request $request)
    {
        try {
            // Validasi input
            $request->validate([
                'bulan' => 'required|integer|min:1|max:12',
                'tahun' => 'required|integer|min:2020|max:' . (date('Y') + 1),
            ]);

            $bulan = $request->input('bulan');
            $tahun = $request->input('tahun');

            // Query data distribusi berdasarkan bulan dan tahun
            $query = Distribusi::whereMonth('tanggal_distribusi', $bulan)
                              ->whereYear('tanggal_distribusi', $tahun)
                              ->orderBy('tanggal_distribusi', 'asc');

            // Jika ada filter status selesai
            if ($request->filled('status_selesai_only') && $request->status_selesai_only == '1') {
                $query->where('status', 'selesai');
            }

            $distribusi = $query->get();

            // Data untuk PDF
            $data = [
                'distribusi' => $distribusi,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'nama_bulan' => [
                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 
                    4 => 'April', 5 => 'Mei', 6 => 'Juni',
                    7 => 'Juli', 8 => 'Agustus', 9 => 'September', 
                    10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                ][$bulan],
                'total_distribusi' => $distribusi->count(),
                'total_porsi' => $distribusi->sum('jumlah_porsi_rencana'),
                'tanggal_cetak' => Carbon::now()->format('d/m/Y H:i:s'),
            ];

            // Load view untuk PDF
            $pdf = Pdf::loadView('distribusi.pdf-report', $data);
            
            // Set paper size dan orientasi
            $pdf->setPaper('A4', 'landscape');
            
            // Set options
            $pdf->setOptions([
                'isHtml5ParserEnabled' => true,
                'isPhpEnabled' => true,
                'defaultFont' => 'Arial',
            ]);

            // Nama file
            $filename = 'Laporan_Distribusi_' . $data['nama_bulan'] . '_' . $tahun . '.pdf';

            // Return PDF download
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            Log::error('Error generating PDF', [
                'request' => $request->all(),
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()
                           ->with('error', 'Terjadi kesalahan saat generate PDF: ' . $e->getMessage());
        }
    }

    /**
     * Export Laporan Distribusi ke PDF dan Excel
     */
    public function exportPDF(Request $request)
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
            Log::error('Error exporting PDF: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat export PDF: ' . $e->getMessage());
        }
    }

    public function exportExcel(Request $request)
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

            $filename = 'Laporan_Distribusi_' . date('Y-m-d_H-i-s') . '.xlsx';
            return Excel::download(new DistribusiExport($distribusi, $filters), $filename);
            
        } catch (\Exception $e) {
            Log::error('Error exporting Excel: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat export Excel: ' . $e->getMessage());
        }
    }

    /**
     * Get data berdasarkan jenis sasaran (AJAX)
     */
    public function getDataBySasaran($jenis_sasaran)
    {
        try {
            if ($jenis_sasaran === 'anak_sekolah') {
                $data = Sekolah::select('id', 'sasaran as nama', 'alamat_sekolah as alamat', 'jumlah_distribusi')
                              ->orderBy('sasaran')
                              ->get();
            } else if ($jenis_sasaran === '3b') {
                $data = Data3B::select('id', 'sasaran as nama', 'alamat_3b as alamat', 'jumlah_distribusi')
                             ->orderBy('sasaran')
                             ->get();
            } else {
                return response()->json([
                    'success' => false, 
                    'message' => 'Jenis sasaran tidak valid'
                ]);
            }

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error getting data by sasaran', [
                'jenis_sasaran' => $jenis_sasaran,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Clear all filters
     */
    public function clearFilters()
    {
        return redirect()->route('distribusi.index');
    }

    /**
     * Bulk delete distribusi (method tambahan)
     */
    public function bulkDelete(Request $request)
    {
        try {
            $ids = $request->validate([
                'ids' => 'required|array|min:1',
                'ids.*' => 'integer|exists:distribusi,id'
            ])['ids'];

            $deleted = 0;
            $blocked = 0;
            $errors = [];

            DB::beginTransaction();

            foreach ($ids as $id) {
                try {
                    $distribusi = Distribusi::find($id);
                    
                    if (!$distribusi) {
                        continue;
                    }
                    
                    if (!$distribusi->canBeDeleted()) {
                        $blocked++;
                        continue;
                    }
                    
                    if ($distribusi->delete()) {
                        $deleted++;
                    }
                    
                } catch (\Exception $e) {
                    $errors[] = "ID {$id}: " . $e->getMessage();
                }
            }

            DB::commit();

            $message = "Berhasil menghapus {$deleted} data";
            if ($blocked > 0) {
                $message .= ", {$blocked} data diblokir karena memiliki relasi";
            }
            if (!empty($errors)) {
                $message .= ". Error: " . implode(', ', $errors);
            }

            return redirect()->route('distribusi.index')
                           ->with('success', $message);
                           
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error bulk deleting distribusi', [
                'ids' => $request->input('ids', []),
                'error' => $e->getMessage()
            ]);
            
            return redirect()->route('distribusi.index')
                           ->with('error', 'Terjadi kesalahan saat bulk delete: ' . $e->getMessage());
        }
    }

}