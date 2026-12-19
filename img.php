<?php
/** Фирменная SVG-карточка товара (гарантированный фолбэк). */
require __DIR__ . '/includes/images.php';

header('Content-Type: image/svg+xml; charset=utf-8');
header('Cache-Control: public, max-age=86400');
echo pcimg_svg(
    trim($_GET['name'] ?? 'Товар'),
    trim($_GET['brand'] ?? ''),
    trim($_GET['cat'] ?? '')
);