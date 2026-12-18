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
        Schema::table('property_images', function (Blueprint $table) {
            $table->foreignId('property_id')
                ->after('id')
                ->constrained('properties')
                ->cascadeOnDelete();

            $table->string('image_path')
                ->after('property_id');

            $table->boolean('is_primary')
                ->default(false)
                ->after('image_path');

            $table->unsignedInteger('sort_order')
                ->default(0)
                ->after('is_primary');

            $table->index(['property_id', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('property_images', function (Blueprint $table) {
            $table->dropForeign(['property_id']);
            $table->dropIndex(['property_id', 'sort_order']);

            $table->dropColumn([
                'property_id',
                'image_path',
                'is_primary',
                'sort_order',
            ]);
        });
    }
};