<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Thank You for Your Feedback</title>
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
            <h2 style="margin-top: 0;">Thank You, {{ $data['name'] ?? 'Citizen' }}! 🙏</h2>

            <p style="line-height: 1.6;">
                We appreciate you taking the time to send us your feedback. Your message has been received and will be
                reviewed by our barangay team shortly.
            </p>

            <p style="line-height: 1.6;">
                Here's a copy of what you sent:
            </p>

            <table style="width: 100%; margin: 20px 0; font-size: 16px;">
                <tr>
                    <td style="padding: 8px 0;"><strong>Name:</strong></td>
                    <td style="padding: 8px 0;">{{ $data['name'] }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0;"><strong>Email:</strong></td>
                    <td style="padding: 8px 0;">{{ $data['email'] }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0;"><strong>Barangay:</strong></td>
                    <td style="padding: 8px 0;">{{ $data['barangay'] }}</td>
                </tr>
            </table>

            <p style="line-height: 1.6;"><strong>Your Message:</strong></p>
            <div
                style="background: #f4f4f4; padding: 15px; border-radius: 6px; margin-top: 10px; white-space: pre-line;">
                {{ $data['message'] }}
            </div>

            <p style="line-height: 1.6; margin-top: 30px;">
                If we need more information, someone from our team may reach out using the email address you provided.
            </p>

            <p style="margin-top: 40px; font-size: 14px; color: #888;">
                — Your Barangay Team
            </p>
        </div>

        {{-- Footer --}}
        <div style="background-color: #f4f4f4; padding: 15px; text-align: center; font-size: 12px; color: #aaa;">
            © {{ date('Y') }} Primex Ventures Inc. All rights reserved.
        </div>

    </div>

</body>

</html>