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
        Schema::table('service_types', function (Blueprint $table) {
            $table->enum('vehicle_type', ['sedan', 'suv', 'hatchback', 'pickup', 'van', 'truck', 'motorcycle', 'other', 'all'])
                  ->default('all')->after('category');
            $table->boolean('is_default')->default(false)->after('vehicle_type');
            $table->integer('sort_order')->default(0)->after('is_default');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_types', function (Blueprint $table) {
            $table->dropColumn(['vehicle_type', 'is_default', 'sort_order']);
        });
    }
};
