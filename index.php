<?php
require __DIR__ . '/includes/helpers.php';
$featured = $pdo->query("SELECT p.*, c.slug AS category_slug FROM products p JOIN categories c ON p.category_id = c.id WHERE p.is_featured = 1 ORDER BY p.created_at DESC LIMIT 8")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories ORDER BY id")->fetchAll();
$pageTitle = 'PC Shop — интернет-магазин комплектующих для ПК';
$active = 'home';
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container">
        <span class="hero-pill"><i class="fa-solid fa-bolt"></i> Сборка ПК без компромиссов</span>
        <h1 class="hero-title">Собери свой идеальный ПК</h1>
        <p class="hero-subtitle">Видеокарты, процессоры, память и всё для сборки компьютера мечты. Оригинальные комплектующие от мировых брендов с гарантией до 10 лет.</p>
        <div class="hero-buttons">
            <a href="/catalog" class="btn btn-primary btn-lg"><i class="fa-solid fa-cart-shopping"></i> Перейти в каталог</a>
            <a href="#featured" class="btn btn-secondary btn-lg"><i class="fa-solid fa-star"></i> Хиты продаж</a>
        </div>
    </div>
</section>

<section class="container">
    <div class="values-strip">
        <a href="/delivery" class="value-item"><div class="icon-tile"><i class="fa-solid fa-truck-fast"></i></div><div><b>Быстрая доставка</b><span>По Москве — уже завтра, по России от 2 дней</span></div></a>
        <a href="/warranty" class="value-item"><div class="icon-tile"><i class="fa-solid fa-shield-halved"></i></div><div><b>Гарантия до 10 лет</b><span>Официальная гарантия производителя</span></div></a>
        <a href="/payment" class="value-item"><div class="icon-tile"><i class="fa-solid fa-credit-card"></i></div><div><b>Удобная оплата</b><span>Картой, наличными или по СБП при получении</span></div></a>
        <a href="/about#contacts" class="value-item"><div class="icon-tile"><i class="fa-solid fa-headset"></i></div><div><b>Поддержка 24/7</b><span>Поможем подобрать совместимые детали</span></div></a>
    </div>
</section>

<section class="container">
    <h2 class="section-title"><i class="fa-solid fa-layer-group"></i>Категории</h2>
    <p class="section-subtitle">Выберите нужную категорию комплектующих</p>
    <div class="categories-grid">
        <?php foreach ($categories as $cat): ?>
        <a href="/catalog?category=<?= e($cat['slug']) ?>" class="category-card">
            <span class="category-icon"><i class="fa-solid <?= catIcon($cat['slug']) ?>"></i></span>
            <span class="category-name"><?= e($cat['name']) ?></span>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="container">
    <div class="promo-band">
        <div class="txt">
            <i class="fa-solid fa-truck-fast"></i>
            <div><b>Бесплатная доставка от 50 000 ₽</b><span>Курьером по Москве и Московской области</span></div>
        </div>
        <a href="/delivery" class="btn btn-success"><i class="fa-solid fa-calculator"></i> Рассчитать доставку</a>
    </div>
</section>

<section class="container" id="featured">
    <h2 class="section-title"><i class="fa-solid fa-star"></i>Хиты продаж</h2>
    <p class="section-subtitle">Самые популярные товары нашего магазина</p>
    <div class="products-grid">
        <?php foreach ($featured as $p) echo productCard($p); ?>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>