<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pinjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')
                ->constrained('anggota')
                ->cascadeOnDelete();
            $table->date('tanggal_pinjaman');
            $table->decimal('jumlah_pinjaman', 15, 2);
            $table->decimal('bunga', 5, 2)->default(0);
            $table->unsignedInteger('tenor');
            $table->enum('status', [
                'diajukan',
                'disetujui',
                'lunas',
                'ditolak'
            ])->default('diajukan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pinjaman');
    }
};
