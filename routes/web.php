<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Data3BController;
use App\Http\Controllers\SekolahController;
use App\Http\Controllers\DaftarMenuController;
use App\Http\Controllers\DistribusiController;
use App\Http\Controllers\PenerimaMBGController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KurirController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Guest Routes (Tanpa Login)
|--------------------------------------------------------------------------
*/

// Redirect root ke login jika belum login
Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect('/login');
});

// Tampilkan form login (GET)
Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');

// Proses login (POST)
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Setelah Login)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    // Redirect berdasarkan role setelah login
    Route::get('/dashboard', function() {
        if (auth()->user()->role === 'kurir') {
            return redirect()->route('kurir.dashboard');
        }
        return app(DashboardController::class)->index();
    })->name('dashboard');
    
    Route::get('/dashboard/ringkasan', [DashboardController::class, 'ringkasan'])->name('dashboard.ringkasan')->middleware('admin');

    // Proses logout (POST)
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Kurir Routes - Upload foto penerima MBG
    |--------------------------------------------------------------------------
    */
    Route::prefix('kurir')->name('kurir.')->middleware('kurir')->group(function () {
        // Dashboard kurir
        Route::get('/dashboard', [KurirController::class, 'dashboard'])->name('dashboard');
        
        // Halaman penerima MBG untuk kurir (hanya upload foto)
        Route::get('/penerima-mbg', [KurirController::class, 'penerimaMbg'])->name('penerima-mbg.index');
        Route::get('/penerima-mbg/{id}', [KurirController::class, 'showPenerima'])->name('penerima-mbg.show');
        
        // Upload foto penerimaan
        Route::post('/penerima-mbg/{id}/upload-foto', [KurirController::class, 'uploadFoto'])->name('penerima-mbg.upload-foto');
    });

    /*
    |--------------------------------------------------------------------------
    | Admin Routes - Hanya untuk admin
    |--------------------------------------------------------------------------
    */
    Route::middleware('admin')->group(function () {
    
    // Data Sekolah Routes
    Route::prefix('sekolah')->name('sekolah.')->group(function () {
        Route::get('/', [SekolahController::class, 'index'])->name('index');
        Route::get('/create', [SekolahController::class, 'create'])->name('create');
        Route::post('/', [SekolahController::class, 'store'])->name('store');
        Route::get('/{id}', [SekolahController::class, 'show'])->name('show')->where('id', '[0-9]+');
        Route::get('/{id}/edit', [SekolahController::class, 'edit'])->name('edit')->where('id', '[0-9]+');
        Route::put('/{id}', [SekolahController::class, 'update'])->name('update')->where('id', '[0-9]+');
        Route::delete('/{id}', [SekolahController::class, 'destroy'])->name('destroy')->where('id', '[0-9]+');
        Route::get('/export/excel', [SekolahController::class, 'exportExcel'])->name('export.excel');
    });

    // Data 3B Routes 
    Route::prefix('data3b')->name('data3b.')->group(function () {
        Route::get('/', [Data3BController::class, 'index'])->name('index');
        Route::get('/create', [Data3BController::class, 'create'])->name('create');
        Route::post('/', [Data3BController::class, 'store'])->name('store');
        Route::get('/{id}', [Data3BController::class, 'show'])->name('show')->where('id', '[0-9]+');
        Route::get('/{id}/edit', [Data3BController::class, 'edit'])->name('edit')->where('id', '[0-9]+');
        Route::put('/{id}', [Data3BController::class, 'update'])->name('update')->where('id', '[0-9]+');
        Route::delete('/{id}', [Data3BController::class, 'destroy'])->name('destroy')->where('id', '[0-9]+');
        Route::get('/export/excel', [Data3BController::class, 'exportExcel'])->name('export.excel');
    });

    // Daftar Menu Routes
    Route::prefix('daftar-menu')->name('daftar-menu.')->group(function () {
        Route::get('/', [DaftarMenuController::class, 'index'])->name('index');
        Route::get('/create', [DaftarMenuController::class, 'create'])->name('create');
        Route::post('/', [DaftarMenuController::class, 'store'])->name('store');
        Route::get('/{id}', [DaftarMenuController::class, 'show'])->name('show')->where('id', '[0-9]+');
        Route::get('/{id}/edit', [DaftarMenuController::class, 'edit'])->name('edit')->where('id', '[0-9]+');
        Route::put('/{id}', [DaftarMenuController::class, 'update'])->name('update')->where('id', '[0-9]+');
        Route::delete('/{id}', [DaftarMenuController::class, 'destroy'])->name('destroy')->where('id', '[0-9]+');
    });

    /*
    |--------------------------------------------------------------------------
    | User Management Routes - Mengelola user admin dan kurir
    |--------------------------------------------------------------------------
    */
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}', [UserController::class, 'show'])->name('show');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        Route::post('/{user}/reset-password', [UserController::class, 'resetPassword'])->name('reset-password');
    });

    /*
    |--------------------------------------------------------------------------
    | Distribusi Routes - Penjadwalan Distribusi
    |--------------------------------------------------------------------------
    */
    Route::prefix('distribusi')->name('distribusi.')->group(function () {
        // Dashboard distribusi (harus di atas {id} route)
        Route::get('/dashboard', [DistribusiController::class, 'dashboard'])->name('dashboard');

        // PDF Generation Route
        Route::post('/generate-pdf', [DistribusiController::class, 'generatePDF'])->name('generate-pdf');
        // Export Routes
        Route::get('/export/pdf', [DistribusiController::class, 'exportPDF'])->name('export.pdf');
        Route::get('/export/excel', [DistribusiController::class, 'exportExcel'])->name('export.excel');
        
        // Standard CRUD routes
        Route::get('/', [DistribusiController::class, 'index'])->name('index');
        Route::get('/create', [DistribusiController::class, 'create'])->name('create');
        Route::post('/', [DistribusiController::class, 'store'])->name('store');
        Route::get('/{id}', [DistribusiController::class, 'show'])->name('show')->where('id', '[0-9]+');
        Route::get('/{id}/edit', [DistribusiController::class, 'edit'])->name('edit')->where('id', '[0-9]+');
        Route::put('/{id}', [DistribusiController::class, 'update'])->name('update')->where('id', '[0-9]+');
        Route::delete('/{id}', [DistribusiController::class, 'destroy'])->name('destroy')->where('id', '[0-9]+');
        
        // Routes khusus distribusi
        Route::patch('/{id}/status', [DistribusiController::class, 'updateStatus'])->name('update-status')->where('id', '[0-9]+');
        Route::delete('/{id}/force', [DistribusiController::class, 'forceDestroy'])->name('force-destroy')->where('id', '[0-9]+');
        Route::post('/bulk-delete', [DistribusiController::class, 'bulkDelete'])->name('bulk-delete');

        // API route untuk mendapatkan data berdasarkan sasaran
        Route::get('/api/data-sasaran/{jenis_sasaran}', [DistribusiController::class, 'getDataBySasaran'])
             ->name('api.data-sasaran')
             ->where('jenis_sasaran', 'anak_sekolah|3b');
    });

    /*
    |--------------------------------------------------------------------------
    | Penerima MBG Routes - DIPERBAIKI DAN SEIMBANG
    |--------------------------------------------------------------------------
    */
    Route::prefix('penerima-mbg')->name('penerima-mbg.')->group(function () {
        // Dashboard penerima MBG (harus di atas {id} route)
        Route::get('/dashboard', [PenerimaMBGController::class, 'dashboard'])->name('dashboard');
        
        // Export Routes
        Route::get('/export/pdf', [PenerimaMBGController::class, 'exportPDF'])->name('export.pdf');
        Route::get('/export/excel', [PenerimaMBGController::class, 'exportExcel'])->name('export.excel');
        
        // Standard CRUD routes
        Route::get('/', [PenerimaMBGController::class, 'index'])->name('index');
        Route::get('/create', [PenerimaMBGController::class, 'create'])->name('create');
        Route::post('/', [PenerimaMBGController::class, 'store'])->name('store');
        Route::get('/{id}', [PenerimaMBGController::class, 'show'])->name('show')->where('id', '[0-9]+');
        Route::get('/{id}/edit', [PenerimaMBGController::class, 'edit'])->name('edit')->where('id', '[0-9]+');
        Route::put('/{id}', [PenerimaMBGController::class, 'update'])->name('update')->where('id', '[0-9]+');
        Route::delete('/{id}', [PenerimaMBGController::class, 'destroy'])->name('destroy')->where('id', '[0-9]+');
        
        // Routes khusus penerima MBG
        Route::patch('/{id}/verifikasi', [PenerimaMBGController::class, 'verifikasi'])->name('verifikasi')->where('id', '[0-9]+');
        
        // Routes untuk foto penerimaan - BARU DITAMBAHKAN
        Route::get('/{id}/download-foto', [PenerimaMBGController::class, 'downloadFoto'])->name('download-foto')->where('id', '[0-9]+');
        Route::delete('/{id}/hapus-foto', [PenerimaMBGController::class, 'hapusFoto'])->name('hapus-foto')->where('id', '[0-9]+');
    });

    /*
    |--------------------------------------------------------------------------
    | Legacy Menu Management Routes - BACKWARD COMPATIBILITY
    |--------------------------------------------------------------------------
    */
    Route::prefix('menu')->group(function () {
        // Legacy Menu 3B - Redirect to Data 3B
        Route::get('/menu3b', function () {
            return redirect()->route('data3b.index');
        })->name('menu3b.index');
        
        Route::get('/menu3b/create', function () {
            return redirect()->route('data3b.create');
        })->name('menu3b.create');
        
        Route::get('/menu3b/{id}', function ($id) {
            return redirect()->route('data3b.show', $id);
        })->name('menu3b.show')->where('id', '[0-9]+');
        
        Route::get('/menu3b/{id}/edit', function ($id) {
            return redirect()->route('data3b.edit', $id);
        })->name('menu3b.edit')->where('id', '[0-9]+');
        
        // POST/PUT/DELETE redirects untuk legacy forms
        Route::post('/menu3b', function (Request $request) {
            return app('App\Http\Controllers\Data3BController')->store($request);
        })->name('menu3b.store');
        
        Route::put('/menu3b/{id}', function (Request $request, $id) {
            return app('App\Http\Controllers\Data3BController')->update($request, $id);
        })->name('menu3b.update')->where('id', '[0-9]+');
        
        Route::delete('/menu3b/{id}', function ($id) {
            return app('App\Http\Controllers\Data3BController')->destroy($id);
        })->name('menu3b.destroy')->where('id', '[0-9]+');
        
        // Tambahkan alias untuk backward compatibility
        Route::get('/3b', function () {
            return redirect()->route('data3b.index');
        })->name('menu.3b');

        // BACKWARD COMPATIBILITY: Redirect menu anak ke sekolah
        Route::get('/anak', function () {
            return redirect()->route('sekolah.index');
        })->name('menu.anak');
        
        // Legacy routes untuk menuanak - redirect ke sekolah
        Route::prefix('menuanak')->group(function () {
            Route::get('/', function () {
                return redirect()->route('sekolah.index');
            })->name('menuanak.index');
            
            Route::get('/create', function () {
                return redirect()->route('sekolah.create');
            })->name('menuanak.create');
            
            Route::get('/{id}', function ($id) {
                return redirect()->route('sekolah.show', $id);
            })->name('menuanak.show')->where('id', '[0-9]+');
            
            Route::get('/{id}/edit', function ($id) {
                return redirect()->route('sekolah.edit', $id);
            })->name('menuanak.edit')->where('id', '[0-9]+');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Laporan Terpusat Routes - Centralized Reporting System
    |--------------------------------------------------------------------------
    */
    Route::prefix('laporan')->name('laporan.')->group(function () {
        // Halaman utama laporan terpusat
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        
        // Export Laporan Distribusi
        Route::get('/distribusi/pdf', [LaporanController::class, 'distribusiPDF'])->name('distribusi.pdf');
        Route::get('/distribusi/excel', [LaporanController::class, 'distribusiExcel'])->name('distribusi.excel');
        
        // Export Laporan Penerima MBG
        Route::get('/penerima-mbg/pdf', [LaporanController::class, 'penerimaPDF'])->name('penerima-mbg.pdf');
        Route::get('/penerima-mbg/excel', [LaporanController::class, 'penerimaExcel'])->name('penerima-mbg.excel');
        
        // Export Master Data
        Route::get('/sekolah/excel', [LaporanController::class, 'sekolahExcel'])->name('sekolah.excel');
        Route::get('/data3b/excel', [LaporanController::class, 'data3bExcel'])->name('data3b.excel');
    });

    /*
    |--------------------------------------------------------------------------
    | API Routes untuk Mobile/AJAX
    |--------------------------------------------------------------------------
    */
    Route::prefix('api')->name('api.')->group(function () {
        // API untuk data distribusi
        Route::get('/distribusi', function (Request $request) {
            try {
                if (!class_exists('\App\Models\Distribusi')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Distribusi model not found'
                    ], 500);
                }

                $query = \App\Models\Distribusi::query();
                
                if (method_exists(\App\Models\Distribusi::class, 'penerimaMBG')) {
                    $query->with('penerimaMBG');
                }
                
                if ($request->filled('tanggal_mulai')) {
                    $query->whereDate('tanggal_distribusi', '>=', $request->tanggal_mulai);
                }
                
                if ($request->filled('tanggal_akhir')) {
                    $query->whereDate('tanggal_distribusi', '<=', $request->tanggal_akhir);
                }
                
                if ($request->filled('status')) {
                    $query->where('status', $request->status);
                }
                
                if ($request->filled('jenis_sasaran')) {
                    $query->where('jenis_sasaran', $request->jenis_sasaran);
                }
                
                $data = $query->orderBy('tanggal_distribusi', 'desc')->get();
                
                return response()->json([
                    'success' => true,
                    'data' => $data,
                    'total' => $data->count()
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error fetching distribusi data',
                    'error' => $e->getMessage()
                ], 500);
            }
        })->name('distribusi.index');
        
        // API untuk penerima MBG - BARU DITAMBAHKAN
        Route::get('/penerima-mbg', function (Request $request) {
            try {
                if (!class_exists('\App\Models\PenerimaMBG')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'PenerimaMBG model not found'
                    ], 500);
                }

                $query = \App\Models\PenerimaMBG::with(['distribusi', 'verifikator']);
                
                if ($request->filled('tanggal_mulai')) {
                    $query->whereDate('tanggal_penerimaan', '>=', $request->tanggal_mulai);
                }
                
                if ($request->filled('tanggal_akhir')) {
                    $query->whereDate('tanggal_penerimaan', '<=', $request->tanggal_akhir);
                }
                
                if ($request->filled('status_verifikasi')) {
                    $query->where('status_verifikasi', $request->status_verifikasi);
                }
                
                $data = $query->orderBy('tanggal_penerimaan', 'desc')->get();
                
                return response()->json([
                    'success' => true,
                    'data' => $data,
                    'total' => $data->count()
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error fetching penerima MBG data',
                    'error' => $e->getMessage()
                ], 500);
            }
        })->name('penerima-mbg.index');
        
        // API untuk dashboard stats - DIPERBAIKI
        Route::get('/dashboard/stats', function () {
            try {
                $today = \Carbon\Carbon::today();
                $thisMonth = \Carbon\Carbon::now();

                $stats = [];

                // Stats Distribusi
                if (class_exists('\App\Models\Distribusi')) {
                    $stats['distribusi_hari_ini'] = \App\Models\Distribusi::whereDate('tanggal_distribusi', $today)->count();
                    
                    try {
                        if (method_exists(\App\Models\Distribusi::class, 'thisMonth')) {
                            $stats['distribusi_bulan_ini'] = \App\Models\Distribusi::thisMonth()->count();
                            $stats['total_porsi_bulan_ini'] = \App\Models\Distribusi::thisMonth()->sum('jumlah_porsi_rencana');
                        } else {
                            $stats['distribusi_bulan_ini'] = \App\Models\Distribusi::whereMonth('tanggal_distribusi', $thisMonth->month)
                                                                                  ->whereYear('tanggal_distribusi', $thisMonth->year)->count();
                            $stats['total_porsi_bulan_ini'] = \App\Models\Distribusi::whereMonth('tanggal_distribusi', $thisMonth->month)
                                                                                    ->whereYear('tanggal_distribusi', $thisMonth->year)
                                                                                    ->sum('jumlah_porsi_rencana') ?? 0;
                        }
                    } catch (\Exception $e) {
                        $stats['distribusi_bulan_ini'] = 0;
                        $stats['total_porsi_bulan_ini'] = 0;
                    }
                    
                    $stats['pending_penerimaan'] = \App\Models\Distribusi::where('status', '!=', 'selesai')->count();
                } else {
                    $stats['distribusi_hari_ini'] = 0;
                    $stats['distribusi_bulan_ini'] = 0;
                    $stats['total_porsi_bulan_ini'] = 0;
                    $stats['pending_penerimaan'] = 0;
                }

                // Stats Penerima MBG
                if (class_exists('\App\Models\PenerimaMBG')) {
                    $stats['penerima_hari_ini'] = \App\Models\PenerimaMBG::whereDate('tanggal_penerimaan', $today)->count();
                    
                    try {
                        if (method_exists(\App\Models\PenerimaMBG::class, 'thisMonth')) {
                            $stats['penerima_bulan_ini'] = \App\Models\PenerimaMBG::thisMonth()->count();
                        } else {
                            $stats['penerima_bulan_ini'] = \App\Models\PenerimaMBG::whereMonth('tanggal_penerimaan', $thisMonth->month)
                                                                                   ->whereYear('tanggal_penerimaan', $thisMonth->year)->count();
                        }
                    } catch (\Exception $e) {
                        $stats['penerima_bulan_ini'] = 0;
                    }
                    
                    $stats['pending_verifikasi'] = \App\Models\PenerimaMBG::where('status_verifikasi', 'pending')->count();
                    $stats['terverifikasi'] = \App\Models\PenerimaMBG::where('status_verifikasi', 'terverifikasi')->count();
                } else {
                    $stats['penerima_hari_ini'] = 0;
                    $stats['penerima_bulan_ini'] = 0;
                    $stats['pending_verifikasi'] = 0;
                    $stats['terverifikasi'] = 0;
                }

                return response()->json([
                    'success' => true,
                    'data' => $stats
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error fetching dashboard stats',
                    'error' => $e->getMessage()
                ], 500);
            }
        })->name('dashboard.stats');
    });
    
    }); // End admin middleware group
});



