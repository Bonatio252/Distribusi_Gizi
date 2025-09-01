<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class Distribusi extends Model
{
    use HasFactory;

    protected $table = 'distribusi';

    protected $fillable = [
        'kode_distribusi',
        'jenis_sasaran', // 'anak_sekolah' atau '3b'
        'nama_sekolah_lembaga',
        'alamat_tujuan',
        'tanggal_distribusi',
        'jenis_menu',
        'jumlah_porsi_rencana', // sesuai migration
        'jumlah_porsi_aktual',  // sesuai migration
        'petugas_distribusi',
        'status', // 'rencana', 'dalam_perjalanan', 'selesai'
        'catatan',
    ];

    protected $casts = [
        'tanggal_distribusi'   => 'date',
        'jumlah_porsi_rencana' => 'integer',
        'jumlah_porsi_aktual'  => 'integer',
    ];

    /**
     * Boot method untuk generate kode distribusi otomatis
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($distribusi) {
            if (empty($distribusi->kode_distribusi)) {
                $distribusi->kode_distribusi = self::generateKodeDistribusi();
            }
        });

        // Event untuk logging delete operations
        static::deleting(function ($distribusi) {
            Log::info('Deleting distribusi', [
                'id' => $distribusi->id,
                'kode_distribusi' => $distribusi->kode_distribusi,
                'status' => $distribusi->status
            ]);
        });

        static::deleted(function ($distribusi) {
            Log::info('Distribusi deleted successfully', [
                'id' => $distribusi->id,
                'kode_distribusi' => $distribusi->kode_distribusi
            ]);
        });
    }

    /**
     * Generate kode distribusi unik
     */
    public static function generateKodeDistribusi()
    {
        $date = date('Ymd');
        $prefix = "DIST-{$date}-";
        
        // Cari kode terakhir untuk hari ini
        $lastDistribusi = self::where('kode_distribusi', 'LIKE', $prefix . '%')
                             ->orderBy('kode_distribusi', 'desc')
                             ->first();
        
        if ($lastDistribusi) {
            // Extract nomor urut terakhir
            $lastNumber = intval(substr($lastDistribusi->kode_distribusi, -3));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Relasi dengan PenerimaMBG
     */
    public function penerimaMBG()
    {
        return $this->hasMany(PenerimaMBG::class, 'kode_distribusi', 'kode_distribusi');
    }

    /**
     * Check apakah distribusi sudah memiliki data penerimaan
     * PERBAIKAN: Lebih robust dengan error handling
     */
    public function hasPenerimaan()
    {
        try {
            // Cek dengan multiple approach untuk memastikan
            $count = $this->penerimaMBG()->count();
            
            // Double check dengan query langsung jika perlu
            if ($count === 0) {
                $directCount = DB::table('penerima_mbg')
                                ->where('kode_distribusi', $this->kode_distribusi)
                                ->count();
                return $directCount > 0;
            }
            
            return $count > 0;
            
        } catch (\Exception $e) {
            Log::error('Error in hasPenerimaan method', [
                'distribusi_id' => $this->id,
                'kode_distribusi' => $this->kode_distribusi,
                'error' => $e->getMessage()
            ]);
            
            // Fallback: cek langsung ke database
            try {
                return DB::table('penerima_mbg')
                        ->where('kode_distribusi', $this->kode_distribusi)
                        ->exists();
            } catch (\Exception $fallbackError) {
                Log::error('Fallback hasPenerimaan also failed', [
                    'error' => $fallbackError->getMessage()
                ]);
                return false; // Jika semua gagal, anggap tidak ada penerimaan
            }
        }
    }

    /**
     * Check apakah distribusi dapat diedit
     */
    public function canBeEdited()
    {
        // Distribusi dapat diedit jika:
        // 1. Belum ada data penerimaan, ATAU
        // 2. Status masih 'rencana'
        return !$this->hasPenerimaan() || $this->status === 'rencana';
    }

    /**
     * Check apakah distribusi dapat dihapus
     */
    public function canBeDeleted()
    {
        try {
            // Distribusi dapat dihapus jika:
            // 1. Belum ada data penerimaan, DAN
            // 2. Status bukan 'selesai' (opsional, bisa dihilangkan)
            
            $hasPenerimaan = $this->hasPenerimaan();
            
            Log::info('Checking canBeDeleted', [
                'distribusi_id' => $this->id,
                'has_penerimaan' => $hasPenerimaan,
                'status' => $this->status
            ]);
            
            // Jika ada penerimaan, tidak bisa dihapus
            if ($hasPenerimaan) {
                return false;
            }
            
            // Jika status selesai, tidak bisa dihapus (opsional)
            // Komen baris ini jika ingin tetap bisa hapus yang status selesai
            // if ($this->status === 'selesai') {
            //     return false;
            // }
            
            return true;
            
        } catch (\Exception $e) {
            Log::error('Error in canBeDeleted method', [
                'distribusi_id' => $this->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Force delete distribusi dengan menghapus relasi terlebih dahulu
     */
    public function forceDeleteWithRelations()
    {
        try {
            DB::beginTransaction();
            
            // Hapus semua data penerima MBG terkait
            $deletedPenerima = $this->penerimaMBG()->delete();
            
            Log::info('Deleted related penerima_mbg records', [
                'distribusi_id' => $this->id,
                'deleted_count' => $deletedPenerima
            ]);
            
            // Hapus data distribusi
            $deleted = $this->delete();
            
            DB::commit();
            
            return $deleted;
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in forceDeleteWithRelations', [
                'distribusi_id' => $this->id,
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }

    /**
     * Get total porsi yang diterima
     * PERBAIKAN: Lebih robust dengan fallback
     */
    public function getTotalPorsiDiterimaAttribute()
    {
        try {
            // Opsi 1: Gunakan jumlah_porsi_aktual jika sudah diisi
            if ($this->jumlah_porsi_aktual !== null && $this->jumlah_porsi_aktual > 0) {
                return $this->jumlah_porsi_aktual;
            }
            
            // Opsi 2: Jika ada data penerimaan, anggap semua porsi rencana telah diterima
            if ($this->hasPenerimaan()) {
                return $this->jumlah_porsi_rencana;
            }
            
            // Opsi 3: Jika belum ada penerimaan, return 0
            return 0;
            
        } catch (\Exception $e) {
            Log::error('Error getting total porsi diterima', [
                'distribusi_id' => $this->id,
                'error' => $e->getMessage()
            ]);
            return 0;
        }
    }

    /**
     * Hitung persentase penerimaan berdasarkan jumlah porsi rencana.
     */
    public function getPersentasePenerimaanAttribute(): float
    {
        try {
            if ($this->jumlah_porsi_rencana == 0) {
                return 0;
            }

            $totalDiterima = $this->total_porsi_diterima;
            return round(($totalDiterima / $this->jumlah_porsi_rencana) * 100, 2);
            
        } catch (\Exception $e) {
            Log::error('Error calculating persentase penerimaan', [
                'distribusi_id' => $this->id,
                'error' => $e->getMessage()
            ]);
            return 0;
        }
    }

    /**
     * Format tanggal distribusi
     */
    public function getTanggalDistribusiFormattedAttribute()
    {
        try {
            return $this->tanggal_distribusi ? $this->tanggal_distribusi->format('d/m/Y') : '-';
        } catch (\Exception $e) {
            return '-';
        }
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeAttribute()
    {
        $statusClasses = [
            'rencana' => 'bg-secondary',
            'dalam_perjalanan' => 'bg-warning',
            'selesai' => 'bg-success'
        ];

        return $statusClasses[$this->status] ?? 'bg-secondary';
    }

    /**
     * Get status label yang lebih user-friendly
     */
    public function getStatusLabelAttribute()
    {
        $statusLabels = [
            'rencana' => 'Rencana',
            'dalam_perjalanan' => 'Dalam Perjalanan',
            'selesai' => 'Selesai'
        ];

        return $statusLabels[$this->status] ?? 'Tidak Diketahui';
    }

    /**
     * Scope untuk distribusi bulan ini
     */
    public function scopeThisMonth($query)
    {
        $now = Carbon::now();
        return $query->whereYear('tanggal_distribusi', $now->year)
                    ->whereMonth('tanggal_distribusi', $now->month);
    }

    /**
     * Scope untuk distribusi hari ini
     */
    public function scopeToday($query)
    {
        return $query->whereDate('tanggal_distribusi', Carbon::today());
    }

    /**
     * Scope untuk distribusi berdasarkan status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope untuk distribusi berdasarkan jenis sasaran
     */
    public function scopeByJenisSasaran($query, $jenis)
    {
        return $query->where('jenis_sasaran', $jenis);
    }

    /**
     * Scope untuk distribusi dalam rentang tanggal
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('tanggal_distribusi', [$startDate, $endDate]);
    }

    /**
     * Get count of related penerima MBG with error handling
     */
    public function getPenerimaMBGCount()
    {
        try {
            return $this->penerimaMBG()->count();
        } catch (\Exception $e) {
            Log::error('Error getting penerima MBG count', [
                'distribusi_id' => $this->id,
                'error' => $e->getMessage()
            ]);
            
            // Fallback dengan query langsung
            return DB::table('penerima_mbg')
                    ->where('kode_distribusi', $this->kode_distribusi)
                    ->count();
        }
    }
}