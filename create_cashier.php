<?php

// Quick script to create a cashier user
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

try {
    $cashier = User::create([
        'name' => 'Test Cashier',
        'email' => 'cashier@servicestation.com',
        'password' => Hash::make('password123'),
        'phone' => '123-456-7891',
        'user_type' => 'cashier',
        'status' => 'active',
        'email_verified_at' => now(),
    ]);
    
    echo "✅ Cashier created successfully!\n";
    echo "Email: cashier@servicestation.com\n";
    echo "Password: password123\n";
    echo "User Type: cashier\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}