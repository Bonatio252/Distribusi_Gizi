<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('penerima_mbg', function (Blueprint $table) {
            $table->id();
            $table->string('kode_distribusi')->comment('Referensi ke tabel distribusi');
            $table->string('kode_penerimaan')->unique()->comment('Kode unik penerimaan yang auto-generate');
            $table->string('nama_penerima');
            $table->string('jabatan_penerima');
            $table->string('petugas_distribusi')->comment('Nama petugas yang melakukan distribusi');
            $table->date('tanggal_penerimaan');
            $table->datetime('waktu_penerimaan');
            $table->text('lokasi_penerimaan')->comment('Lokasi penerimaan dalam bentuk teks');
            $table->string('foto_penerimaan')->nullable()->comment('Nama file foto dokumentasi penerimaan');
            $table->text('catatan_penerima')->nullable();
            $table->enum('status_verifikasi', ['pending', 'terverifikasi', 'ditolak'])->default('pending');
            $table->text('keterangan_verifikasi')->nullable()->comment('Keterangan dari admin saat verifikasi/penolakan');
            $table->unsignedBigInteger('verified_by')->nullable()->comment('ID user yang melakukan verifikasi');
            $table->timestamp('verified_at')->nullable()->comment('Timestamp kapan diverifikasi');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');
            
            // Indexes untuk performa query
            $table->index(['kode_distribusi', 'status_verifikasi'], 'idx_distribusi_status');
            $table->index(['tanggal_penerimaan', 'status_verifikasi'], 'idx_tanggal_status');
            $table->index('status_verifikasi');
            $table->index('kode_penerimaan');
            $table->index('kode_distribusi');
            $table->index('tanggal_penerimaan');
            $table->index('verified_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penerima_mbg');
    }
};