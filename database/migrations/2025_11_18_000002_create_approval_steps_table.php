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
        Schema::create('approval_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workflow_id')->constrained('approval_workflows')->onDelete('cascade');
            $table->integer('step_order');
            $table->string('step_name'); // supervisor_review, manager_approval, etc.
            $table->unsignedBigInteger('approver_id')->nullable();
            $table->string('status')->default('pending'); // pending, approved, rejected, skipped
            $table->text('comments')->nullable();
            $table->json('approval_data')->nullable(); // Additional approval metadata
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('due_date')->nullable();
            $table->timestamps();

            $table->foreign('approver_id')->references('id')->on('users')->onDelete('set null');
            $table->unique(['workflow_id', 'step_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approval_steps');
    }
};