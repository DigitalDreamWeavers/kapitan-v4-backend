<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Password Reset</title>
</head>

<body style="margin: 0; padding: 0; background-color: #ffffff; font-family: Arial, sans-serif;">

    <div
        style="max-width: 600px; margin: 40px auto; background-color: #fff; border-radius: 10px; box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1); overflow: hidden;">

        {{-- Header with App Logo --}}
        <div style="background-color: #1976d2; padding: 20px; text-align: center;">
            <img src="{{ asset('assets/app_logo.png') }}" alt="Kapitan Logo" style="height: 60px;">
        </div>

        {{-- Email Body --}}
        <div style="padding: 30px; color: #333;">
            <h2 style="margin-top: 0;">Hi {{ $user->name ?? 'there' }} 👋</h2>

            <p style="line-height: 1.6;">
                We received a request to reset your password for your {{ env('APP_NAME') }} account.
                If you made this request, click the button below to set a new password.
            </p>

            <div style="margin: 30px 0; text-align: center;">
                <a href="{{ url(env('KAPITAN_URL') . '/reset-password?token=' . $token) }}"
                    style="background-color: #d32f2f; color: #fff; padding: 14px 28px; border-radius: 6px; font-weight: bold; text-decoration: none; display: inline-block;">
                    Reset Password
                </a>
            </div>

            <p style="line-height: 1.6;">
                If you didn’t request a password reset, no further action is required. This link will expire in 60
                minutes.
            </p>

            <p style="margin-top: 40px; font-size: 14px; color: #888;">
                — Primex Ventures Inc.
            </p>
        </div>

        {{-- Footer --}}
        <div style="background-color: #f4f4f4; padding: 15px; text-align: center; font-size: 12px; color: #aaa;">
            © {{ date('Y') }} Randomly. All rights reserved.
        </div>

    </div>

</body>

</html>
