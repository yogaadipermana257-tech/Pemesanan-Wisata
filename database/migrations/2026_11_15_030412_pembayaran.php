<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->increments('id_pembayaran');
            $table->unsignedInteger('id_pemesanan')->nullable();
            $table->dateTime('tanggal_pembayaran')->nullable();
            $table->string('metode_pembayaran', 50)->nullable();
            $table->decimal('jumlah_pembayaran', 12, 0)->nullable();
            $table->string('bukti_pembayaran', 255)->nullable();
            $table->enum('status_pembayaran', ['berhasil', 'menunggu', 'ditolak'])->nullable();

            // Foreign Key
            $table->foreign('id_pemesanan')->references('id_pemesanan')->on('pemesanan')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};