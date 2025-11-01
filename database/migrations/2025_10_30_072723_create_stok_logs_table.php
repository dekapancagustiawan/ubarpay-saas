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
        Schema::create('stoks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('obat_id')->constrained()->onDelete('cascade');
            $table->string('batch')->nullable();
            $table->date('tanggal_kadaluarsa')->nullable();
            $table->integer('jumlah')->default(0);
            $table->decimal('harga_beli', 12, 2)->nullable();
            $table->timestamps();

            $table->unique(['obat_id', 'batch', 'tanggal_kadaluarsa'], 'stok_unique_batch_exp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stoks');
    }
};
