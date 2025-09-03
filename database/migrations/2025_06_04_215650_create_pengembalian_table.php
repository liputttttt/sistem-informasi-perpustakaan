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
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->string('kd_pengembalian', 10)->primary(); // Primary key
            $table->date('tgl_pengembalian');
            $table->string('kd_peminjaman', 10);
            $table->string('user_id', 10);
            $table->integer('denda')->default(0);
            $table->enum('status_pengembalian', ['Tepat Waktu', 'Terlambat', 'Hilang']);

            // Foreign keys
            $table->foreign('kd_peminjaman')
                  ->references('kd_peminjaman')->on('peminjaman')->onDelete('cascade');
            $table->foreign('user_id')
                  ->references('id')->on('users')->onDelete('cascade'); // Pastikan 'id' adalah PK di users

            $table->timestamps(); // created_at dan updated_at
        });

        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
