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
        Schema::create('mobils', function (Blueprint $table) {
            $table->id();
            $table->string('merk');
            $table->string('model');
            $table->string('plat')->unique();
            $table->date('tahun');
            $table->decimal('harga_perhari');
            $table->enum('status',['tersedia','dirental','perbaikan'])->default('tersedia');
            $table->string('gambar');
            $table->text('deskripsi');
            $table->integer('kapasitas');
            $table->string('transmisi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mobils');
    }
};
