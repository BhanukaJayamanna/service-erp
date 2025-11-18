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
        Schema::create('vehicle_material_compatibility', function (Blueprint $table) {
            $table->id();
            $table->string('vehicle_make');
            $table->string('vehicle_model')->nullable();
            $table->string('vehicle_year_from')->nullable();
            $table->string('vehicle_year_to')->nullable();
            $table->string('engine_type')->nullable(); // e.g., 'petrol', 'diesel', 'hybrid', 'electric'
            $table->string('engine_capacity')->nullable(); // e.g., '1.6L', '2.0L'
            $table->string('transmission')->nullable(); // e.g., 'manual', 'automatic'
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->enum('compatibility_type', ['required', 'recommended', 'alternative', 'incompatible'])->default('recommended');
            $table->decimal('quantity_min', 8, 2)->nullable(); // Minimum quantity needed
            $table->decimal('quantity_max', 8, 2)->nullable(); // Maximum quantity needed
            $table->string('specification')->nullable(); // Specific specs like viscosity for oil
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();

            // Indexes for better performance
            $table->index(['vehicle_make', 'vehicle_model'], 'vmc_make_model_idx');
            $table->index(['vehicle_year_from', 'vehicle_year_to'], 'vmc_year_range_idx');
            $table->index(['engine_type', 'engine_capacity'], 'vmc_engine_idx');
            $table->index(['product_id', 'compatibility_type'], 'vmc_product_type_idx');
            $table->index('is_active', 'vmc_active_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_material_compatibility');
    }
};
