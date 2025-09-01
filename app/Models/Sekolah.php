<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sekolah extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan model ini
     */
    protected $table = 'sekolah';

    /**
     * Primary key untuk tabel
     */
    protected $primaryKey = 'id';

    /**
     * Apakah menggunakan timestamps
     */
    public $timestamps = true;

    /**
     * Field yang bisa diisi secara mass assignment
     */
    protected $fillable = [
        'sasaran',
        'kabupaten_kota',
        'alamat_sekolah',
        'jumlah_distribusi',
    ];

    /**
     * Field yang tidak boleh diisi secara mass assignment
     * Kosongkan karena kita sudah define $fillable
     */
    protected $guarded = [];

    /**
     * Type casting untuk attributes
     */
    protected $casts = [
        'jumlah_distribusi' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Scope untuk filter berdasarkan kabupaten/kota
    public function scopeByKabupatenKota($query, $kabupatenKota)
    {
        return $query->where('kabupaten_kota', 'like', '%' . $kabupatenKota . '%');
    }

    // Scope untuk filter berdasarkan sasaran
    public function scopeBySasaran($query, $sasaran)
    {
        return $query->where('sasaran', $sasaran);
    }

    // Scope untuk data terbaru
    public function scopeLatest($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    // Scope untuk mengurutkan berdasarkan nama kabupaten/kota
    public function scopeOrderByKabupaten($query)
    {
        return $query->orderBy('kabupaten_kota', 'asc');
    }

    // Accessor untuk format nama kabupaten/kota
    public function getKabupatenKotaFormattedAttribute()
    {
        return ucwords(strtolower($this->kabupaten_kota));
    }

    // Accessor untuk format alamat lengkap
    public function getAlamatLengkapAttribute()
    {
        return $this->alamat_sekolah . ', ' . $this->kabupaten_kota;
    }


    // Method untuk mendapatkan total distribusi per kabupaten/kota
    public static function getTotalDistribusiByKabupaten()
    {
        return self::selectRaw('kabupaten_kota, SUM(jumlah_distribusi) as total_distribusi')
                   ->groupBy('kabupaten_kota')
                   ->orderBy('total_distribusi', 'desc')
                   ->get();
    }

    // Method untuk mendapatkan statistik berdasarkan sasaran
    public static function getStatistikSasaran()
    {
        return self::selectRaw('sasaran, COUNT(*) as jumlah_sekolah, SUM(jumlah_distribusi) as total_distribusi')
                   ->groupBy('sasaran')
                   ->orderBy('jumlah_sekolah', 'desc')
                   ->get();
    }
}