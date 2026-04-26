<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\Config;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Testing SMTP Connection...\n\n";

$host = Config::get('mail.mailers.smtp.host');
$port = Config::get('mail.mailers.smtp.port');
$username = Config::get('mail.mailers.smtp.username');
$password = Config::get('mail.mailers.smtp.password');
$encryption = Config::get('mail.mailers.smtp.encryption');

echo "Host: $host\n";
echo "Port: $port\n";
echo "Username: $username\n";
echo "Password: " . ($password ? '***SET***' : 'NOT SET') . "\n";
echo "Encryption: $encryption\n\n";

// Test with stream_socket_client
$context = stream_context_create();
$socket = @stream_socket_client("tcp://$host:$port", $errno, $errstr, 10, STREAM_CLIENT_CONNECT, $context);

if ($socket) {
    echo "✅ TCP connection successful to $host:$port\n";
    fclose($socket);
    
    // Test TLS upgrade
    $socket = @stream_socket_client("tls://$host:$port", $errno, $errstr, 10, STREAM_CLIENT_CONNECT, $context);
    if ($socket) {
        echo "✅ TLS connection successful to $host:$port\n";
        fclose($socket);
    } else {
        echo "❌ TLS connection failed: $errstr\n";
    }
} else {
    echo "❌ TCP connection failed: $errstr\n";
}

echo "\nConnection test completed.\n";
