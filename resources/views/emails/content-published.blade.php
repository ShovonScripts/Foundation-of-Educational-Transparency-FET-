<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New {{ $content['type'] }} published</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; margin: 0; padding: 0; background-color: #f3f4f6;">
    <div style="max-width: 600px; margin: 0 auto; padding: 24px 16px;">
        <div style="background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <div style="background-color: #2563eb; padding: 20px 28px;">
                <div style="color: #ffffff; font-size: 20px; font-weight: 700;">{{ $siteName }}</div>
                <div style="color: #bfdbfe; font-size: 13px; margin-top: 2px;">New {{ $content['type'] }}</div>
            </div>

            <div style="padding: 28px;">
                @if ($content['image'])
                    <img src="{{ $content['image'] }}" alt="{{ $content['title'] }}"
                         style="width: 100%; height: auto; max-height: 320px; object-fit: cover; border-radius: 8px; margin-bottom: 20px;">
                @endif

                <h1 style="margin: 0 0 12px; font-size: 22px; line-height: 1.35; color: #111827;">{{ $content['title'] }}</h1>

                @if ($content['excerpt'])
                    <p style="margin: 0 0 24px; font-size: 15px; line-height: 1.7; color: #374151;">{{ $content['excerpt'] }}</p>
                @endif

                <a href="{{ $content['url'] }}" style="display: inline-block; background-color: #2563eb; color: #ffffff; padding: 12px 28px; border-radius: 8px; text-decoration: none; font-size: 15px; font-weight: 600;">
                    View {{ $content['type'] }}
                </a>
            </div>

            <div style="background-color: #f9fafb; border-top: 1px solid #e5e7eb; padding: 16px 28px;">
                <p style="margin: 0 0 8px; font-size: 12px; color: #9ca3af;">
                    You are receiving this email because you subscribed to {{ $siteName }}.
                </p>
                <p style="margin: 0; font-size: 12px; color: #6b7280;">
                    <a href="{{ $unsubscribeUrl }}" style="color: #6b7280; text-decoration: underline;">Unsubscribe</a> from these notifications.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
