<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QR Check-in {{ $registration->event->title }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: Arial, Helvetica, sans-serif; color: #0f172a;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f1f5f9; padding: 24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width: 560px; background-color: #ffffff; border-radius: 16px; overflow: hidden; border: 1px solid #e2e8f0;">
                    <tr>
                        <td style="background-color: #020617; padding: 24px 28px;">
                            <p style="margin: 0; font-size: 12px; font-weight: bold; letter-spacing: 2px; text-transform: uppercase; color: #a3e635;">SportEvent</p>
                            <h1 style="margin: 8px 0 0; font-size: 24px; line-height: 1.25; color: #ffffff;">Pendaftaran terkonfirmasi</h1>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 28px;">
                            <p style="margin: 0 0 8px; font-size: 15px; line-height: 1.6;">Halo <strong>{{ $registration->user->name }}</strong>,</p>
                            <p style="margin: 0 0 20px; font-size: 14px; line-height: 1.7; color: #475569;">
                                Pendaftaran Anda untuk event <strong style="color: #0f172a;">{{ $registration->event->title }}</strong> telah disetujui.
                                Simpan QR code di bawah ini dan tunjukkan kepada admin saat check-in di lokasi event.
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; margin-bottom: 24px;">
                                <tr>
                                    <td style="padding: 14px 16px; font-size: 13px; color: #64748b; width: 120px;">Waktu</td>
                                    <td style="padding: 14px 16px; font-size: 13px; font-weight: bold; color: #0f172a;">{{ $registration->event->start_at_label }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 14px 16px; font-size: 13px; color: #64748b; border-top: 1px solid #e2e8f0;">Lokasi</td>
                                    <td style="padding: 14px 16px; font-size: 13px; font-weight: bold; color: #0f172a; border-top: 1px solid #e2e8f0;">{{ $registration->event->location }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 14px 16px; font-size: 13px; color: #64748b; border-top: 1px solid #e2e8f0;">Biaya</td>
                                    <td style="padding: 14px 16px; font-size: 13px; font-weight: bold; color: #0f172a; border-top: 1px solid #e2e8f0;">{{ $registration->event->formatted_price }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 14px 16px; font-size: 13px; color: #64748b; border-top: 1px solid #e2e8f0;">Kode</td>
                                    <td style="padding: 14px 16px; font-size: 11px; color: #0f172a; border-top: 1px solid #e2e8f0; word-break: break-all; font-family: monospace;">{{ $registration->registration_code }}</td>
                                </tr>
                            </table>

                            <div style="text-align: center; padding: 20px; background-color: #f8fafc; border-radius: 16px; border: 1px solid #e2e8f0;">
                                <p style="margin: 0 0 12px; font-size: 12px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; color: #64748b;">QR Check-in</p>
                                <img src="{{ $message->embedData($qrPng, 'qr-checkin.png', 'image/png') }}" alt="QR Check-in" width="240" height="240" style="display: block; margin: 0 auto; border-radius: 8px;">
                                <p style="margin: 12px 0 0; font-size: 12px; color: #64748b;">Tunjukkan QR ini kepada admin di meja check-in.</p>
                            </div>

                            <p style="margin: 24px 0 0; font-size: 13px; line-height: 1.7; color: #475569;">
                                QR bersifat pribadi dan hanya dapat digunakan satu kali. Mohon datang lebih awal dan bawa identitas diri.
                            </p>

                            <p style="margin: 16px 0 0; font-size: 12px; line-height: 1.7; color: #94a3b8;">
                                Anda juga dapat melihat QR ini melalui menu <strong>Pendaftaran Saya</strong> di situs SportEvent.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 18px 28px; background-color: #f8fafc; border-top: 1px solid #e2e8f0; font-size: 11px; color: #94a3b8;">
                            Email ini dikirim otomatis oleh SportEvent. Mohon tidak membalas email ini.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
