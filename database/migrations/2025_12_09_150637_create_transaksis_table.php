<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();

            // kolom utama transaksi
            $table->string('kode');
            $table->date('tanggal');
            $table->string('status')->default('pending');
            $table->integer('total');

            // detail transaksi
            $table->json('items')->nullable(); // WAJIB nullable
            $table->integer('total_harga');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('transaksi');
    }
};
