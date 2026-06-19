<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Create apoteks table
        Schema::create('apoteks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Create apotek_users pivot table
        Schema::create('apotek_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('apotek_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->unique(['user_id', 'apotek_id']);
        });

        // 3. Insert default apotek
        $defaultApotekId = DB::table('apoteks')->insertGetId([
            'name' => 'Apotek UbarPay Default',
            'slug' => 'default',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Link all existing users to the default apotek
        $existingUsers = DB::table('users')->get();
        foreach ($existingUsers as $user) {
            DB::table('apotek_users')->insert([
                'user_id' => $user->id,
                'apotek_id' => $defaultApotekId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 5. Drop unique constraints on obats.kode and kategori_obats.nama
        Schema::table('obats', function (Blueprint $table) {
            $table->dropUnique('obats_kode_unique');
        });
        Schema::table('kategori_obats', function (Blueprint $table) {
            $table->dropUnique('kategori_obats_nama_unique');
        });

        // 6. Add apotek_id to operational tables
        $tables = [
            'suppliers',
            'obats',
            'stoks',
            'transaksi_obats',
            'kategori_obats',
            'customers',
            'metode_pembayaran',
            'activity_logs',
            'company_profiles',
            'company_galleries',
            'company_testimonies'
        ];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                // Add column as nullable first to allow data migration
                $table->foreignId('apotek_id')->nullable()->constrained('apoteks')->onDelete('cascade');
            });

            // Set default apotek_id for existing rows
            DB::table($tableName)->update(['apotek_id' => $defaultApotekId]);

            // Alter column to be not nullable
            Schema::table($tableName, function (Blueprint $table) {
                $table->unsignedBigInteger('apotek_id')->nullable(false)->change();
            });
        }

        // 7. Add composite unique constraints
        Schema::table('obats', function (Blueprint $table) {
            $table->unique(['apotek_id', 'kode']);
        });
        Schema::table('kategori_obats', function (Blueprint $table) {
            $table->unique(['apotek_id', 'nama']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Drop composite unique constraints
        Schema::table('obats', function (Blueprint $table) {
            $table->dropUnique(['apotek_id', 'kode']);
        });
        Schema::table('kategori_obats', function (Blueprint $table) {
            $table->dropUnique(['apotek_id', 'nama']);
        });

        // 2. Remove apotek_id column and foreign key from all tables
        $tables = [
            'suppliers',
            'obats',
            'stoks',
            'transaksi_obats',
            'kategori_obats',
            'customers',
            'metode_pembayaran',
            'activity_logs',
            'company_profiles',
            'company_galleries',
            'company_testimonies'
        ];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropForeign([$tableName . '_apotek_id_foreign']);
                $table->dropColumn('apotek_id');
            });
        }

        // 3. Restore original unique constraints
        Schema::table('obats', function (Blueprint $table) {
            $table->unique('kode');
        });
        Schema::table('kategori_obats', function (Blueprint $table) {
            $table->unique('nama');
        });

        // 4. Drop apotek tables
        Schema::dropIfExists('apotek_users');
        Schema::dropIfExists('apoteks');
    }
};
