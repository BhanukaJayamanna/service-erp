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
        Schema::table('job_cards', function (Blueprint $table) {
            $table->text('supervisor_comments')->nullable()->after('supervisor_id');
            $table->string('approval_signature')->nullable()->after('supervisor_comments');
            $table->json('approval_metadata')->nullable()->after('approval_signature');
            $table->timestamp('supervisor_reviewed_at')->nullable()->after('approval_metadata');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_cards', function (Blueprint $table) {
            $table->dropColumn([
                'supervisor_comments',
                'approval_signature',
                'approval_metadata',
                'supervisor_reviewed_at'
            ]);
        });
    }
};