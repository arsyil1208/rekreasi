<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scan_tickets', function (Blueprint $table) {
            $table->id('id_scan');
            $table->unsignedBigInteger('id_transaksi');
            $table->string('id_tiket');
            $table->string('jenis_tiket');
            $table->timestamps();
        });

        if (Schema::hasTable('transaksis')) {
            Schema::table('scan_tickets', function (Blueprint $table) {
                $table->foreign('id_transaksi')
                      ->references('id_transaksi')
                      ->on('transaksis')
                      ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('scan_tickets');
    }
};
