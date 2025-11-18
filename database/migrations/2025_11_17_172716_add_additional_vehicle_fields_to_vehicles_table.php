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
        Schema::table('vehicles', function (Blueprint $table) {
            $table->string('transmission')->nullable()->after('fuel_type');
            $table->integer('engine_capacity')->nullable()->after('transmission');
            $table->string('engine_number')->nullable()->after('engine_capacity');
            $table->string('chassis_number')->nullable()->after('engine_number');
            $table->integer('current_mileage')->nullable()->after('chassis_number');
            $table->date('purchase_date')->nullable()->after('current_mileage');
            $table->string('insurance_company')->nullable()->after('purchase_date');
            $table->date('insurance_expiry')->nullable()->after('insurance_company');
            $table->text('notes')->nullable()->after('insurance_expiry');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn([
                'transmission',
                'engine_capacity',
                'engine_number',
                'chassis_number',
                'current_mileage',
                'purchase_date',
                'insurance_company',
                'insurance_expiry',
                'notes'
            ]);
        });
    }
};
