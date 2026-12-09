<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Verify Your Email Address</title>
</head>
<body style="margin:0;padding:0;background-color:#F4F6F4;font-family:'Segoe UI',Arial,Helvetica,sans-serif;-webkit-font-smoothing:antialiased;">
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">
        Thanks for signing up for {{ $siteName }}. Confirm your email address to get started.
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#F4F6F4;padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background-color:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #E5E7EB;">
                    {{-- Header --}}
                    <tr>
                        <td style="background:linear-gradient(135deg,#2E7D32 0%,#1B5E20 100%);padding:32px 40px;text-align:center;">
                            <h1 style="margin:0;font-size:22px;font-weight:700;color:#ffffff;letter-spacing:0.5px;">{{ $siteName }}</h1>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:40px;">
                            <h2 style="margin:0 0 16px;font-size:20px;font-weight:700;color:#1F2937;">Verify Your Email Address</h2>
                            <p style="margin:0 0 16px;font-size:15px;line-height:1.6;color:#4B5563;">
                                Hello {{ $user->name }},<br><br>
                                Thanks for signing up for <strong>{{ $siteName }}</strong>. Please confirm that this email address belongs to you by clicking the button below. Once verified, you will be able to access your dashboard.
                            </p>

                            <table role="presentation" cellpadding="0" cellspacing="0" style="margin:28px 0;">
                                <tr>
                                    <td align="center" style="border-radius:10px;background-color:#F57C00;background:linear-gradient(135deg,#F57C00 0%,#E65100 100%);">
                                        <a href="{{ $verificationUrl }}" target="_blank" rel="noopener"
                                           style="display:inline-block;padding:14px 32px;font-size:15px;font-weight:600;color:#ffffff;text-decoration:none;border-radius:10px;">
                                            Verify Email Address
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 16px;font-size:13px;line-height:1.5;color:#6B7280;">
                                This link will expire in {{ $expiresIn }} minutes. If you did not create an account, no further action is required.
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background-color:#F9FAFB;padding:24px 40px;text-align:center;border-top:1px solid #E5E7EB;">
                            <p style="margin:0 0 8px;font-size:13px;color:#6B7280;">&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</p>
                            <p style="margin:0;font-size:12px;color:#9CA3AF;">Promoting educational transparency in Bangladesh.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
