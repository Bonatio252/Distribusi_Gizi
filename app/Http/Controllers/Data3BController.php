<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Data3B;
use App\Exports\Data3BExport;
use Maatwebsite\Excel\Facades\Excel;

class Data3BController extends Controller
{
    public function index()
    {
        try {
            $menus = Data3B::latest()->get();
            return view('data3b.index', compact('menus'));
        } catch (\Exception $e) {
            \Log::error('Error loading Data3B index: ' . $e->getMessage());
            return redirect()->route('dashboard')->with('error', 'Terjadi kesalahan saat memuat data 3B.');
        }
    }

    public function create()
    {
        try {
            return view('data3b.create');
        } catch (\Exception $e) {
            \Log::error('Error loading Data3B create form: ' . $e->getMessage());
            return redirect()->route('data3b.index')->with('error', 'Terjadi kesalahan saat memuat form tambah data.');
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'sasaran' => 'required|string|max:255',
                'kabupaten_kota' => 'required|string|max:255',
                'alamat_3b' => 'required|string|max:500',
                'jumlah_distribusi' => 'required|integer|min:1|max:10000',
            ], [
                'sasaran.required' => 'Sasaran program harus dipilih',
                'kabupaten_kota.required' => 'Kabupaten/Kota harus diisi',
                'kabupaten_kota.max' => 'Kabupaten/Kota maksimal 255 karakter',
                'alamat_3b.required' => 'Alamat lengkap harus diisi',
                'alamat_3b.max' => 'Alamat maksimal 500 karakter',
                'jumlah_distribusi.required' => 'Jumlah distribusi harus diisi',
                'jumlah_distribusi.min' => 'Jumlah distribusi minimal 1',
                'jumlah_distribusi.max' => 'Jumlah distribusi maksimal 10.000',
            ]);

            Data3B::create($validated);

            return redirect()->route('data3b.index')->with('success', 'Data 3B berhasil ditambahkan.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Error storing Data3B: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        try {
            $menu = Data3B::findOrFail($id);
            return view('data3b.show', compact('menu'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('data3b.index')->with('error', 'Data 3B tidak ditemukan.');
        } catch (\Exception $e) {
            \Log::error('Error showing Data3B: ' . $e->getMessage());
            return redirect()->route('data3b.index')->with('error', 'Terjadi kesalahan saat memuat data.');
        }
    }

    public function edit($id)
    {
        try {
            $menu = Data3B::findOrFail($id);
            return view('data3b.edit', compact('menu'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('data3b.index')->with('error', 'Data 3B tidak ditemukan.');
        } catch (\Exception $e) {
            \Log::error('Error loading Data3B edit form: ' . $e->getMessage());
            return redirect()->route('data3b.index')->with('error', 'Terjadi kesalahan saat memuat form edit.');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $menu = Data3B::findOrFail($id);

            $validated = $request->validate([
                'sasaran' => 'required|string|max:255',
                'kabupaten_kota' => 'required|string|max:255',
                'alamat_3b' => 'required|string|max:500',
                'jumlah_distribusi' => 'required|integer|min:1|max:10000',
            ], [
                'sasaran.required' => 'Sasaran program harus dipilih',
                'kabupaten_kota.required' => 'Kabupaten/Kota harus diisi',
                'kabupaten_kota.max' => 'Kabupaten/Kota maksimal 255 karakter',
                'alamat_3b.required' => 'Alamat lengkap harus diisi',
                'alamat_3b.max' => 'Alamat maksimal 500 karakter',
                'jumlah_distribusi.required' => 'Jumlah distribusi harus diisi',
                'jumlah_distribusi.min' => 'Jumlah distribusi minimal 1',
                'jumlah_distribusi.max' => 'Jumlah distribusi maksimal 10.000',
            ]);

            $menu->update($validated);

            return redirect()->route('data3b.index')->with('success', 'Data 3B berhasil diperbarui.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('data3b.index')->with('error', 'Data 3B tidak ditemukan.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Error updating Data3B: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $menu = Data3B::findOrFail($id);
            $menu->delete();

            return redirect()->route('data3b.index')->with('success', 'Data 3B berhasil dihapus.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('data3b.index')->with('error', 'Data 3B tidak ditemukan.');
        } catch (\Exception $e) {
            \Log::error('Error deleting Data3B: ' . $e->getMessage());
            return redirect()->route('data3b.index')->with('error', 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage());
        }
    }

    // API Methods
    public function apiIndex()
    {
        try {
            $data = Data3B::latest()->get();
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function apiShow($id)
    {
        try {
            $data = Data3B::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    // Excel Export Method

    /**
     * Export Data 3B ke Excel
     */
    public function exportExcel()
    {
        try {
            $data3b = Data3B::orderBy('created_at', 'desc')->get();
            $filename = 'Data_3B_' . date('Y-m-d_H-i-s') . '.xlsx';
            return Excel::download(new Data3BExport($data3b), $filename);
            
        } catch (\Exception $e) {
            \Log::error('Error exporting Excel: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat export Excel: ' . $e->getMessage());
        }
    }
}