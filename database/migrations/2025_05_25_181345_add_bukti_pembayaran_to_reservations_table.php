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
        Schema::table('reservations', function (Blueprint $table) {
            // Add kolom untuk bukti pembayaran jika belum ada
            if (!Schema::hasColumn('reservations', 'catatan_pembayaran')) {
                $table->text('catatan_pembayaran')->nullable()->after('bukti_pembayaran');
            }
            
            // Pastikan kolom bukti_pembayaran sudah ada dari migration sebelumnya
            // Jika belum ada, uncomment line di bawah:
            // $table->string('bukti_pembayaran')->nullable()->after('jumlah_dp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            if (Schema::hasColumn('reservations', 'catatan_pembayaran')) {
                $table->dropColumn('catatan_pembayaran');
            }
        });
    }
};
