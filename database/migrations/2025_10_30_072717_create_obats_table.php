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
        Schema::create('obats', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('jenis')->nullable();
            $table->string('dosis')->nullable();
            $table->decimal('harga_jual', 12, 2);
            $table->decimal('harga_beli', 12, 2)->nullable();
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->integer('stok')->default(0);
            $table->integer('min_stok')->default(10);
            $table->date('kadaluarsa')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obats');
    }
};
