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
        Schema::create('suplayers', function (Blueprint $table) {
            $table->id('id_supplier');
            $table->foreignId('id_kategori')
                  ->references('id_kategori')
                  ->on('kategori') // mengarah ke tabel kategoris
                  ->onDelete('cascade');
            $table->string('nama');
            $table->string('profile');
            $table->string('email');
            $table->text('alamat');
            $table->string('no_telpon');
            $table->string('photo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suplayers');
    }
};
