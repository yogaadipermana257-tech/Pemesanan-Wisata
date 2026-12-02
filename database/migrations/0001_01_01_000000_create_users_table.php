<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id_users');
            $table->string('nama', 100)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('password', 255)->nullable();
            $table->text('alamat')->nullable();
            $table->enum('role', ['admin', 'pelanggan'])->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};