<?php

declare(strict_types=1);

use App\Domain\Landlord\Enums\ThemeChangeRequestStatusEnum;
use App\Models\Template;
use App\Models\TemplatePalette;
use App\Models\Tenant;
use App\Models\TenantTemplatePurchase;
use App\Models\TenantThemeChangeRequest;
use Database\Seeders\TemplateSeeder;

test('template seeder catalog defines exactly 75 templates with 5 palettes each (375 total)', function () {
    $seeder = new TemplateSeeder();
    $ref = new ReflectionMethod($seeder, 'catalog');
    $catalog = $ref->invoke($seeder);

    expect($catalog)->toHaveCount(75);

    $requiredTokens = [
        '--t-bg',
        '--t-bg-2',
        '--t-surface',
        '--t-surface-2',
        '--t-ink',
        '--t-muted',
        '--t-line',
        '--t-line-soft',
        '--t-accent',
        '--t-accent-2',
        '--t-accent-3',
        '--t-accent-ink',
        '--t-danger',
        '--t-success',
        '--t-warning',
        '--t-effect-1',
        '--t-effect-2',
    ];

    $slugs = [];
    $paletteCount = 0;

    foreach ($catalog as $entry) {
        expect($entry['slug'])->not->toBeEmpty();
        expect($slugs)->not->toContain($entry['slug']);
        $slugs[] = $entry['slug'];

        expect($entry['name'])->not->toBeEmpty();
        expect($entry['font_display'])->not->toBeEmpty();
        expect($entry['font_body'])->not->toBeEmpty();
        expect($entry['google_fonts_url'])->toStartWith('https://fonts.googleapis.com/');
        expect($entry['layout_type'])->toBeIn(['topbar', 'sidebar', 'bento', 'table', 'terminal', 'stage', 'split']);
        expect($entry['color_mode'])->toBeIn(['dark', 'light']);
        expect($entry['is_paid'] ?? false)->toBeFalse();
        expect($entry['palettes'])->toHaveCount(5);

        $palSlugs = [];
        foreach ($entry['palettes'] as $palette) {
            expect($palSlugs)->not->toContain($palette['slug']);
            $palSlugs[] = $palette['slug'];
            expect($palette['color_mode'])->toBeIn(['dark', 'light']);
            expect($palette['swatches'])->toHaveCount(4);

            foreach ($requiredTokens as $token) {
                expect($palette['tokens'])->toHaveKey($token);
                expect($palette['tokens'][$token])->not->toBeEmpty();
            }
            $paletteCount++;
        }
    }

    expect($paletteCount)->toBe(375);
});

test('tenant custom columns include template and branding columns', function () {
    expect(Tenant::getCustomColumns())
        ->toContain('id', 'company_name', 'template_id', 'template_palette_id');
});

test('central theme models explicitly target the central connection', function () {
    expect((new Template())->getConnectionName())->toBe('central');
    expect((new TemplatePalette())->getConnectionName())->toBe('central');
    expect((new TenantTemplatePurchase())->getConnectionName())->toBe('central');
    expect((new TenantThemeChangeRequest())->getConnectionName())->toBe('central');
});

test('theme change request status enum covers full lifecycle', function () {
    $values = array_map(fn ($case) => $case->value, ThemeChangeRequestStatusEnum::cases());
    expect($values)->toBe(['pending', 'approved', 'rejected', 'cancelled']);
});
