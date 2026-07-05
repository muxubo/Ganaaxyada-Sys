<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Two Factor Verification</title>
</head>
@php
    $setting = App\Models\Setting::find(1);

        @endphp
<body style="background-color: #e6f2e6; margin: 0; padding: 40px 0; font-family: Arial, sans-serif;">

    <div style="max-width: 600px; margin: auto; background: white; padding: 40px; border-radius: 12px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
        
        <!-- Logo -->
       

        <!-- Title -->
        <h2 style="color: #245e4d; margin-bottom: 10px;">Verify Your Access</h2>

        <!-- Greeting -->
        <p style="color: #333;">Hello {{ strtoupper(Auth::user()->name ?? 'User') }},</p>

        <!-- Instructions -->
        <p style="color: #333;">Please use the following verification code to verify your access:</p>

        <!-- Code Box -->
        <div style="margin: 30px 0; background-color: #e1f0e5; padding: 20px; border-radius: 8px;">
            <h1 style="font-size: 36px; color: #2d7f5e; letter-spacing: 6px;">{{ $code }}</h1>
        </div>

        <!-- Expiry Note -->
        <p style="color: #555;">This code will expire in 5 minutes for security reasons.</p>

        <!-- Warning -->
        <p style="font-size: 13px; color: #999;">If you didn't request this code, please ignore this email.</p>

    </div>

    <!-- Footer -->
    <div style="max-width: 600px; margin: 20px auto; text-align: center; color: #888; font-size: 12px;">
        <p>© {{ date('Y') }}. All rights reserved.</p>
        <p>This verification code is for your security.<br>Never share this code with anyone.</p>
    </div>

</body>
</html>
