<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sekolah;
use App\Models\Data3B; 
use App\Models\Distribusi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $today = Carbon::today();
            $now = Carbon::now();
            $currentMonth = $now->month;
            $currentYear = $now->year;

            // Total Data
            $totalSekolah = Sekolah::count();
            $totalJenisMenu3B = Data3B::distinct('sasaran')->count(); // Fix: count() tanpa parameter

            // Total Distribusi dari model Sekolah (untuk anak sekolah)
            $totalDistribusiSekolah = Sekolah::sum('jumlah_distribusi');

            // Total Distribusi Menu 3B dari Data3B model
            $totalDistribusiMenu3B = Data3B::sum('jumlah_distribusi');

            // Total Distribusi dari Penjadwalan (Distribusi model)
            $totalDistribusiPenjadwalan = Distribusi::sum('jumlah_porsi_rencana');

            // Total Porsi Hari Ini berdasarkan distribusi aktual
            $totalPorsiHariIni = Distribusi::whereDate('tanggal_distribusi', $today)
                ->sum('jumlah_porsi_rencana');

            // Total Porsi Bulan Ini berdasarkan distribusi aktual
            $totalPorsiBulanIni = Distribusi::whereMonth('tanggal_distribusi', $currentMonth)
                    ->whereYear('tanggal_distribusi', $currentYear)
                    ->sum('jumlah_porsi_rencana');

            // Jumlah Distribusi Hari Ini
            $menuHariIni = Distribusi::whereDate('tanggal_distribusi', $today)->count();

            // Total Sekolah Terdaftar
            $totalSekolahTerdaftar = Sekolah::count();
            
            // Sekolah per Kabupaten/Kota menggunakan method dari model
            $sekolahPerKabupaten = Sekolah::getTotalDistribusiByKabupaten()->take(5);

            // Data Terbaru - gabungan dari Data3B dan Distribusi
            $sekolahTerbaru = Sekolah::latest()->take(3)->get();
            
            // Ambil data menu terbaru dari Data3B dan Distribusi
            $menu3BTerbaru = Data3B::latest('created_at')->take(3)->get();
            $distribusiTerbaru = Distribusi::latest('created_at')->take(3)->get();
            
            // Gabungkan dan ambil 3 terbaru
            $menuTerbaru = collect()
                ->concat($menu3BTerbaru->map(function($item) {
                    $item->source_type = 'data3b';
                    return $item;
                }))
                ->concat($distribusiTerbaru->map(function($item) {
                    $item->source_type = 'distribusi';
                    $item->jenis_menu = $item->jenis_menu ?? 'Menu Distribusi';
                    $item->tanggal_distribusi = $item->tanggal_distribusi ?? $item->created_at;
                    $item->jumlah_distribusi = $item->jumlah_porsi_rencana;
                    return $item;
                }))
                ->sortByDesc('created_at')
                ->take(3);

            // Detail Menu Hari Ini - gabungan dari Data3B dan Distribusi hari ini
            $menu3BHariIni = Data3B::whereDate('created_at', $today)->get();
            $distribusiHariIni = Distribusi::whereDate('tanggal_distribusi', $today)->get();
            
            $menuHariIniDetail = collect()
                ->concat($menu3BHariIni->map(function($item) {
                    $item->source_type = 'data3b';
                    $item->jenis_menu = 'Menu 3B';
                    $item->tanggal_distribusi = $item->created_at;
                    return $item;
                }))
                ->concat($distribusiHariIni->map(function($item) {
                    $item->source_type = 'distribusi';
                    $item->jumlah_distribusi = $item->jumlah_porsi_rencana;
                    return $item;
                }));

            // Chart Data
            $chartData = $this->getChartData();

            // Untuk backward compatibility dengan view yang mungkin masih menggunakan variable lama
            $totalJenisMenuAnak = 0; // Tidak ada jenis_menu di sekolah
            $totalJenisMenuSekolah = $totalSekolah; // Alias untuk total sekolah
            $totalDistribusiMenuAnak = $totalDistribusiSekolah; // Alias untuk compatibility
            $menuAnakTerbaru = $sekolahTerbaru; // Alias untuk compatibility

            return view('dashboard', compact(
                'totalSekolah',
                'totalJenisMenuSekolah',
                'totalJenisMenuAnak', // Untuk backward compatibility
                'totalJenisMenu3B',
                'totalDistribusiSekolah',
                'totalDistribusiMenuAnak', // Untuk backward compatibility
                'totalDistribusiMenu3B',
                'totalDistribusiPenjadwalan',
                'totalPorsiHariIni',
                'totalPorsiBulanIni',
                'menuHariIni',
                'totalSekolahTerdaftar',
                'sekolahPerKabupaten',
                'sekolahTerbaru',
                'menuAnakTerbaru', // Untuk backward compatibility
                'menuTerbaru',
                'menuHariIniDetail',
                'chartData'
            ));
        } catch (\Exception $e) {
            \Log::error('Dashboard Error: ' . $e->getMessage());
            
            return view('dashboard', [
                'totalSekolah' => 0,
                'totalJenisMenuSekolah' => 0,
                'totalJenisMenuAnak' => 0, // Untuk backward compatibility
                'totalJenisMenu3B' => 0,
                'totalDistribusiSekolah' => 0,
                'totalDistribusiMenuAnak' => 0, // Untuk backward compatibility
                'totalDistribusiMenu3B' => 0,
                'totalDistribusiPenjadwalan' => 0,
                'totalPorsiHariIni' => 0,
                'totalPorsiBulanIni' => 0,
                'menuHariIni' => 0,
                'totalSekolahTerdaftar' => 0,
                'sekolahPerKabupaten' => collect(),
                'sekolahTerbaru' => collect(),
                'menuAnakTerbaru' => collect(), // Untuk backward compatibility
                'menuTerbaru' => collect(),
                'menuHariIniDetail' => collect(),
                'chartData' => [
                    'labels' => [],
                    'menuSekolah' => [],
                    'menuAnak' => [], // Untuk backward compatibility
                    'menu3B' => [],
                ]
            ]);
        }
    }

    public function ringkasan()
    {
        try {
            // Statistik ringkasan untuk dashboard
            $statistikSekolah = [
                'total_sekolah' => Sekolah::count(),
                'total_per_kabupaten' => Sekolah::getTotalDistribusiByKabupaten(),
                'sekolah_per_sasaran' => Sekolah::selectRaw('sasaran, COUNT(*) as jumlah_sekolah')
                    ->groupBy('sasaran')
                    ->orderBy('jumlah_sekolah', 'desc')
                    ->get(),
            ];

            return view('dashboard.ringkasan', compact('statistikSekolah'));
        } catch (\Exception $e) {
            \Log::error('Dashboard Ringkasan Error: ' . $e->getMessage());
            return view('dashboard.ringkasan', ['statistikSekolah' => []]);
        }
    }

    public function apiStats()
    {
        try {
            return response()->json([
                'totalSekolah' => Sekolah::count(),
                'totalJenisMenu3B' => Data3B::distinct('sasaran')->count(),
                'sekolahPerKabupaten' => Sekolah::getTotalDistribusiByKabupaten(),
                'sekolahPerSasaran' => Sekolah::selectRaw('sasaran, COUNT(*) as jumlah_sekolah')
                    ->groupBy('sasaran')
                    ->orderBy('jumlah_sekolah', 'desc')
                    ->get(),
            ]);
        } catch (\Exception $e) {
            \Log::error('API Stats Error: ' . $e->getMessage());
            return response()->json([
                'totalSekolah' => 0,
                'totalJenisMenu3B' => 0,
                'sekolahPerKabupaten' => [],
                'sekolahPerSasaran' => [],
            ], 500);
        }
    }


    public function laporanGabungan()
    {
        try {
            $dataSekolah = Sekolah::with([])->get();
            $dataMenu3B = Data3B::with([])->get();
            $dataDistribusi = Distribusi::with([])->get();

            return view('laporan.gabungan', compact(
                'dataSekolah',
                'dataMenu3B',
                'dataDistribusi'
            ));
        } catch (\Exception $e) {
            \Log::error('Laporan Gabungan Error: ' . $e->getMessage());
            return view('laporan.gabungan', [
                'dataSekolah' => collect(),
                'dataMenu3B' => collect(),
                'dataDistribusi' => collect()
            ]);
        }
    }

    public function exportLaporanGabungan()
    {
        try {
            // Export functionality belum diimplementasi
            return response()->json(['message' => 'Export functionality coming soon']);
        } catch (\Exception $e) {
            \Log::error('Export Error: ' . $e->getMessage());
            return response()->json(['error' => 'Export failed'], 500);
        }
    }

    private function getChartData()
    {
        try {
            $labels = [];
            $sekolahDistribusiData = [];
            $menu3BDistribusiData = [];

            for ($i = 5; $i >= 0; $i--) {
                $date = Carbon::now()->subMonths($i);
                $labels[] = $date->format('M Y');

                // Data distribusi untuk anak sekolah berdasarkan tanggal_distribusi
                $sekolahDistribusiCount = Distribusi::whereMonth('tanggal_distribusi', $date->month)
                    ->whereYear('tanggal_distribusi', $date->year)
                    ->where('jenis_sasaran', 'anak_sekolah')
                    ->sum('jumlah_porsi_rencana');

                // Data distribusi untuk 3B berdasarkan tanggal_distribusi
                $menu3BDistribusiCount = Distribusi::whereMonth('tanggal_distribusi', $date->month)
                    ->whereYear('tanggal_distribusi', $date->year)
                    ->where('jenis_sasaran', '3b')
                    ->sum('jumlah_porsi_rencana');

                $sekolahDistribusiData[] = $sekolahDistribusiCount;
                $menu3BDistribusiData[] = $menu3BDistribusiCount;
            }

            return [
                'labels' => $labels,
                'menuSekolah' => $sekolahDistribusiData,
                'menuAnak' => $sekolahDistribusiData, // Alias untuk backward compatibility
                'menu3B' => $menu3BDistribusiData,
            ];
        } catch (\Exception $e) {
            \Log::error('Chart Data Error: ' . $e->getMessage());
            return [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                'menuSekolah' => [0, 0, 0, 0, 0, 0],
                'menuAnak' => [0, 0, 0, 0, 0, 0], // Alias untuk backward compatibility
                'menu3B' => [0, 0, 0, 0, 0, 0],
            ];
        }
    }
}