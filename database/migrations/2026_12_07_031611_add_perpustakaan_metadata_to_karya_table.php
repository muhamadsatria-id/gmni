<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('karya', function (Blueprint $table) {
            $table->unsignedInteger('jumlah_halaman')->nullable()->after('dapus');
            $table->string('format_berkas')->nullable()->after('jumlah_halaman');
            $table->string('ukuran_file')->nullable()->after('format_berkas');
        });
    }

    public function down(): void
    {
        Schema::table('karya', function (Blueprint $table) {
            $table->dropColumn(['jumlah_halaman', 'format_berkas', 'ukuran_file']);
        });
    }
};
