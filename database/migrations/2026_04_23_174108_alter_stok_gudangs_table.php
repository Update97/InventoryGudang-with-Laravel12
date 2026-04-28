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
        Schema::table('stok_gudangs', function (Blueprint $table) {
        // 1. Tambahkan kolom foreign key baru
        $table->foreignId('lokasi_id')->nullable()->after('stok_sekarang')->constrained('lokasi_gudangs')->onDelete('cascade');
        
        // 2. Hapus kolom lama yang berbentuk string
        $table->dropColumn('lokasi_gudang');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
