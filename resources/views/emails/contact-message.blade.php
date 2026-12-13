<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>New enquiry</title>
</head>
<body style="margin:0;background:#f4f4fb;font-family:Arial,Helvetica,sans-serif;color:#111827;">
    <div style="max-width:600px;margin:32px auto;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e5e7f0;">
        <div style="padding:28px 32px;background:linear-gradient(135deg,#111a3a,#3b1d6e);color:#ffffff;">
            <p style="margin:0 0 6px;font-size:12px;letter-spacing:2px;text-transform:uppercase;opacity:.7;">New portfolio enquiry</p>
            <h1 style="margin:0;font-size:22px;">{{ $contactMessage->subject }}</h1>
        </div>
        <div style="padding:28px 32px;">
            <p style="margin:0 0 6px;font-size:13px;color:#6b7280;">From</p>
            <p style="margin:0 0 18px;font-size:16px;font-weight:600;">{{ $contactMessage->name }} &lt;{{ $contactMessage->email }}&gt;</p>
            @if($contactMessage->phone)
                <p style="margin:0 0 6px;font-size:13px;color:#6b7280;">Phone</p>
                <p style="margin:0 0 18px;">{{ $contactMessage->phone }}</p>
            @endif
            <p style="margin:0 0 6px;font-size:13px;color:#6b7280;">Message</p>
            <p style="margin:0;white-space:pre-line;line-height:1.7;">{{ $contactMessage->message }}</p>
            <p style="margin:26px 0 0;font-size:12px;color:#9ca3af;">Received {{ $contactMessage->created_at->format('M j, Y \a\t g:i A') }} from {{ $contactMessage->ip_address ?? 'unknown IP' }}.</p>
        </div>
    </div>
</body>
</html>
