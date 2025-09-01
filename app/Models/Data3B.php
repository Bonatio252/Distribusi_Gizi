<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Data3B extends Model // ✅ GANTI dari Menu3B ke Data3B
{
    use HasFactory;

    protected $table = 'menu_3b'; // ✅ Table name tetap sama

    protected $fillable = [
        'sasaran',
        'kabupaten_kota',
        'alamat_3b',
        'jumlah_distribusi',
    ];

    protected $casts = [
        'jumlah_distribusi' => 'integer',
    ];

    // Scope untuk filter berdasarkan kabupaten/kota
    public function scopeByKabupatenKota($query, $kabupaten)
    {
        return $query->where('kabupaten_kota', 'like', '%' . $kabupaten . '%');
    }

    // Scope untuk filter berdasarkan sasaran
    public function scopeBySasaran($query, $sasaran)
    {
        return $query->where('sasaran', 'like', '%' . $sasaran . '%');
    }

    // Scope untuk data terbaru
    public function scopeLatest($query)
    {
        return $query->orderBy('created_at', 'desc');
    }
}