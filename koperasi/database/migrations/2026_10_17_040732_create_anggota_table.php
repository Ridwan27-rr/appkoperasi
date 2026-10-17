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
    Schema::create('anggota', function (Blueprint $table) {
        $table->id();
        $table->string('no_anggota')->unique();
        $table->string('nama');
        $table->text('alamat')->nullable();
        $table->string('no_hp', 20)->nullable();
        $table->date('tanggal_bergabung');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggota');
    }
};
