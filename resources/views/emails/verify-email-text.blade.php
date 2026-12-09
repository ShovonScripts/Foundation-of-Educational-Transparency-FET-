Hello {{ $user->name }},

Thanks for signing up for {{ $siteName }}. Please confirm that this email address belongs to you by clicking the link below:

{{ $verificationUrl }}

This link will expire in {{ $expiresIn }} minutes. If you did not create an account, no further action is required.

---
{{ $siteName }}
