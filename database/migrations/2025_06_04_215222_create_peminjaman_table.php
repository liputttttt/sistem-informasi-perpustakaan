<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->string('kd_peminjaman', 10)->primary(); // Kode peminjaman
            $table->enum('status', ['Dipinjam', 'Selesai']); // Status peminjaman
            $table->date('tgl_pinjam'); // Tanggal peminjaman
            $table->date('tgl_kembali'); // Tanggal pengembalian
            $table->string('id_buku', 10); // Kode buku
            $table->string('nisn', 10); // Nomor induk siswa
            $table->string('user_id', 10); // ID user (admin/petugas)
            $table->integer('perpanjangan_count')->default(0); // Jumlah perpanjangan peminjaman

            // Foreign Key Constraints
            $table->foreign('id_buku')->references('id_buku')->on('buku')->onDelete('cascade');
            $table->foreign('nisn')->references('nisn')->on('siswa')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        
            $table->timestamps(); // Timestamps untuk created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
