<?php
require __DIR__ . '/includes/helpers.php';
$slug = $_GET['slug'] ?? '';
if (!$slug) { header('Location: /catalog'); exit; }
$stmt = $pdo->prepare("SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p JOIN categories c ON p.category_id = c.id WHERE p.slug = ?");
$stmt->execute([$slug]);
$product = $stmt->fetch();
if (!$product) { header('Location: /catalog'); exit; }
$specs = json_decode($product['specifications'] ?? '{}', true) ?: [];
$stmt = $pdo->prepare("SELECT p.*, c.slug AS category_slug FROM products p JOIN categories c ON p.category_id = c.id WHERE p.category_id = ? AND p.id != ? ORDER BY RAND() LIMIT 4");
$stmt->execute([$product['category_id'], $product['id']]);
$related = $stmt->fetchAll();
$wMonths = warrantyMonths($product['category_slug']);
$pageTitle = $product['name'] . ' — PC Shop';
$active = 'catalog';
include __DIR__ . '/includes/header.php';
?>
<div class="container" style="padding-top:32px;">
    <div class="breadcrumbs">
        <a href="/">Главная</a><i class="fa-solid fa-chevron-right"></i>
        <a href="/catalog">Каталог</a><i class="fa-solid fa-chevron-right"></i>
        <a href="/catalog?category=<?= e($product['category_slug']) ?>"><?= e($product['category_name']) ?></a><i class="fa-solid fa-chevron-right"></i>
        <span><?= e($product['name']) ?></span>
    </div>

    <div class="product-detail">
        <div class="product-detail-image"><?= smartImg($product, '', 'eager') ?></div>
        <div class="product-detail-info">
            <span class="product-detail-brand"><?= e($product['brand']) ?></span>
            <h1><?= e($product['name']) ?></h1>
            <div class="product-detail-price">
                <?= money($product['price']) ?>
                <?php if ($product['old_price']): ?><span class="old"><?= money($product['old_price']) ?></span><?php endif; ?>
            </div>
            <p class="product-detail-desc"><?= nl2br(e($product['description'])) ?></p>

            <?php if ($specs): ?>
            <div class="product-detail-specs">
                <h3><i class="fa-solid fa-list-check" style="color:var(--primary);margin-right:8px;"></i>Характеристики</h3>
                <table class="specs-table">
                    <?php foreach ($specs as $k => $v): ?>
                    <tr><td><?= e($k) ?></td><td><?= e($v) ?></td></tr>
                    <?php endforeach; ?>
                </table>
            </div>
            <?php endif; ?>

            <span class="product-stock <?= $product['stock'] <= 0 ? 'out' : ($product['stock'] <= 3 ? 'low' : '') ?>" style="display:inline-flex;margin-bottom:20px;font-size:14px;">
                <i class="fa-solid <?= $product['stock'] > 0 ? 'fa-circle-check' : 'fa-circle-xmark' ?>"></i>
                <?= $product['stock'] > 0 ? 'В наличии: ' . (int)$product['stock'] . ' шт.' : 'Нет в наличии' ?>
            </span>

            <div class="quantity-selector">
                <button class="quantity-btn" onclick="changeQty(-1)" aria-label="Уменьшить"><i class="fa-solid fa-minus"></i></button>
                <input type="number" class="quantity-input" id="quantity" value="1" min="1" max="<?= max(1, (int)$product['stock']) ?>">
                <button class="quantity-btn" onclick="changeQty(1)" aria-label="Увеличить"><i class="fa-solid fa-plus"></i></button>
            </div>

            <div style="display:flex;gap:12px;flex-wrap:wrap;">
                <button class="btn btn-primary btn-lg" onclick="addToCart()" <?= $product['stock'] <= 0 ? 'disabled' : '' ?>>
                    <i class="fa-solid fa-cart-plus"></i> Добавить в корзину
                </button>
                <a href="/catalog" class="btn btn-secondary btn-lg"><i class="fa-solid fa-arrow-left"></i> В каталог</a>
            </div>

            <div class="info-chips">
                <a href="/delivery" class="chip"><i class="fa-solid fa-truck-fast"></i> Доставка 1–2 дня</a>
                <a href="/warranty" class="chip"><i class="fa-solid fa-shield-halved"></i> Гарантия <?= $wMonths ?> мес.</a>
                <a href="/payment" class="chip"><i class="fa-solid fa-credit-card"></i> Оплата при получении</a>
            </div>
        </div>
    </div>

    <?php if ($related): ?>
    <section style="margin-top:40px;">
        <h2 class="section-title"><i class="fa-solid fa-layer-group"></i>Похожие товары</h2>
        <div class="products-grid"><?php foreach ($related as $p) echo productCard($p); ?></div>
    </section>
    <?php endif; ?>
</div>
<?php
$pageScript = <<<JS
const PRODUCT_ID = {$product['id']};
const MAX_STOCK = {$product['stock']};
function changeQty(d) {
    const i = document.getElementById('quantity');
    let v = parseInt(i.value || '1', 10) + d;
    v = Math.max(1, Math.min(Math.max(1, MAX_STOCK), v));
    i.value = v;
}
function addToCart() { Cart.add(PRODUCT_ID, parseInt(document.getElementById('quantity').value || '1', 10)); }
JS;
include __DIR__ . '/includes/footer.php';
?>