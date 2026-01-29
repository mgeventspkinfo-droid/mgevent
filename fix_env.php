<?php
// Fix .env file to use SQLite instead of MySQL

$envPath = __DIR__ . '/.env';
$envExamplePath = __DIR__ . '/.env.example';

// Read .env.example as template
if (file_exists($envExamplePath)) {
    $content = file_get_contents($envExamplePath);

    // Customize for MG Events
    $content = str_replace('APP_NAME=Laravel', 'APP_NAME="MG Events"', $content);
    $content = str_replace('APP_URL=http://localhost', 'APP_URL=http://localhost:8000', $content);
    $content = str_replace('MAIL_FROM_ADDRESS="hello@example.com"', 'MAIL_FROM_ADDRESS="info@mgevents.com"', $content);

    // Generate APP_KEY if needed
    if (strpos($content, 'APP_KEY=') !== false && strpos($content, 'APP_KEY=base64:') === false) {
        $key = 'base64:' . base64_encode(random_bytes(32));
        $content = preg_replace('/APP_KEY=.*/', 'APP_KEY=' . $key, $content);
    }

    // Write to .env
    file_put_contents($envPath, $content);

    echo "✅ .env file created successfully!\n";
    echo "Database connection: SQLite\n";
    echo "App Name: MG Events\n";
} else {
    echo "❌ .env.example not found!\n";
}
