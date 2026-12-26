<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kode OTP Pemulihan Kata Sandi</title>
</head>
<body style="margin: 0; padding: 0; background-color: #0c0d10; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #f3f4f6;">
    <table width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #0c0d10; padding: 40px 20px;">
        <tr>
            <td align="center">
                <table width="100%" border="0" cellspacing="0" cellpadding="0" style="max-width: 480px; background-color: #16181f; border: 1px solid #262938; border-radius: 12px; padding: 32px; text-align: left;">
                    <tr>
                        <td style="padding-bottom: 24px; border-bottom: 1px solid #262938;">
                            <span style="font-size: 18px; font-weight: 600; color: #f3f4f6; letter-spacing: -0.02em;">{{ $siteName }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding-top: 24px;">
                            <h1 style="margin: 0 0 12px; font-size: 20px; font-weight: 600; color: #f3f4f6;">Pemulihan Kata Sandi</h1>
                            <p style="margin: 0 0 24px; font-size: 14px; line-height: 1.6; color: #9ca3af;">
                                Kami menerima permintaan untuk mengatur ulang kata sandi akun {{ $siteName }} Anda. Gunakan kode OTP 6 digit berikut untuk melanjutkan:
                            </p>

                            <div style="background-color: #0c0d10; border: 1px solid #32364a; border-radius: 8px; padding: 18px 24px; text-align: center; margin-bottom: 24px;">
                                <span style="font-family: 'Courier New', Courier, monospace; font-size: 32px; font-weight: 700; letter-spacing: 6px; color: #b2d5ff;">{{ $code }}</span>
                            </div>

                            <p style="margin: 0 0 16px; font-size: 13px; line-height: 1.5; color: #9ca3af;">
                                Kode ini berlaku selama <strong style="color: #e5e7eb;">{{ $expiresMinutes }} menit</strong>. Jangan berikan kode ini kepada siapa pun demi keamanan akun Anda.
                            </p>

                            <p style="margin: 0; font-size: 12px; line-height: 1.5; color: #6b7280;">
                                Jika Anda tidak pernah meminta pemulihan kata sandi ini, abaikan pesan ini. Kata sandi Anda akan tetap aman.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding-top: 32px; border-top: 1px solid #262938; margin-top: 32px; font-size: 12px; color: #6b7280; text-align: center;">
                            &copy; {{ date('Y') }} {{ $siteName }} &bull; Link Shortener &amp; Bio Link by <a href="https://zefoton.com" style="color: #9ca3af; text-decoration: underline;">Zefoton Technologies</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
