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
        Schema::create('menu_reservation', function (Blueprint $table) {
            $table->id();
            
            // PERBAIKAN: Gunakan nama table yang benar
            $table->foreignId('menu_id')->references('id_menu')->on('menu')->onDelete('cascade');
            $table->foreignId('reservation_id')->constrained('reservations')->onDelete('cascade');
            
            $table->integer('jumlah')->default(1);
            $table->decimal('harga_saat_pesan', 10, 2)->nullable(); // Tambah kolom ini
            $table->timestamps();
            
            // Prevent duplicate
            $table->unique(['menu_id', 'reservation_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_reservation');
    }
};

