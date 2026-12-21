<?php
require_once __DIR__ . '/helpers.php';
$active = $active ?? '';
$infoPages = ['delivery', 'payment', 'warranty', 'about'];
$isInfo = in_array($active, $infoPages, true);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? 'PC Shop — комплектующие для ПК') ?></title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect x='12' y='12' width='40' height='40' rx='8' fill='%23667eea'/%3E%3Crect x='24' y='24' width='16' height='16' rx='3' fill='%230f0f23'/%3E%3C/svg%3E">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
      onerror="this.onerror=null;this.href='https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css'">
<link rel="stylesheet" href="/assets/css/style.css?v=7">
</head>
<body>

<nav class="navbar" id="navbar">
    <a href="/" class="logo">
        <div class="logo-icon"><i class="fa-solid fa-microchip"></i></div>
        <span class="logo-text">PC Shop</span>
    </a>

    <button class="nav-toggle" id="nav-toggle" type="button" aria-label="Меню" aria-expanded="false" aria-controls="nav-links">
        <i class="fa-solid fa-bars"></i>
    </button>

    <div class="nav-links" id="nav-links">
        <a href="/" class="<?= $active === 'home' ? 'active' : '' ?>" <?= $active === 'home' ? 'aria-current="page"' : '' ?>>
            <i class="fa-solid fa-house"></i> Главная
        </a>
        <a href="/catalog" class="<?= $active === 'catalog' ? 'active' : '' ?>" <?= $active === 'catalog' ? 'aria-current="page"' : '' ?>>
            <i class="fa-solid fa-boxes-stacked"></i> Каталог
        </a>

        <div class="nav-drop <?= $isInfo ? 'active' : '' ?>" id="nav-drop" data-open="false">
            <button type="button" class="nav-drop-btn" id="nav-drop-btn"
                    aria-haspopup="true" aria-expanded="false" aria-controls="nav-drop-menu">
                <i class="fa-solid fa-circle-info"></i> Покупателям
                <i class="fa-solid fa-chevron-down chev"></i>
            </button>
            <div class="nav-drop-menu" id="nav-drop-menu" role="menu" aria-labelledby="nav-drop-btn">
                <a role="menuitem" href="/delivery" class="<?= $active === 'delivery' ? 'active' : '' ?>"><i class="fa-solid fa-truck-fast"></i> Доставка</a>
                <a role="menuitem" href="/payment" class="<?= $active === 'payment' ? 'active' : '' ?>"><i class="fa-solid fa-credit-card"></i> Оплата</a>
                <a role="menuitem" href="/warranty" class="<?= $active === 'warranty' ? 'active' : '' ?>"><i class="fa-solid fa-shield-halved"></i> Гарантия</a>
                <a role="menuitem" href="/about" class="<?= $active === 'about' ? 'active' : '' ?>"><i class="fa-solid fa-building"></i> О компании</a>
            </div>
        </div>

        <a href="/cart" class="nav-cart <?= $active === 'cart' ? 'active' : '' ?>">
            <i class="fa-solid fa-cart-shopping"></i> Корзина
            <span class="cart-badge" id="cart-badge" style="display:none;">0</span>
        </a>

        <div class="nav-user" id="nav-user"></div>
    </div>
</nav>

<script>
/* Навигация автономна: не зависит от app.js, кэша и ошибок в других скриптах */
(function () {
    var navbar = document.getElementById('navbar');
    var toggle = document.getElementById('nav-toggle');
    var links  = document.getElementById('nav-links');
    var drop   = document.getElementById('nav-drop');
    var btn    = document.getElementById('nav-drop-btn');
    var menu   = document.getElementById('nav-drop-menu');
    if (!drop || !btn || !menu) return;

    var mq = window.matchMedia('(max-width: 768px)');
    var pinned = false, hoverTimer = null;

    function setOpen(v) {
        drop.setAttribute('data-open', v ? 'true' : 'false');
        btn.setAttribute('aria-expanded', v ? 'true' : 'false');
    }
    function isOpen() { return drop.getAttribute('data-open') === 'true'; }
    function closeAll() { pinned = false; clearTimeout(hoverTimer); setOpen(false); }

    btn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var next = !isOpen();
        setOpen(next);
        pinned = next;
    });

    btn.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowDown' || e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            setOpen(true); pinned = true;
            var first = menu.querySelector('a');
            if (first) first.focus();
        }
    });

    menu.addEventListener('keydown', function (e) {
        var items = Array.prototype.slice.call(menu.querySelectorAll('a'));
        var i = items.indexOf(document.activeElement);
        if (e.key === 'ArrowDown') { e.preventDefault(); (items[i + 1] || items[0]).focus(); }
        else if (e.key === 'ArrowUp') { e.preventDefault(); (items[i - 1] || items[items.length - 1]).focus(); }
        else if (e.key === 'Escape') { e.preventDefault(); closeAll(); btn.focus(); }
        else if (e.key === 'Tab' && i === items.length - 1) { closeAll(); }
    });

    drop.addEventListener('mouseenter', function () {
        if (mq.matches) return;
        clearTimeout(hoverTimer);
        setOpen(true);
    });
    drop.addEventListener('mouseleave', function () {
        if (mq.matches || pinned) return;
        hoverTimer = setTimeout(function () { setOpen(false); }, 180);
    });

    document.addEventListener('click', function (e) {
        if (!drop.contains(e.target)) closeAll();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && isOpen()) { closeAll(); btn.focus(); }
    });

    Array.prototype.forEach.call(menu.querySelectorAll('a'), function (a) {
        a.addEventListener('click', function () { closeAll(); });
    });

    function applyMode() {
        pinned = false;
        clearTimeout(hoverTimer);
        setOpen(mq.matches);
    }
    if (mq.addEventListener) mq.addEventListener('change', applyMode);
    else if (mq.addListener) mq.addListener(applyMode);
    applyMode();

    if (toggle && links) {
        toggle.addEventListener('click', function (e) {
            e.stopPropagation();
            var open = links.classList.toggle('active');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.innerHTML = '<i class="fa-solid ' + (open ? 'fa-xmark' : 'fa-bars') + '"></i>';
        });
        Array.prototype.forEach.call(links.querySelectorAll('a'), function (a) {
            a.addEventListener('click', function () {
                links.classList.remove('active');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.innerHTML = '<i class="fa-solid fa-bars"></i>';
            });
        });
        document.addEventListener('click', function (e) {
            if (navbar && !navbar.contains(e.target) && links.classList.contains('active')) {
                links.classList.remove('active');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.innerHTML = '<i class="fa-solid fa-bars"></i>';
            }
        });
    }

    function onScroll() {
        if (navbar) navbar.classList.toggle('scrolled', window.scrollY > 50);
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
})();
</script>

<main class="main-content">