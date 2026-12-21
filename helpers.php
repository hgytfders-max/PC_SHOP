<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/images.php';

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function money($n): string { return number_format((float)$n, 0, '.', ' ') . ' ₽'; }

function catIcon(string $slug): string {
    return [
        'videokarty' => 'fa-gamepad', 'protsessory' => 'fa-microchip',
        'materinskie-platy' => 'fa-server', 'operativnaya-pamyat' => 'fa-memory',
        'nakopiteli' => 'fa-hard-drive', 'bloki-pitaniya' => 'fa-plug',
        'korpusa' => 'fa-computer', 'ohlazhdenie' => 'fa-fan',
    ][$slug] ?? 'fa-microchip';
}

function warrantyMonths(string $slug): int {
    return [
        'videokarty' => 36, 'protsessory' => 36, 'materinskie-platy' => 36,
        'operativnaya-pamyat' => 60, 'nakopiteli' => 60, 'bloki-pitaniya' => 120,
        'korpusa' => 24, 'ohlazhdenie' => 60,
    ][$slug] ?? 24;
}

function isRealImage(?string $url): bool {
    if (!$url || !preg_match('#^https?://#i', $url)) return false;
    return !preg_match('#placehold\.co|/img\.php|/image\.php#i', $url);
}

function imageUrl(array $p): string {
    $slug  = (string)($p['slug'] ?? '');
    $name  = (string)($p['name'] ?? 'Товар');
    $brand = (string)($p['brand'] ?? '');
    $cat   = (string)($p['category_slug'] ?? '');
    if (isRealImage($p['image'] ?? null)) return $p['image'];
    $url = '/image.php?slug=' . rawurlencode($slug) . '&name=' . rawurlencode($name)
         . '&brand=' . rawurlencode($brand) . '&cat=' . rawurlencode($cat);
    $paths = pcimg_paths(pcimg_key($slug, $name));
    if (is_file($paths['bin'])) $url .= '&v=' . filemtime($paths['bin']);
    return $url;
}

function fallbackUrl(array $p): string {
    return '/img.php?name=' . rawurlencode((string)($p['name'] ?? 'Товар'))
         . '&brand=' . rawurlencode((string)($p['brand'] ?? ''))
         . '&cat=' . rawurlencode((string)($p['category_slug'] ?? ''));
}

function smartImg(array $p, string $extraClass = '', string $loading = 'lazy'): string {
    return '<img class="simg ' . $extraClass . '" src="' . e(imageUrl($p)) . '"'
        . ' alt="' . e($p['name'] ?? 'Товар') . '" loading="' . $loading . '" decoding="async"'
        . ' data-fb="' . e(fallbackUrl($p)) . '">';
}

function productCard(array $p): string {
    $slug  = $p['slug'];
    $specs = json_decode($p['specifications'] ?? '{}', true) ?: [];
    $stock = (int)$p['stock'];
    $sale  = !empty($p['old_price']) ? round((1 - $p['price'] / $p['old_price']) * 100) : 0;

    $chips = '';
    $i = 0;
    foreach ($specs as $k => $v) {
        if ($i++ >= 2) break;
        $chips .= '<span class="spec-tag">' . e($k) . ': ' . e($v) . '</span>';
    }

    $desc = trim($p['description'] ?? '');
    $descHtml = $desc !== ''
        ? '<p class="product-desc">' . e(mb_substr($desc, 0, 90)) . (mb_strlen($desc) > 90 ? '…' : '') . '</p>'
        : '';

    $stockCls  = $stock <= 0 ? 'out' : ($stock <= 3 ? 'low' : '');
    $stockIcon = $stock <= 0 ? 'fa-circle-xmark' : ($stock <= 3 ? 'fa-triangle-exclamation' : 'fa-circle-check');
    $stockTxt  = $stock > 0 ? 'В наличии: ' . $stock . ' шт.' : 'Нет в наличии';

    $btn = $stock > 0
        ? '<button class="btn btn-primary btn-sm" onclick="Cart.add(' . (int)$p['id'] . ')"><i class="fa-solid fa-cart-plus"></i> В корзину</button>'
        : '<button class="btn btn-secondary btn-sm" disabled><i class="fa-solid fa-ban"></i> Нет</button>';

    $old = !empty($p['old_price']) ? '<span class="price-old">' . money($p['old_price']) . '</span>' : '';
    $badge = $sale > 0 ? '<span class="product-badge badge-sale"><i class="fa-solid fa-tag"></i> −' . $sale . '%</span>' : '';

    return '<div class="product-card">'
        . '<a class="product-image" href="/catalog/' . e($slug) . '">' . smartImg($p) . $badge . '</a>'
        . '<div class="product-info">'
        . '<span class="product-brand">' . e($p['brand'] ?? '') . '</span>'
        . '<h3 class="product-name"><a href="/catalog/' . e($slug) . '">' . e($p['name']) . '</a></h3>'
        . $descHtml
        . ($chips ? '<div class="product-specs">' . $chips . '</div>' : '')
        . '<div class="product-footer"><div class="product-price"><span class="price-current">' . money($p['price']) . '</span>' . $old . '</div>' . $btn . '</div>'
        . '<span class="product-stock ' . $stockCls . '"><i class="fa-solid ' . $stockIcon . '"></i> ' . $stockTxt . '</span>'
        . '</div></div>';
}