<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\Mail;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Testing Simple Mail Function...\n\n";

// Test with PHP mail function
$to = 'anooshdev25@gmail.com';
$subject = 'Test OTP - PharmaPaws';
$message = 'Your OTP code is: 123456';
$headers = 'From: noreply@pharmapaws.com' . "\r\n" .
           'Reply-To: noreply@pharmapaws.com' . "\r\n" .
           'X-Mailer: PHP/' . phpversion();

echo "📧 Sending test email with PHP mail()...\n";
if (mail($to, $subject, $message, $headers)) {
    echo "✅ Email sent successfully with PHP mail()!\n";
} else {
    echo "❌ PHP mail() failed\n";
}

// Test with Laravel's built-in mail using log driver
echo "\n📧 Testing Laravel mail with log driver...\n";
config(['mail.default' => 'log']);

try {
    Mail::raw('Test email with log driver', function($message) {
        $message->to('anooshdev25@gmail.com')->subject('Test Log Email');
    });
    echo "✅ Email logged successfully! Check storage/logs/laravel.log\n";
} catch (Exception $e) {
    echo "❌ Log email failed: " . $e->getMessage() . "\n";
}

echo "\n🎉 Mail test completed!\n";
