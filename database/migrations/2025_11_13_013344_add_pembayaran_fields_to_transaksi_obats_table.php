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
        Schema::table('transaksi_obats', function (Blueprint $table) {
            $table->foreignId('metode_pembayaran_id')->nullable()->constrained('metode_pembayaran')->nullOnDelete();
            $table->string('status')->default('selesai'); // selesai / pending
            $table->string('no_kartu')->nullable(); // hanya diisi kalau debit
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksi_obats', function (Blueprint $table) {
            $table->dropColumn(['status', 'metode_pembayaran_id', 'no_kartu']);
        });
    }
};
