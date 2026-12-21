<?php
/**
 * Фото товаров: локальный кэш → Википедия → Викисклад → поиск → фирменный SVG.
 * Загрузка выполняется на сервере, поэтому CORS и блокировки в браузере не мешают.
 */

const PCIMG_ENABLE_REMOTE = true;   // false = только кэш и SVG (полностью офлайн)
const PCIMG_SIZE          = 800;    // ширина скачиваемого фото
const PCIMG_FAIL_TTL      = 1800;   // пауза перед повторной попыткой, сек
const PCIMG_TIMEOUT       = 6;      // таймаут одного запроса, сек

function pcimg_titles(): array {
    return [
        'rtx-4090' => 'GeForce 40 series', 'rtx-4070-ti' => 'GeForce 40 series',
        'rx-7900-xtx' => 'Radeon RX 7000 series',
        'i9-14900k' => 'Raptor Lake', 'i5-14600k' => 'Raptor Lake', 'ryzen-9-7950x' => 'Zen 4',
        'asus-z790-hero' => 'ATX', 'msi-b650-tomahawk' => 'Socket AM5',
        'kingston-32gb-ddr5' => 'DDR5 SDRAM', 'corsair-16gb-ddr4' => 'DDR4 SDRAM',
        'samsung-990-pro-2tb' => 'M.2', 'wd-sn850x-1tb' => 'Solid-state drive',
        'corsair-rm1000x' => 'Power supply unit (computer)', 'bequiet-850w' => 'Power supply unit (computer)',
        'nzxt-h7-flow' => 'Computer case', 'lianli-o11-evo' => 'Computer case',
        'noctua-nh-d15' => 'Heat sink', 'arctic-lf2-360' => 'Water cooling',
    ];
}

function pcimg_cat_titles(): array {
    return [
        'videokarty' => 'Video card', 'protsessory' => 'Central processing unit',
        'materinskie-platy' => 'Motherboard', 'operativnaya-pamyat' => 'Random-access memory',
        'nakopiteli' => 'Solid-state drive', 'bloki-pitaniya' => 'Power supply unit (computer)',
        'korpusa' => 'Computer case', 'ohlazhdenie' => 'Computer cooling',
    ];
}

function pcimg_dir(): string {
    $d = __DIR__ . '/../assets/img/cache';
    if (!is_dir($d)) @mkdir($d, 0775, true);
    return $d;
}

function pcimg_key(string $slug, string $name): string {
    $base = mb_strtolower($slug !== '' ? $slug : $name);
    $safe = trim((string)preg_replace('/[^a-z0-9]+/u', '-', $base), '-');
    if ($safe === '') $safe = 'item';
    return mb_substr($safe, 0, 60) . '-' . substr(sha1($base), 0, 8);
}

function pcimg_paths(string $key): array {
    $d = pcimg_dir();
    return ['bin' => "$d/$key.img", 'meta' => "$d/$key.json", 'fail' => "$d/$key.fail"];
}

function pcimg_cached(string $key): ?array {
    $p = pcimg_paths($key);
    if (is_file($p['bin']) && filesize($p['bin']) > 512) {
        $meta = is_file($p['meta']) ? json_decode((string)file_get_contents($p['meta']), true) : [];
        return [
            'file'   => $p['bin'],
            'mime'   => $meta['mime'] ?? 'image/jpeg',
            'source' => $meta['source'] ?? 'cache',
        ];
    }
    return null;
}

function pcimg_http_get(string $url): ?string {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS      => 4,
            CURLOPT_TIMEOUT        => PCIMG_TIMEOUT,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_ENCODING       => '',
            CURLOPT_USERAGENT      => 'PCShop/1.0 (educational project; local development)',
        ]);
        $data = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ($data !== false && $code >= 200 && $code < 300) ? (string)$data : null;
    }
    if (ini_get('allow_url_fopen')) {
        $ctx = stream_context_create([
            'http' => ['timeout' => PCIMG_TIMEOUT, 'user_agent' => 'PCShop/1.0 (educational project)', 'follow_location' => 1],
            'ssl'  => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);
        $d = @file_get_contents($url, false, $ctx);
        return $d === false ? null : (string)$d;
    }
    return null;
}

function pcimg_bad_name(string $s): bool {
    return (bool)preg_match('/logo|icon|flag|diagram|chart|schema|\.svg$/i', $s);
}

function pcimg_wiki_thumb(string $lang, string $title, bool $search = false): ?string {
    $base = "https://$lang.wikipedia.org/w/api.php?action=query&format=json&redirects=1&prop=pageimages&pithumbsize=" . PCIMG_SIZE;
    $url  = $search
        ? $base . '&generator=search&gsrlimit=1&gsrsearch=' . rawurlencode($title)
        : $base . '&titles=' . rawurlencode($title);
    $raw = pcimg_http_get($url);
    if (!$raw) return null;
    $j = json_decode($raw, true);
    $pages = $j['query']['pages'] ?? [];
    if (!is_array($pages)) return null;
    foreach ($pages as $p) {
        $src = $p['thumbnail']['source'] ?? null;
        if ($src && !pcimg_bad_name($src)) return $src;
    }
    return null;
}

function pcimg_commons_thumb(string $term): ?string {
    $url = 'https://commons.wikimedia.org/w/api.php?action=query&format=json&generator=search'
        . '&gsrnamespace=6&gsrlimit=5&gsrsearch=' . rawurlencode($term)
        . '&prop=imageinfo&iiprop=url|mime&iiurlwidth=' . PCIMG_SIZE;
    $raw = pcimg_http_get($url);
    if (!$raw) return null;
    $j = json_decode($raw, true);
    $pages = $j['query']['pages'] ?? [];
    if (!is_array($pages)) return null;
    foreach ($pages as $p) {
        $title = $p['title'] ?? '';
        $info  = $p['imageinfo'][0] ?? [];
        $mime  = $info['mime'] ?? '';
        $src   = $info['thumburl'] ?? $info['url'] ?? null;
        if (!$src || pcimg_bad_name($title) || pcimg_bad_name($src)) continue;
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) continue;
        return $src;
    }
    return null;
}

function pcimg_resolve(array $p, bool $force = false): array {
    $slug  = (string)($p['slug'] ?? '');
    $name  = (string)($p['name'] ?? '');
    $brand = (string)($p['brand'] ?? '');
    $cat   = (string)($p['category_slug'] ?? '');
    $key   = pcimg_key($slug, $name);
    $paths = pcimg_paths($key);
    $tried = [];

    $base = ['ok' => false, 'file' => null, 'mime' => 'image/svg+xml', 'source' => '',
             'cached' => false, 'reason' => '', 'bytes' => null, 'tried' => []];

    if (!$force && ($c = pcimg_cached($key))) {
        return array_merge($base, ['ok' => true, 'cached' => true,
            'file' => $c['file'], 'mime' => $c['mime'], 'source' => $c['source']]);
    }
    if (!$force && is_file($paths['fail']) && (time() - (int)file_get_contents($paths['fail'])) < PCIMG_FAIL_TTL) {
        return array_merge($base, ['reason' => 'повторная попытка отложена (нет источника)']);
    }
    if (!PCIMG_ENABLE_REMOTE) {
        return array_merge($base, ['reason' => 'включён офлайн-режим']);
    }

    $candidates = [];
    $titles = pcimg_titles();
    $cats   = pcimg_cat_titles();
    if (isset($titles[$slug])) $candidates[] = ['Википедия: ' . $titles[$slug], 'wiki', $titles[$slug]];
    if ($name !== '')          $candidates[] = ['Викисклад: ' . $name, 'commons', $name];
    if ($name !== '')          $candidates[] = ['Поиск: ' . $name, 'search', $name];
    if ($brand !== '' && $name !== '' && mb_stripos($name, $brand) === false)
        $candidates[] = ['Викисклад: ' . $brand . ' ' . $name, 'commons', $brand . ' ' . $name];
    if (isset($cats[$cat]))    $candidates[] = ['Категория: ' . $cats[$cat], 'wiki', $cats[$cat]];

    foreach ($candidates as [$label, $kind, $term]) {
        $tried[] = $label;
        $url = $kind === 'commons' ? pcimg_commons_thumb($term)
            : ($kind === 'search' ? pcimg_wiki_thumb('en', $term, true) : pcimg_wiki_thumb('en', $term));
        if (!$url) continue;

        $bytes = pcimg_http_get($url);
        if (!$bytes || strlen($bytes) < 1024) continue;
        $info = @getimagesizefromstring($bytes);
        if (!$info || empty($info['mime'])) continue;
        if (!in_array($info['mime'], ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true)) continue;

        $written = @file_put_contents($paths['bin'], $bytes);
        @file_put_contents($paths['meta'], json_encode(
            ['mime' => $info['mime'], 'source' => $label, 'url' => $url, 'ts' => time()],
            JSON_UNESCAPED_UNICODE
        ));
        @unlink($paths['fail']);

        return array_merge($base, [
            'ok' => true, 'mime' => $info['mime'], 'source' => $label, 'tried' => $tried,
            'file' => $written !== false ? $paths['bin'] : null,
            'bytes' => $bytes,
            'reason' => $written === false ? 'кэш недоступен для записи, фото отдано напрямую' : '',
        ]);
    }

    @file_put_contents($paths['fail'], (string)time());
    return array_merge($base, ['reason' => 'ни один источник не дал фото', 'tried' => $tried]);
}

function pcimg_svg(string $name, string $brand = '', string $cat = ''): string {
    $name  = mb_substr(trim($name), 0, 80);
    $brand = mb_substr(trim($brand), 0, 30);

    $palette = [
        'videokarty' => ['#667eea', '#8b5cf6'], 'protsessory' => ['#4299e1', '#63b3ed'],
        'materinskie-platy' => ['#ecc94b', '#f6e05e'], 'operativnaya-pamyat' => ['#48bb78', '#68d391'],
        'nakopiteli' => ['#9f7aea', '#b794f4'], 'bloki-pitaniya' => ['#ed8936', '#f6ad55'],
        'korpusa' => ['#a78bfa', '#764ba2'], 'ohlazhdenie' => ['#38b2ac', '#4fd1c5'],
    ];
    [$c1, $c2] = $palette[$cat] ?? ['#667eea', '#764ba2'];

    $icons = [
        'videokarty' => '<rect x="4" y="16" width="52" height="30" rx="3"/><circle cx="20" cy="31" r="8"/><circle cx="20" cy="31" r="2"/><circle cx="42" cy="31" r="8"/><circle cx="42" cy="31" r="2"/><path d="M12 46v6M20 46v6M28 46v6M36 46v6M44 46v6M4 16v30"/>',
        'protsessory' => '<rect x="14" y="14" width="36" height="36" rx="4"/><rect x="24" y="24" width="16" height="16" rx="2"/><path d="M22 14V6M32 14V6M42 14V6M22 58v-8M32 58v-8M42 58v-8M14 22H6M14 32H6M14 42H6M58 22h-8M58 32h-8M58 42h-8"/>',
        'materinskie-platy' => '<rect x="8" y="8" width="48" height="48" rx="3"/><rect x="14" y="14" width="14" height="14" rx="2"/><path d="M36 14h14M36 20h14M36 26h10"/><rect x="14" y="36" width="24" height="4"/><rect x="14" y="44" width="24" height="4"/><circle cx="46" cy="44" r="5"/>',
        'operativnaya-pamyat' => '<rect x="6" y="18" width="52" height="20" rx="2"/><path d="M12 38v6M20 38v6M28 38v6M36 38v6M44 38v6M52 38v6"/><rect x="12" y="23" width="8" height="10"/><rect x="24" y="23" width="8" height="10"/><rect x="36" y="23" width="8" height="10"/><rect x="48" y="23" width="6" height="10"/>',
        'nakopiteli' => '<rect x="10" y="14" width="44" height="36" rx="4"/><rect x="16" y="20" width="20" height="12" rx="2"/><path d="M16 40h32M16 44h20"/><circle cx="46" cy="24" r="3"/>',
        'bloki-pitaniya' => '<rect x="6" y="12" width="52" height="40" rx="4"/><circle cx="26" cy="32" r="13"/><path d="M26 19c6 4 6 9 0 13M26 45c-6-4-6-9 0-13"/><rect x="44" y="20" width="8" height="6"/><path d="M44 34h8M44 40h8"/>',
        'korpusa' => '<rect x="16" y="6" width="32" height="52" rx="4"/><path d="M22 14h20M22 20h20"/><circle cx="32" cy="42" r="7"/><path d="M32 35v-4"/>',
        'ohlazhdenie' => '<circle cx="32" cy="32" r="22"/><circle cx="32" cy="32" r="5"/><path d="M32 27c-2-8 2-14 8-16 2 6-1 12-8 16ZM37 32c8-2 14 2 16 8-6 2-12-1-16-8ZM32 37c2 8-2 14-8 16-2-6 1-12 8-16ZM27 32c-8 2-14-2-16-8 6-2 12 1 16 8Z"/>',
    ];
    $icon = $icons[$cat] ?? $icons['protsessory'];

    $words = preg_split('/\s+/u', $name) ?: [];
    $lines = []; $cur = '';
    foreach ($words as $w) {
        if (mb_strlen(trim($cur . ' ' . $w)) > 22 && $cur !== '') { $lines[] = $cur; $cur = $w; }
        else $cur = trim($cur . ' ' . $w);
    }
    if ($cur !== '') $lines[] = $cur;
    if (!$lines) $lines = ['Товар'];
    if (count($lines) > 2) { $lines = array_slice($lines, 0, 2); $lines[1] = mb_substr($lines[1], 0, 20) . '…'; }

    $y = count($lines) === 1 ? 336 : 318;
    $nameSvg = '';
    foreach ($lines as $ln) {
        $nameSvg .= '<text x="300" y="' . $y . '" text-anchor="middle" font-family="Segoe UI, Arial, sans-serif" font-size="26" font-weight="700" fill="#ffffff">' . htmlspecialchars($ln, ENT_QUOTES, 'UTF-8') . '</text>';
        $y += 32;
    }
    $brandSvg = $brand !== ''
        ? '<text x="300" y="282" text-anchor="middle" font-family="Segoe UI, Arial, sans-serif" font-size="14" font-weight="600" letter-spacing="4" fill="' . $c2 . '">' . htmlspecialchars(mb_strtoupper($brand), ENT_QUOTES, 'UTF-8') . '</text>'
        : '';

    return '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="450" viewBox="0 0 600 450">'
        . '<defs>'
        . '<linearGradient id="bg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#12122b"/><stop offset="1" stop-color="#1a1a2e"/></linearGradient>'
        . '<pattern id="g" width="30" height="30" patternUnits="userSpaceOnUse"><path d="M30 0H0V30" fill="none" stroke="rgba(255,255,255,0.05)"/></pattern>'
        . '<filter id="b" x="-50%" y="-50%" width="200%" height="200%"><feGaussianBlur stdDeviation="60"/></filter>'
        . '</defs>'
        . '<rect width="600" height="450" fill="url(#bg)"/>'
        . '<circle cx="300" cy="150" r="190" fill="' . $c1 . '" opacity="0.16" filter="url(#b)"/>'
        . '<rect width="600" height="450" fill="url(#g)"/>'
        . '<g transform="translate(300,168) scale(2.6) translate(-32,-32)" fill="none" stroke="' . $c1 . '" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" opacity="0.95">' . $icon . '</g>'
        . $brandSvg . $nameSvg
        . '<text x="566" y="424" text-anchor="end" font-family="Segoe UI, Arial, sans-serif" font-size="13" font-weight="700" letter-spacing="3" fill="rgba(255,255,255,0.35)">PC SHOP</text>'
        . '</svg>';
}