<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PenerimaMBG;
use App\Models\Distribusi;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class KurirController extends Controller
{
    public function dashboard()
    {
        $totalPenerima = PenerimaMBG::count();
        $belumFoto = PenerimaMBG::whereNull('foto_penerimaan')->count();
        $sudahFoto = PenerimaMBG::whereNotNull('foto_penerimaan')->count();
        $hariIni = PenerimaMBG::whereDate('tanggal_penerimaan', today())->count();
        
        // Status verifikasi
        $pendingVerifikasi = PenerimaMBG::where('status_verifikasi', 'pending')->count();
        $terverifikasi = PenerimaMBG::where('status_verifikasi', 'terverifikasi')->count();
        $ditolak = PenerimaMBG::where('status_verifikasi', 'ditolak')->count();
        
        return view('kurir.dashboard', compact(
            'totalPenerima', 'belumFoto', 'sudahFoto', 'hariIni',
            'pendingVerifikasi', 'terverifikasi', 'ditolak'
        ));
    }

    public function penerimaMbg(Request $request)
    {
        $query = PenerimaMBG::query();

        // Filter berdasarkan status foto
        if ($request->has('status_foto')) {
            if ($request->status_foto == 'belum') {
                $query->whereNull('foto_penerimaan');
            } elseif ($request->status_foto == 'sudah') {
                $query->whereNotNull('foto_penerimaan');
            }
        }

        // Filter berdasarkan tanggal
        if ($request->has('tanggal') && $request->tanggal) {
            $query->whereDate('tanggal_penerimaan', $request->tanggal);
        }

        // Filter berdasarkan status verifikasi
        if ($request->has('status_verifikasi') && $request->status_verifikasi) {
            $query->where('status_verifikasi', $request->status_verifikasi);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_penerima', 'like', '%' . $search . '%')
                  ->orWhere('kode_penerimaan', 'like', '%' . $search . '%')
                  ->orWhere('lokasi_penerimaan', 'like', '%' . $search . '%');
            });
        }

        $penerimaMbg = $query->orderBy('tanggal_penerimaan', 'desc')
                           ->paginate(20);

        return view('kurir.penerima-mbg.index', compact('penerimaMbg'));
    }

    public function uploadFoto(Request $request, $id)
    {
        $request->validate([
            'foto_penerimaan' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'catatan_kurir' => 'nullable|string|max:500'
        ]);

        $penerima = PenerimaMBG::findOrFail($id);

        // Upload foto
        if ($request->hasFile('foto_penerimaan')) {
            // Hapus foto lama jika ada
            if ($penerima->foto_penerimaan) {
                Storage::disk('public')->delete('dokumentasi_penerimaan/' . $penerima->foto_penerimaan);
            }

            $file = $request->file('foto_penerimaan');
            $filename = $penerima->kode_penerimaan . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('dokumentasi_penerimaan', $filename, 'public');

            $penerima->update([
                'foto_penerimaan' => $filename,
                'catatan_penerima' => $request->catatan_kurir ?? $penerima->catatan_penerima,
                'status_verifikasi' => 'pending',
                'keterangan_verifikasi' => null,
                'verified_by' => null,
                'verified_at' => null,
                'updated_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Foto berhasil diupload dan menunggu verifikasi admin'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal mengupload foto'
        ], 400);
    }

    public function showPenerima($id)
    {
        $penerima = PenerimaMBG::findOrFail($id);
        return view('kurir.penerima-mbg.show', compact('penerima'));
    }
}
