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
        Schema::create('distribusi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_distribusi')->unique()->comment('Kode unik distribusi (DIST-YYYYMMDD-XXX)');
            $table->enum('jenis_sasaran', ['anak_sekolah', '3b'])->comment('Jenis sasaran: anak_sekolah atau 3b (Balita, Bumil, Busui)');
            $table->string('nama_sekolah_lembaga')->comment('Nama sekolah atau lembaga tujuan');
            $table->text('alamat_tujuan')->comment('Alamat lengkap tujuan distribusi');
            $table->date('tanggal_distribusi')->comment('Tanggal rencana distribusi');
            $table->string('jenis_menu')->comment('Jenis menu yang akan didistribusikan');
            $table->integer('jumlah_porsi_rencana')->unsigned()->default(0)->comment('Jumlah porsi yang direncanakan');
            $table->integer('jumlah_porsi_aktual')->unsigned()->nullable()->comment('Jumlah porsi yang benar-benar didistribusikan');
            $table->string('petugas_distribusi')->comment('Nama petugas/tim yang bertugas mendistribusikan');
            $table->enum('status', ['rencana', 'dalam_perjalanan', 'selesai'])
                  ->default('rencana')
                  ->comment('Status distribusi: rencana, dalam_perjalanan, selesai');
            $table->text('catatan')->nullable()->comment('Catatan tambahan distribusi');
            $table->timestamps();
            
            // Indexes untuk optimasi query
            $table->index(['tanggal_distribusi'], 'idx_tanggal_distribusi');
            $table->index(['jenis_sasaran'], 'idx_jenis_sasaran');
            $table->index(['status'], 'idx_status');
            $table->index(['created_at'], 'idx_created_at');
            
            // Composite index untuk filter yang sering digunakan
            $table->index(['tanggal_distribusi', 'status'], 'idx_tanggal_status');
            $table->index(['jenis_sasaran', 'status'], 'idx_sasaran_status');
            $table->index(['kode_distribusi'], 'idx_kode_distribusi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('distribusi');
    }
};