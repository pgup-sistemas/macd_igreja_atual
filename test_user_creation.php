<?php
// Test script to verify user creation fix
require_once 'vendor/autoload.php';
require_once 'src/Core/Database.php';
require_once 'src/Core/Model.php';
require_once 'src/Models/User.php';

use Src\Core\Database;
use Src\Models\User;

echo "=== Test User Creation Fix ===\n";

// Test database connection
try {
    $config = require 'config/database.php';
    $db = Database::getConnection($config['db']);
    echo "✓ Database connection successful\n";
} catch (Exception $e) {
    echo "✗ Database connection failed: " . $e->getMessage() . "\n";
    exit(1);
}

// Test User model
$userModel = new User($db);

// Test 1: Check if findByEmail works correctly
echo "\n--- Test 1: Email existence check ---\n";
$testEmail = 'test@example.com';
$existingUser = $userModel->findByEmail($testEmail);

if ($existingUser === null) {
    echo "✓ findByEmail() correctly returns null for non-existent email: $testEmail\n";
} else {
    echo "✗ findByEmail() found user for non-existent email: $testEmail\n";
    print_r($existingUser);
}

// Test 2: Try to create a user with valid data
echo "\n--- Test 2: User creation with valid data ---\n";
$testUserData = [
    'nome' => 'Test User',
    'email' => 'test_' . time() . '@example.com', // Unique email
    'senha' => 'test123456',
    'perfil' => 'lider',
    'ativo' => 1
];

try {
    $userId = $userModel->create($testUserData);
    echo "✓ User created successfully with ID: $userId\n";
    
    // Verify user was actually created
    $createdUser = $userModel->findById($userId);
    if ($createdUser && $createdUser['email'] === $testUserData['email']) {
        echo "✓ User verification successful\n";
    } else {
        echo "✗ User verification failed\n";
    }
} catch (Exception $e) {
    echo "✗ User creation failed: " . $e->getMessage() . "\n";
}

// Test 3: Try to create duplicate user
echo "\n--- Test 3: Duplicate email prevention ---\n";
try {
    $duplicateUserId = $userModel->create($testUserData);
    echo "✗ Duplicate user creation should have failed but succeeded with ID: $duplicateUserId\n";
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
        echo "✓ Duplicate email correctly prevented\n";
    } else {
        echo "? Duplicate prevention failed with unexpected error: " . $e->getMessage() . "\n";
    }
}

echo "\n=== Test Complete ===\n";
?>
