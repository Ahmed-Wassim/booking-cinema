<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; background: #161616; color: #f0f0f0; font-size: 11px; }
        .serif { font-family: DejaVu Serif, Georgia, serif; }
        .mono { font-family: DejaVu Sans Mono, monospace; }

        .page { background: #161616; padding: 28px; }
        .card { border: 1px solid #333333; border-radius: 4px; }

        /* ── HEADER ── */
        .header { padding: 20px 24px; border-bottom: 1px solid #333333; }
        .header-table { width: 100%; }
        .brand { font-size: 17px; letter-spacing: 5px; color: #f0f0f0; }
        .brand-sub { font-size: 8px; color: #8a8a8a; letter-spacing: 2px; text-transform: uppercase; margin-top: 4px; }
        .id-label { font-size: 8px; color: #8a8a8a; letter-spacing: 2px; text-transform: uppercase; text-align: right; }
        .id-val { font-size: 14px; color: #f0f0f0; text-align: right; }

        /* ── BODY ── */
        .body { padding: 24px; }
        .kicker { font-size: 8px; color: #8a8a8a; letter-spacing: 3px; text-transform: uppercase; margin-bottom: 6px; }
        .title { font-size: 28px; color: #ffffff; margin-bottom: 16px; }

        .meta { font-size: 11px; color: #b5b5b5; margin-bottom: 20px; }
        .meta span { margin-right: 14px; }

        .code-box { border: 1px solid #f0f0f0; border-radius: 4px; text-align: center; padding: 14px; margin-bottom: 20px; }
        .code-box .lbl { font-size: 8px; color: #8a8a8a; letter-spacing: 3px; text-transform: uppercase; margin-bottom: 6px; }
        .code-box .code { font-size: 22px; letter-spacing: 6px; color: #ffffff; }

        .grid { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        .k { font-size: 8px; color: #8a8a8a; letter-spacing: 2px; text-transform: uppercase; padding-bottom: 2px; }
        .v { font-size: 12px; color: #f0f0f0; padding-bottom: 12px; }

        /* ── TICKETS ── */
        .t-label { font-size: 8px; color: #8a8a8a; letter-spacing: 3px; text-transform: uppercase; margin: 18px 0 10px; }
        .ticket { border: 1px solid #333333; border-radius: 4px; padding: 12px 14px; margin-bottom: 8px; }
        .ticket-table { width: 100%; }
        .qr-cell { width: 76px; vertical-align: top; padding-right: 14px; }
        .qr-frame { background: #ffffff; padding: 4px; border-radius: 2px; width: 70px; }
        .qr-frame img { width: 62px; height: 62px; display: block; }
        .t-no { font-size: 13px; color: #ffffff; margin-bottom: 4px; }
        .t-seat { font-size: 11px; color: #b5b5b5; }
        .t-hint { font-size: 9px; color: #8a8a8a; margin-top: 2px; }

        /* ── FOOTER ── */
        .footer { border-top: 1px solid #333333; padding: 14px 24px; }
        .footer-table { width: 100%; }
        .f-note { font-size: 9px; color: #8a8a8a; }
        .f-brand { font-size: 10px; letter-spacing: 4px; color: #f0f0f0; text-align: right; }
    </style>
</head>

<body>
    <div class="page">
        <div class="card">

            <div class="header">
                <table class="header-table">
                    <tr>
                        <td style="vertical-align: top;">
                            <div class="brand serif">LUMI&#200;RE</div>
                            <div class="brand-sub">Booking voucher</div>
                        </td>
                        <td style="vertical-align: top; text-align: right; width: 120px;">
                            <div class="id-label">Booking</div>
                            <div class="id-val">#{{ $booking->id }}</div>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="body">
                <div class="kicker">{{ $booking->showtime->hall->branch->name ?? 'Cinema' }} &nbsp;&#183;&nbsp; {{ $booking->showtime->hall->name ?? '' }}</div>
                <div class="title serif">{{ $booking->showtime->movie->title }}</div>

                <div class="meta">
                    <span>{{ $booking->showtime->start_time->format('d M Y') }}</span>
                    <span>{{ $booking->showtime->start_time->format('h:i A') }}</span>
                    <span>{{ $booking->tickets->count() }} seat(s) &middot; Confirmed</span>
                </div>

                <div class="code-box">
                    <div class="lbl">Booking reference</div>
                    <div class="code mono">#{{ $booking->id }}</div>
                </div>

                <table class="grid">
                    <tr>
                        <td style="width: 33%;">
                            <div class="k">Guest</div>
                            <div class="v">{{ $booking->customer?->name ?? 'Guest' }}</div>
                        </td>
                        <td style="width: 33%;">
                            <div class="k">Email</div>
                            <div class="v">{{ $booking->customer?->email ?? 'N/A' }}</div>
                        </td>
                        <td style="width: 33%;">
                            <div class="k">Phone</div>
                            <div class="v">{{ trim(($booking->customer?->phone_country_code ?? '') . ' ' . ($booking->customer?->phone ?? '')) ?: 'N/A' }}</div>
                        </td>
                    </tr>
                </table>

                <div class="t-label">Tickets &middot; scan at the entrance</div>

                @foreach ($booking->tickets as $ticket)
                    <div class="ticket">
                        <table class="ticket-table">
                            <tr>
                                <td class="qr-cell">
                                    <div class="qr-frame">
                                        @php
                                            $qrImage = app(\App\Domain\Tenant\Home\Booking\Services\Classes\TicketService::class)
                                                ->generateQrCode($ticket->qr_code);
                                        @endphp
                                        <img src="data:image/svg+xml;base64,{{ base64_encode($qrImage) }}" width="62" height="62">
                                    </div>
                                </td>
                                <td style="vertical-align: top;">
                                    <div class="t-no serif">{{ $ticket->ticket_number }}</div>
                                    <div class="t-seat">Seat {{ $ticket->seat_label ?? 'N/A' }}</div>
                                    <div class="t-hint">One scan per ticket</div>
                                </td>
                            </tr>
                        </table>
                    </div>
                @endforeach
            </div>

            <div class="footer">
                <table class="footer-table">
                    <tr>
                        <td><div class="f-note">Arrive 15 minutes early. Digital or printed, both accepted.</div></td>
                        <td style="width: 120px;"><div class="f-brand serif">LUMI&#200;RE</div></td>
                    </tr>
                </table>
            </div>

        </div>
    </div>
</body>

</html>
