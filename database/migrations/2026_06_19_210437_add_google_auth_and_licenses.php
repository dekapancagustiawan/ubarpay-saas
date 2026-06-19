<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Add google_id to users
        Schema::table('users', function (Blueprint $table) {
            $table->string('google_id')->nullable()->after('email');
        });

        // 2. Add role to apotek_users
        Schema::table('apotek_users', function (Blueprint $table) {
            $table->string('role')->default('staff')->after('apotek_id');
        });

        // 3. Create licenses table
        Schema::create('licenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apotek_id')->constrained()->onDelete('cascade');
            $table->string('status')->default('trial');
            $table->timestamp('trial_started_at')->nullable();
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('licenses');
        Schema::table('apotek_users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('google_id');
        });
    }
};
