# Email OTP Setup Instructions for PharmaPaws

## Current Status
The OTP email functionality is properly configured in the code, but the email delivery needs to be set up correctly.

## Email Configuration Options

### Option 1: Using Mailtrap (Recommended for Testing)
1. Sign up for a free Mailtrap account at https://mailtrap.io
2. Get your SMTP credentials from the Mailtrap dashboard
3. Update your `.env` file with:
```
MAIL_HOST=live.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@pharmapaws.com
```

### Option 2: Using Gmail SMTP
1. Enable 2-factor authentication on your Gmail account
2. Generate an App Password:
   - Go to Google Account settings
   - Security → 2-Step Verification → App passwords
   - Generate a new app password for "Mail"
3. Update your `.env` file with:
```
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your_email@gmail.com
```

## Testing the Email Configuration

After updating your `.env` file, run:
```bash
php artisan config:cache
php test_email.php
```

## Registration Flow with OTP

The system is designed to send OTP emails for both:
- **Customer Registration**
- **Chemist Manager Registration**

### Registration Process:
1. User fills registration form (customer or chemist_manager role)
2. System generates 6-digit OTP
3. OTP is sent to user's email
4. User is redirected to OTP verification page
5. User enters OTP to complete registration
6. Account is verified and user is logged in

### Files Involved:
- `app/Http/Controllers/Auth/RegisteredUserController.php` - Handles registration and OTP sending
- `app/Http/Controllers/Auth/OtpVerificationController.php` - Handles OTP verification
- `app/Mail/SendOtpMail.php` - OTP email template
- `resources/views/emails/otp.blade.php` - Email HTML template

## Troubleshooting

If OTP emails are not being sent:
1. Check your `.env` email configuration
2. Verify network connectivity to SMTP server
3. Check email credentials (especially app passwords for Gmail)
4. Run `php artisan config:cache` after changing `.env`
5. Check Laravel logs at `storage/logs/laravel.log`

## Security Notes
- OTP codes expire after 10 minutes
- Users must verify email before accessing the system
- App passwords are more secure than regular passwords for SMTP
