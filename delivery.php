<?php
require __DIR__ . '/includes/helpers.php';
$pageTitle = 'Доставка — PC Shop';
$active = 'delivery';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <div class="icon-tile"><i class="fa-solid fa-truck-fast"></i></div>
        <h1>Доставка</h1>
        <p>Привезём ваш заказ быстро и бережно: антистатическая упаковка, страховка отправления и отслеживание на каждом этапе.</p>
    </div>
</section>

<div class="container">
    <div class="info-grid">
        <div class="info-card">
            <div class="icon-tile"><i class="fa-solid fa-person-biking"></i></div>
            <h3>Курьер по Москве и МО</h3>
            <p>Доставка на следующий день после оформления. Удобный интервал 2 часа, подъём на этаж.</p>
            <div class="price-line">490 ₽ · бесплатно от 50 000 ₽</div>
            <ul><li><i class="fa-solid fa-check"></i> Срок: 1–2 дня</li><li><i class="fa-solid fa-check"></i> Проверка при получении</li></ul>
        </div>
        <div class="info-card">
            <div class="icon-tile"><i class="fa-solid fa-store"></i></div>
            <h3>Самовывоз</h3>
            <p>Пункт выдачи при магазине: ул. Цифровая, 12. Заказ ждёт вас уже через 2 часа после подтверждения.</p>
            <div class="price-line">Бесплатно</div>
            <ul><li><i class="fa-solid fa-check"></i> Сегодня, через 2 часа</li><li><i class="fa-solid fa-check"></i> Хранение 5 дней</li></ul>
        </div>
        <div class="info-card">
            <div class="icon-tile"><i class="fa-solid fa-box"></i></div>
            <h3>СДЭК по России</h3>
            <p>Доставка до двери или в пункт выдачи в более чем 3 000 городов. Трек-номер сразу после отправки.</p>
            <div class="price-line">от 390 ₽ · бесплатно от 100 000 ₽</div>
            <ul><li><i class="fa-solid fa-check"></i> Срок: 2–7 дней</li><li><i class="fa-solid fa-check"></i> Страховка включена</li></ul>
        </div>
        <div class="info-card">
            <div class="icon-tile"><i class="fa-solid fa-envelope-open-text"></i></div>
            <h3>Почта России</h3>
            <p>Доставим даже в самые отдалённые населённые пункты. Надёжная упаковка для длительных отправлений.</p>
            <div class="price-line">от 290 ₽</div>
            <ul><li><i class="fa-solid fa-check"></i> Срок: 5–14 дней</li><li><i class="fa-solid fa-check"></i> Наложенный платёж</li></ul>
        </div>
    </div>

    <h2 class="section-title"><i class="fa-solid fa-calculator"></i>Калькулятор доставки</h2>
    <p class="section-subtitle">Укажите сумму заказа и регион — стоимость пересчитается мгновенно</p>
    <div class="calc">
        <div>
            <div class="form-group">
                <label>Сумма заказа, ₽</label>
                <input type="number" id="calc-sum" value="25000" min="0" step="500">
            </div>
            <div class="form-group">
                <label>Регион</label>
                <select id="calc-zone" style="width:100%;">
                    <option value="msk">Москва и Московская область</option>
                    <option value="spb">Санкт-Петербург и ЛО</option>
                    <option value="ru">Другой регион России</option>
                </select>
            </div>
            <label style="color:var(--text-secondary);font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;">Способ доставки</label>
            <div class="calc-methods" id="calc-methods">
                <div class="calc-method selected" data-method="courier"><i class="fa-solid fa-person-biking"></i><div><b>Курьер</b><span>1–2 дня</span></div></div>
                <div class="calc-method" data-method="pickup"><i class="fa-solid fa-store"></i><div><b>Самовывоз</b><span>сегодня</span></div></div>
                <div class="calc-method" data-method="cdek"><i class="fa-solid fa-box"></i><div><b>СДЭК</b><span>2–7 дней</span></div></div>
                <div class="calc-method" data-method="post"><i class="fa-solid fa-envelope-open-text"></i><div><b>Почта</b><span>5–14 дней</span></div></div>
            </div>
        </div>
        <div class="calc-result" id="calc-result">
            <div style="color:var(--text-secondary);font-size:13px;text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px;">Стоимость доставки</div>
            <div class="big" id="calc-cost">490 ₽</div>
            <div class="eta"><i class="fa-solid fa-clock"></i> <span id="calc-eta">1–2 дня</span></div>
            <div class="progress"><div id="calc-bar" style="width:50%;"></div></div>
            <div class="free-hint" id="calc-hint"></div>
        </div>
    </div>

    <h2 class="section-title"><i class="fa-solid fa-route"></i>Как это работает</h2>
    <p class="section-subtitle">Четыре шага от корзины до вашего стола</p>
    <div class="steps">
        <div class="step"><div class="icon-tile"><i class="fa-solid fa-cart-shopping"></i></div><h3>Оформите заказ</h3><p>Добавьте товары в корзину и укажите адрес доставки.</p></div>
        <div class="step"><div class="icon-tile"><i class="fa-solid fa-clipboard-check"></i></div><h3>Комплектация</h3><p>Проверяем товар, упаковываем в антистатику и пупырчатую плёнку.</p></div>
        <div class="step"><div class="icon-tile"><i class="fa-solid fa-truck-fast"></i></div><h3>Передача в доставку</h3><p>Отправляем заказ и присылаем трек-номер для отслеживания.</p></div>
        <div class="step"><div class="icon-tile"><i class="fa-solid fa-house-circle-check"></i></div><h3>Получение</h3><p>Проверьте комплектность при получении и оплатите заказ.</p></div>
    </div>

    <div class="note success"><i class="fa-solid fa-box-open"></i><span><b>Бережная упаковка.</b> Видеокарты и материнские платы упаковываются в антистатические пакеты и жёсткие короба с наполнителем. Каждая посылка застрахована на полную стоимость заказа.</span></div>

    <h2 class="section-title"><i class="fa-solid fa-circle-question"></i>Частые вопросы</h2>
    <div class="acc">
        <div class="acc-item">
            <button class="acc-head" aria-expanded="false">Можно ли проверить товар при получении?<i class="fa-solid fa-chevron-down"></i></button>
            <div class="acc-body"><div class="acc-body-inner">Да. При курьерской доставке и самовывозе вы можете вскрыть упаковку, проверить комплектность и внешний вид до оплаты. Если что-то не так — курьер оформит возврат на месте.</div></div>
        </div>
        <div class="acc-item">
            <button class="acc-head" aria-expanded="false">Как отследить заказ?<i class="fa-solid fa-chevron-down"></i></button>
            <div class="acc-body"><div class="acc-body-inner">После отправки статус заказа в личном кабинете меняется на «Отправлен», а трек-номер приходит на email. Отслеживание доступно на сайте перевозчика.</div></div>
        </div>
        <div class="acc-item">
            <button class="acc-head" aria-expanded="false">Что делать, если посылка повреждена?<i class="fa-solid fa-chevron-down"></i></button>
            <div class="acc-body"><div class="acc-body-inner">Сфотографируйте повреждения при получении и составьте акт с курьером или сотрудником пункта выдачи. Мы бесплатно заменим товар или вернём деньги — все отправления застрахованы.</div></div>
        </div>
    </div>
</div>
<?php
$pageScript = <<<'JS'
const METHODS = {
    courier: { base: 490, free: 50000, eta: { msk: '1–2 дня', spb: '2–3 дня', ru: '3–5 дней' } },
    pickup:  { base: 0,   free: null,  eta: { msk: 'Сегодня, через 2 часа', spb: 'Сегодня, через 2 часа', ru: 'Сегодня, через 2 часа' } },
    cdek:    { base: 390, free: 100000, eta: { msk: '2–3 дня', spb: '2–4 дня', ru: '3–7 дней' } },
    post:    { base: 290, free: null,  eta: { msk: '5–7 дней', spb: '5–9 дней', ru: '7–14 дней' } }
};
const ZONE_MULT = { msk: 1, spb: 1.25, ru: 1.6 };
let currentMethod = 'courier';

function recalc() {
    const sum = Math.max(0, parseFloat(document.getElementById('calc-sum').value) || 0);
    const zone = document.getElementById('calc-zone').value;
    const m = METHODS[currentMethod];
    let cost = currentMethod === 'pickup' ? 0 : Math.round(m.base * ZONE_MULT[zone] / 10) * 10;
    const free = m.free !== null && sum >= m.free;
    if (free) cost = 0;
    const res = document.getElementById('calc-result');
    document.getElementById('calc-cost').textContent = cost === 0 ? 'Бесплатно' : formatPrice(cost);
    document.getElementById('calc-eta').textContent = m.eta[zone];
    const bar = document.getElementById('calc-bar');
    const hint = document.getElementById('calc-hint');
    if (m.free !== null) {
        bar.style.width = Math.min(100, sum / m.free * 100) + '%';
        if (free) { hint.textContent = 'Бесплатная доставка активирована'; hint.className = 'free-hint ok'; }
        else { hint.textContent = 'Добавьте ещё ' + formatPrice(m.free - sum) + ' до бесплатной доставки'; hint.className = 'free-hint'; }
        bar.parentElement.style.display = 'block';
    } else {
        bar.parentElement.style.display = 'none';
        hint.textContent = currentMethod === 'pickup' ? 'Самовывоз всегда бесплатный' : 'Фиксированный тариф для данного способа';
        hint.className = 'free-hint';
    }
    res.classList.remove('pulse'); void res.offsetWidth; res.classList.add('pulse');
}
document.querySelectorAll('#calc-methods .calc-method').forEach(el => {
    el.addEventListener('click', () => {
        document.querySelectorAll('#calc-methods .calc-method').forEach(x => x.classList.remove('selected'));
        el.classList.add('selected');
        currentMethod = el.dataset.method;
        recalc();
    });
});
document.getElementById('calc-sum').addEventListener('input', recalc);
document.getElementById('calc-zone').addEventListener('change', recalc);
document.addEventListener('DOMContentLoaded', recalc);
JS;
include __DIR__ . '/includes/footer.php';
?>