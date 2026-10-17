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
    Schema::create('angsuran', function (Blueprint $table) {
        $table->id();
        $table->foreignId('pinjaman_id')
              ->constrained('pinjaman')
              ->cascadeOnDelete();
        $table->unsignedInteger('angsuran_ke');
        $table->date('tanggal_bayar');
        $table->decimal('jumlah_bayar', 15, 2);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('angsuran');
    }
};
