<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('angsuran', function (Blueprint $table) {
            // Siapa (bendahara) yang mencatat pembayaran angsuran
            $table->foreignId('dicatat_oleh')
                ->nullable()
                ->after('jumlah_bayar')
                ->constrained('users')
                ->nullOnDelete();

            // Satu angsuran ke-N hanya boleh tercatat sekali per pinjaman
            $table->unique(['pinjaman_id', 'angsuran_ke']);
        });
    }

    public function down(): void
    {
        Schema::table('angsuran', function (Blueprint $table) {
            $table->dropUnique(['pinjaman_id', 'angsuran_ke']);
            $table->dropConstrainedForeignId('dicatat_oleh');
        });
    }
};
