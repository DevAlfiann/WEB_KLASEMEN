<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
 public function up()
{
    Schema::create('kategoris', function (Blueprint $table) {
        $table->id();
        $table->string('nama'); // Contoh: Kelas A, Kelas B
        $table->timestamps();
    });
}
}
