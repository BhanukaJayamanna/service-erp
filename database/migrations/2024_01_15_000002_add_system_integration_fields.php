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
        // Add barcode column to products table if it doesn't exist
        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'barcode')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('barcode', 50)->nullable()->unique()->after('code');
                $table->index('barcode');
            });
        }

        // Add biometric_id to employees table if it doesn't exist
        if (Schema::hasTable('employees') && !Schema::hasColumn('employees', 'biometric_id')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->string('biometric_id', 50)->nullable()->unique()->after('employee_code');
                $table->time('shift_start_time')->nullable()->after('department');
                $table->time('shift_end_time')->nullable()->after('shift_start_time');
                $table->index('biometric_id');
            });
        }

        // Add fields to attendances table if they don't exist
        if (Schema::hasTable('attendances')) {
            $columns = Schema::getColumnListing('attendances');

            Schema::table('attendances', function (Blueprint $table) use ($columns) {
                if (!in_array('break_start_time', $columns)) {
                    $table->timestamp('break_start_time')->nullable()->after('clock_out');
                }
                if (!in_array('break_end_time', $columns)) {
                    $table->timestamp('break_end_time')->nullable()->after('break_start_time');
                }
                if (!in_array('break_minutes', $columns)) {
                    $table->integer('break_minutes')->default(0)->after('break_end_time');
                }
                if (!in_array('is_late', $columns)) {
                    $table->boolean('is_late')->default(false)->after('status');
                }
                if (!in_array('late_minutes_extra', $columns)) {
                    $table->integer('late_minutes_extra')->default(0)->after('is_late');
                }
                if (!in_array('is_early_departure', $columns)) {
                    $table->boolean('is_early_departure')->default(false)->after('late_minutes');
                }
                if (!in_array('early_departure_minutes', $columns)) {
                    $table->integer('early_departure_minutes')->default(0)->after('is_early_departure');
                }
                if (!in_array('overtime_minutes', $columns)) {
                    $table->integer('overtime_minutes')->default(0)->after('early_departure_minutes');
                }
                if (!in_array('working_minutes', $columns)) {
                    $table->integer('working_minutes')->default(0)->after('overtime_minutes');
                }
                if (!in_array('shift_start_time', $columns)) {
                    $table->time('shift_start_time')->nullable()->after('working_minutes');
                }
                if (!in_array('shift_end_time', $columns)) {
                    $table->time('shift_end_time')->nullable()->after('shift_start_time');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove barcode column from products table
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'barcode')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropIndex(['barcode']);
                $table->dropColumn('barcode');
            });
        }

        // Remove biometric fields from employees table
        if (Schema::hasTable('employees')) {
            $columns = Schema::getColumnListing('employees');

            Schema::table('employees', function (Blueprint $table) use ($columns) {
                if (in_array('biometric_id', $columns)) {
                    $table->dropIndex(['biometric_id']);
                    $table->dropColumn(['biometric_id', 'shift_start_time', 'shift_end_time']);
                }
            });
        }

        // Remove additional fields from attendances table
        if (Schema::hasTable('attendances')) {
            $columns = Schema::getColumnListing('attendances');

            $columnsToRemove = array_intersect([
                'break_start_time', 'break_end_time', 'break_minutes', 'is_late',
                'late_minutes', 'is_early_departure', 'early_departure_minutes',
                'overtime_minutes', 'working_minutes', 'shift_start_time', 'shift_end_time'
            ], $columns);

            if (!empty($columnsToRemove)) {
                Schema::table('attendances', function (Blueprint $table) use ($columnsToRemove) {
                    $table->dropColumn($columnsToRemove);
                });
            }
        }
    }
};
