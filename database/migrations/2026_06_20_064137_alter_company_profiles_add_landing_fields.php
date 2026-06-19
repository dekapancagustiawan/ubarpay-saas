<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->boolean('is_public')->default(false);
            $table->string('tagline')->nullable();
            $table->text('operating_hours')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->json('featured_products')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'is_public',
                'tagline',
                'operating_hours',
                'whatsapp_number',
                'facebook_url',
                'instagram_url',
                'featured_products'
            ]);
        });
    }
};
