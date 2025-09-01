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
        Schema::table('penerima_mbg', function (Blueprint $table) {
            // Tambah foreign key constraint untuk kode_distribusi
            $table->foreign('kode_distribusi')
                  ->references('kode_distribusi')
                  ->on('distribusi')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penerima_mbg', function (Blueprint $table) {
            $table->dropForeign(['kode_distribusi']);
        });
    }
};