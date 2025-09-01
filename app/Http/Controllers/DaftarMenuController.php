<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DaftarMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DaftarMenuController extends Controller
{
    public function index()
    {
        $daftarmenus = DaftarMenu::latest()->paginate(10);
        return view('daftar-menu.index', compact('daftarmenus'));
    }

    public function create()
    {
        return view('daftar-menu.create');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama' => 'required|string|max:255',
                'jenis' => 'required|in:siap_saji,nasi_lauk,buah',
                'komposisi' => 'required|string',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'keterangan' => 'nullable|string|max:1000',
                'status' => 'required|in:active,inactive'
            ]);

            // Handle photo upload
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = time() . '_' . Str::slug($validated['nama']) . '.' . $file->getClientOriginalExtension();
                $validated['foto'] = $file->storeAs('daftarmenu-photos', $filename, 'public');
            }

            // Convert komposisi string to array format
            $komposisiArray = [];
            if (!empty($validated['komposisi'])) {
                $lines = array_filter(explode("\n", $validated['komposisi']));
                foreach ($lines as $line) {
                    $line = trim($line);
                    if (!empty($line) && strpos($line, ':') !== false) {
                        $parts = array_map('trim', explode(':', $line, 2));
                        if (count($parts) === 2 && !empty($parts[0]) && !empty($parts[1])) {
                            $komposisiArray[$parts[0]] = $parts[1];
                        }
                    }
                }
            }
            $validated['komposisi'] = $komposisiArray;

            DaftarMenu::create($validated);

            return redirect()->route('daftar-menu.index')
                ->with('success', 'Menu berhasil ditambahkan!');

        } catch (\Exception $e) {
            // Clean up uploaded file if database save fails
            if (isset($validated['foto']) && Storage::disk('public')->exists($validated['foto'])) {
                Storage::disk('public')->delete($validated['foto']);
            }
            
            return back()
                ->withInput()
                ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan menu: ' . $e->getMessage()]);
        }
    }

    public function show($id)
    {
        try {
            $daftarmenu = DaftarMenu::findOrFail($id);
            return view('daftar-menu.show', compact('daftarmenu'));
        } catch (\Exception $e) {
            return redirect()->route('daftar-menu.index')
                ->withErrors(['error' => 'Menu tidak ditemukan.']);
        }
    }

    public function edit($id)
    {
        try {
            $daftarmenu = DaftarMenu::findOrFail($id);
            return view('daftar-menu.edit', compact('daftarmenu'));
        } catch (\Exception $e) {
            return redirect()->route('daftar-menu.index')
                ->withErrors(['error' => 'Menu tidak ditemukan.']);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $daftarmenu = DaftarMenu::findOrFail($id);

            // Handle photo deletion first
            if ($request->input('delete_foto') == '1') {
                if ($daftarmenu->foto) {
                    Storage::disk('public')->delete($daftarmenu->foto);
                    $daftarmenu->update(['foto' => null]);
                }
                
                return redirect()->route('daftar-menu.show', $id)
                    ->with('success', 'Foto menu berhasil dihapus!');
            }

            $validated = $request->validate([
                'nama' => 'required|string|max:255',
                'jenis' => 'required|in:siap_saji,nasi_lauk,buah',
                'komposisi' => 'required|string',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'keterangan' => 'nullable|string|max:1000',
                'status' => 'required|in:active,inactive'
            ]);

            // Handle new photo upload
            if ($request->hasFile('foto')) {
                // Delete old photo if exists
                if ($daftarmenu->foto) {
                    Storage::disk('public')->delete($daftarmenu->foto);
                }
                $file = $request->file('foto');
                $filename = time() . '_' . Str::slug($validated['nama']) . '.' . $file->getClientOriginalExtension();
                $validated['foto'] = $file->storeAs('daftarmenu-photos', $filename, 'public');
            }

            // Convert komposisi string to array format
            $komposisiArray = [];
            if (!empty($validated['komposisi'])) {
                $lines = array_filter(explode("\n", $validated['komposisi']));
                foreach ($lines as $line) {
                    $line = trim($line);
                    if (!empty($line) && strpos($line, ':') !== false) {
                        $parts = array_map('trim', explode(':', $line, 2));
                        if (count($parts) === 2 && !empty($parts[0]) && !empty($parts[1])) {
                            $komposisiArray[$parts[0]] = $parts[1];
                        }
                    }
                }
            }
            $validated['komposisi'] = $komposisiArray;

            $daftarmenu->update($validated);

            return redirect()->route('daftar-menu.show', $id)
                ->with('success', 'Menu berhasil diperbarui!');

        } catch (\Exception $e) {
            // Clean up uploaded file if update fails
            if (isset($validated['foto']) && Storage::disk('public')->exists($validated['foto'])) {
                Storage::disk('public')->delete($validated['foto']);
            }
            
            return back()
                ->withInput()
                ->withErrors(['error' => 'Terjadi kesalahan saat memperbarui menu: ' . $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        try {
            $daftarmenu = DaftarMenu::findOrFail($id);
            
            // Delete photo if exists
            if ($daftarmenu->foto) {
                Storage::disk('public')->delete($daftarmenu->foto);
            }
            
            $nama = $daftarmenu->nama;
            $daftarmenu->delete();
            
            return redirect()->route('daftar-menu.index')
                ->with('success', "Menu '$nama' berhasil dihapus!");

        } catch (\Exception $e) {
            return redirect()->route('daftar-menu.index')
                ->withErrors(['error' => 'Terjadi kesalahan saat menghapus menu: ' . $e->getMessage()]);
        }
    }

    // Additional helper methods
    public function toggleStatus($id)
    {
        try {
            $daftarmenu = DaftarMenu::findOrFail($id);
            $newStatus = $daftarmenu->status === 'active' ? 'inactive' : 'active';
            
            $daftarmenu->update(['status' => $newStatus]);
            
            $statusText = $newStatus === 'active' ? 'diaktifkan' : 'dinonaktifkan';
            
            return response()->json([
                'success' => true,
                'message' => "Menu berhasil $statusText!",
                'status' => $newStatus
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengubah status menu.'
            ], 500);
        }
    }

    public function duplicate($id)
    {
        try {
            $original = DaftarMenu::findOrFail($id);
            
            $duplicate = $original->replicate();
            $duplicate->nama = 'Salinan ' . $original->nama;
            $duplicate->status = 'inactive'; // Set duplicate as inactive by default
            $duplicate->foto = null; // Don't copy the photo
            $duplicate->save();
            
            return redirect()->route('daftar-menu.edit', $duplicate->id)
                ->with('success', 'Menu berhasil diduplikat! Silakan edit sesuai kebutuhan.');

        } catch (\Exception $e) {
            return redirect()->route('daftar-menu.index')
                ->withErrors(['error' => 'Terjadi kesalahan saat menduplikat menu: ' . $e->getMessage()]);
        }
    }
}