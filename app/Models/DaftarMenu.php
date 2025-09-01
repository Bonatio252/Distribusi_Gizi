<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class DaftarMenu extends Model
{
    use HasFactory;

    protected $table = 'daftar_menus';

    protected $fillable = [
        'nama',
        'jenis',
        'komposisi',
        'foto',
        'keterangan',
        'status'
    ];

    protected $casts = [
        'komposisi' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Constants for options - Removed 'buah' option
    const JENIS_OPTIONS = [
        'siap_saji',
        'nasi_lauk'
    ];

    const STATUS_OPTIONS = [
        'active',
        'inactive'
    ];

    // Accessors
    public function getFotoUrlAttribute()
    {
        if ($this->foto) {
            return Storage::url($this->foto);
        }
        return null;
    }

    public function getJenisLabelAttribute()
    {
        switch ($this->jenis) {
            case 'siap_saji':
                return 'Siap Saji';
            case 'nasi_lauk':
                return 'Nasi + Lauk';
            default:
                return ucfirst(str_replace('_', ' ', $this->jenis));
        }
    }

    public function getStatusLabelAttribute()
    {
        return $this->status === 'active' ? 'Aktif' : 'Tidak Aktif';
    }

    public function getStatusBadgeClassAttribute()
    {
        return $this->status === 'active' ? 'bg-success' : 'bg-warning';
    }

    public function getKomposisiArrayAttribute()
    {
        return $this->komposisi ?? [];
    }

    public function getKomposisiStringAttribute()
    {
        if (is_array($this->komposisi) && !empty($this->komposisi)) {
            return collect($this->komposisi)
                ->map(function ($jumlah, $bahan) {
                    return "$bahan: $jumlah";
                })
                ->join("\n");
        }
        return '';
    }

    // Helper methods
    public function hasPhoto()
    {
        return !empty($this->foto) && Storage::disk('public')->exists($this->foto);
    }

    public function getTotalIngredients()
    {
        return count($this->komposisi ?? []);
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function activate()
    {
        return $this->update(['status' => 'active']);
    }

    public function deactivate()
    {
        return $this->update(['status' => 'inactive']);
    }

    public function toggleStatus()
    {
        $newStatus = $this->status === 'active' ? 'inactive' : 'active';
        return $this->update(['status' => $newStatus]);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    public function scopeByJenis($query, $jenis)
    {
        return $query->where('jenis', $jenis);
    }

    public function scopeWithPhoto($query)
    {
        return $query->whereNotNull('foto');
    }

    public function scopeWithoutPhoto($query)
    {
        return $query->whereNull('foto');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('nama', 'LIKE', "%{$search}%")
              ->orWhere('keterangan', 'LIKE', "%{$search}%");
        });
    }

    // Boot method for model events
    protected static function boot()
    {
        parent::boot();

        // Delete photo when model is deleted
        static::deleting(function ($model) {
            if ($model->foto) {
                Storage::disk('public')->delete($model->foto);
            }
        });
    }
}