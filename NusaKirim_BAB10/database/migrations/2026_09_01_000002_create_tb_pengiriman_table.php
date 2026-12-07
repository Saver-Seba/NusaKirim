<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pengiriman', function (Blueprint $table) {
            $table->id();
            $table->string('no_resi', 20)->unique();
            $table->string('pengirim', 50);
            $table->string('tujuan', 100);
            $table->unsignedBigInteger('id_jalur');
            $table->foreign('id_jalur')
                  ->references('id')
                  ->on('tb_jalur')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
            $table->string('status', 20)->default('Diproses');
            $table->date('tanggal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pengiriman');
    }
};
