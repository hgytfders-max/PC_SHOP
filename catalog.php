<?php
require __DIR__ . '/includes/helpers.php';

$categorySlug = $_GET['category'] ?? null;
$sortBy = $_GET['sort'] ?? 'newest';
$search = trim($_GET['q'] ?? '');

$where = []; $params = [];
if ($categorySlug) { $where[] = "c.slug = ?"; $params[] = $categorySlug; }
if ($search !== '') { $where[] = "(p.name LIKE ? OR p.description LIKE ? OR p.brand LIKE ?)"; array_push($params, "%$search%", "%$search%", "%$search%"); }
$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$order = ['price_asc' => 'ORDER BY p.price ASC', 'price_desc' => 'ORDER BY p.price DESC', 'name' => 'ORDER BY p.name ASC', 'popular' => 'ORDER BY p.stock DESC'][$sortBy] ?? 'ORDER BY p.created_at DESC';

$stmt = $pdo->prepare("SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p JOIN categories c ON p.category_id = c.id $whereSQL $order");
$stmt->execute($params);
$products = $stmt->fetchAll();
$categories = $pdo->query("SELECT * FROM categories ORDER BY id")->fetchAll();

$currentCategory = null;
if ($categorySlug) {
    $s = $pdo->prepare("SELECT name FROM categories WHERE slug = ?");
    $s->execute([$categorySlug]);
    $currentCategory = $s->fetch();
}
$pageTitle = ($currentCategory ? $currentCategory['name'] . ' — ' : '') . 'Каталог — PC Shop';
$active = 'catalog';
include __DIR__ . '/includes/header.php';
?>
<div class="container" style="padding-top:40px;">
    <h1 class="section-title">
        <i class="fa-solid <?= $currentCategory ? catIcon($categorySlug) : 'fa-boxes-stacked' ?>"></i>
        <?= $currentCategory ? e($currentCategory['name']) : 'Каталог товаров' ?>
    </h1>
    <p class="section-subtitle">Найдено товаров: <?= count($products) ?><?= $search !== '' ? ' по запросу «' . e($search) . '»' : '' ?></p>

    <div class="filters-bar">
        <div class="filter-group">
            <label><i class="fa-solid fa-filter"></i> Категория:</label>
            <select onchange="location.href='/catalog?category='+this.value+'&sort=<?= e($sortBy) ?>&q=<?= urlencode($search) ?>'">
                <option value="">Все категории</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?= e($cat['slug']) ?>" <?= $categorySlug === $cat['slug'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-group">
            <label><i class="fa-solid fa-arrow-down-wide-short"></i> Сортировка:</label>
            <select onchange="location.href='/catalog?category=<?= e($categorySlug ?? '') ?>&sort='+this.value+'&q=<?= urlencode($search) ?>'">
                <option value="newest" <?= $sortBy === 'newest' ? 'selected' : '' ?>>Новинки</option>
                <option value="price_asc" <?= $sortBy === 'price_asc' ? 'selected' : '' ?>>Сначала дешёвые</option>
                <option value="price_desc" <?= $sortBy === 'price_desc' ? 'selected' : '' ?>>Сначала дорогие</option>
                <option value="name" <?= $sortBy === 'name' ? 'selected' : '' ?>>По названию</option>
                <option value="popular" <?= $sortBy === 'popular' ? 'selected' : '' ?>>По наличию</option>
            </select>
        </div>
        <form style="display:flex;gap:8px;flex:1;max-width:320px;" onsubmit="event.preventDefault();location.href='/catalog?category=<?= e($categorySlug ?? '') ?>&sort=<?= e($sortBy) ?>&q='+encodeURIComponent(this.querySelector('input').value);">
            <input type="text" placeholder="Поиск по названию, бренду…" value="<?= e($search) ?>" style="flex:1;">
            <button type="submit" class="btn btn-primary btn-sm" aria-label="Найти"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
    </div>

    <?php if (!$products): ?>
    <div class="empty-state">
        <div class="empty-state-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
        <h3>Товары не найдены</h3>
        <p>Попробуйте изменить параметры поиска</p>
        <a href="/catalog" class="btn btn-primary"><i class="fa-solid fa-rotate-left"></i> Показать все товары</a>
    </div>
    <?php else: ?>
    <div class="products-grid"><?php foreach ($products as $p) echo productCard($p); ?></div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>