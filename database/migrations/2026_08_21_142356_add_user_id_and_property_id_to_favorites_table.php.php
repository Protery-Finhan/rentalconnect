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
        Schema::table('favorites', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->after('id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('property_id')
                ->after('user_id')
                ->constrained('properties')
                ->cascadeOnDelete();

            $table->unique(
                ['user_id', 'property_id'],
                'favorites_user_property_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('favorites', function (Blueprint $table) {
            $table->dropUnique('favorites_user_property_unique');

            $table->dropForeign(['property_id']);
            $table->dropForeign(['user_id']);

            $table->dropColumn([
                'user_id',
                'property_id',
            ]);
        });
    }
};