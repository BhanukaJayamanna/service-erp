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
        Schema::create('approval_workflows', function (Blueprint $table) {
            $table->id();
            $table->string('workflow_type'); // job_card, purchase_order, etc.
            $table->unsignedBigInteger('workflow_id'); // ID of the related record
            $table->string('current_step')->default('pending'); // pending, supervisor_review, manager_approval, approved, rejected
            $table->unsignedBigInteger('current_approver_id')->nullable();
            $table->json('approval_hierarchy'); // Array of approval levels
            $table->json('metadata')->nullable(); // Additional workflow data
            $table->timestamp('started_at');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->foreign('current_approver_id')->references('id')->on('users')->onDelete('set null');
            $table->index(['workflow_type', 'workflow_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approval_workflows');
    }
};