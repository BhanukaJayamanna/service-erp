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
        Schema::table('customers', function (Blueprint $table) {
            // Authentication fields
            if (!Schema::hasColumn('customers', 'password')) {
                $table->string('password')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('customers', 'remember_token')) {
                $table->rememberToken()->after('password');
            }
            
            // Enhanced customer fields
            if (!Schema::hasColumn('customers', 'nic')) {
                $table->string('nic')->nullable()->after('id_number');
            }
            if (!Schema::hasColumn('customers', 'customer_type')) {
                $table->enum('customer_type', ['individual', 'corporate', 'fleet'])
                      ->default('individual')->after('status');
            }
            if (!Schema::hasColumn('customers', 'registration_date')) {
                $table->date('registration_date')->nullable()->after('customer_type');
            }
            if (!Schema::hasColumn('customers', 'emergency_contact')) {
                $table->string('emergency_contact')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('customers', 'preferred_contact_method')) {
                $table->enum('preferred_contact_method', ['phone', 'email', 'sms'])
                      ->default('phone')->after('emergency_contact');
            }
            if (!Schema::hasColumn('customers', 'notification_preferences')) {
                $table->json('notification_preferences')->nullable()->after('preferred_contact_method');
            }
            
            // Password management
            if (!Schema::hasColumn('customers', 'password_reset_at')) {
                $table->timestamp('password_reset_at')->nullable()->after('notification_preferences');
            }
            if (!Schema::hasColumn('customers', 'password_changed_at')) {
                $table->timestamp('password_changed_at')->nullable()->after('password_reset_at');
            }
            
            // Loyalty and engagement
            if (!Schema::hasColumn('customers', 'loyalty_points')) {
                $table->integer('loyalty_points')->default(0)->after('password_changed_at');
            }
            if (!Schema::hasColumn('customers', 'last_login_at')) {
                $table->timestamp('last_login_at')->nullable()->after('loyalty_points');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $columnsToDrop = [];
            
            if (Schema::hasColumn('customers', 'remember_token')) {
                $columnsToDrop[] = 'remember_token';
            }
            if (Schema::hasColumn('customers', 'nic')) {
                $columnsToDrop[] = 'nic';
            }
            if (Schema::hasColumn('customers', 'customer_type')) {
                $columnsToDrop[] = 'customer_type';
            }
            if (Schema::hasColumn('customers', 'registration_date')) {
                $columnsToDrop[] = 'registration_date';
            }
            if (Schema::hasColumn('customers', 'emergency_contact')) {
                $columnsToDrop[] = 'emergency_contact';
            }
            if (Schema::hasColumn('customers', 'preferred_contact_method')) {
                $columnsToDrop[] = 'preferred_contact_method';
            }
            if (Schema::hasColumn('customers', 'notification_preferences')) {
                $columnsToDrop[] = 'notification_preferences';
            }
            if (Schema::hasColumn('customers', 'password_reset_at')) {
                $columnsToDrop[] = 'password_reset_at';
            }
            if (Schema::hasColumn('customers', 'password_changed_at')) {
                $columnsToDrop[] = 'password_changed_at';
            }
            if (Schema::hasColumn('customers', 'loyalty_points')) {
                $columnsToDrop[] = 'loyalty_points';
            }
            if (Schema::hasColumn('customers', 'last_login_at')) {
                $columnsToDrop[] = 'last_login_at';
            }
            
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};