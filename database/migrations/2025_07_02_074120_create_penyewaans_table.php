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
        Schema::create('penyewaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Ganti 'user_id'
            $table->foreignId('lapangan_id')->constrained('lapangans')->onDelete('cascade'); // Ganti 'id_tempat' menjadi 'tempat_id'
            $table->foreignId('metode_id')->constrained('kategori_pembayarans')->onDelete('cascade'); // Ganti 'id_kategori' menjadi 'kategori_id'
            $table->date('tanggal');
            $table->json('jam_sewa')->nullable();
            $table->integer('durasi');
            $table->decimal('total_sewa', 10, 2);
            $table->enum('status',['Terbayar','Belum Bayar'])->default('Belum Bayar');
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
        Schema::dropIfExists('penyewaans');
    }
};