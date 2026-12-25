<?php

namespace Database\Seeders;

use App\Models\Template;
use App\Models\TemplatePalette;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = $this->catalog();

        foreach ($catalog as $index => $entry) {
            $template = Template::query()->updateOrCreate(
                ['slug' => $entry['slug']],
                [
                    'name' => $entry['name'],
                    'description' => $entry['description'],
                    'layout_type' => $entry['layout_type'],
                    'font_display' => $entry['font_display'],
                    'font_body' => $entry['font_body'],
                    'google_fonts_url' => $entry['google_fonts_url'],
                    'color_mode' => $entry['color_mode'],
                    'is_paid' => $entry['is_paid'] ?? false,
                    'price' => $entry['price'] ?? null,
                    'currency' => $entry['currency'] ?? 'AED',
                    'is_active' => true,
                    'sort_order' => $index + 1,
                    'meta' => $entry['meta'] ?? [],
                ]
            );

            foreach ($entry['palettes'] as $pIndex => $palette) {
                TemplatePalette::query()->updateOrCreate(
                    [
                        'template_id' => $template->id,
                        'slug' => $palette['slug'],
                    ],
                    [
                        'name' => $palette['name'],
                        'color_mode' => $palette['color_mode'] ?? $entry['color_mode'],
                        'swatches' => $palette['swatches'],
                        'tokens' => $palette['tokens'],
                        'is_default' => $pIndex === 0,
                        'is_active' => true,
                        'sort_order' => $pIndex + 1,
                    ]
                );
            }
        }
    }

    /**
     * Complete catalog of 15 templates x 5 color palettes (75 palettes).
     * Palette #1 for each template matches its original design-templates/<slug>/style.css.
     */
    private function catalog(): array
    {
        return [
            // ── 01. THE GILDED REEL ──────────────────────────────────────
            [
                'slug' => 'gilded-reel',
                'name' => 'The Gilded Reel',
                'description' => 'Art Deco 1930s cinema palace with gold rules, marquee serif typography, ornamental frames, and a top-bar dashboard.',
                'layout_type' => 'topbar',
                'font_display' => 'Cinzel',
                'font_body' => 'Marcellus',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Marcellus&display=swap',
                'color_mode' => 'dark',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Art Deco Cinema Palace'],
                'palettes' => [
                    $this->p('emerald-gold', 'Emerald Gold', 'dark', ['#0b1d17', '#122921', '#d4b25f', '#f3e9d2'], '#081510', '#0b1d17', '#122921', '#163328', '#f3e9d2', '#b3a888', 'rgba(212,178,95,0.35)', 'rgba(212,178,95,0.16)', '#d4b25f', '#a8873f', '#e7cf8e', '#081510', '#c4654b', '#5d8a6a', '#d4b25f'),
                    $this->p('burgundy-brass', 'Burgundy Brass', 'dark', ['#220c12', '#31141c', '#d8a657', '#f5e8dc'], '#16070b', '#220c12', '#2d121a', '#3b1922', '#f5e8dc', '#bfa59d', 'rgba(216,166,87,0.35)', 'rgba(216,166,87,0.16)', '#d8a657', '#ad7f39', '#ecd09b', '#16070b', '#e06e62', '#6fa182', '#d8a657'),
                    $this->p('midnight-sapphire', 'Midnight Sapphire', 'dark', ['#0d182b', '#13223b', '#e0c078', '#edf0f5'], '#08101e', '#0d182b', '#13223b', '#1a2d4c', '#edf0f5', '#9ba8bd', 'rgba(224,192,120,0.34)', 'rgba(224,192,120,0.15)', '#e0c078', '#b5964e', '#f0dcab', '#08101e', '#d67469', '#6aa38c', '#e0c078'),
                    $this->p('obsidian-ivory', 'Obsidian Ivory', 'dark', ['#141414', '#1f1f1d', '#d9c8a4', '#f4efe6'], '#0c0c0c', '#141414', '#1e1e1c', '#292825', '#f4efe6', '#aca69a', 'rgba(217,200,164,0.32)', 'rgba(217,200,164,0.14)', '#d9c8a4', '#ad9c79', '#ede0c2', '#0c0c0c', '#cf6f61', '#7ca085', '#d9c8a4'),
                    $this->p('velvet-plum', 'Velvet Plum', 'dark', ['#1e1226', '#2b1b36', '#e2b87b', '#f4ebf2'], '#130b19', '#1e1226', '#291a33', '#362343', '#f4ebf2', '#b5a2ba', 'rgba(226,184,123,0.34)', 'rgba(226,184,123,0.16)', '#e2b87b', '#b58d52', '#f1d7ac', '#130b19', '#db7373', '#75a68f', '#e2b87b'),
                ],
            ],

            // ── 02. POPCUT ───────────────────────────────────────────────
            [
                'slug' => 'popcut',
                'name' => 'Popcut',
                'description' => 'Neo-brutalist cinema with thick ink borders, hard offset shadows, rotated sticker cards, marquee banner, and bento dashboard.',
                'layout_type' => 'bento',
                'font_display' => 'Archivo Black',
                'font_body' => 'Space Grotesk',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Archivo+Black&family=Space+Grotesk:wght@400;500;600;700&display=swap',
                'color_mode' => 'light',
                'meta' => ['poster_ratio' => '4/3', 'tagline' => 'Neo-Brutalist Pop'],
                'palettes' => [
                    $this->p('classic-pop', 'Classic Pop', 'light', ['#fffdf5', '#ffd23f', '#ff5d5d', '#6c9bff'], '#fffdf5', '#fff6dc', '#ffffff', '#ffd23f', '#111111', '#444444', '#111111', 'rgba(17,17,17,0.16)', '#ffd23f', '#6c9bff', '#ff9ecb', '#111111', '#ff5d5d', '#9ae66e', '#ffd23f', '#ff5d5d', '#6c9bff'),
                    $this->p('bubblegum-blast', 'Bubblegum Blast', 'light', ['#fff5fa', '#ff70b8', '#4fd1ff', '#ffe45e'], '#fff5fa', '#ffe6f3', '#ffffff', '#ff70b8', '#14111a', '#4a3d52', '#14111a', 'rgba(20,17,26,0.16)', '#ff70b8', '#4fd1ff', '#ffe45e', '#14111a', '#ff4757', '#6be585', '#ffe45e', '#ff70b8', '#4fd1ff'),
                    $this->p('acid-mint', 'Acid Mint', 'light', ['#f4fff6', '#7bf1a8', '#ff6b6b', '#a89bff'], '#f4fff6', '#e2ffec', '#ffffff', '#7bf1a8', '#101412', '#3a4a40', '#101412', 'rgba(16,20,18,0.16)', '#7bf1a8', '#a89bff', '#ffd166', '#101412', '#ff6b6b', '#38d39f', '#ffd166', '#ff6b6b', '#a89bff'),
                    $this->p('retro-comic', 'Retro Comic', 'light', ['#fefbe8', '#ff8c42', '#3a86ff', '#ffbe0b'], '#fefbe8', '#f8f0c8', '#ffffff', '#ffbe0b', '#121212', '#47433a', '#121212', 'rgba(18,18,18,0.16)', '#ff8c42', '#3a86ff', '#ffbe0b', '#121212', '#e63946', '#52b788', '#ffbe0b', '#e63946', '#3a86ff'),
                    $this->p('sunset-soda', 'Sunset Soda', 'light', ['#fff8f2', '#ff7a59', '#ffd166', '#2ec4b6'], '#fff8f2', '#ffeadb', '#ffffff', '#ffd166', '#1a1412', '#52403a', '#1a1412', 'rgba(26,20,18,0.16)', '#ff7a59', '#2ec4b6', '#ffd166', '#1a1412', '#e63946', '#2ec4b6', '#ffd166', '#ff7a59', '#2ec4b6'),
                ],
            ],

            // ── 03. KINO ─────────────────────────────────────────────────
            [
                'slug' => 'kino',
                'name' => 'Kino',
                'description' => 'Swiss minimal editorial design with strict hairline gridlines, monospace indices, generous whitespace, and a table-first dashboard.',
                'layout_type' => 'table',
                'font_display' => 'Inter',
                'font_body' => 'IBM Plex Mono',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap',
                'color_mode' => 'light',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Swiss Minimal Editorial'],
                'palettes' => [
                    $this->p('swiss-red', 'Swiss Red', 'light', ['#ffffff', '#f6f6f4', '#e8442e', '#101010'], '#ffffff', '#f6f6f4', '#ffffff', '#f0f0ed', '#101010', '#6b6b6b', '#101010', '#e5e5e5', '#e8442e', '#101010', '#4a4a4a', '#ffffff', '#c92f1b', '#1e7a50', '#c98216'),
                    $this->p('cobalt-grid', 'Cobalt Grid', 'light', ['#fbfcfe', '#f1f4f9', '#1d4ed8', '#0f172a'], '#fbfcfe', '#f1f4f9', '#ffffff', '#e8edf6', '#0f172a', '#5b667a', '#0f172a', '#d7dfec', '#1d4ed8', '#0f172a', '#3b82f6', '#ffffff', '#dc2626', '#15803d', '#b45309'),
                    $this->p('forest-ink', 'Forest Ink', 'light', ['#fafbf9', '#f1f4f0', '#1f5e3b', '#111813'], '#fafbf9', '#f1f4f0', '#ffffff', '#e6ece4', '#111813', '#5f6c63', '#111813', '#d9e0d7', '#1f5e3b', '#111813', '#3b855c', '#ffffff', '#c23a2b', '#1f5e3b', '#b87b1a'),
                    $this->p('amber-signal', 'Amber Signal', 'light', ['#fcfbf7', '#f5f2e9', '#c96f14', '#161411'], '#fcfbf7', '#f5f2e9', '#ffffff', '#ece7d8', '#161411', '#6b655a', '#161411', '#e0dacb', '#c96f14', '#161411', '#e6972e', '#ffffff', '#b83227', '#26734d', '#c96f14'),
                    $this->p('graphite-mono', 'Graphite Mono', 'light', ['#f7f7f6', '#ededeb', '#262626', '#0a0a0a'], '#f7f7f6', '#ededeb', '#ffffff', '#e4e4e2', '#0a0a0a', '#666666', '#0a0a0a', '#d4d4d0', '#262626', '#525252', '#737373', '#ffffff', '#b91c1c', '#166534', '#a16207'),
                ],
            ],

            // ── 04. NEON PLEX ────────────────────────────────────────────
            [
                'slug' => 'neon-plex',
                'name' => 'Neon Plex',
                'description' => 'Retro 80s synthwave cinema with neon glow states, rotated diamond emblem, scanline overlay, and glowing sidebar dashboard.',
                'layout_type' => 'sidebar',
                'font_display' => 'Orbitron',
                'font_body' => 'Rajdhani',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Orbitron:wght@600;700;800;900&family=Rajdhani:wght@400;500;600;700&display=swap',
                'color_mode' => 'dark',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Retro 80s Synthwave'],
                'palettes' => [
                    $this->p('miami-synth', 'Miami Synth', 'dark', ['#0d0221', '#1c0a3f', '#ff2bd6', '#00eaff'], '#0d0221', '#160535', '#1c0a3f', '#24104f', '#efe6ff', '#9d8ec7', 'rgba(255,43,214,0.38)', 'rgba(157,142,199,0.22)', '#ff2bd6', '#00eaff', '#7b2ff7', '#0d0221', '#ff4d6d', '#00f5a0', '#ffb02e', '#ff2bd6', '#00eaff'),
                    $this->p('laser-acid', 'Laser Acid', 'dark', ['#071216', '#0f2229', '#b8ff00', '#00f5d4'], '#071216', '#0b191f', '#0f2229', '#16303a', '#e9fff4', '#86aba0', 'rgba(184,255,0,0.35)', 'rgba(0,245,212,0.2)', '#b8ff00', '#00f5d4', '#38bdf8', '#071216', '#ff5470', '#b8ff00', '#ffd166', '#b8ff00', '#00f5d4'),
                    $this->p('cyber-amber', 'Cyber Amber', 'dark', ['#140a05', '#231309', '#ff9f1c', '#00d9ff'], '#140a05', '#1c0f07', '#231309', '#311b0e', '#fff3e4', '#b8987c', 'rgba(255,159,28,0.36)', 'rgba(255,159,28,0.18)', '#ff9f1c', '#00d9ff', '#ff595e', '#140a05', '#ff4d4d', '#4ce0a5', '#ffd166', '#ff9f1c', '#00d9ff'),
                    $this->p('ultraviolet-ice', 'Ultraviolet Ice', 'dark', ['#090b1f', '#131736', '#8b5cf6', '#38bdf8'], '#090b1f', '#0e112b', '#131736', '#1c224d', '#eef2ff', '#9aa3cc', 'rgba(139,92,246,0.4)', 'rgba(56,189,248,0.2)', '#8b5cf6', '#38bdf8', '#e879f9', '#090b1f', '#fb7185', '#34d399', '#fbbf24', '#8b5cf6', '#38bdf8'),
                    $this->p('crimson-arc', 'Crimson Arc', 'dark', ['#14040a', '#240914', '#ff2a5f', '#ffd166'], '#14040a', '#1c060e', '#240914', '#330f1e', '#ffeaf0', '#b88c99', 'rgba(255,42,95,0.4)', 'rgba(255,209,102,0.18)', '#ff2a5f', '#ffd166', '#c77dff', '#14040a', '#ff4d6d', '#3ee6a8', '#ffd166', '#ff2a5f', '#ffd166'),
                ],
            ],

            // ── 05. AURA ─────────────────────────────────────────────────
            [
                'slug' => 'aura',
                'name' => 'Aura',
                'description' => 'Premium modern dark SaaS with glassmorphism cards, floating gradient orbs, pill header navigation, and a rounded glass sidebar.',
                'layout_type' => 'sidebar',
                'font_display' => 'Sora',
                'font_body' => 'Inter',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap',
                'color_mode' => 'dark',
                'meta' => ['poster_ratio' => '16/10', 'tagline' => 'Modern Dark Glass SaaS'],
                'palettes' => [
                    $this->p('violet-teal', 'Violet Teal', 'dark', ['#0a0d14', '#7c6cff', '#2dd4bf', '#e8ecf4'], '#0a0d14', '#101521', 'rgba(255,255,255,0.055)', 'rgba(255,255,255,0.09)', '#e8ecf4', '#98a1b3', 'rgba(255,255,255,0.16)', 'rgba(255,255,255,0.09)', '#7c6cff', '#2dd4bf', '#f5c26b', '#0a0d14', '#f87171', '#34d399', '#f5c26b', '#5b4bd8', '#0e7466'),
                    $this->p('aurora-rose', 'Aurora Rose', 'dark', ['#0f0a14', '#f472b6', '#a78bfa', '#f5eff8'], '#0f0a14', '#181120', 'rgba(255,255,255,0.06)', 'rgba(255,255,255,0.1)', '#f5eff8', '#a89ab2', 'rgba(255,255,255,0.16)', 'rgba(255,255,255,0.09)', '#f472b6', '#a78bfa', '#fbbf24', '#0f0a14', '#fb7185', '#4ade80', '#fbbf24', '#be185d', '#6d28d9'),
                    $this->p('ocean-glass', 'Ocean Glass', 'dark', ['#07111a', '#38bdf8', '#34d399', '#e6f4fb'], '#07111a', '#0c1a27', 'rgba(255,255,255,0.055)', 'rgba(255,255,255,0.09)', '#e6f4fb', '#8fa8ba', 'rgba(255,255,255,0.16)', 'rgba(255,255,255,0.09)', '#38bdf8', '#34d399', '#fbbf24', '#07111a', '#f87171', '#34d399', '#fbbf24', '#0284c7', '#059669'),
                    $this->p('solar-dusk', 'Solar Dusk', 'dark', ['#120e0b', '#fb923c', '#f43f5e', '#f7f1ea'], '#120e0b', '#1c1511', 'rgba(255,255,255,0.06)', 'rgba(255,255,255,0.1)', '#f7f1ea', '#b3a194', 'rgba(255,255,255,0.16)', 'rgba(255,255,255,0.09)', '#fb923c', '#f43f5e', '#facc15', '#120e0b', '#fb7185', '#4ade80', '#facc15', '#c2410c', '#be123c'),
                    $this->p('jade-mist', 'Jade Mist', 'dark', ['#08110f', '#34d399', '#22d3ee', '#e8f5f1'], '#08110f', '#0f1c18', 'rgba(255,255,255,0.055)', 'rgba(255,255,255,0.09)', '#e8f5f1', '#8ea89f', 'rgba(255,255,255,0.16)', 'rgba(255,255,255,0.09)', '#34d399', '#22d3ee', '#eab308', '#08110f', '#f87171', '#34d399', '#eab308', '#047857', '#0e7490'),
                ],
            ],

            // ── 06. TERMINAL ─────────────────────────────────────────────
            [
                'slug' => 'terminal',
                'name' => 'Terminal',
                'description' => 'Retro CRT hacker/CLI aesthetic with monospaced type, blinking cursor, command-prompt nav, and scanline texture.',
                'layout_type' => 'terminal',
                'font_display' => 'IBM Plex Mono',
                'font_body' => 'IBM Plex Mono',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600;700&display=swap',
                'color_mode' => 'dark',
                'meta' => ['poster_ratio' => '4/3', 'tagline' => 'CLI / CRT Aesthetic'],
                'palettes' => [
                    $this->p('phosphor-green', 'Phosphor Green', 'dark', ['#0b0f0c', '#0f1712', '#3aff7c', '#a8d8b2'], '#0b0f0c', '#0f1712', '#12200f', '#172b13', '#a8d8b2', '#5b7a64', '#2c5236', '#1f3626', '#3aff7c', '#e8c35a', '#6ef5a4', '#0b0f0c', '#ff5d5d', '#3aff7c', '#e8c35a'),
                    $this->p('amber-crt', 'Amber CRT', 'dark', ['#110d07', '#1a140b', '#ffb642', '#f0d7a8'], '#110d07', '#1a140b', '#21190c', '#2b2010', '#f0d7a8', '#8c7858', '#5c4620', '#3d2f16', '#ffb642', '#ff8c42', '#ffe099', '#110d07', '#ff5c5c', '#a3e635', '#ffb642'),
                    $this->p('ice-mainframe', 'Ice Mainframe', 'dark', ['#070d12', '#0d161f', '#4fdfff', '#b8deee'], '#070d12', '#0d161f', '#101d28', '#172836', '#b8deee', '#5d7f94', '#234c66', '#193547', '#4fdfff', '#8be9fd', '#9dfff9', '#070d12', '#ff637d', '#50fa7b', '#f1fa8c'),
                    $this->p('ruby-shell', 'Ruby Shell', 'dark', ['#12080a', '#1c0d10', '#ff5e78', '#f0c4cb'], '#12080a', '#1c0d10', '#241115', '#30171c', '#f0c4cb', '#8d626a', '#612733', '#401a22', '#ff5e78', '#ff9f87', '#ffd1d9', '#12080a', '#ff5e78', '#6ee7b7', '#fcd34d'),
                    $this->p('paper-term', 'Paper Term', 'light', ['#f4f2ea', '#ebe7db', '#14532d', '#1c1f1c'], '#f4f2ea', '#ebe7db', '#fbfaf5', '#e6e1d3', '#1c1f1c', '#5e635c', '#9a9e91', '#cfcabc', '#14532d', '#9a3412', '#1d4ed8', '#f4f2ea', '#b91c1c', '#14532d', '#a16207'),
                ],
            ],

            // ── 07. ROXY 70S ─────────────────────────────────────────────
            [
                'slug' => 'roxy-70s',
                'name' => 'Roxy 70s',
                'description' => 'Warm 1970s retro cinema with sunburst accents, wavy dividers, rounded chunky borders, and groovy Shrikhand display type.',
                'layout_type' => 'topbar',
                'font_display' => 'Shrikhand',
                'font_body' => 'DM Sans',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Shrikhand&display=swap',
                'color_mode' => 'light',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Warm 70s Retro'],
                'palettes' => [
                    $this->p('burnt-orange', 'Burnt Orange', 'light', ['#f4e7c8', '#e0722f', '#8a9a3e', '#40291a'], '#f4e7c8', '#efdbb4', '#fbf3df', '#f2e2be', '#40291a', '#705139', '#40291a', 'rgba(64,41,26,0.22)', '#e0722f', '#8a9a3e', '#e8b13a', '#fbf3df', '#c2452f', '#6b8030', '#e8b13a'),
                    $this->p('avocado-grove', 'Avocado Grove', 'light', ['#f2edd6', '#6e8234', '#d88c34', '#2e2b18'], '#f2edd6', '#e6dfc0', '#faf7e8', '#ebe4c8', '#2e2b18', '#5e5938', '#2e2b18', 'rgba(46,43,24,0.22)', '#6e8234', '#d88c34', '#e6b84c', '#faf7e8', '#b8432e', '#566b22', '#d88c34'),
                    $this->p('cherry-cola', 'Cherry Cola', 'light', ['#f7e8e0', '#b83c3c', '#d89b38', '#331c1c'], '#f7e8e0', '#eed7cc', '#fcf4ef', '#f2dfd5', '#331c1c', '#6e4a47', '#331c1c', 'rgba(51,28,28,0.22)', '#b83c3c', '#d89b38', '#5a8f7b', '#fcf4ef', '#9e2626', '#4a7a67', '#d89b38'),
                    $this->p('teal-motel', 'Teal Motel', 'light', ['#f4ecdc', '#2a8284', '#de7a3c', '#213034'], '#f4ecdc', '#e8dcc6', '#fbf6ec', '#eee3cf', '#213034', '#4e6369', '#213034', 'rgba(33,48,52,0.22)', '#2a8284', '#de7a3c', '#e6b447', '#fbf6ec', '#c2452f', '#2a8284', '#de7a3c'),
                    $this->p('denim-mustard', 'Denim Mustard', 'light', ['#f5ebd4', '#3b5b8c', '#d99b26', '#232736'], '#f5ebd4', '#eadcb9', '#fcf6e8', '#f0e3c6', '#232736', '#525a70', '#232736', 'rgba(35,39,54,0.22)', '#3b5b8c', '#d99b26', '#b85c3a', '#fcf6e8', '#b8432e', '#4d7a5e', '#d99b26'),
                ],
            ],

            // ── 08. VOLTA EDITORIAL ──────────────────────────────────────
            [
                'slug' => 'volta-editorial',
                'name' => 'Volta Editorial',
                'description' => 'High-fashion cinema magazine layout with double masthead rules, Playfair Display headlines, editorial spreads, and refined typography.',
                'layout_type' => 'topbar',
                'font_display' => 'Playfair Display',
                'font_body' => 'Inter',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,700;0,800;1,500;1,700&display=swap',
                'color_mode' => 'light',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'High-Fashion Magazine'],
                'palettes' => [
                    $this->p('crimson-issue', 'Crimson Issue', 'light', ['#faf9f5', '#f2f0e9', '#c1341b', '#161412'], '#faf9f5', '#f2f0e9', '#ffffff', '#eeece4', '#161412', '#6f6a62', '#161412', '#dcd7cc', '#c1341b', '#161412', '#8a6b48', '#ffffff', '#a32814', '#2e6b4f', '#b57b1b'),
                    $this->p('emerald-print', 'Emerald Print', 'light', ['#f7f8f4', '#edf0e8', '#1f6249', '#141917'], '#f7f8f4', '#edf0e8', '#ffffff', '#e6ebe0', '#141917', '#5f6964', '#141917', '#d2d9cf', '#1f6249', '#141917', '#8c6d46', '#ffffff', '#a63429', '#1f6249', '#a67b24'),
                    $this->p('cobalt-press', 'Cobalt Press', 'light', ['#f7f8fb', '#eef0f7', '#2544a8', '#14161f'], '#f7f8fb', '#eef0f7', '#ffffff', '#e5e9f4', '#14161f', '#606578', '#14161f', '#d2d6e4', '#2544a8', '#14161f', '#b8422b', '#ffffff', '#b83227', '#1f6e52', '#b57d1f'),
                    $this->p('ochre-review', 'Ochre Review', 'light', ['#faf7f0', '#f1ece0', '#a96b1f', '#1a1610'], '#faf7f0', '#f1ece0', '#ffffff', '#e9e1d0', '#1a1610', '#6d6558', '#1a1610', '#dcd4c2', '#a96b1f', '#1a1610', '#5a6b52', '#ffffff', '#a83424', '#3b6b50', '#a96b1f'),
                    $this->p('noir-ink', 'Noir Ink', 'light', ['#f5f5f3', '#ebebea', '#111111', '#111111'], '#f5f5f3', '#ebebea', '#ffffff', '#e3e3e0', '#111111', '#5f5f5c', '#111111', '#d4d4cf', '#111111', '#525252', '#8a8a85', '#ffffff', '#a32814', '#2e6b4f', '#9a6e1b'),
                ],
            ],

            // ── 09. PALMS ────────────────────────────────────────────────
            [
                'slug' => 'palms',
                'name' => 'Palms',
                'description' => 'Miami pastel art-deco cinema with sunny cream backdrop, warm sun orb, soft rounded cards, and welcoming pill navigation.',
                'layout_type' => 'topbar',
                'font_display' => 'DM Serif Display',
                'font_body' => 'DM Sans',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=DM+Serif+Display:ital@0;1&display=swap',
                'color_mode' => 'light',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Miami Pastel Deco'],
                'palettes' => [
                    $this->p('coral-breeze', 'Coral Breeze', 'light', ['#fbf6ef', '#ff9a7a', '#2aa7a1', '#1f2f45'], '#fbf6ef', '#f4ece0', '#fffaf2', '#ffffff', '#1f2f45', '#647486', '#e8ddd0', '#f0e7db', '#2aa7a1', '#ff9a7a', '#ffd36e', '#ffffff', '#e05d5d', '#24947e', '#e5a93b', '#ffe7a3', '#ffd36e'),
                    $this->p('lavender-bay', 'Lavender Bay', 'light', ['#f9f6fc', '#b39ddb', '#4fb3bf', '#23203b'], '#f9f6fc', '#f0eaf7', '#fdfbff', '#ffffff', '#23203b', '#676282', '#e4dbf0', '#ede6f5', '#7c62b8', '#4fb3bf', '#f7b2ad', '#ffffff', '#d6586e', '#329688', '#d99e3a', '#e8dcfa', '#c6b4f0'),
                    $this->p('citrus-cove', 'Citrus Cove', 'light', ['#fcf8f0', '#ffb347', '#3f9d8f', '#21302e'], '#fcf8f0', '#f5ecda', '#fffdf7', '#ffffff', '#21302e', '#62736f', '#e7dec9', '#efe7d5', '#3f9d8f', '#f49342', '#ffd166', '#ffffff', '#d65249', '#3f9d8f', '#e09a2b', '#ffe8b8', '#ffc970'),
                    $this->p('sage-lagoon', 'Sage Lagoon', 'light', ['#f4f8f5', '#7da88d', '#e59a84', '#1f302b'], '#f4f8f5', '#e8f0ea', '#fbfdfb', '#ffffff', '#1f302b', '#5f736b', '#d6e3da', '#e3ede6', '#4f826a', '#e08d75', '#e8c474', '#ffffff', '#cc584e', '#468263', '#c9932e', '#d6ebd8', '#b9d8c0'),
                    $this->p('berry-blush', 'Berry Blush', 'light', ['#fcf5f6', '#e87a90', '#3d8b9e', '#2d1f28'], '#fcf5f6', '#f4e8ea', '#fffafb', '#ffffff', '#2d1f28', '#75606b', '#ebd9dd', '#f2e5e8', '#c85070', '#3d8b9e', '#f2b880', '#ffffff', '#c93c52', '#35856c', '#d18a36', '#fad5dc', '#f5b5c3'),
                ],
            ],

            // ── 10. NOCTURNE ─────────────────────────────────────────────
            [
                'slug' => 'nocturne',
                'name' => 'Nocturne',
                'description' => 'Jazz-club noir aesthetic with midnight tones, smoky panels, spotlight glow, concentric hero rings, and refined serif headings.',
                'layout_type' => 'topbar',
                'font_display' => 'Cormorant Garamond',
                'font_body' => 'Outfit',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Outfit:wght@300;400;500;600&display=swap',
                'color_mode' => 'dark',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Jazz-Club Noir'],
                'palettes' => [
                    $this->p('midnight-gold', 'Midnight Gold', 'dark', ['#0f141c', '#1a2230', '#d4a24a', '#efe7d6'], '#0f141c', '#151c27', '#1a2230', '#212c3d', '#efe7d6', '#a79f90', '#2a3445', '#202938', '#d4a24a', '#f0c97a', '#8aa3bf', '#0f141c', '#d96a5a', '#6ea384', '#d4a24a', 'rgba(212,162,74,0.12)', 'rgba(212,162,74,0.2)'),
                    $this->p('velvet-rose', 'Velvet Rose', 'dark', ['#151015', '#211921', '#d98c94', '#f2e8ea'], '#151015', '#1b141b', '#221922', '#2d222d', '#f2e8ea', '#ab9aa0', '#3a2c38', '#2c212a', '#d98c94', '#efb4ba', '#a98dc2', '#151015', '#e06b6b', '#75a38e', '#deb06d', 'rgba(217,140,148,0.12)', 'rgba(217,140,148,0.2)'),
                    $this->p('deep-teal', 'Deep Teal', 'dark', ['#0c1619', '#142328', '#c9a66b', '#e8eff0'], '#0c1619', '#101d21', '#15252a', '#1d3238', '#e8eff0', '#91a5aa', '#253c42', '#1b2e33', '#6ab8b5', '#c9a66b', '#9ed1cf', '#0c1619', '#d97164', '#63b08e', '#c9a66b', 'rgba(106,184,181,0.12)', 'rgba(201,166,107,0.18)'),
                    $this->p('slate-copper', 'Slate Copper', 'dark', ['#121417', '#1d2025', '#cf8459', '#eee9e3'], '#121417', '#181b20', '#1e2228', '#272c34', '#eee9e3', '#a39e98', '#333840', '#262a31', '#cf8459', '#ebb089', '#8a99ad', '#121417', '#d96a5a', '#70a388', '#d9a452', 'rgba(207,132,89,0.12)', 'rgba(207,132,89,0.2)'),
                    $this->p('smoked-plum', 'Smoked Plum', 'dark', ['#14111c', '#201b2c', '#caa2e0', '#efeaf5'], '#14111c', '#1a1624', '#211c2e', '#2c253d', '#efeaf5', '#a59cb3', '#362f47', '#292336', '#c9a2e0', '#e2c5f2', '#e0b77c', '#14111c', '#db707c', '#74ab91', '#e0b77c', 'rgba(201,162,224,0.12)', 'rgba(201,162,224,0.2)'),
                ],
            ],

            // ── 11. CINEBLOK ─────────────────────────────────────────────
            [
                'slug' => 'cineblok',
                'name' => 'Cineblok',
                'description' => 'Bauhaus brutalist cinema with concrete tones, hard 3px black borders, zero border radius, and punchy primary color blocks.',
                'layout_type' => 'bento',
                'font_display' => 'Anton',
                'font_body' => 'Space Grotesk',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Anton&family=Space+Grotesk:wght@400;500;700&display=swap',
                'color_mode' => 'light',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Bauhaus Brutalism'],
                'palettes' => [
                    $this->p('bauhaus-primary', 'Bauhaus Primary', 'light', ['#e8e3da', '#f2c200', '#e63c2f', '#2457d6'], '#e8e3da', '#dfd9ce', '#f3efe7', '#ffffff', '#111111', '#4d4d4d', '#111111', 'rgba(17,17,17,0.2)', '#f2c200', '#e63c2f', '#2457d6', '#111111', '#e63c2f', '#2d8a4e', '#f2c200', '#e63c2f', '#2457d6'),
                    $this->p('hazard-lime', 'Hazard Lime', 'light', ['#e2e5de', '#c5f000', '#ff5400', '#111111'], '#e2e5de', '#d6dad0', '#f1f3ec', '#ffffff', '#111111', '#494d46', '#111111', 'rgba(17,17,17,0.2)', '#c5f000', '#ff5400', '#0077ff', '#111111', '#e63946', '#1e8a4a', '#c5f000', '#ff5400', '#0077ff'),
                    $this->p('concrete-cobalt', 'Concrete Cobalt', 'light', ['#e3e6ea', '#2457d6', '#ff6b35', '#f7c948'], '#e3e6ea', '#d6dbe2', '#f3f5f8', '#ffffff', '#101214', '#4a5058', '#101214', 'rgba(16,18,20,0.2)', '#2457d6', '#ff6b35', '#f7c948', '#ffffff', '#d63031', '#218c74', '#f7c948', '#ff6b35', '#2457d6'),
                    $this->p('poster-crimson', 'Poster Crimson', 'light', ['#eae4e2', '#d62828', '#003049', '#fcbf49'], '#eae4e2', '#ded6d3', '#f6f2f0', '#ffffff', '#141212', '#524949', '#141212', 'rgba(20,18,18,0.2)', '#d62828', '#fcbf49', '#003049', '#ffffff', '#d62828', '#2a7f62', '#fcbf49', '#003049', '#fcbf49'),
                    $this->p('ink-ochre', 'Ink Ochre', 'light', ['#e6e1d5', '#d98a1c', '#264653', '#e76f51'], '#e6e1d5', '#dad3c4', '#f2eee4', '#ffffff', '#161411', '#524c44', '#161411', 'rgba(22,20,17,0.2)', '#d98a1c', '#264653', '#e76f51', '#161411', '#c44536', '#2a7f62', '#d98a1c', '#264653', '#e76f51'),
                ],
            ],

            // ── 12. SOLARA ───────────────────────────────────────────────
            [
                'slug' => 'solara',
                'name' => 'Solara',
                'description' => 'Mediterranean warmth with sand paper, terracotta and olive accents, arch shapes, and expressive Fraunces serif type.',
                'layout_type' => 'topbar',
                'font_display' => 'Fraunces',
                'font_body' => 'Source Sans 3',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,500;0,700;1,500&family=Source+Sans+3:wght@400;600;700&display=swap',
                'color_mode' => 'light',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Mediterranean Warmth'],
                'palettes' => [
                    $this->p('terracotta-olive', 'Terracotta Olive', 'light', ['#f7f1e6', '#c86a4a', '#6a7a52', '#2b2a27'], '#f7f1e6', '#efe6d6', '#fffaf2', '#ffffff', '#2b2a27', '#6f6a60', '#e4d8c8', '#ede3d4', '#c86a4a', '#6a7a52', '#e6b56a', '#ffffff', '#b8422f', '#5a7347', '#d49a3a'),
                    $this->p('coastal-clay', 'Coastal Clay', 'light', ['#f5f3ee', '#b8624b', '#3f6f8a', '#242b2e'], '#f5f3ee', '#e9e5dc', '#fcfbf7', '#ffffff', '#242b2e', '#626c70', '#dcd6c9', '#e8e2d7', '#3f6f8a', '#b8624b', '#dfb468', '#ffffff', '#b54032', '#447a62', '#cf9638'),
                    $this->p('saffron-fig', 'Saffron Fig', 'light', ['#f8f2e4', '#cc862a', '#6e455c', '#2b2421'], '#f8f2e4', '#efe5d0', '#fffbf2', '#ffffff', '#2b2421', '#6e645c', '#e5d8c1', '#eee3cf', '#cc862a', '#6e455c', '#8a9a5b', '#ffffff', '#b03c32', '#5f7a4a', '#cc862a'),
                    $this->p('canyon-sage', 'Canyon Sage', 'light', ['#f4f2eb', '#5d7a64', '#b86e4a', '#252824'], '#f4f2eb', '#e8e5da', '#faf9f5', '#ffffff', '#252824', '#63685e', '#d8d5c8', '#e6e3d8', '#5d7a64', '#b86e4a', '#d9b26f', '#ffffff', '#b34634', '#4e7356', '#c9933c'),
                    $this->p('sunlit-linen', 'Sunlit Linen', 'light', ['#faf6ee', '#c78c40', '#4f6d7a', '#2e2922'], '#faf6ee', '#f0e9db', '#fffdf8', '#ffffff', '#2e2922', '#70685c', '#e4dccb', '#ede6d8', '#c78c40', '#4f6d7a', '#b86b52', '#ffffff', '#b54834', '#4e7a5e', '#c78c40'),
                ],
            ],

            // ── 13. SILVER SCREEN ────────────────────────────────────────
            [
                'slug' => 'silver-screen',
                'name' => 'Silver Screen',
                'description' => 'Classic Hollywood monochrome with Bodoni Moda glamour, hairline borders, and grayscale posters that reveal color on hover.',
                'layout_type' => 'topbar',
                'font_display' => 'Bodoni Moda',
                'font_body' => 'Jost',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,wght@0,500;0,700;1,400&family=Jost:wght@400;500;600;700&display=swap',
                'color_mode' => 'light',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Classic Hollywood'],
                'palettes' => [
                    $this->p('silver-classic', 'Silver Classic', 'light', ['#f5f5f3', '#ffffff', '#141414', '#b8b8b8'], '#f5f5f3', '#ecece8', '#ffffff', '#fafaf8', '#141414', '#666666', '#141414', '#d8d8d4', '#141414', '#555555', '#999999', '#ffffff', '#9c2c2c', '#2e664b', '#9e7420'),
                    $this->p('sepia-matinee', 'Sepia Matinee', 'light', ['#f4efe6', '#fcf8f0', '#3d3024', '#b8a890'], '#f4efe6', '#eae2d3', '#fcf8f0', '#f7f2e8', '#2b2219', '#6e6050', '#3d3024', '#d8cebe', '#3d3024', '#7a5f42', '#a89276', '#fcf8f0', '#9e3828', '#3c6b4d', '#a67428'),
                    $this->p('platinum-ice', 'Platinum Ice', 'light', ['#f2f4f7', '#ffffff', '#1c2430', '#a3b1c2'], '#f2f4f7', '#e6eaf0', '#ffffff', '#f7f9fc', '#1c2430', '#5e6a78', '#1c2430', '#d0d7e0', '#1c2430', '#50647c', '#8fa1b5', '#ffffff', '#a6343a', '#2c6e5b', '#a87d28'),
                    $this->p('velvet-noir', 'Velvet Noir', 'dark', ['#121212', '#1d1d1d', '#e8e8e6', '#8a8a86'], '#121212', '#181818', '#1e1e1e', '#262626', '#f2f2ef', '#a3a39e', '#f2f2ef', '#333330', '#e8e8e6', '#a8a8a3', '#c8c8c2', '#121212', '#df6d6d', '#73a88b', '#dec078'),
                    $this->p('champagne-film', 'Champagne Film', 'light', ['#f8f5ef', '#fffdf8', '#24201c', '#bfa882'], '#f8f5ef', '#efeae0', '#fffdf8', '#f5f0e6', '#24201c', '#6e675e', '#24201c', '#dcd5c6', '#8c7248', '#24201c', '#bfa882', '#fffdf8', '#a3382c', '#3c6e52', '#a67c32'),
                ],
            ],

            // ── 14. KOMOREBI ─────────────────────────────────────────────
            [
                'slug' => 'komorebi',
                'name' => 'Komorebi',
                'description' => 'Japanese minimal zen design with paper cream, moss green rules, circular seal emblem, airy whitespace, and Shippori Mincho serif.',
                'layout_type' => 'topbar',
                'font_display' => 'Shippori Mincho',
                'font_body' => 'DM Sans',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Shippori+Mincho:wght@400;500;600;700&display=swap',
                'color_mode' => 'light',
                'meta' => ['poster_ratio' => '4/5', 'tagline' => 'Japanese Minimal Zen'],
                'palettes' => [
                    $this->p('moss-paper', 'Moss Paper', 'light', ['#f6f4ee', '#fffdf9', '#5f7a5a', '#c9b89a'], '#f6f4ee', '#edeae1', '#fffdf9', '#f2efe7', '#2a2e2a', '#70756e', '#cfc8b8', '#ddd8cc', '#5f7a5a', '#c9b89a', '#8c7a5f', '#ffffff', '#b34b3e', '#4f6e49', '#b88c3e'),
                    $this->p('indigo-washi', 'Indigo Washi', 'light', ['#f4f5f2', '#fcfdfb', '#36506c', '#b8c0c4'], '#f4f5f2', '#e9ebe6', '#fcfdfb', '#eff1ed', '#222830', '#636c75', '#c5cdd4', '#d6dce0', '#36506c', '#7a8e9e', '#b59d7a', '#ffffff', '#a8423a', '#3f6e5c', '#b58a3e'),
                    $this->p('sakura-stone', 'Sakura Stone', 'light', ['#f7f3f2', '#fffbfa', '#a86b72', '#c8beb9'], '#f7f3f2', '#eee8e6', '#fffbfa', '#f2ecea', '#30282a', '#786d70', '#d6cac7', '#e0d6d3', '#a86b72', '#8e9e86', '#c9a68a', '#ffffff', '#b04848', '#56785e', '#bf8a46'),
                    $this->p('cedar-sand', 'Cedar Sand', 'light', ['#f6f2ea', '#fffcf5', '#8c623e', '#c7b299'], '#f6f2ea', '#ece6da', '#fffcf5', '#f1ebe0', '#2e2720', '#73685c', '#cfc4b2', '#ddd4c4', '#8c623e', '#6f7d65', '#c29b68', '#ffffff', '#a84632', '#52704e', '#b58336'),
                    $this->p('sumi-night', 'Sumi Night', 'dark', ['#151715', '#1d201d', '#8fb088', '#e6e4dc'], '#151715', '#1a1d1a', '#1f231f', '#262b26', '#e6e4dc', '#9ca198', '#3c423b', '#2c312b', '#8fb088', '#c4b494', '#7e999e', '#151715', '#d6786b', '#8fb088', '#d4b36a'),
                ],
            ],

            // ── 15. EMBER ────────────────────────────────────────────────
            [
                'slug' => 'ember',
                'name' => 'Ember',
                'description' => 'Rustic lodge campfire atmosphere with warm charcoal panels, glowing ember accents, sturdy Bitter slab serif, and cozy rounded sidebar.',
                'layout_type' => 'sidebar',
                'font_display' => 'Bitter',
                'font_body' => 'Nunito Sans',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Bitter:wght@500;600;700;800&family=Nunito+Sans:wght@400;600;700;800&display=swap',
                'color_mode' => 'dark',
                'meta' => ['poster_ratio' => '4/5', 'tagline' => 'Rustic Lodge Campfire'],
                'palettes' => [
                    $this->p('campfire-amber', 'Campfire Amber', 'dark', ['#1d1916', '#2f2924', '#e07a3f', '#f3e9d8'], '#1d1916', '#26211d', '#2f2924', '#38312b', '#f3e9d8', '#b8aa98', '#52473f', '#3e3630', '#e07a3f', '#f2a062', '#7a8a6a', '#1d1916', '#e06353', '#7ea376', '#f2a062', 'rgba(224,122,63,0.14)', 'rgba(242,160,98,0.12)'),
                    $this->p('pine-hearth', 'Pine Hearth', 'dark', ['#141c18', '#222d27', '#d88c4a', '#eff2ea'], '#141c18', '#1b241f', '#222d27', '#2b3831', '#eff2ea', '#9fb0a3', '#425249', '#303d35', '#7ea87b', '#d88c4a', '#e3c07b', '#141c18', '#de6d5e', '#7ea87b', '#e3c07b', 'rgba(126,168,123,0.12)', 'rgba(216,140,74,0.1)'),
                    $this->p('copper-dusk', 'Copper Dusk', 'dark', ['#1a161a', '#2b2429', '#d47c5e', '#f2e8e4'], '#1a161a', '#231d21', '#2b2429', '#362e34', '#f2e8e4', '#b5a2a8', '#4f424a', '#3c3238', '#d47c5e', '#e8a88d', '#9288a8', '#1a161a', '#e06560', '#79a890', '#e3ad68', 'rgba(212,124,94,0.14)', 'rgba(232,168,141,0.1)'),
                    $this->p('wine-cabin', 'Wine Cabin', 'dark', ['#1f1416', '#312124', '#d99b5e', '#f5eae6'], '#1f1416', '#281a1d', '#312124', '#3d2a2d', '#f5eae6', '#bfa6a3', '#573c40', '#422e31', '#c75c5c', '#d99b5e', '#8aa380', '#1f1416', '#e06565', '#7ea67a', '#d99b5e', 'rgba(199,92,92,0.14)', 'rgba(217,155,94,0.1)'),
                    $this->p('midnight-ash', 'Midnight Ash', 'dark', ['#17181c', '#25272e', '#d99b52', '#edeae4'], '#17181c', '#1e2026', '#25272e', '#2f323b', '#edeae4', '#a3a3ab', '#454852', '#33363e', '#d99b52', '#ebb97a', '#7c96a8', '#17181c', '#df6d64', '#75a68a', '#d99b52', 'rgba(217,155,82,0.12)', 'rgba(124,150,168,0.1)'),
                ],
            ],
        ];
    }

    /**
     * Compact builder for normalized palette token maps.
     */
    private function p(
        string $slug,
        string $name,
        string $colorMode,
        array $swatches,
        string $bg,
        string $bg2,
        string $surface,
        string $surface2,
        string $ink,
        string $muted,
        string $line,
        string $lineSoft,
        string $accent,
        string $accent2,
        string $accent3,
        string $accentInk,
        string $danger,
        string $success,
        string $warning,
        string $effect1 = '',
        string $effect2 = '',
    ): array {
        return [
            'slug' => $slug,
            'name' => $name,
            'color_mode' => $colorMode,
            'swatches' => $swatches,
            'tokens' => [
                '--t-bg' => $bg,
                '--t-bg-2' => $bg2,
                '--t-surface' => $surface,
                '--t-surface-2' => $surface2,
                '--t-ink' => $ink,
                '--t-muted' => $muted,
                '--t-line' => $line,
                '--t-line-soft' => $lineSoft,
                '--t-accent' => $accent,
                '--t-accent-2' => $accent2,
                '--t-accent-3' => $accent3,
                '--t-accent-ink' => $accentInk,
                '--t-danger' => $danger,
                '--t-success' => $success,
                '--t-warning' => $warning,
                '--t-effect-1' => $effect1 !== '' ? $effect1 : $accent,
                '--t-effect-2' => $effect2 !== '' ? $effect2 : $accent2,
            ],
        ];
    }
}
