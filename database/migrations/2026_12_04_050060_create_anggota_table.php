<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anggota', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            $table->foreignId('dpk_id')->nullable()->constrained('dpk')->nullOnDelete();
            $table->string('nama');
            $table->string('no_kta')->nullable()->unique();
            $table->string('barcode')->nullable()->unique();
            $table->text('alamat')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('jenis_kelamin')->nullable();
            $table->string('strata')->nullable();
            $table->string('kampus')->nullable();
            $table->string('jurusan')->nullable();
            $table->string('jenjang_kaderisasi')->nullable();
            $table->string('jabatan')->nullable();
            $table->string('status_keanggotaan')->default('aktif');
            $table->timestamps();
            $table->softDeletes();

            $table->index('status_keanggotaan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota');
    }
};
