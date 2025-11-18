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
        Schema::create('barcode_scans', function (Blueprint $table) {
            $table->id();
            $table->string('barcode_value');
            $table->string('scan_type'); // product, vehicle, customer, etc.
            $table->unsignedBigInteger('scanned_item_id')->nullable(); // ID of the scanned item
            $table->string('scanned_item_type')->nullable(); // Model type
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('scan_context')->nullable(); // job_card, inventory, purchase_order
            $table->unsignedBigInteger('context_id')->nullable(); // ID of the context record
            $table->json('scan_metadata')->nullable(); // Additional scan data
            $table->string('scan_location')->nullable(); // GPS or location info
            $table->boolean('is_valid')->default(true);
            $table->text('validation_notes')->nullable();
            $table->timestamps();

            $table->index(['barcode_value', 'scan_type']);
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barcode_scans');
    }
};