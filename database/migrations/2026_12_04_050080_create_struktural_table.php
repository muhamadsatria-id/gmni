<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('struktural', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->nullable()->constrained('anggota')->nullOnDelete();
            $table->foreignId('dpk_id')->nullable()->constrained('dpk')->nullOnDelete();
            $table->string('tingkat')->default('dpc');
            $table->string('jabatan');
            $table->string('periode');
            $table->integer('urutan')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tingkat', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('struktural');
    }
};
