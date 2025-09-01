<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sekolah;
use Illuminate\Support\Facades\Log;
use App\Exports\SekolahExport;
use Maatwebsite\Excel\Facades\Excel;

class SekolahController extends Controller
{
    public function index()
    {
        $sekolahs = Sekolah::all();
        return view('menu.sekolah.index', compact('sekolahs'));
    }

    public function create()
    {
        return view('menu.sekolah.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sasaran' => 'required|string|max:255',
            'kabupaten_kota' => 'required|string|max:255',
            'alamat_sekolah' => 'required|string',
            'jumlah_distribusi' => 'required|integer|min:1',
        ]);

        try {
            Sekolah::create($validated);
            return redirect()->route('sekolah.index')->with('success', 'Data sekolah berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Error storing sekolah: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menambahkan data: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        try {
            $sekolah = Sekolah::findOrFail($id);
            return view('menu.sekolah.edit', compact('sekolah'));
        } catch (\Exception $e) {
            return redirect()->route('sekolah.index')->with('error', 'Data tidak ditemukan.');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $sekolah = Sekolah::findOrFail($id);

            $validated = $request->validate([
                'sasaran' => 'required|string|max:255',
                'kabupaten_kota' => 'required|string|max:255',
                'alamat_sekolah' => 'required|string',
                'jumlah_distribusi' => 'required|integer|min:1',
            ]);

            $sekolah->update($validated);
            
            return redirect()->route('sekolah.index')->with('success', 'Data sekolah berhasil diperbarui.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Update error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        try {
            $sekolah = Sekolah::findOrFail($id);
            return view('menu.sekolah.show', compact('sekolah'));
        } catch (\Exception $e) {
            return redirect()->route('sekolah.index')->with('error', 'Data tidak ditemukan.');
        }
    }

    public function destroy($id)
    {
        try {
            $sekolah = Sekolah::findOrFail($id);
            $sekolah->delete();
            return redirect()->route('sekolah.index')->with('success', 'Data sekolah berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Delete error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }


    /**
     * Export Data Sekolah ke Excel
     */
    public function exportExcel()
    {
        try {
            $sekolah = Sekolah::orderBy('created_at', 'desc')->get();
            $filename = 'Data_Sekolah_' . date('Y-m-d_H-i-s') . '.xlsx';
            return Excel::download(new SekolahExport($sekolah), $filename);
            
        } catch (\Exception $e) {
            Log::error('Error exporting Excel: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat export Excel: ' . $e->getMessage());
        }
    }
}