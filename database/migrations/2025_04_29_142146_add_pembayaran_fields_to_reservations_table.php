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
            $table->decimal('jumlah_dp', 12, 2)->nullable()->after('total_pembayaran');
            $table->string('bukti_pembayaran')->nullable()->after('jumlah_dp');
            $table->enum('status_pembayaran', ['belum bayar', 'dp', 'lunas'])->default('belum bayar')->after('bukti_pembayaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['jumlah_dp', 'bukti_pembayaran', 'status_pembayaran']);
        });
    }
};
