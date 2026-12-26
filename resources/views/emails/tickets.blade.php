<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin:0;background:#f3f4f6;color:#1f2937;font-family:Arial,sans-serif;">
    @php($branding = $branding ?: ['name' => 'Cinema', 'accent' => '#2563eb', 'accent_2' => '#0f766e', 'accent_ink' => '#ffffff'])
    <div style="max-width:620px;margin:24px auto;background:#ffffff;border:1px solid #e5e7eb;border-radius:8px;overflow:hidden;">
        <div style="padding:22px 24px;background:{{ $branding['accent'] }};color:{{ $branding['accent_ink'] }};">
            <div style="font-size:21px;font-weight:bold;">{{ $branding['name'] }}</div>
            <div style="margin-top:5px;font-size:13px;">Your booking is confirmed</div>
        </div>

        <div style="padding:24px;">
            <p style="margin:0 0 16px;">Your tickets for <strong>{{ $booking->showtime->movie->title }}</strong> are ready.</p>
            <table role="presentation" style="width:100%;border-collapse:collapse;margin-bottom:20px;">
                <tr><td style="padding:7px 0;color:#6b7280;">Booking ID</td><td style="padding:7px 0;text-align:right;font-weight:bold;">#{{ $booking->id }}</td></tr>
                <tr><td style="padding:7px 0;color:#6b7280;">Showtime</td><td style="padding:7px 0;text-align:right;font-weight:bold;">{{ $booking->showtime->start_time->format('d M Y - h:i A') }}</td></tr>
            </table>

            @foreach($booking->tickets as $ticket)
                @php($qrImage = app(\App\Domain\Tenant\Home\Booking\Services\Classes\TicketService::class)->generateQrCode($ticket->qr_code))
                <div style="margin:0 0 16px;padding:16px;border:1px solid #e5e7eb;border-left:4px solid {{ $branding['accent'] }};border-radius:6px;">
                    <div style="font-weight:bold;color:#111827;">Ticket {{ $ticket->ticket_number }}</div>
                    <div style="margin-top:5px;color:#4b5563;">Seat {{ $ticket->seat_label ?? 'N/A' }}</div>
                    <div style="margin-top:14px;text-align:center;">
                        <img src="data:image/svg+xml;base64,{{ base64_encode($qrImage) }}" alt="Ticket QR code" width="180" height="180" style="padding:8px;border:1px solid #e5e7eb;background:#ffffff;">
                    </div>
                    <div style="margin-top:8px;text-align:center;font-size:12px;color:#6b7280;">Show this QR code at the entrance.</div>
                </div>
            @endforeach

            <p style="margin:20px 0 0;font-size:13px;color:#4b5563;">Each ticket must be scanned separately. Your booking voucher is attached as a PDF.</p>
        </div>
        <div style="padding:14px 24px;border-top:1px solid #e5e7eb;color:{{ $branding['accent_2'] }};font-size:12px;">{{ $branding['name'] }}</div>
    </div>
</body>
</html>
