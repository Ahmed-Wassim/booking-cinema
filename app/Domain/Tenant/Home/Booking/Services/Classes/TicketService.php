<?php

declare(strict_types=1);

namespace App\Domain\Tenant\Home\Booking\Services\Classes;

use App\Models\Tenant;
use App\Models\Tenant\Booking;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Spatie\LaravelPdf\Facades\Pdf;

class TicketService
{
    public function generateQrCode(string $qrCodeContent, int $size = 400, int $margin = 2): string
    {
        return (string) QrCode::format('svg')
            ->size($size)
            ->margin($margin)
            ->generate($qrCodeContent);
    }

    public function generateVoucherPdf(Booking $booking, array $branding): string
    {
        $booking->loadMissing([
            'customer',
            'showtime.movie',
            'showtime.hall.branch',
            'tickets',
        ]);

        $path = $this->voucherPath($booking);
        $absolutePath = $this->voucherAbsolutePath($booking);
        $directory = dirname($absolutePath);

        File::ensureDirectoryExists($directory);
        File::delete($absolutePath);

        Pdf::view('pdfs.booking-voucher', [
            'booking' => $booking,
            'branding' => $branding,
        ])
            ->driver('dompdf')
            ->format('a4')
            ->margins(top: 12, right: 12, bottom: 12, left: 12, unit: 'mm')
            ->save($absolutePath);

        return $path;
    }

    public function voucherBranding(): array
    {
        $tenant = function_exists('tenant') ? tenant() : null;
        $palette = $tenant?->palette;

        if (! $palette && $tenant?->template) {
            $palette = $tenant->template->defaultPalette()->first()
                ?? $tenant->template->activePalettes()->first();
        }

        $tokens = $palette?->tokens ?? [];

        return [
            'name' => $tenant instanceof Tenant ? $tenant->displayName() : 'Cinema',
            'accent' => $this->hexColor($tokens['--t-accent'] ?? null, '#2563eb'),
            'accent_2' => $this->hexColor($tokens['--t-accent-2'] ?? null, '#0f766e'),
            'accent_ink' => $this->hexColor($tokens['--t-accent-ink'] ?? null, '#ffffff'),
        ];
    }

    protected function hexColor(mixed $value, string $fallback): string
    {
        return is_string($value) && preg_match('/^#[0-9a-fA-F]{6}$/', $value)
            ? $value
            : $fallback;
    }

    public function voucherPath(Booking $booking): string
    {
        $tenantKey = 'central';

        if (function_exists('tenant') && tenancy()->initialized && tenant()) {
            $tenantKey = 'tenant_'.$this->sanitizePathSegment((string) tenant()->getTenantKey());
        }

        $date = now()->format('Y-m-d');

        return $tenantKey.'/'.$date.'/booking-'.$booking->id.'-voucher.pdf';
    }

    public function voucherAbsolutePath(Booking $booking): string
    {
        return base_path('storage/app/private/'.$this->voucherPath($booking));
    }

    protected function sanitizePathSegment(string $value): string
    {
        $sanitized = preg_replace('/[^A-Za-z0-9_-]+/', '_', $value) ?? 'unknown';

        return Str::of($sanitized)->trim('_')->value() ?: 'unknown';
    }
}
