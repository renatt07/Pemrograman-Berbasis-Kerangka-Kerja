<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Ticket <?= esc($ticket['ticket_code']) ?></title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0F172A; margin: 0; padding: 24px; background: #F1F5F9; font-size: 12px; }
        .card { background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 10px; overflow: hidden; }
        .header { background: #123B72; color: #FFFFFF; padding: 22px 26px; }
        .brand { font-size: 11px; letter-spacing: 2px; color: #F59E0B; font-weight: bold; text-transform: uppercase; margin-bottom: 6px; }
        .event-title { font-size: 20px; font-weight: bold; margin: 0 0 4px 0; }
        .sub { font-size: 11px; color: #CBD5E1; }
        .body-table { width: 100%; border-collapse: collapse; }
        .left-col { width: 65%; padding: 22px 26px; vertical-align: top; }
        .right-col { width: 35%; padding: 22px; vertical-align: middle; text-align: center; background: #F8FAFC; border-left: 2px dashed #CBD5E1; }
        .label { font-size: 10px; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px; }
        .value { font-size: 13px; font-weight: bold; color: #0F172A; margin-bottom: 12px; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 12px; font-size: 10px; font-weight: bold; background: #DBEAFE; color: #1E40AF; }
        .badge-valid { background: #DCFCE7; color: #166534; }
        .badge-used { background: #DBEAFE; color: #1E40AF; }
        .badge-cancelled { background: #FEE2E2; color: #991B1B; }
        .qr-frame { background: #FFFFFF; border: 1px solid #E2E8F0; padding: 10px; display: inline-block; border-radius: 8px; margin-bottom: 8px; }
        .qr-frame img { width: 165px; height: 165px; }
        .code { font-family: DejaVu Sans Mono, monospace; font-size: 12px; font-weight: bold; color: #123B72; }
        .token { font-family: DejaVu Sans Mono, monospace; font-size: 7px; color: #64748B; word-break: break-all; margin-top: 6px; }
        .footer-note { border-top: 1px solid #E2E8F0; padding: 14px 26px; font-size: 10px; color: #64748B; background: #FFFFFF; }
    </style>
</head>
<body>
<div class="card">
    <div class="header">
        <div class="brand">TIKETIN &bull; OFFICIAL ELECTRONIC TICKET</div>
        <div class="event-title"><?= esc($ticket['event_name']) ?></div>
        <div class="sub"><?= esc($ticket['category_name']) ?> &bull; Penyelenggara: <?= esc($ticket['organizer_name']) ?></div>
    </div>

    <table class="body-table">
        <tr>
            <td class="left-col">
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td width="55%" valign="top">
                            <div class="label">Nama Peserta</div>
                            <div class="value"><?= esc($ticket['attendee_name']) ?></div>
                        </td>
                        <td width="45%" valign="top">
                            <div class="label">Kategori Tiket</div>
                            <div class="value"><span class="badge"><?= esc($ticket['ticket_name_snapshot']) ?></span></div>
                        </td>
                    </tr>
                    <tr>
                        <td valign="top">
                            <div class="label">Tanggal &amp; Waktu</div>
                            <div class="value">
                                <?= format_date_id($ticket['event_date'], true) ?><br>
                                <span style="font-size:11px;font-weight:normal;color:#475569;"><?= format_time_wib($ticket['start_time']) ?> – <?= format_time_wib($ticket['end_time']) ?></span>
                            </div>
                        </td>
                        <td valign="top">
                            <div class="label">Status Validasi</div>
                            <div class="value">
                                <span class="badge badge-<?= esc($ticket['status']) ?>"><?= status_label_id($ticket['status']) ?></span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" valign="top">
                            <div class="label">Lokasi Venue</div>
                            <div class="value">
                                <?= esc($ticket['venue']) ?> — <?= esc($ticket['city']) ?><br>
                                <span style="font-size:11px;font-weight:normal;color:#475569;"><?= esc($ticket['address']) ?></span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td valign="top">
                            <div class="label">Nomor Tiket</div>
                            <div class="code"><?= esc($ticket['ticket_code']) ?></div>
                        </td>
                        <td valign="top">
                            <div class="label">Nomor Booking</div>
                            <div class="code" style="color:#334155;"><?= esc($ticket['booking_code']) ?></div>
                        </td>
                    </tr>
                </table>
            </td>
            <td class="right-col">
                <div class="label" style="color:#123B72;font-weight:bold;margin-bottom:8px;">SCAN QR CHECK-IN</div>
                <div class="qr-frame">
                    <img src="<?= $qrDataUri ?>" alt="QR Code">
                </div>
                <div class="code"><?= esc($ticket['ticket_code']) ?></div>
                <div class="token"><?= esc($ticket['qr_token']) ?></div>
            </td>
        </tr>
    </table>

    <div class="footer-note">
        <strong>Ketentuan:</strong> E-Ticket ini diterbitkan secara resmi oleh platform TIKETIN pada <?= format_datetime_id($ticket['issued_at']) ?>.
        Berlaku untuk 1 (satu) peserta dan 1 (satu) kali check-in. QR Code terikat unik pada sistem server untuk mencegah penggandaan tiket.
    </div>
</div>
</body>
</html>
