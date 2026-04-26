<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Transport\SendgridTransport;
use Illuminate\Mail\Mailer;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Testing SendGrid Email System...\n\n";

// Configure SendGrid
$transport = new SendgridTransport('YOUR_SENDGRID_API_KEY');
$mailer = new Mailer('sendgrid', $app->make('view'), $transport);

// Generate test OTP
$otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
echo "Generated OTP: $otp\n\n";

try {
    $mailer->to('anooshdev25@gmail.com')
           ->send(new App\Mail\SendOtpMail($otp));
    echo "✅ Email sent successfully with SendGrid!\n";
} catch (Exception $e) {
    echo "❌ SendGrid failed: " . $e->getMessage() . "\n";
}

echo "\nSendGrid test completed.\n";
