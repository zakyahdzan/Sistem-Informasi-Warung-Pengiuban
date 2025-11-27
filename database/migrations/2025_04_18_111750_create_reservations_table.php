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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pemesan');
            $table->string('email')->nullable();
            $table->string('no_hp')->nullable();
            $table->date('tanggal_reservasi');
            $table->time('jam_reservasi');
            $table->integer('jumlah_orang');
            $table->foreignId('meja_id')->constrained('mejas')->onDelete('cascade');
            $table->text('catatan')->nullable();
            $table->string('kode_invoice')->unique();
            $table->decimal('total_pembayaran', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
