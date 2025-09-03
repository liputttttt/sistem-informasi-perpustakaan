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
        Schema::create('users', function (Blueprint $table) {
    $table->string('id', 10)->primary(); // Contoh: ADM001 atau PTG001
    $table->string('username', 50)->unique();
    $table->string('password');
    $table->string('nama', 50);
    $table->string('email', 100)->unique();
    $table->enum('jenis_kelamin', ['L', 'P']);
    $table->string('no_hp', 20)->nullable();
    $table->enum('hak_akses', ['admin', 'petugas']); // menggantikan is_admin dan role
    $table->string('jabatan', 50)->nullable();
    $table->string('alamat', 255)->nullable();
    $table->string('foto', 255)->default('default.png');
    $table->rememberToken();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};