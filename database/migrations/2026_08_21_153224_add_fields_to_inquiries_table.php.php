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
        Schema::table('inquiries', function (Blueprint $table) {
            $table->foreignId('tenant_id')
                ->after('id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('property_id')
                ->after('tenant_id')
                ->constrained('properties')
                ->cascadeOnDelete();

            $table->text('message')
                ->after('property_id');

            $table->enum('status', [
                'pending',
                'read',
                'responded',
                'closed',
            ])
                ->default('pending')
                ->after('message');

            $table->unique(
                ['tenant_id', 'property_id'],
                'inquiries_tenant_property_unique'
            );

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropUnique('inquiries_tenant_property_unique');
            $table->dropIndex(['status']);

            $table->dropForeign(['property_id']);
            $table->dropForeign(['tenant_id']);

            $table->dropColumn([
                'tenant_id',
                'property_id',
                'message',
                'status',
            ]);
        });
    }
};