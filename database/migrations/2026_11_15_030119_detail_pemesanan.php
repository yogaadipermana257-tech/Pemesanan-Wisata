<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pemesanan', function (Blueprint $table) {
            $table->increments('id_detail');
            $table->unsignedInteger('id_pemesanan')->nullable();
            $table->unsignedInteger('id_paket')->nullable();
            $table->date('tanggal_keberangkatan')->nullable();
            $table->decimal('harga_saat_pesan', 12, 0)->nullable();
            $table->decimal('subtotal', 12, 0)->nullable();

            // Foreign Keys
            $table->foreign('id_pemesanan')->references('id_pemesanan')->on('pemesanan')->onDelete('cascade');
            $table->foreign('id_paket')->references('id_paket')->on('paket_wisata')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pemesanan');
    }
};