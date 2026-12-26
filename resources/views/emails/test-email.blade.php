<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Uji Coba Pengiriman Email</title>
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
                            <h1 style="margin: 0 0 12px; font-size: 20px; font-weight: 600; color: #34d399;">Uji Coba Email Berhasil &check;</h1>
                            <p style="margin: 0 0 20px; font-size: 14px; line-height: 1.6; color: #9ca3af;">
                                Email ini dikirimkan untuk memastikan konfigurasi mail server (SMTP / Provider) pada {{ $siteName }} berfungsi dengan baik.
                            </p>

                            <table width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #0c0d10; border: 1px solid #262938; border-radius: 8px; padding: 16px; margin-bottom: 20px; font-size: 13px; font-family: 'Courier New', Courier, monospace;">
                                <tr>
                                    <td style="color: #6b7280; padding: 4px 0;">Pengirim:</td>
                                    <td style="color: #e5e7eb; text-align: right; padding: 4px 0;">{{ $testedBy }}</td>
                                </tr>
                                <tr>
                                    <td style="color: #6b7280; padding: 4px 0;">Driver / Mailer:</td>
                                    <td style="color: #b2d5ff; text-align: right; padding: 4px 0;">{{ $mailer }}</td>
                                </tr>
                                <tr>
                                    <td style="color: #6b7280; padding: 4px 0;">SMTP Host:</td>
                                    <td style="color: #e5e7eb; text-align: right; padding: 4px 0;">{{ $host ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="color: #6b7280; padding: 4px 0;">Waktu:</td>
                                    <td style="color: #e5e7eb; text-align: right; padding: 4px 0;">{{ now()->translatedFormat('d F Y, H:i:s') }}</td>
                                </tr>
                            </table>

                            <p style="margin: 0; font-size: 12px; line-height: 1.5; color: #6b7280;">
                                Konfigurasi mail server Anda telah siap digunakan untuk pengiriman OTP lupa password dan verifikasi akun pendaftaran.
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
