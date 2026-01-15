<?php

use App\Models\User;

require __DIR__ . '/bootstrap/app.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    // Create test user
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    echo "✅ User created successfully!\n";
    echo "ID: " . $user->id . "\n";
    echo "Email: " . $user->email . "\n";

    // Generate JWT token
    $token = auth('api')->login($user);

    echo "\n✅ JWT Token generated!\n";
    echo "Token: " . $token . "\n";
    echo "\nToken Type: Bearer\n";
    echo "Expires in: 3600 seconds (1 hour)\n";

    echo "\n📝 Use this token in Authorization header:\n";
    echo "Authorization: Bearer " . $token . "\n";

} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
