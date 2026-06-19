<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->json('payload')->nullable()->after('description');
        });

        DB::statement('ALTER TABLE transaksi_obats ALTER COLUMN no_kartu TYPE text');
    }

    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropColumn('payload');
        });

        DB::statement('ALTER TABLE transaksi_obats ALTER COLUMN no_kartu TYPE varchar(255)');
    }
};
