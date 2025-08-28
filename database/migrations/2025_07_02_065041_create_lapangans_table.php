<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lapangans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategori_lapangans')->onDelete('cascade'); // Ganti 'id' menjadi 'kategori_id'
            $table->string('nama_lapangan');
            $table->string('lokasi');
            $table->text('fasilitas');
            $table->decimal('harga_perjam', 10, 2);
            $table->json('gambar')->nullable();
            $table->string('hari_buka');
            $table->time('jam_buka');
            $table->time('jam_tutup');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lapangans');
    }
};