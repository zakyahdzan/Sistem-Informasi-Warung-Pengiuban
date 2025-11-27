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
        Schema::table('profil_usaha', function (Blueprint $table) {
            $table->text('maps_link')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profil_usaha', function (Blueprint $table) {
            $table->string('maps_link', 255)->change(); // asumsinya sebelumnya VARCHAR(255)
        });
    }
};
