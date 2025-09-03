<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->string('id_buku', 10)->primary();
            $table->string('judul_buku', 100);
            $table->string('id_kategori', 10);
            $table->string('id_pengarang', 10);
            $table->string('id_penerbit', 10);
            $table->string('id_rak', 5);
            $table->integer('thn_terbit');
            $table->integer('jumlah');
            $table->timestamps();

            // Foreign Keys
            $table->foreign('id_kategori')->references('id_kategori')->on('kategori')->onDelete('cascade');
            $table->foreign('id_pengarang')->references('id_pengarang')->on('pengarang')->onDelete('cascade');
            $table->foreign('id_penerbit')->references('id_penerbit')->on('penerbit')->onDelete('cascade');
            $table->foreign('id_rak')->references('id_rak')->on('rak')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
