<?php
/** Единая точка выдачи фото товара: кэш → источники → SVG. Всегда отдаёт валидную картинку. */
require __DIR__ . '/includes/images.php';

$p = [
    'slug'          => trim($_GET['slug'] ?? ''),
    'name'          => trim($_GET['name'] ?? 'Товар'),
    'brand'         => trim($_GET['brand'] ?? ''),
    'category_slug' => trim($_GET['cat'] ?? ''),
];

$force = isset($_GET['refresh']);
$r = pcimg_resolve($p, $force);

if (isset($_GET['debug'])) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'ok' => $r['ok'], 'cached' => $r['cached'], 'source' => $r['source'],
        'mime' => $r['mime'], 'reason' => $r['reason'], 'tried' => $r['tried'],
        'cache_dir' => pcimg_dir(),
        'cache_dir_writable' => is_writable(pcimg_dir()),
        'curl' => function_exists('curl_init'),
        'allow_url_fopen' => (bool)ini_get('allow_url_fopen'),
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

if ($r['ok']) {
    header('Content-Type: ' . $r['mime']);
    header('Cache-Control: public, max-age=604800');
    if (!empty($r['file']) && is_file($r['file'])) {
        header('Content-Length: ' . filesize($r['file']));
        readfile($r['file']);
    } else {
        echo $r['bytes'] ?? '';
    }
    exit;
}

header('Content-Type: image/svg+xml; charset=utf-8');
header('Cache-Control: no-store, max-age=0');
echo pcimg_svg($p['name'], $p['brand'], $p['category_slug']);