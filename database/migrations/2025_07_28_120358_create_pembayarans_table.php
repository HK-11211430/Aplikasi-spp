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
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel siswa. Jika siswa dihapus, data pembayaran juga terhapus.
            $table->foreignId('siswa_id')->constrained()->onDelete('cascade');
            $table->date('tanggal_bayar');
            $table->string('bulan_dibayar'); // e.g., "Januari", "Februari"
            $table->string('tahun_dibayar'); // e.g., "2024"
            $table->decimal('jumlah_bayar', 10, 2);
            $table->string('status')->default('Lunas'); // Status pembayaran, e.g., Lunas, Belum Lunas
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
        Schema::dropIfExists('siswas');
    }
};
