<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 40px auto; background: #fff; border-radius: 8px; padding: 40px; }
        .header { font-size: 22px; font-weight: bold; margin-bottom: 20px; }
        .info-box { background: #f9f9f9; border: 1px solid #ddd; border-radius: 6px; padding: 20px; margin: 20px 0; }
        .download-btn { display: inline-block; background: #e85d00; color: #fff; padding: 12px 28px; border-radius: 6px; text-decoration: none; font-weight: bold; margin: 20px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; font-size: 14px; }
        th { background: #f0f0f0; }
        .footer { font-size: 12px; color: #999; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">📎 Secure File Transfer</div>

        <p><strong>{{ $senderName }}</strong> has sent you a secure file.</p>

        @if($message)
            <p>{{ $message }}</p>
        @endif

        <div class="info-box">
            <p>📥 <strong>Download URL:</strong><br>
                <a href="{{ $downloadUrl }}">{{ $downloadUrl }}</a>
            </p>
            <p>⏰ <strong>Expiration:</strong> {{ $expiresAt }} (UTC)</p>
            <p>🔒 This file can only be downloaded with:<br>
                <strong>{{ $recipientEmail }}</strong>
            </p>
        </div>

        <a href="{{ $downloadUrl }}" class="download-btn">Download File</a>

        <table>
            <tr>
                <th>Filename</th>
                <th>Type</th>
            </tr>
            <tr>
                <td>{{ $filename }}</td>
                <td>PDF</td>
            </tr>
        </table>

        <div class="footer">
            This link is private and intended only for {{ $recipientEmail }}. Do not share it.
        </div>
    </div>
</body>
</html>