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
        Schema::create('paket_wisata', function (Blueprint $table) {
           $table->increments('id_paket');
            $table->unsignedInteger('id_destinasi')->nullable();
            $table->string('nama_paket', 100)->nullable();
            $table->decimal('harga', 12, 2)->nullable();
            $table->string('durasi', 50)->nullable();
            $table->text('fasilitas')->nullable();
            $table->text('deskripsi_paket')->nullable();

            // Foreign Key
            $table->foreign('id_destinasi')->references('id_destinasi')->on('destinasi')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paket_wisata');
    }
};