<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pinjaman', function (Blueprint $table) {
            // Siapa & kapan memutuskan (menyetujui atau menolak) pengajuan
            $table->foreignId('diputuskan_oleh')
                ->nullable()
                ->after('status')
                ->constrained('users')
                ->nullOnDelete();
            $table->dateTime('diputuskan_pada')
                ->nullable()
                ->after('diputuskan_oleh');

            // Siapa & kapan dana dicairkan (oleh bendahara)
            $table->foreignId('dicairkan_oleh')
                ->nullable()
                ->after('diputuskan_pada')
                ->constrained('users')
                ->nullOnDelete();
            $table->dateTime('dicairkan_pada')
                ->nullable()
                ->after('dicairkan_oleh');
        });
    }

    public function down(): void
    {
        Schema::table('pinjaman', function (Blueprint $table) {
            $table->dropConstrainedForeignId('diputuskan_oleh');
            $table->dropConstrainedForeignId('dicairkan_oleh');
            $table->dropColumn(['diputuskan_pada', 'dicairkan_pada']);
        });
    }
};
