<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add RentalConnect property fields.
     */
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->after('id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('area_id')
                ->nullable()
                ->after('user_id')
                ->constrained('areas')
                ->nullOnDelete();

            $table->string('title')->after('area_id');

            $table->text('description')->nullable()->after('title');

            $table->enum('property_type', [
                'room',
                'house',
                'apartment',
                'studio',
                'office',
                'shop',
                'other',
            ])->after('description');

            $table->decimal('rent_amount', 12, 2)->after('property_type');

            $table->enum('rent_period', [
                'daily',
                'weekly',
                'monthly',
                'yearly',
            ])->default('monthly')->after('rent_amount');

            $table->unsignedInteger('bedrooms')
                ->nullable()
                ->after('rent_period');

            $table->unsignedInteger('bathrooms')
                ->nullable()
                ->after('bedrooms');

            $table->decimal('size', 10, 2)
                ->nullable()
                ->after('bathrooms');

            $table->string('address')->nullable()->after('size');

            $table->decimal('latitude', 10, 7)
                ->nullable()
                ->after('address');

            $table->decimal('longitude', 10, 7)
                ->nullable()
                ->after('latitude');

            $table->enum('status', [
                'draft',
                'pending',
                'published',
                'rented',
                'rejected',
                'inactive',
            ])->default('draft')->after('longitude');

            $table->index('property_type');
            $table->index('rent_amount');
            $table->index('status');
            $table->index('user_id');
            $table->index('area_id');
        });
    }

    /**
     * Reverse the migration.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['area_id']);

            $table->dropIndex(['property_type']);
            $table->dropIndex(['rent_amount']);
            $table->dropIndex(['status']);
            $table->dropIndex(['user_id']);
            $table->dropIndex(['area_id']);

            $table->dropColumn([
                'user_id',
                'area_id',
                'title',
                'description',
                'property_type',
                'rent_amount',
                'rent_period',
                'bedrooms',
                'bathrooms',
                'size',
                'address',
                'latitude',
                'longitude',
                'status',
            ]);
        });
    }
};