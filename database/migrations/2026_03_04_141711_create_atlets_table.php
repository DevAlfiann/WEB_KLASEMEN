<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('atlets', function (Blueprint $table) {
            $table->id();

            $table->string('nama');
            $table->string('asal'); // 🔥 Tambahkan ini
            $table->enum('kategori', ['Merah','Biru']); // 🔥 Tambahkan ini

            $table->integer('tanding')->default(0);
            $table->integer('menang')->default(0);
            $table->integer('kalah')->default(0);
            $table->integer('poin')->default(0);
            $table->integer('total_skor')->default(0);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('atlets');
    }
};