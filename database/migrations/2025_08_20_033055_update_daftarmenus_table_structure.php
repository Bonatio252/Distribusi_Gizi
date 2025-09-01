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
        Schema::create('daftar_menus', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('jenis', ['siap_saji', 'nasi_lauk']); // Removed 'buah' option
            $table->json('komposisi'); // Store as JSON array
            $table->string('foto')->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            
            // Indexes
            $table->index(['status', 'jenis']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daftar_menus');
    }
};