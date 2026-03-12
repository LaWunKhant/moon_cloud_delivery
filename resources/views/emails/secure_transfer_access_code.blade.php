<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 40px auto; background: #fff; border-radius: 8px; padding: 40px; }
        .code { font-size: 32px; font-weight: bold; letter-spacing: 8px; margin: 24px 0; color: #e85d00; }
        .footer { font-size: 12px; color: #777; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Secure File Access Code</h1>
        <p>You requested access to <strong>{{ $filename }}</strong>.</p>
        <p>This code only works for <strong>{{ $recipientEmail }}</strong>.</p>
        <div class="code">{{ $accessCode }}</div>
        <p>It expires at {{ $expiresAt }} (UTC).</p>
        <div class="footer">If you did not request this code, ignore this email.</div>
    </div>
</body>
</html>
