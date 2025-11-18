<?php
// Simple test script to check vehicle update functionality
require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\DB;

// Test database connection
try {
    // Assuming SQLite database from the structure
    $pdo = new PDO('sqlite:database/database.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if vehicles table exists and show structure
    echo "Testing Vehicle Update Functionality\n";
    echo "====================================\n\n";
    
    // Show table structure
    echo "Vehicles table structure:\n";
    $stmt = $pdo->query("PRAGMA table_info(vehicles)");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($columns as $column) {
        echo "- {$column['name']} ({$column['type']}) " . 
             ($column['notnull'] ? "NOT NULL" : "NULL") . 
             ($column['pk'] ? " PRIMARY KEY" : "") . "\n";
    }
    
    echo "\nSample vehicle data:\n";
    $stmt = $pdo->query("SELECT * FROM vehicles LIMIT 1");
    $vehicle = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($vehicle) {
        foreach ($vehicle as $key => $value) {
            echo "- $key: $value\n";
        }
    } else {
        echo "No vehicles found in database.\n";
    }
    
    echo "\nCustomer-Vehicle pivot table structure:\n";
    $stmt = $pdo->query("PRAGMA table_info(customer_vehicles)");
    $pivotColumns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($pivotColumns as $column) {
        echo "- {$column['name']} ({$column['type']}) " . 
             ($column['notnull'] ? "NOT NULL" : "NULL") . 
             ($column['pk'] ? " PRIMARY KEY" : "") . "\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>