<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->unsignedBigInteger('id_pengunjung');
            $table->decimal('jumlah_bayar', 10, 2);
            $table->timestamps();
        });

        if (Schema::hasTable('pengunjungs')) {
            Schema::table('transaksis', function (Blueprint $table) {
                $table->foreign('id_pengunjung')
                      ->references('id_pengunjung')
                      ->on('pengunjungs')
                      ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
