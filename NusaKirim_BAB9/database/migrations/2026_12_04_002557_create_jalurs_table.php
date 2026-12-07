<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tb_jalur', function (Blueprint $table) {
            $table->id();
            $table->string('foto', 100)->nullable();
            $table->string('nama_jalur', 50);
            $table->integer('tarif');
            $table->text('deskripsi')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_jalur');
    }
};
