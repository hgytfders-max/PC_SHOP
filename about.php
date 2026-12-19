<?php
require __DIR__ . '/includes/helpers.php';
$pageTitle = 'О компании — PC Shop';
$active = 'about';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <div class="icon-tile"><i class="fa-solid fa-building"></i></div>
        <h1>О компании PC Shop</h1>
        <p>Мы помогаем собирать компьютеры мечты с 2019 года: от первого игрового ПК до рабочих станций для рендера и нейросетей.</p>
    </div>
</section>

<div class="container">
    <div class="stats-big">
        <div class="stat-big"><b data-count="15000" data-suffix="+">0</b><span>Довольных клиентов</span></div>
        <div class="stat-big"><b data-count="4.9" data-decimals="1">0</b><span>Средняя оценка магазина</span></div>
        <div class="stat-big"><b data-count="8">0</b><span>Категорий комплектующих</span></div>
        <div class="stat-big"><b data-count="24" data-suffix="/7">0</b><span>Поддержка покупателей</span></div>
    </div>

    <h2 class="section-title"><i class="fa-solid fa-heart"></i>Наши принципы</h2>
    <p class="section-subtitle">Почему нам доверяют сборку</p>
    <div class="info-grid">
        <div class="info-card"><div class="icon-tile"><i class="fa-solid fa-certificate"></i></div><h3>Только оригинал</h3><p>Работаем напрямую с дистрибьюторами. Каждая позиция — с официальной гарантией производителя и проверкой серийных номеров.</p></div>
        <div class="info-card"><div class="icon-tile"><i class="fa-solid fa-user-gear"></i></div><h3>Экспертиза</h3><p>Наши консультанты — сборщики со стажем. Проверим совместимость процессора, платы и памяти до отправки заказа.</p></div>
        <div class="info-card"><div class="icon-tile"><i class="fa-solid fa-tags"></i></div><h3>Честные цены</h3><p>Никаких «зачёркнутых» цен из воздуха: скидки только на реальные акции. Цена одинакова при любом способе оплаты.</p></div>
        <div class="info-card"><div class="icon-tile"><i class="fa-solid fa-handshake"></i></div><h3>Поддержка после покупки</h3><p>Поможем с диагностикой, оформим гарантийный случай и сопроводим ремонт до конца — вы не остаётесь один на один с проблемой.</p></div>
    </div>

    <h2 class="section-title"><i class="fa-solid fa-timeline"></i>История</h2>
    <p class="section-subtitle">Как мы росли</p>
    <div class="timeline">
        <div class="tl-item"><span class="year">2019</span><h3>Первый пункт выдачи</h3><p>Начали с небольшой комнаты в Москве и 40 позиций на полках. Первый месяц — 27 заказов и очередь за советом по сборке.</p></div>
        <div class="tl-item"><span class="year">2021</span><h3>Собственный склад</h3><p>Открыли склад с антистатической зоной хранения и запустили доставку по всей России через СДЭК.</p></div>
        <div class="tl-item"><span class="year">2023</span><h3>10 000-й заказ</h3><p>Отпраздновали юбилейный заказ сборкой на RTX 4090 и вышли на 8 категорий комплектующих.</p></div>
        <div class="tl-item"><span class="year">2026</span><h3>Новая онлайн-платформа</h3><p>Запустили этот сайт: личный кабинет, онлайн-заказы, проверка гарантии и умный каталог — всё в одном месте.</p></div>
    </div>

    <h2 class="section-title"><i class="fa-solid fa-code"></i>О проекте</h2>
    <p class="section-subtitle">Курсовая работа: интернет-магазин на собственном стеке</p>
    <div class="form-card" style="max-width:100%;">
        <p style="color:var(--text-secondary);font-size:15px;">Сайт разработан как курсовой проект. Модуль авторизации — собственная библиотека с REST API, хэшированием Bcrypt с индивидуальной солью и UUID v4. Фотографии товаров скачиваются сервером через открытый API Википедии и Викисклада и кэшируются локально.</p>
        <div class="tech-chips">
            <span class="tech-chip"><i class="fa-brands fa-php"></i> PHP 8.2</span>
            <span class="tech-chip"><i class="fa-solid fa-database"></i> MySQL 8</span>
            <span class="tech-chip"><i class="fa-solid fa-plug"></i> REST API</span>
            <span class="tech-chip"><i class="fa-solid fa-lock"></i> Bcrypt + Salt</span>
            <span class="tech-chip"><i class="fa-solid fa-fingerprint"></i> UUID v4</span>
            <span class="tech-chip"><i class="fa-brands fa-js"></i> Vanilla JS</span>
        </div>
        <a href="https://github.com/hgytfders-max/AuthWithSalt-Qwen-" target="_blank" rel="noopener" class="btn btn-secondary"><i class="fa-brands fa-github"></i> Репозиторий модуля авторизации</a>
    </div>

    <div style="height:56px;"></div>

    <h2 class="section-title" id="contacts"><i class="fa-solid fa-address-book"></i>Контакты</h2>
    <p class="section-subtitle">Мы на связи каждый день с 9:00 до 21:00</p>
    <div class="contact-grid">
        <div class="contact-card"><div class="icon-tile"><i class="fa-solid fa-location-dot"></i></div><b>Адрес</b><span>Москва, ул. Цифровая, 12<br>пункт выдачи при магазине</span></div>
        <div class="contact-card"><div class="icon-tile"><i class="fa-solid fa-phone"></i></div><b>Телефон</b><a href="tel:+79991234567">+7 (999) 123-45-67</a></div>
        <div class="contact-card"><div class="icon-tile"><i class="fa-solid fa-envelope"></i></div><b>Email</b><a href="mailto:info@pcshop.ru">info@pcshop.ru</a></div>
        <div class="contact-card"><div class="icon-tile"><i class="fa-solid fa-clock"></i></div><b>Режим работы</b><span>Ежедневно 9:00–21:00<br>онлайн-заказы — круглосуточно</span></div>
    </div>
    <div class="note info"><i class="fa-solid fa-file-lines"></i><span>Реквизиты (демонстрационные данные учебного проекта): ООО «ПиСи Шоп» · ИНН 7700000000 · ОГРН 1237700000000 · 123000, г. Москва, ул. Цифровая, д. 12.</span></div>

    <div class="cta-band">
        <h2>Соберём ваш следующий ПК вместе</h2>
        <p>Начните с каталога — или позвоните, и мы подберём конфигурацию под бюджет</p>
        <a href="/catalog" class="btn btn-primary btn-lg"><i class="fa-solid fa-boxes-stacked"></i> В каталог</a>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>