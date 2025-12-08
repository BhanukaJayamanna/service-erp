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
        Schema::table('products', function (Blueprint $table) {
            // Only add columns that don't exist
            if (!Schema::hasColumn('products', 'qr_code')) {
                $table->string('qr_code')->nullable()->after('barcode');
            }
            if (!Schema::hasColumn('products', 'barcode_metadata')) {
                $table->json('barcode_metadata')->nullable()->after('qr_code');
            }
            if (!Schema::hasColumn('products', 'brand')) {
                $table->string('brand')->nullable()->after('name');
            }
            if (!Schema::hasColumn('products', 'warranty_period')) {
                $table->string('warranty_period')->nullable()->after('description');
            }
            if (!Schema::hasColumn('products', 'scan_count')) {
                $table->integer('scan_count')->default(0)->after('status');
            }
            if (!Schema::hasColumn('products', 'last_scanned_at')) {
                $table->timestamp('last_scanned_at')->nullable()->after('scan_count');
            }
            
            // Add index only if barcode column exists
            if (Schema::hasColumn('products', 'barcode')) {
                try {
                    $table->index('barcode');
                } catch (\Exception $e) {
                    // Index might already exist
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Drop index if it exists
            try {
                $table->dropIndex(['barcode']);
            } catch (\Exception $e) {
                // Index might not exist
            }
            
            // Drop only columns that exist
            $columnsToDrop = [];
            if (Schema::hasColumn('products', 'qr_code')) {
                $columnsToDrop[] = 'qr_code';
            }
            if (Schema::hasColumn('products', 'barcode_metadata')) {
                $columnsToDrop[] = 'barcode_metadata';
            }
            if (Schema::hasColumn('products', 'brand')) {
                $columnsToDrop[] = 'brand';
            }
            if (Schema::hasColumn('products', 'warranty_period')) {
                $columnsToDrop[] = 'warranty_period';
            }
            if (Schema::hasColumn('products', 'scan_count')) {
                $columnsToDrop[] = 'scan_count';
            }
            if (Schema::hasColumn('products', 'last_scanned_at')) {
                $columnsToDrop[] = 'last_scanned_at';
            }
            
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};