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
     * Complete catalog of 45 templates x 5 color palettes (225 palettes).
     * Palette #1 for each template matches its design-templates/<number>-<slug>/style.css demo.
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
            // ── 16. STARLITE ────────────────────────────────────────────────
            [
                'slug' => 'starlite',
                'name' => 'Starlite',
                'description' => '1950s drive-in at dusk. Twilight blue, tomato red, butter bulb yellow and seafoam, marquee sign header, dashed parking-bay rules and speaker-post tags.',
                'layout_type' => 'topbar',
                'font_display' => 'Bungee',
                'font_body' => 'Work Sans',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Bungee&family=Work+Sans:wght@400;500;600;700&display=swap',
                'color_mode' => 'dark',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Twilight Drive-In'],
                'palettes' => [
                    $this->p('twilight-tomato', 'Twilight Tomato', 'dark', ['#182034', '#f38870', '#f3c44e', '#f4eee0'], '#182034', '#1e273f', '#232d49', '#323b54', '#f4eee0', '#a6b2cf', '#555b6d', '#3c445b', '#f38870', '#f3c44e', '#6fd3b6', '#1a1226', '#e0645a', '#5fa982', '#d9a441', '#f38870', '#f3c44e'),
                    $this->p('peach-dusk', 'Peach Dusk', 'light', ['#fdf1e3', '#c44124', '#2c7887', '#1e2a44'], '#fdf1e3', '#fef8f1', '#ffffff', '#f4f4f6', '#1e2a44', '#646f8a', '#d2d4da', '#ebecee', '#c44124', '#2c7887', '#b2831a', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#c44124', '#2c7887'),
                    $this->p('mint-speakers', 'Mint Speakers', 'light', ['#eef7f1', '#1f7d65', '#b5512b', '#16283a'], '#eef7f1', '#f7fbf8', '#ffffff', '#f3f4f5', '#16283a', '#5d7468', '#d0d4d8', '#eaeced', '#1f7d65', '#b5512b', '#b58426', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#1f7d65', '#b5512b'),
                    $this->p('grape-soda', 'Grape Soda', 'dark', ['#241a3a', '#ff7eb6', '#ffd166', '#f6eefb'], '#241a3a', '#2b2043', '#32264c', '#403458', '#f6eefb', '#b3a6c6', '#615676', '#4a3e61', '#ff7eb6', '#ffd166', '#63d2c1', '#23122e', '#e0645a', '#5fa982', '#d9a441', '#ff7eb6', '#ffd166'),
                    $this->p('butter-bulb', 'Butter Bulb', 'dark', ['#1b1a16', '#f2b705', '#e97d66', '#f7efd9'], '#1b1a16', '#22201b', '#28261f', '#36342c', '#f7efd9', '#b3aa93', '#5a564c', '#413e35', '#f2b705', '#e97d66', '#74c6b0', '#1b1503', '#e0645a', '#5fa982', '#d9a441', '#f2b705', '#e97d66'),
                ],
            ],

            // ── 17. SPROCKET ────────────────────────────────────────────────
            [
                'slug' => 'sprocket',
                'name' => 'Sprocket',
                'description' => '35mm film lab contact sheet on a lightbox. Cool light grey, film black, safelight red, cyan and amber, mono edge data, perforation strips and frame numbers.',
                'layout_type' => 'table',
                'font_display' => 'Bricolage Grotesque',
                'font_body' => 'DM Mono',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,800&family=DM+Mono:wght@400;500&display=swap',
                'color_mode' => 'light',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '4/3', 'tagline' => 'Contact Sheet Lightbox'],
                'palettes' => [
                    $this->p('daylight-table', 'Daylight Table', 'light', ['#eef1f2', '#c0432f', '#176b7a', '#15181c'], '#eef1f2', '#f7f8f9', '#ffffff', '#f3f3f4', '#15181c', '#5f6a72', '#d0d1d2', '#eaeaeb', '#c0432f', '#176b7a', '#b57a1f', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#c0432f', '#176b7a'),
                    $this->p('night-contact', 'Night Contact', 'dark', ['#14171b', '#ff6b4a', '#5eb8c9', '#eef1f3'], '#14171b', '#181c22', '#1c2128', '#2b3036', '#eef1f3', '#8d99a3', '#4e5359', '#353a40', '#ff6b4a', '#5eb8c9', '#f0b14a', '#1a0e0a', '#e0645a', '#5fa982', '#d9a441', '#ff6b4a', '#5eb8c9'),
                    $this->p('safety-orange', 'Safety Orange', 'light', ['#f1f1ed', '#bb4a1b', '#1b6f7a', '#16181a'], '#f1f1ed', '#f8f8f6', '#ffffff', '#f3f3f4', '#16181a', '#646b6e', '#d0d1d1', '#eaeaea', '#bb4a1b', '#1b6f7a', '#b07a1a', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#bb4a1b', '#1b6f7a'),
                    $this->p('cine-cyan', 'Cine Cyan', 'light', ['#eaf4f4', '#0f6f7d', '#b84c2c', '#102126'], '#eaf4f4', '#f5fafa', '#ffffff', '#f3f4f4', '#102126', '#567176', '#cfd3d4', '#e9ebeb', '#0f6f7d', '#b84c2c', '#a87c1c', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#0f6f7d', '#b84c2c'),
                    $this->p('silver-halide', 'Silver Halide', 'light', ['#eef0f1', '#445667', '#916429', '#1a1c1f'], '#eef0f1', '#f7f8f8', '#ffffff', '#f4f4f4', '#1a1c1f', '#626a72', '#d1d2d2', '#eaebeb', '#445667', '#916429', '#6c7f8a', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#445667', '#916429'),
                ],
            ],

            // ── 18. GIALLO ──────────────────────────────────────────────────
            [
                'slug' => 'giallo',
                'name' => 'Giallo',
                'description' => '1970s Italian giallo one-sheet. Black field, canary yellow, blood red and ice blue, stacked slab titles, inset double frames and a tiny centered credit block.',
                'layout_type' => 'stage',
                'font_display' => 'Alfa Slab One',
                'font_body' => 'Chivo',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Alfa+Slab+One&family=Chivo:wght@400;600;800&display=swap',
                'color_mode' => 'dark',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'One-Sheet Cinema'],
                'palettes' => [
                    $this->p('canary-blood', 'Canary & Blood', 'dark', ['#0c0c0e', '#f5c518', '#e0676a', '#f2ece4'], '#0c0c0e', '#121114', '#17161a', '#262528', '#f2ece4', '#a6a1a0', '#4c494a', '#313032', '#f5c518', '#e0676a', '#8bb7c9', '#14100a', '#e0645a', '#5fa982', '#d9a441', '#f5c518', '#e0676a'),
                    $this->p('violet-giallo', 'Violet Giallo', 'dark', ['#14101c', '#f2a900', '#e06c8d', '#f4eef8'], '#14101c', '#1a1423', '#201829', '#2f2737', '#f4eef8', '#a79ab3', '#534b5b', '#393242', '#f2a900', '#e06c8d', '#7d8fe0', '#1a1206', '#e0645a', '#5fa982', '#d9a441', '#f2a900', '#e06c8d'),
                    $this->p('mint-slasher', 'Mint Slasher', 'dark', ['#0f1a18', '#f0e04a', '#e87c70', '#eef5f0'], '#0f1a18', '#13211f', '#172825', '#263633', '#eef5f0', '#94aaa2', '#4b5956', '#31413d', '#f0e04a', '#e87c70', '#56b39a', '#151706', '#e0645a', '#5fa982', '#d9a441', '#f0e04a', '#e87c70'),
                    $this->p('giallo-bianco', 'Giallo Bianco', 'light', ['#f3f0e6', '#876a00', '#c0232b', '#111111'], '#f3f0e6', '#f9f8f3', '#ffffff', '#f3f3f3', '#111111', '#66615a', '#cfcfcf', '#eaeaea', '#876a00', '#c0232b', '#2e7d6b', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#876a00', '#c0232b'),
                    $this->p('blu-elettrico', 'Blu Elettrico', 'dark', ['#0d1420', '#ffd23f', '#ea7070', '#edf2f8'], '#0d1420', '#121a28', '#172030', '#262f3e', '#edf2f8', '#9aa7b8', '#4a5260', '#313948', '#ffd23f', '#ea7070', '#4f8fd6', '#14100a', '#e0645a', '#5fa982', '#d9a441', '#ffd23f', '#ea7070'),
                ],
            ],

            // ── 19. NOUVELLE VAGUE ──────────────────────────────────────────
            [
                'slug' => 'nouvelle-vague',
                'name' => 'Nouvelle Vague',
                'description' => '1960s Paris ciné-club notebook. Zinc white, marker blue, poppy red, butter yellow, oversized serif display, photo corners and cut-here dashed rules.',
                'layout_type' => 'split',
                'font_display' => 'Instrument Serif',
                'font_body' => 'Karla',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Karla:wght@400;500;700&display=swap',
                'color_mode' => 'light',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Ciné-Club Paris'],
                'palettes' => [
                    $this->p('cine-club-blue', 'Ciné-Club Blue', 'light', ['#f4f3ee', '#2b4acb', '#c53a20', '#121214'], '#f4f3ee', '#f8f7f2', '#fbfaf6', '#efeeeb', '#121214', '#6c6a66', '#ccccc9', '#e6e5e2', '#2b4acb', '#c53a20', '#a9831c', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#2b4acb', '#c53a20'),
                    $this->p('cafe-creme', 'Café Crème', 'light', ['#f7efe4', '#b8432c', '#2f5d7c', '#1b1814'], '#f7efe4', '#fbf5eb', '#fffaf2', '#f4efe7', '#1b1814', '#6f655a', '#d1cdc6', '#eae6de', '#b8432c', '#2f5d7c', '#a67c1f', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#b8432c', '#2f5d7c'),
                    $this->p('rive-gauche-rose', 'Rive Gauche Rose', 'light', ['#fbeef0', '#c02a55', '#3f5c9e', '#1d1720'], '#fbeef0', '#fdf4f5', '#fffafa', '#f4efef', '#1d1720', '#77636d', '#d2cdce', '#ebe6e6', '#c02a55', '#3f5c9e', '#b37b1a', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#c02a55', '#3f5c9e'),
                    $this->p('minuit-bleu', 'Minuit Bleu', 'dark', ['#12172a', '#8ea6ff', '#f26f51', '#eef0f6'], '#12172a', '#161c31', '#1a2138', '#292f45', '#eef0f6', '#98a2bd', '#4d5366', '#333a4f', '#8ea6ff', '#f26f51', '#e8c15a', '#0f1322', '#e0645a', '#5fa982', '#d9a441', '#8ea6ff', '#f26f51'),
                    $this->p('saint-germain-vert', 'Saint-Germain Vert', 'light', ['#eef2ec', '#236147', '#b8432c', '#171b17'], '#eef2ec', '#f5f8f3', '#fbfdf9', '#f0f2ee', '#171b17', '#5f6c62', '#cdd0cc', '#e6e9e5', '#236147', '#b8432c', '#9a781c', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#236147', '#b8432c'),
                ],
            ],

            // ── 20. MASALA ──────────────────────────────────────────────────
            [
                'slug' => 'masala',
                'name' => 'Masala',
                'description' => 'Hand-painted Indian film poster. Monsoon indigo, marigold, rani pink and peacock teal, Yatra One display, double-line frames with corner lozenges.',
                'layout_type' => 'stage',
                'font_display' => 'Yatra One',
                'font_body' => 'Mukta',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Yatra+One&family=Mukta:wght@400;600;700&display=swap',
                'color_mode' => 'dark',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Painted Poster Cinema'],
                'palettes' => [
                    $this->p('monsoon-marigold', 'Monsoon Marigold', 'dark', ['#1a1740', '#ffb52e', '#ff6a99', '#fff3d6'], '#1a1740', '#211c49', '#282052', '#372f5b', '#fff3d6', '#b4a9c9', '#5c5372', '#423962', '#ffb52e', '#ff6a99', '#1fb5a8', '#1a1030', '#e0645a', '#5fa982', '#d9a441', '#ffb52e', '#ff6a99'),
                    $this->p('raat-rani', 'Raat Rani', 'dark', ['#1e0f24', '#ffc233', '#ff539c', '#fff0f6'], '#1e0f24', '#26132c', '#2d1734', '#3c2642', '#fff0f6', '#bfa3ba', '#5f4b63', '#46314b', '#ffc233', '#ff539c', '#2bb5a0', '#21101a', '#e0645a', '#5fa982', '#d9a441', '#ffc233', '#ff539c'),
                    $this->p('haldi-day', 'Haldi Day', 'light', ['#fff4d9', '#b84d13', '#b3205a', '#241a10'], '#fff4d9', '#fff9e8', '#fffdf6', '#f4f2eb', '#241a10', '#6f5f4c', '#d3d0c8', '#ebe9e1', '#b84d13', '#b3205a', '#157068', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#b84d13', '#b3205a'),
                    $this->p('peacock-night', 'Peacock Night', 'dark', ['#0e2130', '#ffc84a', '#ff7d89', '#eef7f9'], '#0e2130', '#12293a', '#163044', '#253e51', '#eef7f9', '#8fa9b5', '#4a606f', '#30485a', '#ffc84a', '#ff7d89', '#35c9b0', '#14202a', '#e0645a', '#5fa982', '#d9a441', '#ffc84a', '#ff7d89'),
                    $this->p('ivory-mandap', 'Ivory Mandap', 'light', ['#fdf2e2', '#a8203f', '#9b5f12', '#2a1a1a'], '#fdf2e2', '#fef6e9', '#fffaf0', '#f4efe5', '#2a1a1a', '#74605a', '#d4cdc5', '#ece6dd', '#a8203f', '#9b5f12', '#1f6a5c', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#a8203f', '#9b5f12'),
                ],
            ],

            // ── 21. KOWLOON ─────────────────────────────────────────────────
            [
                'slug' => 'kowloon',
                'name' => 'Kowloon',
                'description' => '1990s Hong Kong neon corridor. Aubergine night, jade, vermilion and taxi yellow, stacked vertical signboard nav, serif film titles and departure-board showtimes.',
                'layout_type' => 'sidebar',
                'font_display' => 'Prata',
                'font_body' => 'Barlow',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Prata&family=Barlow:wght@400;500;600;700&display=swap',
                'color_mode' => 'dark',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Neon Corridor Cinema'],
                'palettes' => [
                    $this->p('jade-corridor', 'Jade Corridor', 'dark', ['#141018', '#45d6a0', '#ff5645', '#f6efe3'], '#141018', '#1a141d', '#1f1822', '#2e2730', '#f6efe3', '#b0a5aa', '#534c50', '#393239', '#45d6a0', '#ff5645', '#ffd166', '#06201a', '#e0645a', '#5fa982', '#d9a441', '#45d6a0', '#ff5645'),
                    $this->p('mong-kok-red', 'Mong Kok Red', 'dark', ['#1a0c0e', '#ff5a4f', '#ffd166', '#f8ede8'], '#1a0c0e', '#211013', '#281418', '#372327', '#f8ede8', '#b9a29c', '#5a484a', '#412e31', '#ff5a4f', '#ffd166', '#4fb8a2', '#1e0a08', '#e0645a', '#5fa982', '#d9a441', '#ff5a4f', '#ffd166'),
                    $this->p('chungking-amber', 'Chungking Amber', 'dark', ['#1c140c', '#ffb340', '#ff6161', '#f9f0e2'], '#1c140c', '#231a10', '#2a1f13', '#382e21', '#f9f0e2', '#b7a68e', '#5c5145', '#43382c', '#ffb340', '#ff6161', '#58c2b0', '#1d1206', '#e0645a', '#5fa982', '#d9a441', '#ffb340', '#ff6161'),
                    $this->p('morning-ferry', 'Morning Ferry', 'light', ['#eef2ee', '#0f6f61', '#c34132', '#12201f'], '#eef2ee', '#f7f9f7', '#ffffff', '#f3f4f4', '#12201f', '#5c6f6c', '#d0d2d2', '#eaebeb', '#0f6f61', '#c34132', '#8c6616', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#0f6f61', '#c34132'),
                    $this->p('blue-hour', 'Blue Hour', 'dark', ['#0f1728', '#ffd166', '#ff6472', '#ecf1f8'], '#0f1728', '#141d30', '#182338', '#273145', '#ecf1f8', '#98a5bc', '#4b5466', '#313c4f', '#ffd166', '#ff6472', '#46c2a4', '#1b1408', '#e0645a', '#5fa982', '#d9a441', '#ffd166', '#ff6472'),
                ],
            ],

            // ── 22. HAN ─────────────────────────────────────────────────────
            [
                'slug' => 'han',
                'name' => 'Han',
                'description' => 'Contemporary Korean thriller chapter cards. Hanji white, charcoal, arterial red, soju green and ledger blue, black letterbox bars framing every major panel.',
                'layout_type' => 'stage',
                'font_display' => 'Black Han Sans',
                'font_body' => 'IBM Plex Sans KR',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Black+Han+Sans&family=IBM+Plex+Sans+KR:wght@400;500;700&display=swap',
                'color_mode' => 'light',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Chapter Card Cinema'],
                'palettes' => [
                    $this->p('hanji-white', 'Hanji White', 'light', ['#f1f0ec', '#c1272d', '#1e6b52', '#131416'], '#f1f0ec', '#f8f8f6', '#ffffff', '#f3f3f3', '#131416', '#6a6e73', '#d0d0d0', '#eaeaea', '#c1272d', '#1e6b52', '#3d5a73', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#c1272d', '#1e6b52'),
                    $this->p('soju-green', 'Soju Green', 'light', ['#eff4ef', '#1e6b52', '#b3202a', '#121a15'], '#eff4ef', '#f7faf7', '#ffffff', '#f3f4f3', '#121a15', '#5f6f66', '#d0d1d0', '#eaeaea', '#1e6b52', '#b3202a', '#3d5a73', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#1e6b52', '#b3202a'),
                    $this->p('night-screening', 'Night Screening', 'dark', ['#101214', '#e66e61', '#4fa582', '#f0efea'], '#101214', '#15181a', '#1a1d1f', '#292c2d', '#f0efea', '#9c9f9f', '#4d4f50', '#343637', '#e66e61', '#4fa582', '#7f93a6', '#180d0a', '#e0645a', '#5fa982', '#d9a441', '#e66e61', '#4fa582'),
                    $this->p('celluloid-blue', 'Celluloid Blue', 'light', ['#eef1f4', '#1f4e79', '#b3202a', '#101820'], '#eef1f4', '#f7f8fa', '#ffffff', '#f3f3f4', '#101820', '#5d6b77', '#cfd1d2', '#e9eaeb', '#1f4e79', '#b3202a', '#4f7a66', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#1f4e79', '#b3202a'),
                    $this->p('neo-noir-seoul', 'Neo Noir Seoul', 'dark', ['#16121a', '#e6715e', '#a288c4', '#f1eaf0'], '#16121a', '#1c1721', '#221c28', '#302a36', '#f1eaf0', '#a99caf', '#544d58', '#3b3540', '#e6715e', '#a288c4', '#58a58b', '#1c0e0a', '#e0645a', '#5fa982', '#d9a441', '#e6715e', '#a288c4'),
                ],
            ],

            // ── 23. FRONTIER ────────────────────────────────────────────────
            [
                'slug' => 'frontier',
                'name' => 'Frontier',
                'description' => 'High-plains western broadside. Pale denim, ink, rust and sun amber, woodtype Rye headings, notched-corner clipped frames and letterpress rules.',
                'layout_type' => 'topbar',
                'font_display' => 'Rye',
                'font_body' => 'Barlow',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Rye&family=Barlow:wght@400;500;600;700&display=swap',
                'color_mode' => 'light',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'High Plains Cinema'],
                'palettes' => [
                    $this->p('high-plains-denim', 'High Plains Denim', 'light', ['#e7e9e4', '#2e4d6b', '#a84f29', '#1b1e22'], '#e7e9e4', '#eeefeb', '#f4f5f1', '#e9eae7', '#1b1e22', '#62676d', '#c9cac8', '#e0e2de', '#2e4d6b', '#a84f29', '#a67c1f', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#2e4d6b', '#a84f29'),
                    $this->p('red-rock', 'Red Rock', 'light', ['#f1e6da', '#9a3d25', '#345a78', '#231812'], '#f1e6da', '#f6eee4', '#fbf5ee', '#f0eae3', '#231812', '#74645a', '#d0c9c2', '#e8e1da', '#9a3d25', '#345a78', '#a57c22', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#9a3d25', '#345a78'),
                    $this->p('night-camp', 'Night Camp', 'dark', ['#1b1916', '#e0a040', '#7fa3a6', '#efe7d6'], '#1b1916', '#211e1a', '#26221d', '#34302a', '#efe7d6', '#b3a892', '#565149', '#3e3a33', '#e0a040', '#7fa3a6', '#d0593a', '#1f1508', '#e0645a', '#5fa982', '#d9a441', '#e0a040', '#7fa3a6'),
                    $this->p('sagebrush', 'Sagebrush', 'light', ['#edeee5', '#415c37', '#a0522a', '#1c1f18'], '#edeee5', '#f3f4ec', '#f8f9f3', '#edeee8', '#1c1f18', '#646a5c', '#cccdc7', '#e4e5df', '#415c37', '#a0522a', '#9a781f', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#415c37', '#a0522a'),
                    $this->p('turquoise-trail', 'Turquoise Trail', 'light', ['#e6f1ef', '#1c6464', '#ae522b', '#142321'], '#e6f1ef', '#eef6f5', '#f6fbfa', '#ebf0ef', '#142321', '#5b6f6c', '#c9d0cf', '#e2e8e6', '#1c6464', '#ae522b', '#a0801f', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#1c6464', '#ae522b'),
                ],
            ],

            // ── 24. HARDBOILED ──────────────────────────────────────────────
            [
                'slug' => 'hardboiled',
                'name' => 'Hardboiled',
                'description' => 'Detective case dossier in a noir file room. Manila folder, ink black, lipstick red, steel blue and coffee, typewriter body, folder tabs and stamped states.',
                'layout_type' => 'split',
                'font_display' => 'Big Shoulders Display',
                'font_body' => 'Courier Prime',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@400;600;800&family=Courier+Prime:wght@400;700&display=swap',
                'color_mode' => 'light',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Case File Cinema'],
                'palettes' => [
                    $this->p('manila-folder', 'Manila Folder', 'light', ['#ebe2ce', '#c02a33', '#3f5563', '#161513'], '#ebe2ce', '#f0e9d8', '#f5efe1', '#eae4d7', '#161513', '#69645a', '#c8c3b8', '#e1dbce', '#c02a33', '#3f5563', '#8a6a45', '#fffaf2', '#b3261e', '#1f7a4d', '#8a6717', '#c02a33', '#3f5563'),
                    $this->p('rain-slicker', 'Rain Slicker', 'dark', ['#14171a', '#e67264', '#7c98a7', '#e9e6dd'], '#14171a', '#181c1f', '#1c2024', '#2a2e31', '#e9e6dd', '#9da0a0', '#4d5050', '#35383a', '#e67264', '#7c98a7', '#c9a25a', '#1b0d0b', '#e0645a', '#5fa982', '#d9a441', '#e67264', '#7c98a7'),
                    $this->p('coffee-ring', 'Coffee Ring', 'light', ['#efe3d3', '#9c2f26', '#44596a', '#1d1712'], '#efe3d3', '#f4eadc', '#f9f0e4', '#eee5da', '#1d1712', '#716458', '#cdc5ba', '#e5dcd1', '#9c2f26', '#44596a', '#8f6a3c', '#fffaf2', '#b3261e', '#1f7a4d', '#8a6717', '#9c2f26', '#44596a'),
                    $this->p('neon-ledger', 'Neon Ledger', 'dark', ['#14131b', '#ff5964', '#5fd0c0', '#ece8f0'], '#14131b', '#191822', '#1e1c29', '#2c2a37', '#ece8f0', '#a29daf', '#4f4d59', '#373441', '#ff5964', '#5fd0c0', '#ffc857', '#1c0c10', '#e0645a', '#5fa982', '#d9a441', '#ff5964', '#5fd0c0'),
                    $this->p('cold-case', 'Cold Case', 'light', ['#e7ebee', '#9e2028', '#345566', '#131a20'], '#e7ebee', '#eef2f4', '#f5f8f9', '#eaedee', '#131a20', '#5e6b75', '#c8ccce', '#e1e4e5', '#9e2028', '#345566', '#7a8790', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#9e2028', '#345566'),
                ],
            ],

            // ── 25. ORBITAL ─────────────────────────────────────────────────
            [
                'slug' => 'orbital',
                'name' => 'Orbital',
                'description' => 'Space-station mission control clean room. Module white, star navy, signal orange, horizon cyan and solar gold, HUD corner brackets, ruler ticks and telemetry rows.',
                'layout_type' => 'sidebar',
                'font_display' => 'Michroma',
                'font_body' => 'Chakra Petch',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Michroma&family=Chakra+Petch:wght@400;500;600;700&display=swap',
                'color_mode' => 'light',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Mission Control Cinema'],
                'palettes' => [
                    $this->p('clean-room', 'Clean Room', 'light', ['#f0f2f1', '#c44214', '#197889', '#0c1a26'], '#f0f2f1', '#f8f9f8', '#ffffff', '#f3f4f4', '#0c1a26', '#5c6a75', '#ced1d4', '#e9eaeb', '#c44214', '#197889', '#b2841b', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#c44214', '#197889'),
                    $this->p('deep-space', 'Deep Space', 'dark', ['#0a1018', '#ff6a3d', '#4fc3d9', '#e8eef2'], '#0a1018', '#0e151f', '#111a25', '#202933', '#e8eef2', '#8d9caa', '#454d56', '#2b333e', '#ff6a3d', '#4fc3d9', '#f2c14e', '#160d09', '#e0645a', '#5fa982', '#d9a441', '#ff6a3d', '#4fc3d9'),
                    $this->p('lunar-grey', 'Lunar Grey', 'light', ['#e9ebea', '#2f4b63', '#ad4d1c', '#14181c'], '#e9ebea', '#f4f5f5', '#ffffff', '#f3f3f4', '#14181c', '#61686e', '#d0d1d2', '#eaeaeb', '#2f4b63', '#ad4d1c', '#3f8177', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#2f4b63', '#ad4d1c'),
                    $this->p('mars-telemetry', 'Mars Telemetry', 'light', ['#f1eae4', '#b03f1c', '#3d6f86', '#1e1612'], '#f1eae4', '#f8f4f0', '#fffdfb', '#f4f1ef', '#1e1612', '#6d6159', '#d2cfcc', '#ebe8e6', '#b03f1c', '#3d6f86', '#9a7822', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#b03f1c', '#3d6f86'),
                    $this->p('ion-blue', 'Ion Blue', 'dark', ['#0b1620', '#5fd6e8', '#ffb347', '#e6f2f5'], '#0b1620', '#0f1c27', '#12212e', '#21303c', '#e6f2f5', '#8ea6b1', '#45535e', '#2b3a46', '#5fd6e8', '#ffb347', '#9d8cff', '#08181d', '#e0645a', '#5fa982', '#d9a441', '#5fd6e8', '#ffb347'),
                ],
            ],

            // ── 26. GRINDHOUSE ──────────────────────────────────────────────
            [
                'slug' => 'grindhouse',
                'name' => 'Grindhouse',
                'description' => '42nd Street double-feature tabloid. Gutter black, off-white, blood red, bile yellow and xerox blue, perforated ticket-stub edges and rotated stamps.',
                'layout_type' => 'bento',
                'font_display' => 'Bowlby One',
                'font_body' => 'Special Elite',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Bowlby+One&family=Special+Elite&display=swap',
                'color_mode' => 'dark',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Double-Feature Cinema'],
                'palettes' => [
                    $this->p('gutter-red', 'Gutter Red', 'dark', ['#121110', '#e7685f', '#d9c13a', '#f0ebdd'], '#121110', '#171614', '#1c1a17', '#2b2925', '#f0ebdd', '#a39c8b', '#4f4c47', '#35332f', '#e7685f', '#d9c13a', '#5d7da3', '#150f08', '#e0645a', '#5fa982', '#d9a441', '#e7685f', '#d9c13a'),
                    $this->p('bile-yellow', 'Bile Yellow', 'dark', ['#16150e', '#e2cd3a', '#e27565', '#f2eedb'], '#16150e', '#1c1b12', '#222016', '#312e24', '#f2eedb', '#a9a489', '#545145', '#3b392e', '#e2cd3a', '#e27565', '#7fa1b8', '#171406', '#e0645a', '#5fa982', '#d9a441', '#e2cd3a', '#e27565'),
                    $this->p('mimeo-purple', 'Mimeo Purple', 'light', ['#ece8f0', '#6f2a94', '#c2342a', '#1a1420'], '#ece8f0', '#f2eff6', '#f8f6fb', '#edebf0', '#1a1420', '#6a6173', '#ccc9cf', '#e4e2e7', '#6f2a94', '#c2342a', '#9a7a1c', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#6f2a94', '#c2342a'),
                    $this->p('late-show-green', 'Late Show Green', 'dark', ['#0e1714', '#d7c84a', '#e77366', '#e9f0e9'], '#0e1714', '#131d19', '#17231e', '#26312c', '#e9f0e9', '#97a89d', '#49544f', '#303c36', '#d7c84a', '#e77366', '#6bb59a', '#141305', '#e0645a', '#5fa982', '#d9a441', '#d7c84a', '#e77366'),
                    $this->p('aged-paper', 'Aged Paper', 'light', ['#e9e2cf', '#a8241d', '#3f4f63', '#17140f'], '#e9e2cf', '#efe9d9', '#f5f0e2', '#eae5d7', '#17140f', '#6b6354', '#c9c4b8', '#e1dccf', '#a8241d', '#3f4f63', '#8a6f22', '#fffaf2', '#b3261e', '#1f7a4d', '#8a6717', '#a8241d', '#3f4f63'),
                ],
            ],

            // ── 27. TOONHOUSE ───────────────────────────────────────────────
            [
                'slug' => 'toonhouse',
                'name' => 'Toonhouse',
                'description' => 'Saturday-morning animation cel. Sky blue, cloud white, midnight navy, tangerine, raspberry and meadow, rounded cel windows and scalloped sunburst tickets.',
                'layout_type' => 'bento',
                'font_display' => 'Fredoka',
                'font_body' => 'Nunito',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Nunito:wght@400;600;700;800&display=swap',
                'color_mode' => 'light',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '4/3', 'tagline' => 'Saturday Morning Cinema'],
                'palettes' => [
                    $this->p('saturday-sky', 'Saturday Sky', 'light', ['#d9ecf5', '#be3c00', '#cf1344', '#1c2a3a'], '#d9ecf5', '#ecf6fa', '#ffffff', '#f4f4f5', '#1c2a3a', '#576b7d', '#d2d4d8', '#ebeced', '#be3c00', '#cf1344', '#2d9663', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#be3c00', '#cf1344'),
                    $this->p('sunset-cartoon', 'Sunset Cartoon', 'light', ['#ffe9d6', '#ba4421', '#b63e79', '#2a1a14'], '#ffe9d6', '#fff2e6', '#fffaf5', '#f4efea', '#2a1a14', '#7a6155', '#d4cdc8', '#ece6e1', '#ba4421', '#b63e79', '#2f8a6b', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#ba4421', '#b63e79'),
                    $this->p('bubblegum', 'Bubblegum', 'light', ['#ffe6ef', '#c52e64', '#a35717', '#291722'], '#ffe6ef', '#fff0f6', '#fffafd', '#f4eff2', '#291722', '#7a5f6c', '#d4cdd1', '#ece6e9', '#c52e64', '#a35717', '#3d7fb8', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#c52e64', '#a35717'),
                    $this->p('night-reel', 'Night Reel', 'dark', ['#182334', '#ffb454', '#ff819f', '#eef4fb'], '#182334', '#1d2a3f', '#223149', '#303f55', '#eef4fb', '#9eb0c5', '#536074', '#3a485e', '#ffb454', '#ff819f', '#62d0a0', '#1c2230', '#e0645a', '#5fa982', '#d9a441', '#ffb454', '#ff819f'),
                    $this->p('mint-meadow', 'Mint Meadow', 'light', ['#e4f5ea', '#1b7a50', '#b54e29', '#14261d'], '#e4f5ea', '#eef9f2', '#f8fdf9', '#edf2ee', '#14261d', '#5a7366', '#cad2cd', '#e3eae5', '#1b7a50', '#b54e29', '#a5841f', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#1b7a50', '#b54e29'),
                ],
            ],

            // ── 28. NORDLYS ─────────────────────────────────────────────────
            [
                'slug' => 'nordlys',
                'name' => 'Nordlys',
                'description' => 'Nordic art-house in Arctic daylight. Snow white, fjord ink, polar blue, low sun orange and moss, oversized Newsreader titles, wide quiet margins and thin horizon rules.',
                'layout_type' => 'split',
                'font_display' => 'Newsreader',
                'font_body' => 'Schibsted Grotesk',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,600;1,6..72,400&family=Schibsted+Grotesk:wght@400;500;600&display=swap',
                'color_mode' => 'light',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Arctic Light Cinema'],
                'palettes' => [
                    $this->p('arctic-daylight', 'Arctic Daylight', 'light', ['#f3f5f4', '#2d6f8e', '#96651e', '#14232c'], '#f3f5f4', '#f9fafa', '#ffffff', '#f3f4f4', '#14232c', '#62727a', '#d0d3d5', '#eaebec', '#2d6f8e', '#96651e', '#6a8360', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#2d6f8e', '#96651e'),
                    $this->p('midnight-sun', 'Midnight Sun', 'light', ['#f6f1ea', '#a05e1e', '#2d5870', '#1a1f24'], '#f6f1ea', '#fbf7f2', '#fffdf9', '#f4f2ee', '#1a1f24', '#6c6a64', '#d1d1ce', '#eae9e6', '#a05e1e', '#2d5870', '#6f7f4f', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#a05e1e', '#2d5870'),
                    $this->p('polar-night', 'Polar Night', 'dark', ['#101a21', '#6cc3d9', '#e8a04a', '#e9eff1'], '#101a21', '#142028', '#18262f', '#27343d', '#e9eff1', '#93a5ae', '#4a565e', '#313e46', '#6cc3d9', '#e8a04a', '#8fb39a', '#0d181e', '#e0645a', '#5fa982', '#d9a441', '#6cc3d9', '#e8a04a'),
                    $this->p('birch-grove', 'Birch Grove', 'light', ['#f0f2ea', '#3f613c', '#ad5429', '#1a211a'], '#f0f2ea', '#f6f7f1', '#fbfcf7', '#f0f1ec', '#1a211a', '#636c60', '#ced0cb', '#e7e8e3', '#3f613c', '#ad5429', '#3f6f86', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#3f613c', '#ad5429'),
                    $this->p('fjord-dusk', 'Fjord Dusk', 'dark', ['#131b24', '#d98a4a', '#6fa8b8', '#e8edf2'], '#131b24', '#18222c', '#1c2833', '#2a3640', '#e8edf2', '#94a2af', '#4d5761', '#34404a', '#d98a4a', '#6fa8b8', '#a7b58a', '#1c140c', '#e0645a', '#5fa982', '#d9a441', '#d98a4a', '#6fa8b8'),
                ],
            ],

            // ── 29. CINEMA MISR ─────────────────────────────────────────────
            [
                'slug' => 'cinema-misr',
                'name' => 'Cinema Misr',
                'description' => 'Golden-age Cairo cinema at night. Nile teal, ivory, coral, brass and turquoise, Cormorant Garamond titles, pointed-arch poster frames and mashrabiya lattice corners.',
                'layout_type' => 'topbar',
                'font_display' => 'Cormorant Garamond',
                'font_body' => 'Cairo',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Cairo:wght@400;500;600;700&display=swap',
                'color_mode' => 'dark',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Golden Cairo Cinema'],
                'palettes' => [
                    $this->p('nile-night', 'Nile Night', 'dark', ['#0e2630', '#e8907e', '#d9b26f', '#f7eedb'], '#0e2630', '#122d38', '#15343f', '#25414a', '#f7eedb', '#b8aa92', '#4b6164', '#304a52', '#e8907e', '#d9b26f', '#2aa7a1', '#1c0f0b', '#e0645a', '#5fa982', '#d9a441', '#e8907e', '#d9b26f'),
                    $this->p('cairo-twilight', 'Cairo Twilight', 'dark', ['#1b1626', '#e0a15a', '#d87f8c', '#f4edf4'], '#1b1626', '#211b2d', '#262033', '#342e41', '#f4edf4', '#b1a7b8', '#575161', '#3f394a', '#e0a15a', '#d87f8c', '#5aa7a5', '#1f1408', '#e0645a', '#5fa982', '#d9a441', '#e0a15a', '#d87f8c'),
                    $this->p('saffron-souk', 'Saffron Souk', 'light', ['#f8efe0', '#b0452a', '#1b6f69', '#241a12'], '#f8efe0', '#fcf5e9', '#fffaf1', '#f4efe6', '#241a12', '#74624f', '#d3cdc4', '#ebe6dd', '#b0452a', '#1b6f69', '#a07b1f', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#b0452a', '#1b6f69'),
                    $this->p('mint-mashrabiya', 'Mint Mashrabiya', 'light', ['#eaf4ef', '#176a5a', '#b04e30', '#13231f'], '#eaf4ef', '#f1f8f5', '#f8fcfa', '#edf1ef', '#13231f', '#5c7069', '#cad1ce', '#e3e8e6', '#176a5a', '#b04e30', '#96731f', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#176a5a', '#b04e30'),
                    $this->p('ruby-alexandria', 'Ruby Alexandria', 'dark', ['#1d1016', '#e2725e', '#d9b26f', '#f6eadf'], '#1d1016', '#24141b', '#2a1820', '#38272d', '#f6eadf', '#b9a29f', '#5b4a4e', '#423137', '#e2725e', '#d9b26f', '#4fa7a1', '#1c0d0a', '#e0645a', '#5fa982', '#d9a441', '#e2725e', '#d9b26f'),
                ],
            ],

            // ── 30. REWIND ──────────────────────────────────────────────────
            [
                'slug' => 'rewind',
                'name' => 'Rewind',
                'description' => 'Late-90s video rental store and DVD menu. Rental white, electric blue, sticker yellow, hot magenta, VHS spine bands with catalog codes and 2px inset bevels.',
                'layout_type' => 'bento',
                'font_display' => 'Audiowide',
                'font_body' => 'Chivo',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Audiowide&family=Chivo:wght@400;500;700&display=swap',
                'color_mode' => 'light',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Video Rental Cinema'],
                'palettes' => [
                    $this->p('late-fee-blue', 'Late Fee Blue', 'light', ['#eef0f4', '#2543c7', '#896909', '#16171c'], '#eef0f4', '#f7f8fa', '#ffffff', '#f3f3f4', '#16171c', '#616673', '#d0d1d2', '#eaeaeb', '#2543c7', '#896909', '#d01d69', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#2543c7', '#896909'),
                    $this->p('blockbuster-night', 'Blockbuster Night', 'dark', ['#10131c', '#7292f4', '#ffd23f', '#edf1fa'], '#10131c', '#151a26', '#1a2030', '#292f3e', '#edf1fa', '#98a2b8', '#4d5260', '#333948', '#7292f4', '#ffd23f', '#ff5c9a', '#10131c', '#e0645a', '#5fa982', '#d9a441', '#7292f4', '#ffd23f'),
                    $this->p('vhs-sunset', 'VHS Sunset', 'light', ['#fdf0e3', '#ba481d', '#2f4fa8', '#201814'], '#fdf0e3', '#fef5ec', '#fffaf4', '#f4efe9', '#201814', '#746457', '#d2cdc7', '#ebe6e0', '#ba481d', '#2f4fa8', '#c0357a', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#ba481d', '#2f4fa8'),
                    $this->p('reel-silver', 'Reel Silver', 'light', ['#eceef1', '#44506b', '#886612', '#14171c'], '#eceef1', '#f6f7f8', '#ffffff', '#f3f3f4', '#14171c', '#606773', '#d0d1d2', '#eaeaeb', '#44506b', '#886612', '#2f6eae', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#44506b', '#886612'),
                    $this->p('midnight-rental', 'Midnight Rental', 'dark', ['#141019', '#ffd23f', '#ff4f8b', '#f0ebf7'], '#141019', '#1a1421', '#1f1828', '#2e2736', '#f0ebf7', '#a99fb8', '#514b5a', '#383141', '#ffd23f', '#ff4f8b', '#4fc3e8', '#1a1406', '#e0645a', '#5fa982', '#d9a441', '#ffd23f', '#ff4f8b'),
                ],
            ],
            // ── 31. PAVILION ────────────────────────────────────────────────
            [
                'slug' => 'pavilion',
                'name' => 'Pavilion',
                'description' => '1960s World\'s Fair widescreen pavilion. Pavilion white, slate, tomato red, pool teal and marigold, curved three-panel screen, starbursts and rounded capsule controls.',
                'layout_type' => 'split',
                'font_display' => 'Josefin Sans',
                'font_body' => 'Public Sans',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@400;600;700&family=Public+Sans:wght@400;500;600;700&display=swap',
                'color_mode' => 'light',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'World\'s Fair Widescreen'],
                'palettes' => [
                    $this->p('pavilion-white', 'Pavilion White', 'light', ['#f1f4f2', '#b84224', '#226f80', '#24323a'], '#f1f4f2', '#f8faf9', '#ffffff', '#f4f5f5', '#24323a', '#51636b', '#d3d6d8', '#ebeded', '#b84224', '#226f80', '#a87818', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#b84224', '#226f80'),
                    $this->p('dusk-fountain', 'Dusk Fountain', 'dark', ['#14232b', '#f08a5d', '#69c4cf', '#f3efe2'], '#14232b', '#182a33', '#1c303a', '#2b3d46', '#f3efe2', '#9fb2b4', '#505e62', '#36474e', '#f08a5d', '#69c4cf', '#e8be57', '#1d130d', '#e0645a', '#5fa982', '#d9a441', '#f08a5d', '#69c4cf'),
                    $this->p('pool-tile', 'Pool Tile', 'light', ['#e9f5f6', '#1c6f80', '#b44526', '#14323a'], '#e9f5f6', '#f4fafb', '#ffffff', '#f3f5f5', '#14323a', '#4a6b72', '#d0d6d8', '#eaeded', '#1c6f80', '#b44526', '#a2781a', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#1c6f80', '#b44526'),
                    $this->p('marigold-fair', 'Marigold Fair', 'light', ['#fbf2dd', '#a4441f', '#1f6e7a', '#2b2a23'], '#fbf2dd', '#fdf6e7', '#fffaf0', '#f4f0e6', '#2b2a23', '#6d6757', '#d5d0c7', '#ece7de', '#a4441f', '#1f6e7a', '#8b6b1a', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#a4441f', '#1f6e7a'),
                    $this->p('night-exhibit', 'Night Exhibit', 'dark', ['#101d2c', '#f2b24c', '#ee7c5c', '#f0eef0'], '#101d2c', '#142436', '#182b40', '#27394c', '#f0eef0', '#9ba8ba', '#4c5a6a', '#324255', '#f2b24c', '#ee7c5c', '#5fb7c4', '#1c1409', '#e0645a', '#5fa982', '#d9a441', '#f2b24c', '#ee7c5c'),
                ],
            ],

            // ── 32. KAIJU ───────────────────────────────────────────────────
            [
                'slug' => 'kaiju',
                'name' => 'Kaiju',
                'description' => 'Kaiju matinee as an emergency broadcast. Harbor ink, bone white, kaiju green, warning orange and deep teal, hazard stripes, scale rulers and evacuation bulletins.',
                'layout_type' => 'stage',
                'font_display' => 'Dela Gothic One',
                'font_body' => 'Archivo Narrow',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Dela+Gothic+One&family=Archivo+Narrow:wght@400;500;600;700&display=swap',
                'color_mode' => 'dark',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Monster Matinee'],
                'palettes' => [
                    $this->p('harbor-alert', 'Harbor Alert', 'dark', ['#081b1f', '#a8d44a', '#ff7a3d', '#f0ead8'], '#081b1f', '#0c2328', '#102b31', '#20383d', '#f0ead8', '#a3b5ad', '#465959', '#2b4245', '#a8d44a', '#ff7a3d', '#4fc4b8', '#101608', '#e0645a', '#5fa982', '#d9a441', '#a8d44a', '#ff7a3d'),
                    $this->p('bone-and-tar', 'Bone and Tar', 'light', ['#eee8d8', '#2e6f3f', '#a93b16', '#171d1b'], '#eee8d8', '#f4efe1', '#faf6ea', '#efebe0', '#171d1b', '#59665f', '#cdcbc1', '#e6e2d7', '#2e6f3f', '#a93b16', '#1f6f83', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#2e6f3f', '#a93b16'),
                    $this->p('moth-signal', 'Moth Signal', 'dark', ['#17130f', '#f2c84b', '#ef6c4a', '#f4ead5'], '#17130f', '#1f1a14', '#272018', '#352e25', '#f4ead5', '#b7a98e', '#585045', '#40382f', '#f2c84b', '#ef6c4a', '#65b9a8', '#1c1606', '#e0645a', '#5fa982', '#d9a441', '#f2c84b', '#ef6c4a'),
                    $this->p('deep-trench', 'Deep Trench', 'dark', ['#0d1a24', '#68c6d6', '#f08d4d', '#e7f0f0'], '#0d1a24', '#12232f', '#162c3a', '#253a47', '#e7f0f0', '#91a9b0', '#485b66', '#2f4450', '#68c6d6', '#f08d4d', '#b7d45a', '#081a20', '#e0645a', '#5fa982', '#d9a441', '#68c6d6', '#f08d4d'),
                    $this->p('radiation-dawn', 'Radiation Dawn', 'light', ['#f2efd9', '#3c6f2c', '#b44724', '#1f2419'], '#f2efd9', '#f9f6e5', '#fffdf1', '#f4f2e6', '#1f2419', '#65705c', '#d2d2c6', '#ebe9de', '#3c6f2c', '#b44724', '#31748a', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#3c6f2c', '#b44724'),
                ],
            ],

            // ── 33. LUCHA ───────────────────────────────────────────────────
            [
                'slug' => 'lucha',
                'name' => 'Lucha',
                'description' => 'Lucha libre golden-age film poster. Midnight cobalt, ring cream, rose red, cactus green and sun yellow, mask cut-outs, rope borders and offset overprint.',
                'layout_type' => 'stage',
                'font_display' => 'Titan One',
                'font_body' => 'Be Vietnam Pro',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Titan+One&family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap',
                'color_mode' => 'dark',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Ring Poster Cinema'],
                'palettes' => [
                    $this->p('cobalt-ring', 'Cobalt Ring', 'dark', ['#0b1f4b', '#ff6b7a', '#f2b632', '#f6e8c8'], '#0b1f4b', '#102656', '#142c60', '#243967', '#f6e8c8', '#b8b3c8', '#4a5979', '#2f436c', '#ff6b7a', '#f2b632', '#6fd0a0', '#1b0d14', '#e0645a', '#5fa982', '#d9a441', '#ff6b7a', '#f2b632'),
                    $this->p('rose-banner', 'Rose Banner', 'light', ['#f8efe1', '#b42a4b', '#1c5a8a', '#20152b'], '#f8efe1', '#fcf5e9', '#fffaf0', '#f4efe6', '#20152b', '#6c5d6c', '#d2ccc9', '#ebe5de', '#b42a4b', '#1c5a8a', '#9a6b1a', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#b42a4b', '#1c5a8a'),
                    $this->p('cactus-green', 'Cactus Green', 'dark', ['#0d2a24', '#f4c64a', '#f07c6c', '#f4eed8'], '#0d2a24', '#11332c', '#143c34', '#24483f', '#f4eed8', '#a7bdb1', '#4a675b', '#2f5148', '#f4c64a', '#f07c6c', '#6cc3d6', '#191506', '#e0645a', '#5fa982', '#d9a441', '#f4c64a', '#f07c6c'),
                    $this->p('sun-yellow', 'Sun Yellow', 'light', ['#f7e6a8', '#a7382c', '#184b7a', '#231a14'], '#f7e6a8', '#fbefbf', '#fff7d6', '#f4eccc', '#231a14', '#6c5d46', '#d3cbaf', '#ebe3c5', '#a7382c', '#184b7a', '#1f6b52', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#a7382c', '#184b7a'),
                    $this->p('midnight-mask', 'Midnight Mask', 'dark', ['#17122e', '#f0657e', '#f2b134', '#f5ecf3'], '#17122e', '#1e183a', '#251e45', '#342c51', '#f5ecf3', '#b4a9c4', '#574f6f', '#3e375a', '#f0657e', '#f2b134', '#60c7b0', '#1e0c15', '#e0645a', '#5fa982', '#d9a441', '#f0657e', '#f2b134'),
                ],
            ],

            // ── 34. LAGOS ───────────────────────────────────────────────────
            [
                'slug' => 'lagos',
                'name' => 'Lagos',
                'description' => 'Lagos home-video club poster wall. Danfo yellow, deep forest green, chalk white, charcoal and coral, hand-painted signboard borders and new-arrival stickers.',
                'layout_type' => 'topbar',
                'font_display' => 'Unbounded',
                'font_body' => 'Instrument Sans',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Unbounded:wght@400;600;700;800&family=Instrument+Sans:wght@400;500;600;700&display=swap',
                'color_mode' => 'light',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Home Video Club'],
                'palettes' => [
                    $this->p('danfo-yellow', 'Danfo Yellow', 'light', ['#f7f4ea', '#0f5c3a', '#a83c1f', '#1c1c1a'], '#f7f4ea', '#fbfaf5', '#ffffff', '#f4f4f4', '#1c1c1a', '#5c5b52', '#d2d2d1', '#ebebea', '#0f5c3a', '#a83c1f', '#8c6b12', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#0f5c3a', '#a83c1f'),
                    $this->p('emerald-club', 'Emerald Club', 'dark', ['#0c2a1c', '#f4c430', '#ff8668', '#f4efd9'], '#0c2a1c', '#103322', '#133b28', '#234834', '#f4efd9', '#a9bda7', '#496652', '#2e513d', '#f4c430', '#ff8668', '#7fd3ae', '#1a1404', '#e0645a', '#5fa982', '#d9a441', '#f4c430', '#ff8668'),
                    $this->p('coral-poster', 'Coral Poster', 'light', ['#fdf0e8', '#b43822', '#175c3d', '#261b16'], '#fdf0e8', '#fef5ef', '#fffaf5', '#f4efea', '#261b16', '#6e5a50', '#d4cdc8', '#ebe6e1', '#b43822', '#175c3d', '#926a15', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#b43822', '#175c3d'),
                    $this->p('chalkboard', 'Chalkboard', 'dark', ['#161b19', '#f4c430', '#56c39a', '#f2f0e4'], '#161b19', '#1b221e', '#202823', '#2f3631', '#f2f0e4', '#aab3a8', '#525851', '#39403a', '#f4c430', '#56c39a', '#f08a6a', '#181405', '#e0645a', '#5fa982', '#d9a441', '#f4c430', '#56c39a'),
                    $this->p('lagos-dusk', 'Lagos Dusk', 'dark', ['#211a2e', '#f6b93b', '#fa7d6a', '#f6eedf'], '#211a2e', '#271f37', '#2c2340', '#3a314b', '#f6eedf', '#b6aac4', '#5c5466', '#443b53', '#f6b93b', '#fa7d6a', '#6fd0a8', '#1a1305', '#e0645a', '#5fa982', '#d9a441', '#f6b93b', '#fa7d6a'),
                ],
            ],

            // ── 35. CALIGARI ────────────────────────────────────────────────
            [
                'slug' => 'caligari',
                'name' => 'Caligari',
                'description' => 'German expressionist shadow play. Ink black, chalk white, absinthe green, gaslight amber and bruise violet, crooked windows, cut-paper shadows and intertitle cards.',
                'layout_type' => 'split',
                'font_display' => 'IM Fell English',
                'font_body' => 'Space Mono',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=IM+Fell+English:ital@0;1&family=Space+Mono:wght@400;700&display=swap',
                'color_mode' => 'dark',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Shadow Play Cinema'],
                'palettes' => [
                    $this->p('cabinet-ink', 'Cabinet Ink', 'dark', ['#0f1110', '#b6d38f', '#e0ad4a', '#e9e4d6'], '#0f1110', '#141715', '#191d1a', '#282b27', '#e9e4d6', '#a8aa99', '#4b4d47', '#323531', '#b6d38f', '#e0ad4a', '#8f7fb0', '#101408', '#e0645a', '#5fa982', '#d9a441', '#b6d38f', '#e0ad4a'),
                    $this->p('chalk-and-bruise', 'Chalk and Bruise', 'dark', ['#17131f', '#e2b45f', '#c790cc', '#f0e8e4'], '#17131f', '#1d1827', '#231d2f', '#312b3c', '#f0e8e4', '#b3a8b8', '#544e5a', '#3c3545', '#e2b45f', '#c790cc', '#8bc7b0', '#1a1309', '#e0645a', '#5fa982', '#d9a441', '#e2b45f', '#c790cc'),
                    $this->p('gaslight-paper', 'Gaslight Paper', 'light', ['#e9e3d3', '#385b3f', '#9a4a26', '#171a17'], '#e9e3d3', '#efeadc', '#f5f0e4', '#eae5da', '#171a17', '#5e6257', '#c9c5bb', '#e1ddd2', '#385b3f', '#9a4a26', '#64508c', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#385b3f', '#9a4a26'),
                    $this->p('absinthe-night', 'Absinthe Night', 'dark', ['#101914', '#b9d96e', '#e8b04c', '#eaf0df'], '#101914', '#15211a', '#1a2920', '#29372d', '#eaf0df', '#a1b29f', '#4c594e', '#334137', '#b9d96e', '#e8b04c', '#d48b9d', '#111708', '#e0645a', '#5fa982', '#d9a441', '#b9d96e', '#e8b04c'),
                    $this->p('violet-street', 'Violet Street', 'dark', ['#191225', '#e7b866', '#9bc7a4', '#f1e9ef'], '#191225', '#20172e', '#271c37', '#352a44', '#f1e9ef', '#b6a7bd', '#574d63', '#3f354d', '#e7b866', '#9bc7a4', '#d694c4', '#1a1209', '#e0645a', '#5fa982', '#d9a441', '#e7b866', '#9bc7a4'),
                ],
            ],

            // ── 36. ZINE ────────────────────────────────────────────────────
            [
                'slug' => 'zine',
                'name' => 'Zine',
                'description' => 'Punk photocopy film zine. Xerox white, toner black, riso blue and fluorescent pink, cut-paper headlines, tape strips, crop marks and issue numbers.',
                'layout_type' => 'table',
                'font_display' => 'Rubik Mono One',
                'font_body' => 'Roboto Mono',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Rubik+Mono+One&family=Roboto+Mono:wght@400;500;700&display=swap',
                'color_mode' => 'light',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Photocopy Film Zine'],
                'palettes' => [
                    $this->p('riso-blue', 'Riso Blue', 'light', ['#f4f4f0', '#1f4f9c', '#b02466', '#121212'], '#f4f4f0', '#fafaf8', '#ffffff', '#f3f3f3', '#121212', '#555756', '#d0d0d0', '#eaeaea', '#1f4f9c', '#b02466', '#7a6320', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#1f4f9c', '#b02466'),
                    $this->p('xerox-pink', 'Xerox Pink', 'light', ['#f7f0f2', '#9e1f5e', '#1d4c8f', '#181315'], '#f7f0f2', '#fbf5f6', '#fffafa', '#f3eeef', '#181315', '#5f5458', '#d1cccc', '#eae5e5', '#9e1f5e', '#1d4c8f', '#806c1e', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#9e1f5e', '#1d4c8f'),
                    $this->p('toner-black', 'Toner Black', 'dark', ['#121212', '#f0e94f', '#63c9d6', '#f2f0e8'], '#121212', '#181818', '#1d1d1d', '#2c2c2b', '#f2f0e8', '#a6a59f', '#50504e', '#373635', '#f0e94f', '#63c9d6', '#f08ab0', '#171708', '#e0645a', '#5fa982', '#d9a441', '#f0e94f', '#63c9d6'),
                    $this->p('copy-shop', 'Copy Shop', 'light', ['#f0f1ed', '#1b5a3b', '#a3322a', '#161817'], '#f0f1ed', '#f8f8f6', '#ffffff', '#f3f3f3', '#161817', '#5a5e5a', '#d0d1d1', '#eaeaea', '#1b5a3b', '#a3322a', '#8a6d1a', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#1b5a3b', '#a3322a'),
                    $this->p('night-issue', 'Night Issue', 'dark', ['#17141d', '#f2d14b', '#6bc8d9', '#f0ecf5'], '#17141d', '#1e1a28', '#242032', '#322e40', '#f0ecf5', '#aaa4b8', '#555161', '#3c3849', '#f2d14b', '#6bc8d9', '#f07c96', '#191405', '#e0645a', '#5fa982', '#d9a441', '#f2d14b', '#6bc8d9'),
                ],
            ],

            // ── 37. PROSCENIUM ──────────────────────────────────────────────
            [
                'slug' => 'proscenium',
                'name' => 'Proscenium',
                'description' => 'Opera-house and ballet cinema night. Velvet burgundy, playbill cream, antique gold, powder blue and deep plum, scalloped curtain valances, arches and cast-list typography.',
                'layout_type' => 'split',
                'font_display' => 'Gilda Display',
                'font_body' => 'Mulish',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Gilda+Display&family=Mulish:wght@400;500;600;700&display=swap',
                'color_mode' => 'dark',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Opera House Cinema'],
                'palettes' => [
                    $this->p('velvet-gold', 'Velvet Gold', 'dark', ['#2a0b13', '#e0b45a', '#e38b7e', '#f5ead4'], '#2a0b13', '#320f18', '#3a121c', '#472129', '#f5ead4', '#c3a9a4', '#674648', '#502c32', '#e0b45a', '#e38b7e', '#9bb7d4', '#1e1408', '#e0645a', '#5fa982', '#d9a441', '#e0b45a', '#e38b7e'),
                    $this->p('playbill-cream', 'Playbill Cream', 'light', ['#f3ead7', '#7a1f34', '#1f5a70', '#26141a'], '#f3ead7', '#f9f2e4', '#fffaf0', '#f4efe5', '#26141a', '#6c5752', '#d4ccc5', '#ebe5dd', '#7a1f34', '#1f5a70', '#8b6a1f', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#7a1f34', '#1f5a70'),
                    $this->p('powder-blue', 'Powder Blue', 'light', ['#eaf0f3', '#8a1f35', '#1f5a70', '#12211f'], '#eaf0f3', '#f5f8f9', '#ffffff', '#f3f4f4', '#12211f', '#566164', '#d0d3d2', '#eaebeb', '#8a1f35', '#1f5a70', '#8c6a20', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#8a1f35', '#1f5a70'),
                    $this->p('plum-overture', 'Plum Overture', 'dark', ['#1c1118', '#e3b65f', '#d48aa0', '#f3e7e5'], '#1c1118', '#23161e', '#2a1a24', '#382832', '#f3e7e5', '#b9a5ad', '#5a4b52', '#42333b', '#e3b65f', '#d48aa0', '#8fc0d2', '#1c1208', '#e0645a', '#5fa982', '#d9a441', '#e3b65f', '#d48aa0'),
                    $this->p('rose-curtain', 'Rose Curtain', 'dark', ['#2b0e1e', '#f0c36b', '#f09a9a', '#f8ebe8'], '#2b0e1e', '#341325', '#3c172b', '#492638', '#f8ebe8', '#c6a7b1', '#694a58', '#533042', '#f0c36b', '#f09a9a', '#a8c9dd', '#1f1308', '#e0645a', '#5fa982', '#d9a441', '#f0c36b', '#f09a9a'),
                ],
            ],

            // ── 38. TELETEXT ────────────────────────────────────────────────
            [
                'slug' => 'teletext',
                'name' => 'Teletext',
                'description' => 'Broadcast teletext film guide. Teletext black, cyan, yellow, magenta and white, page numbers, mosaic blocks, pixel rules and colour-keyed footers.',
                'layout_type' => 'table',
                'font_display' => 'Silkscreen',
                'font_body' => 'IBM Plex Mono',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Silkscreen:wght@400;700&family=IBM+Plex+Mono:wght@400;500;600;700&display=swap',
                'color_mode' => 'dark',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Broadcast Film Guide'],
                'palettes' => [
                    $this->p('page-100', 'Page 100', 'dark', ['#050505', '#ffd84a', '#4dd8e6', '#f2f2f2'], '#050505', '#0b0b0b', '#101010', '#202020', '#f2f2f2', '#a8a8a8', '#464646', '#2b2b2b', '#ffd84a', '#4dd8e6', '#ff6bb5', '#050505', '#e0645a', '#5fa982', '#d9a441', '#ffd84a', '#4dd8e6'),
                    $this->p('ceefax-cyan', 'Ceefax Cyan', 'dark', ['#06121a', '#53d9e8', '#ffd34d', '#eef7fa'], '#06121a', '#0a1a25', '#0d2230', '#1d313e', '#eef7fa', '#9bb6c1', '#435560', '#283c48', '#53d9e8', '#ffd34d', '#ff76b7', '#06121a', '#e0645a', '#5fa982', '#d9a441', '#53d9e8', '#ffd34d'),
                    $this->p('page-yellow', 'Page Yellow', 'light', ['#f3f0df', '#7a5d00', '#136b7a', '#111111'], '#f3f0df', '#f9f7e9', '#fffdf2', '#f3f1e7', '#111111', '#55564d', '#cfcec5', '#eae8de', '#7a5d00', '#136b7a', '#a12b6e', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#7a5d00', '#136b7a'),
                    $this->p('oracle-green', 'Oracle Green', 'dark', ['#04120c', '#7de08e', '#ffd447', '#edf5ef'], '#04120c', '#081a12', '#0c2118', '#1c3027', '#edf5ef', '#9db4a6', '#42544c', '#273a32', '#7de08e', '#ffd447', '#ff7fa8', '#05170a', '#e0645a', '#5fa982', '#d9a441', '#7de08e', '#ffd447'),
                    $this->p('fastext-blue', 'Fastext Blue', 'dark', ['#07102a', '#ffd84a', '#63e0ea', '#f1f4fb'], '#07102a', '#0c1636', '#101c42', '#202b4f', '#f1f4fb', '#aab4ce', '#46506e', '#2b3658', '#ffd84a', '#63e0ea', '#ff7cba', '#07102a', '#e0645a', '#5fa982', '#d9a441', '#ffd84a', '#63e0ea'),
                ],
            ],

            // ── 39. ARCHIVE ─────────────────────────────────────────────────
            [
                'slug' => 'archive',
                'name' => 'Archive',
                'description' => 'Film archive vault and finding aid. Archive buff, carbon ink, cobalt stamp, canister rust and film amber, box tabs, call numbers and date stamps.',
                'layout_type' => 'sidebar',
                'font_display' => 'Spectral',
                'font_body' => 'IBM Plex Sans',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Spectral:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap',
                'color_mode' => 'light',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Film Archive Cinema'],
                'palettes' => [
                    $this->p('archive-buff', 'Archive Buff', 'light', ['#e8e6de', '#24478a', '#8f3c28', '#1d2224'], '#e8e6de', '#f0eee7', '#f7f5ef', '#eceae5', '#1d2224', '#5b6264', '#cbcbc6', '#e3e2dd', '#24478a', '#8f3c28', '#946a1d', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#24478a', '#8f3c28'),
                    $this->p('carbon-vault', 'Carbon Vault', 'dark', ['#171b1d', '#84b1e8', '#e69a7e', '#ece9df'], '#171b1d', '#1d2224', '#22282b', '#303638', '#ece9df', '#a7acad', '#525656', '#3a3f41', '#84b1e8', '#e69a7e', '#d9ba70', '#101619', '#e0645a', '#5fa982', '#d9a441', '#84b1e8', '#e69a7e'),
                    $this->p('film-amber', 'Film Amber', 'light', ['#f0eadc', '#8a5a1f', '#254d7a', '#211d16'], '#f0eadc', '#f8f2e6', '#fffaf0', '#f4efe5', '#211d16', '#655e50', '#d3cec4', '#ebe6dc', '#8a5a1f', '#254d7a', '#8a3b2a', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#8a5a1f', '#254d7a'),
                    $this->p('cobalt-stamp', 'Cobalt Stamp', 'light', ['#e7ebf1', '#1d4a88', '#98422e', '#171e27'], '#e7ebf1', '#f0f3f7', '#f8fafc', '#edeff1', '#171e27', '#5a6470', '#cbced1', '#e4e6e9', '#1d4a88', '#98422e', '#8c6c1c', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#1d4a88', '#98422e'),
                    $this->p('cold-storage', 'Cold Storage', 'dark', ['#13181c', '#e0b25c', '#78b8c9', '#e8edf0'], '#13181c', '#191f24', '#1e252b', '#2c3339', '#e8edf0', '#9da9b0', '#4e555a', '#363d43', '#e0b25c', '#78b8c9', '#d68a7b', '#1a140a', '#e0645a', '#5fa982', '#d9a441', '#e0b25c', '#78b8c9'),
                ],
            ],

            // ── 40. TROPICALIA ──────────────────────────────────────────────
            [
                'slug' => 'tropicalia',
                'name' => 'Tropicalia',
                'description' => 'Brazilian Tropicalia and Cinema Novo collage. Off-white, mango, Atlantic green, cobalt and coral, wavy cobblestone bands, cut-out suns and oversized rounded cards.',
                'layout_type' => 'bento',
                'font_display' => 'Paytone One',
                'font_body' => 'Libre Franklin',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Paytone+One&family=Libre+Franklin:wght@400;500;600;700&display=swap',
                'color_mode' => 'light',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Tropical Collage Cinema'],
                'palettes' => [
                    $this->p('mango-sun', 'Mango Sun', 'light', ['#f6f1e4', '#16613f', '#23428c', '#1b231d'], '#f6f1e4', '#fbf8f2', '#ffffff', '#f4f4f4', '#1b231d', '#586357', '#d1d3d2', '#eaebeb', '#16613f', '#23428c', '#b3461e', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#16613f', '#23428c'),
                    $this->p('atlantic-green', 'Atlantic Green', 'dark', ['#0d2c25', '#f3b53a', '#ff8468', '#f5f0dd'], '#0d2c25', '#11342c', '#143c33', '#24493f', '#f5f0dd', '#a9bdb2', '#4a675c', '#2f5247', '#f3b53a', '#ff8468', '#6cc7d3', '#1a1404', '#e0645a', '#5fa982', '#d9a441', '#f3b53a', '#ff8468'),
                    $this->p('coral-coast', 'Coral Coast', 'light', ['#fbece3', '#b03a24', '#1c5a45', '#2a1814'], '#fbece3', '#fdf3ec', '#fffaf5', '#f4efea', '#2a1814', '#6d584f', '#d4cdc8', '#ece6e1', '#b03a24', '#1c5a45', '#316396', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#b03a24', '#1c5a45'),
                    $this->p('cobalt-noon', 'Cobalt Noon', 'light', ['#e9eef8', '#1d4390', '#b04a24', '#172036'], '#e9eef8', '#f4f7fc', '#ffffff', '#f3f4f5', '#172036', '#586378', '#d1d2d7', '#eaebed', '#1d4390', '#b04a24', '#2d6a4b', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#1d4390', '#b04a24'),
                    $this->p('papaya-night', 'Papaya Night', 'dark', ['#1c1526', '#f6b73f', '#ff896e', '#f8eedb'], '#1c1526', '#231b2f', '#2a2038', '#382e43', '#f8eedb', '#bcadc8', '#5b515f', '#43394c', '#f6b73f', '#ff896e', '#7ed0c0', '#1a1305', '#e0645a', '#5fa982', '#d9a441', '#f6b73f', '#ff896e'),
                ],
            ],

            // ── 41. ROOFTOP ─────────────────────────────────────────────────
            [
                'slug' => 'rooftop',
                'name' => 'Rooftop',
                'description' => 'Rooftop summer cinema at dusk. Dusk indigo, warm cream, violet, brick coral and acacia green, string-light scallops, skyline silhouettes and a relaxed open-air rhythm.',
                'layout_type' => 'topbar',
                'font_display' => 'Young Serif',
                'font_body' => 'Onest',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Young+Serif&family=Onest:wght@400;500;600;700&display=swap',
                'color_mode' => 'dark',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Open-Air Summer Cinema'],
                'palettes' => [
                    $this->p('dusk-indigo', 'Dusk Indigo', 'dark', ['#141a3a', '#f07a5a', '#b9a0f0', '#fbf1df'], '#141a3a', '#192145', '#1e274f', '#2d3559', '#fbf1df', '#b6b7d6', '#535772', '#393f60', '#f07a5a', '#b9a0f0', '#7fc9a2', '#1a0e0a', '#e0645a', '#5fa982', '#d9a441', '#f07a5a', '#b9a0f0'),
                    $this->p('last-light', 'Last Light', 'light', ['#fbf1e2', '#b33f26', '#5a4a9e', '#1b1d36'], '#fbf1e2', '#fdf6ea', '#fffaf2', '#f4efe9', '#1b1d36', '#5e6079', '#d1cecc', '#eae6e1', '#b33f26', '#5a4a9e', '#2f6b52', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#b33f26', '#5a4a9e'),
                    $this->p('string-lights', 'String Lights', 'dark', ['#1b1630', '#f4a261', '#a78bea', '#fbf0e4'], '#1b1630', '#221b38', '#282040', '#372f4b', '#fbf0e4', '#b7aac9', '#5b5267', '#413954', '#f4a261', '#a78bea', '#6fc7a0', '#241209', '#e0645a', '#5fa982', '#d9a441', '#f4a261', '#a78bea'),
                    $this->p('rooftop-terrace', 'Rooftop Terrace', 'light', ['#f4eef3', '#b8452e', '#6b4d9e', '#221a33'], '#f4eef3', '#faf4f7', '#fffafb', '#f4eff1', '#221a33', '#665d73', '#d3cdd3', '#ebe6e9', '#b8452e', '#6b4d9e', '#34735a', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#b8452e', '#6b4d9e'),
                    $this->p('blue-hour', 'Blue Hour', 'dark', ['#0f1a2c', '#ff8f72', '#c6a6ff', '#f1f0e6'], '#0f1a2c', '#142136', '#18283f', '#27364b', '#f1f0e6', '#a4b1c4', '#4c5867', '#324053', '#ff8f72', '#c6a6ff', '#85d4b0', '#1c0e0a', '#e0645a', '#5fa982', '#d9a441', '#ff8f72', '#c6a6ff'),
                ],
            ],

            // ── 42. SUBTITLES ───────────────────────────────────────────────
            [
                'slug' => 'subtitles',
                'name' => 'Subtitles',
                'description' => 'Subtitling and localization desk. Graphite, caption yellow, cue cyan, waveform green and timecode grey, with a timecode ruler, subtitle cue boxes and a waveform strip.',
                'layout_type' => 'terminal',
                'font_display' => 'Azeret Mono',
                'font_body' => 'Public Sans',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Azeret+Mono:wght@400;500;600;700&family=Public+Sans:wght@400;500;600;700&display=swap',
                'color_mode' => 'dark',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Localization Desk Cinema'],
                'palettes' => [
                    $this->p('timecode-black', 'Timecode Black', 'dark', ['#0f1113', '#ffd24a', '#58d6e6', '#eef1ee'], '#0f1113', '#131619', '#171b1f', '#262a2d', '#eef1ee', '#9aa3a4', '#4b4e51', '#313538', '#ffd24a', '#58d6e6', '#7ddc95', '#141408', '#e0645a', '#5fa982', '#d9a441', '#ffd24a', '#58d6e6'),
                    $this->p('caption-yellow', 'Caption Yellow', 'dark', ['#17150c', '#ffd54a', '#6fd8e0', '#faf3d9'], '#17150c', '#1d1b0f', '#232012', '#322f20', '#faf3d9', '#b7ac83', '#575342', '#3d392a', '#ffd54a', '#6fd8e0', '#8fdf9a', '#1b1604', '#e0645a', '#5fa982', '#d9a441', '#ffd54a', '#6fd8e0'),
                    $this->p('graphite-desk', 'Graphite Desk', 'light', ['#f0f1f0', '#8a6500', '#0d6570', '#16191b'], '#f0f1f0', '#f8f8f8', '#ffffff', '#f3f4f4', '#16191b', '#596163', '#d0d1d1', '#eaeaea', '#8a6500', '#0d6570', '#1c6b3d', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#8a6500', '#0d6570'),
                    $this->p('waveform-green', 'Waveform Green', 'dark', ['#0b1812', '#f2cf55', '#66d5dc', '#eaf5ec'], '#0b1812', '#0f1e17', '#12241b', '#21332a', '#eaf5ec', '#98b4a1', '#46564d', '#2c3d34', '#f2cf55', '#66d5dc', '#79d88d', '#171404', '#e0645a', '#5fa982', '#d9a441', '#f2cf55', '#66d5dc'),
                    $this->p('cue-cyan', 'Cue Cyan', 'dark', ['#0b1620', '#ffd24a', '#61d9e8', '#eaf3f7'], '#0b1620', '#0e1e29', '#112532', '#203340', '#eaf3f7', '#93a9b4', '#455661', '#2b3e4a', '#ffd24a', '#61d9e8', '#86dba0', '#151204', '#e0645a', '#5fa982', '#d9a441', '#ffd24a', '#61d9e8'),
                ],
            ],

            // ── 43. BERGFILM ────────────────────────────────────────────────
            [
                'slug' => 'bergfilm',
                'name' => 'Bergfilm',
                'description' => 'Alpine mountain-film club. Snow white, glacier blue, pine green, signal red and granite grey, contour-line topography, elevation profiles and trail-marker flashes.',
                'layout_type' => 'sidebar',
                'font_display' => 'Barlow Condensed',
                'font_body' => 'Manrope',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap',
                'color_mode' => 'light',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Alpine Film Club'],
                'palettes' => [
                    $this->p('snow-white', 'Snow White', 'light', ['#f4f6f7', '#1f5c80', '#1f5a41', '#16211f'], '#f4f6f7', '#fafbfb', '#ffffff', '#f3f4f4', '#16211f', '#586762', '#d0d3d2', '#eaebeb', '#1f5c80', '#1f5a41', '#b3261e', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#1f5c80', '#1f5a41'),
                    $this->p('signal-red', 'Signal Red', 'light', ['#fbf2ef', '#b3261e', '#1e5b7b', '#221a18'], '#fbf2ef', '#fdf6f4', '#fffaf8', '#f4efed', '#221a18', '#6c5b55', '#d3cdcb', '#ebe6e4', '#b3261e', '#1e5b7b', '#2f6448', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#b3261e', '#1e5b7b'),
                    $this->p('glacier-night', 'Glacier Night', 'dark', ['#0f1b24', '#6fc0e0', '#7bd0ae', '#eef4f6'], '#0f1b24', '#13232e', '#172b38', '#263945', '#eef4f6', '#9fb4be', '#4b5b66', '#31434f', '#6fc0e0', '#7bd0ae', '#f08a76', '#0d1a20', '#e0645a', '#5fa982', '#d9a441', '#6fc0e0', '#7bd0ae'),
                    $this->p('pine-ridge', 'Pine Ridge', 'dark', ['#0f1c17', '#d7a94f', '#72c0d6', '#edf4ef'], '#0f1c17', '#13241d', '#172b23', '#263931', '#edf4ef', '#9db5a7', '#4a5b54', '#31433b', '#d7a94f', '#72c0d6', '#ef8573', '#1b1406', '#e0645a', '#5fa982', '#d9a441', '#d7a94f', '#72c0d6'),
                    $this->p('granite-mist', 'Granite Mist', 'light', ['#e9ecec', '#254f6e', '#2f5b42', '#1b2321'], '#e9ecec', '#f0f3f3', '#f7f9f9', '#eceeee', '#1b2321', '#596460', '#cbcece', '#e3e6e6', '#254f6e', '#2f5b42', '#a52a20', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#254f6e', '#2f5b42'),
                ],
            ],

            // ── 44. POLSKI ──────────────────────────────────────────────────
            [
                'slug' => 'polski',
                'name' => 'Polski',
                'description' => 'Polish poster-school surrealism. Poster stock, offset black, vermilion, cobalt and acid yellow, with torn-paper collage, misregistered ink and big strange shapes.',
                'layout_type' => 'bento',
                'font_display' => 'Syne',
                'font_body' => 'Space Grotesk',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap',
                'color_mode' => 'light',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Polish Poster School Cinema'],
                'palettes' => [
                    $this->p('poster-stock', 'Poster Stock', 'light', ['#f0eadb', '#c0311a', '#1f3fa0', '#111111'], '#f0eadb', '#f5f0e3', '#faf6ea', '#eeebdf', '#111111', '#5b564d', '#cbc8bf', '#e5e1d6', '#c0311a', '#1f3fa0', '#7d6c00', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#c0311a', '#1f3fa0'),
                    $this->p('vermilion', 'Vermilion', 'light', ['#f7efe6', '#c7351e', '#213e8f', '#171516'], '#f7efe6', '#fbf5ed', '#fffaf3', '#f3efe8', '#171516', '#625c57', '#d1ccc7', '#eae5df', '#c7351e', '#213e8f', '#7d6d00', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#c7351e', '#213e8f'),
                    $this->p('offset-black', 'Offset Black', 'dark', ['#121212', '#f06444', '#7c9cf0', '#f2eddf'], '#121212', '#171717', '#1c1c1c', '#2b2b2a', '#f2eddf', '#aca69a', '#4f4e4b', '#363533', '#f06444', '#7c9cf0', '#e8d24a', '#140b08', '#e0645a', '#5fa982', '#d9a441', '#f06444', '#7c9cf0'),
                    $this->p('night-poster', 'Night Poster', 'dark', ['#17151f', '#f05a3a', '#8ea8ff', '#f4efe2'], '#17151f', '#1d1b28', '#232030', '#322e3c', '#f4efe2', '#b1aab8', '#55525b', '#3c3945', '#f05a3a', '#8ea8ff', '#e6d055', '#1a0b07', '#e0645a', '#5fa982', '#d9a441', '#f05a3a', '#8ea8ff'),
                    $this->p('acid-paper', 'Acid Paper', 'light', ['#f4f2e3', '#c9351f', '#1b3d95', '#171713'], '#f4f2e3', '#f9f7eb', '#fdfbf2', '#f2f0e7', '#171713', '#5f5f53', '#cfcdc5', '#e8e6de', '#c9351f', '#1b3d95', '#827200', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#c9351f', '#1b3d95'),
                ],
            ],

            // ── 45. INFLIGHT ────────────────────────────────────────────────
            [
                'slug' => 'inflight',
                'name' => 'Inflight',
                'description' => 'Airline inflight entertainment card. Cabin white, sky blue, safety orange, navy and seat grey, with a seatback screen bezel, route progress and boarding-stub details.',
                'layout_type' => 'topbar',
                'font_display' => 'Darker Grotesque',
                'font_body' => 'Figtree',
                'google_fonts_url' => 'https://fonts.googleapis.com/css2?family=Darker+Grotesque:wght@500;600;700;800&family=Figtree:wght@400;500;600;700&display=swap',
                'color_mode' => 'light',
                'is_paid' => false,
                'price' => null,
                'currency' => 'AED',
                'meta' => ['poster_ratio' => '3/4', 'tagline' => 'Airline Entertainment Card'],
                'palettes' => [
                    $this->p('cabin-white', 'Cabin White', 'light', ['#f3f5f8', '#c44712', '#1e3a6e', '#13203a'], '#f3f5f8', '#f9fafc', '#ffffff', '#f3f4f5', '#13203a', '#56637a', '#d0d2d8', '#eaebed', '#c44712', '#1e3a6e', '#2f6f9f', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#c44712', '#1e3a6e'),
                    $this->p('sky-class', 'Sky Class', 'light', ['#eaf3fb', '#b23e0d', '#17376b', '#0f2138'], '#eaf3fb', '#f2f8fd', '#f9fcff', '#edf1f5', '#0f2138', '#4f6278', '#cad0d7', '#e4e8ed', '#b23e0d', '#17376b', '#2c6d9b', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#b23e0d', '#17376b'),
                    $this->p('navy-cabin', 'Navy Cabin', 'dark', ['#101c30', '#ff8a4c', '#8fc7ef', '#eff3f9'], '#101c30', '#14233a', '#182a44', '#273851', '#eff3f9', '#a6b4c8', '#4c5a6f', '#32425a', '#ff8a4c', '#8fc7ef', '#f0c36a', '#1c0c04', '#e0645a', '#5fa982', '#d9a441', '#ff8a4c', '#8fc7ef'),
                    $this->p('safety-orange', 'Safety Orange', 'light', ['#fff2ea', '#bf4410', '#1c3a6b', '#241a15'], '#fff2ea', '#fff6f0', '#fffaf6', '#f4efeb', '#241a15', '#6d5b51', '#d3cdc9', '#ebe6e2', '#bf4410', '#1c3a6b', '#2f6f9d', '#ffffff', '#b3261e', '#1f7a4d', '#8a6717', '#bf4410', '#1c3a6b'),
                    $this->p('night-flight', 'Night Flight', 'dark', ['#131b2b', '#ff9055', '#9cc7ed', '#eef1f7'], '#131b2b', '#182234', '#1d283c', '#2c3649', '#eef1f7', '#a5b0c2', '#4f5869', '#364052', '#ff9055', '#9cc7ed', '#f1c56f', '#1d0c04', '#e0645a', '#5fa982', '#d9a441', '#ff9055', '#9cc7ed'),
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
