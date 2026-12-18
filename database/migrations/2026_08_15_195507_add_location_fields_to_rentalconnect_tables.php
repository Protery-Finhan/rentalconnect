<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Regions
        |--------------------------------------------------------------------------
        */
        Schema::table('regions', function (Blueprint $table) {
            $table->string('name')->unique()->after('id');
            $table->string('code')->nullable()->unique()->after('name');
        });

        /*
        |--------------------------------------------------------------------------
        | Districts
        |--------------------------------------------------------------------------
        */
        Schema::table('districts', function (Blueprint $table) {
            $table->foreignId('region_id')
                ->after('id')
                ->constrained('regions')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('name')->after('region_id');

            $table->unique(['region_id', 'name']);
        });

        /*
        |--------------------------------------------------------------------------
        | Wards
        |--------------------------------------------------------------------------
        */
        Schema::table('wards', function (Blueprint $table) {
            $table->foreignId('district_id')
                ->after('id')
                ->constrained('districts')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('name')->after('district_id');

            $table->unique(['district_id', 'name']);
        });

        /*
        |--------------------------------------------------------------------------
        | Areas
        |--------------------------------------------------------------------------
        */
        Schema::table('areas', function (Blueprint $table) {
            $table->foreignId('ward_id')
                ->after('id')
                ->constrained('wards')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('name')->after('ward_id');

            $table->unique(['ward_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::table('areas', function (Blueprint $table) {
            $table->dropForeign(['ward_id']);
            $table->dropUnique(['areas_ward_id_name_unique']);
            $table->dropColumn(['ward_id', 'name']);
        });

        Schema::table('wards', function (Blueprint $table) {
            $table->dropForeign(['district_id']);
            $table->dropUnique(['wards_district_id_name_unique']);
            $table->dropColumn(['district_id', 'name']);
        });

        Schema::table('districts', function (Blueprint $table) {
            $table->dropForeign(['region_id']);
            $table->dropUnique(['districts_region_id_name_unique']);
            $table->dropColumn(['region_id', 'name']);
        });

        Schema::table('regions', function (Blueprint $table) {
            $table->dropUnique(['regions_name_unique']);
            $table->dropUnique(['regions_code_unique']);
            $table->dropColumn(['name', 'code']);
        });
    }
};