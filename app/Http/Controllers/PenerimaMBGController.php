<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PenerimaMBG;
use App\Models\Distribusi;
use Carbon\Carbon;
use App\Exports\PenerimaMBGExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class PenerimaMBGController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PenerimaMBG::with(['distribusi', 'verifikator']);

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_penerimaan', '>=', $request->tanggal_mulai);
        }
        
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_penerimaan', '<=', $request->tanggal_akhir);
        }

        // Filter berdasarkan status verifikasi
        if ($request->filled('status_verifikasi')) {
            $query->where('status_verifikasi', $request->status_verifikasi);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_penerimaan', 'like', "%{$search}%")
                  ->orWhere('kode_distribusi', 'like', "%{$search}%")
                  ->orWhere('nama_penerima', 'like', "%{$search}%")
                  ->orWhereHas('distribusi', function($sub) use ($search) {
                      $sub->where('nama_sekolah_lembaga', 'like', "%{$search}%");
                  });
            });
        }

        $penerimaan = $query->orderBy('tanggal_penerimaan', 'desc')
                           ->orderBy('waktu_penerimaan', 'desc')
                           ->paginate(15);

        // Statistik untuk dashboard mini
        $stats = [
            'total_hari_ini' => PenerimaMBG::whereDate('tanggal_penerimaan', today())->count(),
            'total_bulan_ini' => PenerimaMBG::thisMonth()->count(),
            'pending_verifikasi' => PenerimaMBG::pendingVerifikasi()->count(),
        ];

        return view('penerima-mbg.index', compact('penerimaan', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        // Ambil daftar distribusi yang belum ada penerimaannya atau yang statusnya selesai
        $distribusiList = Distribusi::where(function($q) {
            $q->whereDoesntHave('penerimaMBG')
              ->orWhere('status', 'selesai');
        })
        ->orderBy('tanggal_distribusi', 'desc')
        ->get();

        // Jika ada kode_distribusi dari parameter
        $selectedDistribusi = null;
        if ($request->filled('kode_distribusi')) {
            $selectedDistribusi = Distribusi::where('kode_distribusi', $request->kode_distribusi)->first();
        }

        return view('penerima-mbg.create', compact('distribusiList', 'selectedDistribusi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_distribusi' => 'required|exists:distribusi,kode_distribusi',
            'nama_penerima' => 'required|string|max:255',
            'jabatan_penerima' => 'required|string|max:255',
            'petugas_distribusi' => 'required|string|max:255',
            'tanggal_penerimaan' => 'required|date|before_or_equal:today',
            'waktu_penerimaan' => 'required|date_format:H:i',
            'lokasi_penerimaan' => 'required|string',
            'foto_penerimaan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'catatan_penerima' => 'nullable|string',
        ]);

        // Gabungkan tanggal dan waktu
        $waktuPenerimaan = Carbon::createFromFormat('Y-m-d H:i', 
            $validated['tanggal_penerimaan'] . ' ' . $validated['waktu_penerimaan']
        );
        
        $validated['waktu_penerimaan'] = $waktuPenerimaan;

        // Buat record penerimaan
        $penerimaan = PenerimaMBG::create($validated);

        // Handle upload foto jika ada
        if ($request->hasFile('foto_penerimaan')) {
            $penerimaan->setFotoPenerimaan($request->file('foto_penerimaan'));
        }

        // Update status distribusi menjadi selesai
        $distribusi = Distribusi::where('kode_distribusi', $validated['kode_distribusi'])->first();
        if ($distribusi) {
            $distribusi->update(['status' => 'selesai']);
        }

        return redirect()->route('penerima-mbg.index')
                        ->with('success', 'Data penerimaan MBG berhasil ditambahkan dan menunggu verifikasi.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $penerimaan = PenerimaMBG::with(['distribusi', 'verifikator'])->findOrFail($id);
        
        return view('penerima-mbg.show', compact('penerimaan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $penerimaan = PenerimaMBG::with('distribusi')->findOrFail($id);
        
        // Gunakan method dari model untuk cek apakah bisa diedit
        if (!$penerimaan->canBeEdited()) {
            return redirect()->route('penerima-mbg.show', $id)
                           ->with('error', 'Data penerimaan yang sudah terverifikasi tidak dapat diubah.');
        }

        return view('penerima-mbg.edit', compact('penerimaan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $penerimaan = PenerimaMBG::findOrFail($id);

        // Gunakan method dari model untuk cek apakah bisa diedit
        if (!$penerimaan->canBeEdited()) {
            return redirect()->route('penerima-mbg.show', $id)
                           ->with('error', 'Data penerimaan yang sudah terverifikasi tidak dapat diubah.');
        }

        $validated = $request->validate([
            'nama_penerima' => 'required|string|max:255',
            'jabatan_penerima' => 'required|string|max:255',
            'petugas_distribusi' => 'required|string|max:255',
            'tanggal_penerimaan' => 'required|date|before_or_equal:today',
            'waktu_penerimaan' => 'required|date_format:H:i',
            'lokasi_penerimaan' => 'required|string',
            'foto_penerimaan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'catatan_penerima' => 'nullable|string',
        ]);

        // Gabungkan tanggal dan waktu
        $waktuPenerimaan = Carbon::createFromFormat('Y-m-d H:i', 
            $validated['tanggal_penerimaan'] . ' ' . $validated['waktu_penerimaan']
        );
        
        $validated['waktu_penerimaan'] = $waktuPenerimaan;

        // Reset status verifikasi ke pending jika ada perubahan data penting
        $validated['status_verifikasi'] = 'pending';
        $validated['verified_by'] = null;
        $validated['verified_at'] = null;
        $validated['keterangan_verifikasi'] = null;

        // Update data
        $penerimaan->update($validated);

        // Handle upload foto jika ada
        if ($request->hasFile('foto_penerimaan')) {
            $penerimaan->setFotoPenerimaan($request->file('foto_penerimaan'));
        }

        return redirect()->route('penerima-mbg.index')
                        ->with('success', 'Data penerimaan MBG berhasil diperbarui dan status verifikasi direset ke pending.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $penerimaan = PenerimaMBG::findOrFail($id);

        // Gunakan method dari model untuk cek apakah bisa dihapus
        if (!$penerimaan->canBeDeleted()) {
            return redirect()->route('penerima-mbg.index')
                           ->with('error', 'Data penerimaan yang sudah terverifikasi tidak dapat dihapus.');
        }

        // Hapus foto jika ada
        if ($penerimaan->hasFoto()) {
            $penerimaan->deleteFotoLama();
        }

        // Update status distribusi kembali ke dalam_perjalanan jika perlu
        if ($penerimaan->distribusi) {
            $penerimaan->distribusi->update(['status' => 'dalam_perjalanan']);
        }

        $penerimaan->delete();

        return redirect()->route('penerima-mbg.index')
                        ->with('success', 'Data penerimaan MBG berhasil dihapus.');
    }

    /**
     * Verifikasi data penerimaan
     */
    public function verifikasi(Request $request, $id)
    {
        try {
            $penerimaan = PenerimaMBG::findOrFail($id);

            $validated = $request->validate([
                'status_verifikasi' => 'required|in:terverifikasi,ditolak,pending',
                'keterangan_verifikasi' => 'required_if:status_verifikasi,ditolak|nullable|string',
            ]);
            
            // Dapatkan admin ID dengan fallback yang aman
            $adminId = auth()->id();
            
            // Jika tidak ada user yang login, gunakan default admin (ID: 1)
            if (!$adminId) {
                $adminId = 1;
            }

            $penerimaan->verifikasi(
                $validated['status_verifikasi'],
                $validated['keterangan_verifikasi'] ?? null,
                $adminId
            );

            // Pesan dinamis sesuai status
            $message = match ($validated['status_verifikasi']) {
                'terverifikasi' => 'Data penerimaan berhasil diverifikasi.',
                'ditolak'       => 'Data penerimaan berhasil ditolak.',
                'pending'       => 'Status verifikasi berhasil direset ke pending.',
            };

            return redirect()->back()->with('success', $message);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('penerima-mbg.index')->with('error', 'Data penerimaan tidak ditemukan.');
        } catch (\Exception $e) {
            \Log::error('Error in verifikasi: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memverifikasi data: ' . $e->getMessage());
        }
    }

    /**
     * Dashboard penerimaan
     */
    public function dashboard()
    {
        $today = Carbon::today();

        $stats = [
            'penerimaan_hari_ini' => PenerimaMBG::whereDate('tanggal_penerimaan', $today)->count(),
            'penerimaan_bulan_ini' => PenerimaMBG::thisMonth()->count(),
            'pending_verifikasi' => PenerimaMBG::pendingVerifikasi()->count(),
        ];

        // Penerimaan yang perlu verifikasi
        $pendingVerifikasi = PenerimaMBG::with('distribusi')
                                       ->pendingVerifikasi()
                                       ->orderBy('created_at', 'asc')
                                       ->take(10)
                                       ->get();

        // Penerimaan hari ini
        $penerimaanHariIni = PenerimaMBG::with('distribusi')
                                       ->whereDate('tanggal_penerimaan', $today)
                                       ->orderBy('waktu_penerimaan')
                                       ->get();

        return view('penerima-mbg.dashboard', compact(
            'stats', 
            'pendingVerifikasi', 
            'penerimaanHariIni'
        ));
    }


    /**
     * Download foto penerimaan
     */
    public function downloadFoto($id)
    {
        $penerimaan = PenerimaMBG::findOrFail($id);
        
        if (!$penerimaan->hasFoto()) {
            return redirect()->back()->with('error', 'Foto tidak ditemukan.');
        }

        $fotoPath = $penerimaan->getFotoPath();
        
        return response()->download($fotoPath, 'foto_penerimaan_' . $penerimaan->kode_penerimaan . '.jpg');
    }

    /**
     * Hapus foto penerimaan
     */
    public function hapusFoto($id)
    {
        $penerimaan = PenerimaMBG::findOrFail($id);
        
        if (!$penerimaan->canBeEdited()) {
            return redirect()->back()->with('error', 'Data yang sudah terverifikasi tidak dapat diubah.');
        }

        if ($penerimaan->hasFoto()) {
            $penerimaan->deleteFotoLama();
            $penerimaan->update(['foto_penerimaan' => null]);
            
            return redirect()->back()->with('success', 'Foto berhasil dihapus.');
        }

        return redirect()->back()->with('error', 'Foto tidak ditemukan.');
    }

    /**
     * Export Laporan Penerima MBG ke PDF
     */
    public function exportPDF(Request $request)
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
            \Log::error('Error exporting PDF: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat export PDF: ' . $e->getMessage());
        }
    }

    /**
     * Export Laporan Penerima MBG ke Excel
     */
    public function exportExcel(Request $request)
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

            $filename = 'Laporan_Penerima_MBG_' . date('Y-m-d_H-i-s') . '.xlsx';
            return Excel::download(new PenerimaMBGExport($penerimaan, $filters), $filename);
            
        } catch (\Exception $e) {
            \Log::error('Error exporting Excel: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat export Excel: ' . $e->getMessage());
        }
    }

}