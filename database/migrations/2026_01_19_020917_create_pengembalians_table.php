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
        Schema::create('pengembalians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peminjaman_id')->constrained('peminjamen')->onDelete('cascade');
            $table->date('tanggal_pengembalian');
            $table->integer('jumlah_dikembalikan');
            $table->string('kondisi_alat')->default('baik'); // baik, rusak
            $table->text('catatan')->nullable();
            $table->decimal('denda', 10, 2)->default(0);
            $table->foreignId('diterima_oleh')->nullable()->constrained('users', 'id')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengembalians');
    }
};
