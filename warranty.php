<?php
require __DIR__ . '/includes/helpers.php';
$categories = $pdo->query("SELECT * FROM categories ORDER BY id")->fetchAll();
$pageTitle = 'Гарантия — PC Shop';
$active = 'warranty';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <div class="icon-tile"><i class="fa-solid fa-shield-halved"></i></div>
        <h1>Гарантия и возврат</h1>
        <p>Официальная гарантия производителя на весь ассортимент — до 10 лет на блоки питания. Проверьте статус гарантии по номеру заказа.</p>
    </div>
</section>

<div class="container">
    <h2 class="section-title"><i class="fa-solid fa-magnifying-glass"></i>Проверка гарантии</h2>
    <p class="section-subtitle">Введите номер заказа — покажем срок действия гарантии по каждой позиции</p>
    <div class="checker">
        <div class="checker-row">
            <input type="number" id="w-order" placeholder="Номер заказа, например 1" min="1">
            <button class="btn btn-primary" id="w-check"><i class="fa-solid fa-shield-halved"></i> Проверить</button>
        </div>
        <div class="order-chips" id="w-chips"></div>
        <div class="warranty-result" id="w-result"></div>
    </div>

    <h2 class="section-title"><i class="fa-solid fa-calendar-check"></i>Сроки гарантии по категориям</h2>
    <p class="section-subtitle">Гарантийный срок отсчитывается с даты покупки</p>
    <table class="wtable">
        <thead><tr><th>Категория</th><th>Гарантия</th><th>Сервис</th></tr></thead>
        <tbody>
        <?php foreach ($categories as $cat): $m = warrantyMonths($cat['slug']); ?>
        <tr>
            <td><i class="fa-solid <?= catIcon($cat['slug']) ?>"></i> <?= e($cat['name']) ?></td>
            <td class="months"><?= $m ?> мес.<?= $m >= 120 ? ' (10 лет)' : '' ?></td>
            <td style="color:var(--text-secondary);font-size:13px;">Авторизованный сервис производителя</td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="cover-grid">
        <div class="cover-card yes">
            <h3><i class="fa-solid fa-circle-check"></i> Гарантия покрывает</h3>
            <ul>
                <li><i class="fa-solid fa-check"></i> Заводской брак компонентов и сборки</li>
                <li><i class="fa-solid fa-check"></i> Выход из строя при штатной эксплуатации</li>
                <li><i class="fa-solid fa-check"></i> Дефекты пайки, контроллеров и питания</li>
                <li><i class="fa-solid fa-check"></i> Неработающие вентиляторы и подсветка</li>
                <li><i class="fa-solid fa-check"></i> Ошибки памяти и накопителей (не износ)</li>
            </ul>
        </div>
        <div class="cover-card no">
            <h3><i class="fa-solid fa-circle-xmark"></i> Не является гарантийным случаем</h3>
            <ul>
                <li><i class="fa-solid fa-xmark"></i> Механические повреждения и сколы</li>
                <li><i class="fa-solid fa-xmark"></i> Попадание жидкости, следы коррозии</li>
                <li><i class="fa-solid fa-xmark"></i> Повреждения при разгоне с превышением напряжений</li>
                <li><i class="fa-solid fa-xmark"></i> Сорванные пломбы и следы вскрытия</li>
                <li><i class="fa-solid fa-xmark"></i> Несовместимость с вашим оборудованием</li>
            </ul>
        </div>
    </div>

    <h2 class="section-title"><i class="fa-solid fa-rotate-left"></i>Возврат и обмен</h2>
    <p class="section-subtitle">По закону «О защите прав потребителей»</p>
    <div class="steps">
        <div class="step"><div class="icon-tile"><i class="fa-solid fa-headset"></i></div><h3>Заявка</h3><p>Свяжитесь с нами в течение 14 дней для возврата товара надлежащего качества или в любой момент гарантийного срока — при неисправности.</p></div>
        <div class="step"><div class="icon-tile"><i class="fa-solid fa-microscope"></i></div><h3>Диагностика</h3><p>Сервисный центр проверяет товар до 20 дней. При подтверждении заводского дефекта оформляем акт.</p></div>
        <div class="step"><div class="icon-tile"><i class="fa-solid fa-screwdriver-wrench"></i></div><h3>Решение</h3><p>Ремонт, замена на новый товар или возврат денег — на ваш выбор в рамках закона.</p></div>
        <div class="step"><div class="icon-tile"><i class="fa-solid fa-money-bill-transfer"></i></div><h3>Возврат средств</h3><p>Наличные — сразу, на карту или по СБП — в течение 3–10 рабочих дней.</p></div>
    </div>

    <div class="note warn"><i class="fa-solid fa-triangle-exclamation"></i><span><b>Сохраняйте упаковку и чек.</b> Для возврата товара надлежащего качества в течение 14 дней необходимы товарный вид, комплектность и упаковка. Электронный чек всегда доступен в вашем заказе.</span></div>

    <h2 class="section-title"><i class="fa-solid fa-circle-question"></i>Частые вопросы</h2>
    <div class="acc">
        <div class="acc-item">
            <button class="acc-head" aria-expanded="false">Куда обращаться при поломке?<i class="fa-solid fa-chevron-down"></i></button>
            <div class="acc-body"><div class="acc-body-inner">Напишите на info@pcshop.ru или позвоните +7 (999) 123-45-67, указав номер заказа. Мы организуем доставку товара в сервисный центр и сообщим о результатах диагностики.</div></div>
        </div>
        <div class="acc-item">
            <button class="acc-head" aria-expanded="false">Действует ли гарантия без чека?<i class="fa-solid fa-chevron-down"></i></button>
            <div class="acc-body"><div class="acc-body-inner">Да. Мы найдём вашу покупку по номеру заказа или email в личном кабинете — воспользуйтесь формой проверки гарантии выше.</div></div>
        </div>
        <div class="acc-item">
            <button class="acc-head" aria-expanded="false">Продлевается ли гарантия после ремонта?<i class="fa-solid fa-chevron-down"></i></button>
            <div class="acc-body"><div class="acc-body-inner">Да, гарантийный срок продлевается на время нахождения товара в ремонте. При замене товара на новый срок исчисляется заново с даты замены.</div></div>
        </div>
    </div>
</div>
<?php
$pageScript = <<<'JS'
async function loadChips() {
    const r = await API.get('orders');
    const box = document.getElementById('w-chips');
    if (!r.ok) {
        box.innerHTML = '<button class="order-chip" onclick="showModal(\'login-modal\')"><i class="fa-solid fa-right-to-bracket"></i> Войдите, чтобы увидеть свои заказы</button>';
        return;
    }
    if (!r.data.orders.length) { box.innerHTML = '<span style="color:var(--text-muted);font-size:13px;">У вас пока нет заказов</span>'; return; }
    box.innerHTML = '<span style="color:var(--text-muted);font-size:13px;align-self:center;">Ваши заказы:</span>'
        + r.data.orders.slice(0, 8).map(o => '<button class="order-chip" onclick="checkWarranty(' + o.id + ')">#' + o.id + '</button>').join('');
}
async function checkWarranty(id) {
    const input = document.getElementById('w-order');
    if (id) input.value = id;
    const oid = parseInt(input.value, 10);
    const box = document.getElementById('w-result');
    if (!oid) { Toast.error('Введите номер заказа'); return; }
    box.innerHTML = '<div class="center-load"><div class="loader"></div></div>';
    const r = await API.get('warranty?order_id=' + oid);
    if (!r.ok) {
        box.innerHTML = '<div class="note warn" style="margin:0;"><i class="fa-solid fa-triangle-exclamation"></i><span>' + esc(r.data.error || 'Ошибка') + '</span></div>';
        if (r.status === 401) showModal('login-modal');
        return;
    }
    const o = r.data.order;
    let html = '<div class="note info"><i class="fa-solid fa-receipt"></i><span>Заказ <b>#' + o.id + '</b> от ' + formatDay(o.created_at) + ' · ' + getStatusText(o.status) + ' · ' + formatPrice(o.total) + '</span></div>';
    r.data.items.forEach(it => {
        const badge = o.status === 'cancelled'
            ? '<span class="order-status status-cancelled"><i class="fa-solid fa-circle-xmark"></i> Заказ отменён</span>'
            : (it.active
                ? '<span class="order-status status-delivered"><i class="fa-solid fa-circle-check"></i> Активна · ' + it.days_left + ' дн.</span>'
                : '<span class="order-status status-cancelled"><i class="fa-solid fa-circle-xmark"></i> Истекла</span>');
        html += '<div class="warranty-item"><div><div class="name">' + esc(it.product_name) + ' × ' + it.quantity + '</div>'
            + '<div class="meta">' + esc(it.category_name) + ' · гарантия ' + it.warranty_months + ' мес. · до ' + formatDay(it.expires_at) + '</div></div>' + badge + '</div>';
    });
    box.innerHTML = html;
}
document.getElementById('w-check').addEventListener('click', () => checkWarranty());
document.getElementById('w-order').addEventListener('keydown', e => { if (e.key === 'Enter') checkWarranty(); });
document.addEventListener('DOMContentLoaded', () => {
    loadChips();
    const pre = new URLSearchParams(location.search).get('order');
    if (pre) checkWarranty(parseInt(pre, 10));
});
JS;
include __DIR__ . '/includes/footer.php';
?>