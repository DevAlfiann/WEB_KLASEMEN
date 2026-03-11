<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('pertandingan_silats', function (Blueprint $table) {
            $table->id();

            // Relasi Atlet
            $table->foreignId('merah_id')
                  ->constrained('atlets')
                  ->onDelete('cascade');

            $table->foreignId('biru_id')
                  ->constrained('atlets')
                  ->onDelete('cascade');

            // Skor
            $table->integer('skor_merah');
            $table->integer('skor_biru');

            // Status menang / kalah
            $table->enum('status_merah', ['menang','kalah']);
            $table->enum('status_biru', ['menang','kalah']);

            // Status pertandingan
            $table->string('status')->default('selesai');

            // Tanggal pertandingan
            $table->timestamp('tanggal')->useCurrent();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pertandingan_silats');
    }
};