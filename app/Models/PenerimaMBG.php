<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Distribusi;

class PenerimaMBG extends Model
{
    use HasFactory;

    protected $table = 'penerima_mbg';

    protected $fillable = [
        'kode_distribusi',
        'kode_penerimaan',
        'nama_penerima',
        'jabatan_penerima',
        'petugas_distribusi',
        'tanggal_penerimaan',
        'waktu_penerimaan',
        'lokasi_penerimaan',
        'foto_penerimaan',
        'catatan_penerima',
        'status_verifikasi',
        'keterangan_verifikasi',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'tanggal_penerimaan' => 'date',
        'waktu_penerimaan' => 'datetime',
        'verified_at' => 'datetime',
        'verified_by' => 'integer',
    ];

    protected $attributes = [
        'status_verifikasi' => 'pending',
    ];

    // RELATIONSHIPS
    
    public function distribusi()
    {
        return $this->belongsTo(Distribusi::class, 'kode_distribusi', 'kode_distribusi');
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // BOOT METHOD
    
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->kode_penerimaan)) {
                $model->kode_penerimaan = self::generateKodePenerimaan();
            }
            
            if (empty($model->status_verifikasi)) {
                $model->status_verifikasi = 'pending';
            }
        });
    }

    private static function generateKodePenerimaan()
    {
        $today = Carbon::now()->format('Ymd');
        $count = self::whereDate('created_at', Carbon::today())->count() + 1;
        return 'TERIMA-' . $today . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
    }

    // SCOPES
    
    public function scopeByDate(Builder $query, $date): Builder
    {
        return $query->whereDate('tanggal_penerimaan', $date);
    }

    public function scopeThisMonth(Builder $query): Builder
    {
        return $query->whereMonth('tanggal_penerimaan', now()->month)
                    ->whereYear('tanggal_penerimaan', now()->year);
    }

    public function scopeThisYear(Builder $query): Builder
    {
        return $query->whereYear('tanggal_penerimaan', now()->year);
    }

    public function scopeByStatus(Builder $query, $status): Builder
    {
        return $query->where('status_verifikasi', $status);
    }

    public function scopePendingVerifikasi(Builder $query): Builder
    {
        return $query->where('status_verifikasi', 'pending');
    }

    public function scopeTerverifikasi(Builder $query): Builder
    {
        return $query->where('status_verifikasi', 'terverifikasi');
    }

    public function scopeDitolak(Builder $query): Builder
    {
        return $query->where('status_verifikasi', 'ditolak');
    }

    // ACCESSORS & MUTATORS

    public function getTanggalPenerimaanFormattedAttribute(): string
    {
        return $this->tanggal_penerimaan ? $this->tanggal_penerimaan->translatedFormat('d F Y') : '';
    }

    public function getWaktuPenerimaanFormattedAttribute(): ?string
    {
        return $this->waktu_penerimaan ? $this->waktu_penerimaan->format('H:i') : null;
    }

    public function getWaktuPenerimaanLengkapAttribute(): ?string
    {
        return $this->waktu_penerimaan ? $this->waktu_penerimaan->format('d/m/Y H:i') : null;
    }

    public function getStatusVerifikasiBadgeAttribute(): string
    {
        $badges = [
            'pending' => 'bg-warning text-dark',
            'terverifikasi' => 'bg-success text-white',
            'ditolak' => 'bg-danger text-white'
        ];
        
        return $badges[$this->status_verifikasi] ?? 'bg-secondary text-white';
    }

    public function getStatusVerifikasiNamaAttribute(): string
    {
        $nama = [
            'pending' => 'Menunggu Verifikasi',
            'terverifikasi' => 'Terverifikasi',
            'ditolak' => 'Ditolak'
        ];
        
        return $nama[$this->status_verifikasi] ?? 'Tidak Diketahui';
    }

    // Accessor untuk URL foto penerimaan
    public function getFotoPenerimaanUrlAttribute(): ?string
    {
        if (empty($this->foto_penerimaan)) {
            return null;
        }
        
        return asset('storage/dokumentasi_penerimaan/' . $this->foto_penerimaan);
    }

    public function setTanggalPenerimaanAttribute($value): void
    {
        if ($value) {
            $this->attributes['tanggal_penerimaan'] = Carbon::parse($value)->format('Y-m-d');
        }
    }

    public function setWaktuPenerimaanAttribute($value): void
    {
        if ($value) {
            if (is_string($value)) {
                $this->attributes['waktu_penerimaan'] = Carbon::parse($value);
            } else {
                $this->attributes['waktu_penerimaan'] = $value;
            }
        }
    }

    public function setVerifiedByAttribute($value): void
    {
        if ($value !== null) {
            $this->attributes['verified_by'] = (int) $value;
        } else {
            $this->attributes['verified_by'] = null;
        }
    }

    // VERIFICATION METHODS

    public function verifikasi($status, $keterangan = null, $adminId = null): bool
    {
        $allowedStatus = ['pending', 'terverifikasi', 'ditolak'];
        if (!in_array($status, $allowedStatus)) {
            throw new \InvalidArgumentException("Status verifikasi tidak valid: {$status}");
        }

        if ($status === 'pending') {
            return $this->update([
                'status_verifikasi'     => 'pending',
                'keterangan_verifikasi' => null,
                'verified_by'           => null,
                'verified_at'           => null,
            ]);
        } else {
            // Jika adminId null, gunakan default user ID 1 (admin pertama)
            if ($adminId === null) {
                $adminId = 1;
            }
            
            // Jika adminId string "admin", coba cari user dengan username admin
            if (is_string($adminId) && !is_numeric($adminId)) {
                $user = \App\Models\User::where('username', $adminId)->first();
                if ($user) {
                    $adminId = $user->id;
                } else {
                    // Default ke admin pertama jika tidak ditemukan
                    $adminId = 1;
                }
            }
            
            // Pastikan adminId adalah integer yang valid
            $adminId = (int) $adminId;
            if ($adminId <= 0) {
                throw new \InvalidArgumentException("Admin ID harus berupa integer yang valid: {$adminId}");
            }

            return $this->update([
                'status_verifikasi'     => $status,
                'keterangan_verifikasi' => $keterangan,
                'verified_by'           => $adminId,
                'verified_at'           => now(),
            ]);
        }
    }

    public function canBeVerified(): bool
    {
        return $this->status_verifikasi === 'pending';
    }

    public function canBeEdited(): bool
    {
        return $this->status_verifikasi !== 'terverifikasi';
    }

    public function canBeDeleted(): bool
    {
        return $this->status_verifikasi !== 'terverifikasi';
    }

    public function isVerified(): bool
    {
        return $this->status_verifikasi === 'terverifikasi';
    }

    public function isRejected(): bool
    {
        return $this->status_verifikasi === 'ditolak';
    }

    public function isPending(): bool
    {
        return $this->status_verifikasi === 'pending';
    }

    // FOTO MANAGEMENT METHODS

    public function hasFoto(): bool
    {
        return !empty($this->foto_penerimaan) && 
               Storage::disk('public')->exists('dokumentasi_penerimaan/' . $this->foto_penerimaan);
    }

    public function deleteFotoLama(): void
    {
        if ($this->foto_penerimaan && Storage::disk('public')->exists('dokumentasi_penerimaan/' . $this->foto_penerimaan)) {
            Storage::disk('public')->delete('dokumentasi_penerimaan/' . $this->foto_penerimaan);
        }
    }

    public function setFotoPenerimaan($file): ?string
    {
        if (!$file) {
            return null;
        }

        // Hapus foto lama jika ada
        $this->deleteFotoLama();

        // Generate nama file unik
        $fileName = $this->kode_penerimaan . '_' . time() . '.' . $file->getClientOriginalExtension();
        
        // Simpan file ke storage/app/public/dokumentasi_penerimaan
        $file->storeAs('dokumentasi_penerimaan', $fileName, 'public');
        
        // Update database
        $this->update(['foto_penerimaan' => $fileName]);
        
        return $fileName;
    }

    public function getFotoPath(): ?string
    {
        if (!$this->foto_penerimaan) {
            return null;
        }

        return storage_path('app/public/dokumentasi_penerimaan/' . $this->foto_penerimaan);
    }

    public function getFotoSize(): ?int
    {
        if (!$this->hasFoto()) {
            return null;
        }

        return Storage::disk('public')->size('dokumentasi_penerimaan/' . $this->foto_penerimaan);
    }

    public function getFotoSizeFormatted(): ?string
    {
        $size = $this->getFotoSize();
        if (!$size) {
            return null;
        }

        return $this->formatBytes($size);
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }
}