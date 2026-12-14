<?php
/**
 * Christmas vector art (SVG strings) for the seasonal hero.
 * Pure markup — no images to download, crisp on every screen.
 */

if (!function_exists('xmas_pine')) {
    /** Snow-dusted pine branch, drawn needle by needle (deterministic per $seed). */
    function xmas_pine(int $seed, float $len = 340, string $class = ''): string
    {
        mt_srand($seed);
        $lines = [];
        $frost = [];
        $greens = ['#05301b', '#0a4426', '#0d5530', '#2a8a55'];

        $draw = function (float $x, float $y, float $ang, float $len, int $depth) use (&$draw, &$lines, &$frost, $greens) {
            $steps = max(6, (int) ($len / 4));
            $curve = (mt_rand(-10, 10) / 1000);
            $px = $x; $py = $y;
            for ($i = 0; $i <= $steps; $i++) {
                $a = $ang + $curve * $i;
                $nx = $px + cos($a) * 4;
                $ny = $py + sin($a) * 4;
                $lines[] = sprintf('<line x1="%.1f" y1="%.1f" x2="%.1f" y2="%.1f" stroke="#3b2414" stroke-width="%.1f"/>', $px, $py, $nx, $ny, max(1.2, 3.4 - $depth * 1.4 - $i / $steps * 1.6));
                $nl = (26 - $depth * 7) * (1 - $i / $steps * .55) + mt_rand(0, 40) / 10;
                foreach ([-1, 1] as $side) {
                    $na = $a + $side * deg2rad(mt_rand(48, 66));
                    $ex = $px + cos($na) * $nl;
                    $ey = $py + sin($na) * $nl;
                    $c = $greens[mt_rand(0, 3)];
                    $lines[] = sprintf('<line x1="%.1f" y1="%.1f" x2="%.1f" y2="%.1f" stroke="%s" stroke-width="3"/>', $px, $py, $ex, $ey, $c);
                    if (mt_rand(0, 100) < 16) {   // snow on the needle tips
                        $frost[] = sprintf('<line x1="%.1f" y1="%.1f" x2="%.1f" y2="%.1f"/>', $px + cos($na) * $nl * .7, $py + sin($na) * $nl * .7, $ex, $ey);
                    }
                }
                if ($depth < 1 && $i > 3 && $i < $steps - 4 && $i % 9 === 0) {
                    $draw($px, $py, $a + (($i / 9) % 2 ? 1 : -1) * deg2rad(34), $len * .42, $depth + 1);
                }
                $px = $nx; $py = $ny;
            }
        };
        $draw(0, 0, deg2rad(mt_rand(-8, 8)), $len, 0);

        $pad = 40;
        return sprintf(
            '<svg class="%s" viewBox="%d %d %d %d" aria-hidden="true"><g stroke-linecap="round">%s</g><g stroke="#f4f8fb" stroke-width="2.2" stroke-linecap="round" opacity=".6">%s</g></svg>',
            $class, -$pad, -$len * .55, $len + $pad * 2, $len * 1.1, implode('', $lines), implode('', $frost)
        );
    }
}

if (!function_exists('xmas_star')) {
    /** Folded-paper 3D star: each point split into a light and a dark facet. */
    function xmas_star(string $light, string $dark, int $n = 5, string $class = ''): string
    {
        $R = 50; $r = 21; $p = [];
        for ($i = 0; $i < $n; $i++) {
            $a = deg2rad(-90 + $i * 360 / $n);
            $h = M_PI / $n;
            $tip = [cos($a) * $R, sin($a) * $R];
            $l = [cos($a - $h) * $r, sin($a - $h) * $r];
            $rr = [cos($a + $h) * $r, sin($a + $h) * $r];
            $p[] = sprintf('<polygon points="0,0 %.1f,%.1f %.1f,%.1f" fill="%s"/>', $tip[0], $tip[1], $l[0], $l[1], $light);
            $p[] = sprintf('<polygon points="0,0 %.1f,%.1f %.1f,%.1f" fill="%s"/>', $tip[0], $tip[1], $rr[0], $rr[1], $dark);
        }
        return '<svg class="' . $class . '" viewBox="-52 -52 104 104" aria-hidden="true">' . implode('', $p) . '</svg>';
    }
}

if (!function_exists('xmas_ornament')) {
    /** Glossy bauble. $tone: gold | red | silver */
    function xmas_ornament(string $tone, string $class = ''): string
    {
        $c = [
            'gold'   => ['#fff4c7', '#e8b84a', '#8a5a0c'],
            'red'    => ['#ff9a9a', '#d61f2c', '#6e0711'],
            'silver' => ['#ffffff', '#cfd8e3', '#6b7a8c'],
        ][$tone] ?? ['#fff4c7', '#e8b84a', '#8a5a0c'];
        $id = 'orn-' . $tone;
        return '<svg class="' . $class . '" viewBox="0 0 100 124" aria-hidden="true"><defs>'
            . '<radialGradient id="' . $id . '" cx="35%" cy="32%" r="75%"><stop offset="0" stop-color="' . $c[0] . '"/><stop offset=".45" stop-color="' . $c[1] . '"/><stop offset="1" stop-color="' . $c[2] . '"/></radialGradient>'
            . '<linearGradient id="cap-' . $tone . '" x1="0" x2="1"><stop offset="0" stop-color="#8a6a1c"/><stop offset=".5" stop-color="#f6dc8a"/><stop offset="1" stop-color="#8a6a1c"/></linearGradient></defs>'
            . '<circle cx="50" cy="8" r="6" fill="none" stroke="#d9b65a" stroke-width="2.5"/>'
            . '<rect x="38" y="13" width="24" height="14" rx="3" fill="url(#cap-' . $tone . ')"/>'
            . '<circle cx="50" cy="74" r="46" fill="url(#' . $id . ')"/>'
            . '<ellipse cx="34" cy="56" rx="11" ry="16" fill="#fff" opacity=".35" transform="rotate(30 34 56)"/>'
            . '<path d="M8 74 Q50 92 92 74" fill="none" stroke="#fff" stroke-opacity=".25" stroke-width="3"/>'
            . '</svg>';
    }
}

if (!function_exists('xmas_gift')) {
    /** Wrapped gift box (3/4 view) with ribbon and bow. */
    function xmas_gift(string $box, string $side, string $top, string $ribbon, string $ribbonDark, string $class = ''): string
    {
        return '<svg class="' . $class . '" viewBox="0 0 200 210" aria-hidden="true">'
            . '<ellipse cx="100" cy="200" rx="92" ry="9" fill="#000" opacity=".25"/>'
            . '<rect x="14" y="78" width="134" height="118" fill="' . $box . '"/>'
            . '<polygon points="148,78 186,58 186,176 148,196" fill="' . $side . '"/>'
            . '<polygon points="14,78 52,58 186,58 148,78" fill="' . $top . '"/>'
            // ribbon: front vertical + horizontal, top cross, side band
            . '<rect x="70" y="78" width="22" height="118" fill="' . $ribbon . '"/>'
            . '<rect x="14" y="126" width="134" height="20" fill="' . $ribbon . '"/>'
            . '<polygon points="148,126 186,106 186,124 148,146" fill="' . $ribbonDark . '"/>'
            . '<polygon points="70,78 108,58 130,58 92,78" fill="' . $ribbon . '"/>'
            // bow
            . '<path d="M100 66 C 70 30, 46 40, 60 62 C 66 70, 86 70, 100 66 Z" fill="' . $ribbon . '" stroke="' . $ribbonDark . '" stroke-width="2"/>'
            . '<path d="M100 66 C 128 28, 156 40, 142 62 C 136 70, 114 70, 100 66 Z" fill="' . $ribbon . '" stroke="' . $ribbonDark . '" stroke-width="2"/>'
            . '<path d="M96 68 L 80 96 L 90 92 L 94 102 Z" fill="' . $ribbonDark . '"/>'
            . '<path d="M104 68 L 122 94 L 111 91 L 107 101 Z" fill="' . $ribbonDark . '"/>'
            . '<ellipse cx="100" cy="66" rx="10" ry="8" fill="' . $ribbonDark . '"/>'
            // soft shine
            . '<rect x="14" y="78" width="134" height="118" fill="url(#giftShine)"/>'
            . '<defs><linearGradient id="giftShine" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff" stop-opacity=".18"/><stop offset=".5" stop-color="#fff" stop-opacity="0"/><stop offset="1" stop-color="#000" stop-opacity=".18"/></linearGradient></defs>'
            . '</svg>';
    }
}

if (!function_exists('xmas_coins')) {
    /** Stack of gold coins. */
    function xmas_coins(int $n = 6, string $class = ''): string
    {
        $out = '';
        for ($i = $n - 1; $i >= 0; $i--) {
            $y = 30 + $i * 14;
            $dx = ($i % 2 ? 3 : -2);
            $out .= sprintf('<rect x="%d" y="%d" width="100" height="14" fill="url(#coinSide)"/><ellipse cx="%d" cy="%d" rx="50" ry="14" fill="url(#coinTop)" stroke="#a6741a" stroke-width="1.5"/>', 10 + $dx, $y, 60 + $dx, $y);
        }
        return '<svg class="' . $class . '" viewBox="0 0 120 ' . (60 + $n * 14) . '" aria-hidden="true"><defs>'
            . '<linearGradient id="coinSide" x1="0" x2="1"><stop offset="0" stop-color="#9a6a12"/><stop offset=".5" stop-color="#f3c55a"/><stop offset="1" stop-color="#9a6a12"/></linearGradient>'
            . '<radialGradient id="coinTop" cx="40%" cy="35%" r="70%"><stop offset="0" stop-color="#fff2bf"/><stop offset=".6" stop-color="#f0c04e"/><stop offset="1" stop-color="#c28a1c"/></radialGradient></defs>'
            . '<ellipse cx="60" cy="' . (44 + $n * 14) . '" rx="58" ry="10" fill="#000" opacity=".25"/>'
            . $out
            . '<text x="60" y="35" text-anchor="middle" font-family="Georgia,serif" font-weight="700" font-size="16" fill="#a6741a">$</text>'
            . '</svg>';
    }
}

if (!function_exists('xmas_snowbank')) {
    function xmas_snowbank(string $class = ''): string
    {
        return '<svg class="' . $class . '" viewBox="0 0 1440 140" preserveAspectRatio="none" aria-hidden="true"><defs>'
            . '<linearGradient id="snowG" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#dbe7f0"/></linearGradient></defs>'
            . '<path d="M0 70 C 120 30 260 60 380 48 S 620 20 760 44 S 1020 70 1140 40 S 1340 30 1440 52 V140 H0 Z" fill="#e9f1f7" opacity=".55"/>'
            . '<path d="M0 92 C 160 58 300 84 460 70 S 760 46 900 72 S 1200 92 1300 70 S 1400 66 1440 74 V140 H0 Z" fill="url(#snowG)"/>'
            . '</svg>';
    }
}
