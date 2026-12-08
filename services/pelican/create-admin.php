<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = getenv('ADMIN_EMAIL') ?: 'admin@example.com';
$username = getenv('ADMIN_USERNAME') ?: 'admin';
$password = getenv('ADMIN_PASSWORD') ?: '';
$generated = false;
if ($password === '') {
    // No ADMIN_PASSWORD provided: generate a strong random password and
    // log it once below. Never fall back to a fixed known value.
    $password = rtrim(strtr(base64_encode(random_bytes(18)), '+/', '-_'), '=');
    $generated = true;
}

$service = app(\App\Services\Users\UserCreationService::class);

// Look up by email OR username (root_admin column no longer exists in modern Pelican)
$user = \App\Models\User::where('email', $email)->orWhere('username', $username)->first();

if ($user) {
    echo "Admin already exists ({$user->username}), keeping existing password...\n";
    // Idempotent: existing admin keeps its current password; never reset on redeploy.
    // Ensure root admin role
    $user->syncRoles(\App\Models\Role::getRootAdmin());
    echo "Root Admin role ensured, password unchanged\n";
} else {
    $user = $service->handle([
        'email' => $email,
        'username' => $username,
        'password' => $password,
        'root_admin' => true,
    ]);
    if ($generated) {
        echo "Generated admin password (shown once, save it now): $password\n";
    }
    echo "Admin user created via UserCreationService\n";
}

echo "Admin ready: $username
";
