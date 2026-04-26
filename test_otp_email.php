<?php

require_once 'vendor/autoload.php';

use App\Mail\SendOtpMail;
use Illuminate\Support\Facades\Mail;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Testing OTP Email System...\n\n";

// Generate test OTP
$otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
echo "Generated OTP: $otp\n\n";

// Test customer OTP email
echo "📧 Sending Customer OTP Email...\n";
try {
    Mail::to('anooshdev25@gmail.com')->send(new SendOtpMail($otp));
    echo "✅ Customer OTP email sent successfully!\n";
} catch (Exception $e) {
    echo "❌ Customer OTP email failed: " . $e->getMessage() . "\n";
}

// Test chemist manager OTP email
echo "\n📧 Sending Chemist Manager OTP Email...\n";
try {
    Mail::to('anooshdev25@gmail.com')->send(new SendOtpMail($otp));
    echo "✅ Chemist Manager OTP email sent successfully!\n";
} catch (Exception $e) {
    echo "❌ Chemist Manager OTP email failed: " . $e->getMessage() . "\n";
}

echo "\n🎉 Email test completed!\n";
echo "📬 Check your inbox for the OTP emails.\n";
