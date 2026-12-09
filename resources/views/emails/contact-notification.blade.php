<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; padding: 24px;">
 <h2>New Contact Message</h2>
 <table style="width: 100%; border-collapse: collapse; margin-top: 16px;">
 <tr><td style="padding: 8px 0; font-weight: 600; color: #374151;">From</td><td style="padding: 8px 0;">{{ $message->name }}</td></tr>
 <tr><td style="padding: 8px 0; font-weight: 600; color: #374151;">Email</td><td style="padding: 8px 0;">{{ $message->email }}</td></tr>
 <tr><td style="padding: 8px 0; font-weight: 600; color: #374151;">Subject</td><td style="padding: 8px 0;">{{ $message->subject }}</td></tr>
 </table>
 <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 16px 0;">
 <p style="color: #374151; line-height: 1.6;">{{ $message->message }}</p>
 <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 16px 0;">
 <p style="color: #9ca3af; font-size: 12px;">Sent via {{ config('app.name') }} contact form</p>
</body>
</html>
