<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_3b', function (Blueprint $table) {
            $table->id();
            $table->string('sasaran');
            $table->string('kabupaten_kota');
            $table->text('alamat_3b');
            $table->integer('jumlah_distribusi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_3b');
    }
};