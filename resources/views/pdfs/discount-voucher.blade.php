<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; background: #0b0f1a; color: #d1d5db; font-size: 12px; }
        .page { background: #0b0f1a; padding: 16px; }
        .card { background: #111827; border: 1px solid #e8b44a; border-radius: 8px; overflow: hidden; }
        .header { background: #1a1000; border-bottom: 2px solid #e8b44a; padding: 14px 18px 12px; }
        .header-table { width: 100%; }
        .header-title { font-size: 22px; font-weight: bold; color: #e8b44a; letter-spacing: 1px; }
        .header-sub { font-size: 9px; color: #9ca3af; letter-spacing: 2px; text-transform: uppercase; margin-top: 2px; }
        .code-label { font-size: 8px; color: #9ca3af; letter-spacing: 2px; text-transform: uppercase; text-align: right; }
        .code-val { font-size: 20px; font-weight: bold; color: #f9e7b2; text-align: right; letter-spacing: 2px; }
        .sprocket-strip { background: #1a1000; padding: 5px 18px; border-bottom: 1px solid #2d1f00; }
        .sprocket-hole { width: 12px; height: 8px; border: 1.5px solid #e8b44a; display: inline-block; margin-right: 7px; opacity: 0.35; }
        .hero { padding: 22px 18px; text-align: center; border-bottom: 1px dashed #374151; }
        .hero-off { font-size: 44px; font-weight: bold; color: #f9e7b2; }
        .hero-code { display: inline-block; margin-top: 10px; background: #2d1f00; border: 1px dashed #e8b44a; color: #f9e7b2; padding: 8px 22px; border-radius: 6px; font-size: 20px; font-weight: bold; letter-spacing: 4px; }
        .hero-hint { margin-top: 8px; font-size: 10px; color: #9ca3af; }
        .section { padding: 14px 18px; border-bottom: 1px solid #1f2937; }
        .info-table { width: 100%; border-collapse: collapse; }
        .info-label { font-size: 8px; color: #6b7280; letter-spacing: 2px; text-transform: uppercase; padding-bottom: 1px; }
        .info-value { font-size: 12px; font-weight: bold; color: #f9fafb; padding-bottom: 10px; }
        .info-value-gold { color: #f9e7b2; }
        .qr-box { text-align: center; padding: 16px 18px; }
        .qr-wrap { background: #ffffff; padding: 8px; border-radius: 6px; width: 150px; margin: 0 auto; }
        .qr-wrap img { width: 134px; height: 134px; display: block; }
        .qr-hint { margin-top: 8px; font-size: 9px; color: #6b7280; }
        .footer { background: #0f1421; border-top: 1px solid #2d1f00; padding: 12px 18px; }
        .footer-brand { font-size: 13px; font-weight: bold; color: #8a6a1f; letter-spacing: 2px; }
        .footer-fine { font-size: 8px; color: #374151; letter-spacing: 1px; text-align: right; }
    </style>
</head>

<body>
    <div class="page">
        <div class="card">
            <div class="header">
                <table class="header-table">
                    <tr>
                        <td style="vertical-align: top;">
                            <div class="header-title">Lumi&#232;re</div>
                            <div class="header-sub">Official Discount Voucher</div>
                        </td>
                        <td style="vertical-align: top; text-align: right; width: 160px;">
                            <div class="code-label">Voucher Code</div>
                            <div class="code-val">{{ $discount->code }}</div>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="sprocket-strip">
                <span class="sprocket-hole"></span><span class="sprocket-hole"></span><span class="sprocket-hole"></span>
                <span class="sprocket-hole"></span><span class="sprocket-hole"></span><span class="sprocket-hole"></span>
                <span class="sprocket-hole"></span><span class="sprocket-hole"></span><span class="sprocket-hole"></span>
            </div>

            <div class="hero">
                <div class="hero-off">{{ $discount->type === 'percentage' ? rtrim(rtrim($discount->value, '0'), '.') . '% OFF' : $discount->value . ' OFF' }}</div>
                <div><span class="hero-code">{{ $discount->code }}</span></div>
                <div class="hero-hint">Present this code at checkout to claim your discount</div>
            </div>

            <div class="section">
                <table class="info-table">
                    <tr>
                        <td style="width: 33%;">
                            <div class="info-label">Discount</div>
                            <div class="info-value info-value-gold">{{ $discount->type === 'percentage' ? $discount->value . '%' : $discount->value }}</div>
                        </td>
                        <td style="width: 33%;">
                            <div class="info-label">Max Uses</div>
                            <div class="info-value">{{ $discount->max_uses ?? 'Unlimited' }}</div>
                        </td>
                        <td style="width: 33%;">
                            <div class="info-label">Expires</div>
                            <div class="info-value">{{ $discount->expires_at ? $discount->expires_at->format('d M Y') : 'No expiry' }}</div>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="qr-box">
                <div class="qr-wrap">
                    <img src="data:image/svg+xml;base64,{{ base64_encode($qrImage) }}" width="134" height="134">
                </div>
                <div class="qr-hint">Scan to redeem {{ $discount->code }}</div>
            </div>

            <div class="footer">
                <table style="width: 100%;">
                    <tr>
                        <td><div class="footer-brand">LUMI&#200;RE</div></td>
                        <td><div class="footer-fine">ONE CODE PER BOOKING &nbsp;&bull;&nbsp; NON-TRANSFERABLE</div></td>
                    </tr>
                </table>
            </div>

        </div>
    </div>
</body>

</html>
