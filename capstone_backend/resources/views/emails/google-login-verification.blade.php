<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f3f4f6; padding: 20px; margin: 0; }
        .container { max-width: 480px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .logo { text-align: center; margin-bottom: 24px; color: #16a34a; font-size: 28px; font-weight: bold; }
        h2 { color: #111827; margin-top: 0; }
        .code { display: block; text-align: center; font-size: 36px; font-weight: bold; letter-spacing: 8px; color: #16a34a; background: #f0fdf4; border: 2px dashed #86efac; border-radius: 12px; padding: 16px; margin: 24px 0; }
        p { color: #4b5563; line-height: 1.6; }
        .footer { text-align: center; color: #9ca3af; font-size: 12px; margin-top: 24px; }
        .security-note { background: #fef3c7; border-left: 4px solid #f59e0b; padding: 12px; margin: 16px 0; border-radius: 4px; }
        .security-note p { margin: 0; color: #92400e; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">🚜 FERMs</div>
        <h2>Verify Your Google Login</h2>
        <p>Hi {{ $userName }},</p>
        <p>A login attempt was made using your Google account. For your security, please enter the verification code below to complete your login:</p>
        <div class="code">{{ $code }}</div>
        <p>This code will expire in <strong>10 minutes</strong>.</p>
        
        <div class="security-note">
            <p><strong>Security Notice:</strong> If you didn't attempt to log in, please ignore this email and consider changing your Google password.</p>
        </div>
        
        <div class="footer">© {{ date('Y') }} FERMs – Farm Equipment Rental & Monitoring System</div>
    </div>
</body>
</html>
