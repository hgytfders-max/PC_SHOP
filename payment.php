<?php
require __DIR__ . '/includes/helpers.php';
$pageTitle = 'Оплата — PC Shop';
$active = 'payment';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <div class="icon-tile"><i class="fa-solid fa-credit-card"></i></div>
        <h1>Оплата</h1>
        <p>Платите так, как удобно вам: при получении заказа или по безналичному расчёту. Никаких скрытых комиссий.</p>
    </div>
</section>

<div class="container">
    <div class="info-grid">
        <div class="info-card">
            <div class="icon-tile"><i class="fa-solid fa-money-bill-wave"></i></div>
            <h3>Наличные при получении</h3>
            <p>Оплатите заказ наличными курьеру или в пункте самовывоза после проверки комплектности.</p>
            <ul><li><i class="fa-solid fa-check"></i> Без комиссии</li><li><i class="fa-solid fa-check"></i> Кассовый чек на месте</li></ul>
        </div>
        <div class="info-card">
            <div class="icon-tile"><i class="fa-solid fa-credit-card"></i></div>
            <h3>Картой при получении</h3>
            <p>У курьера есть мобильный терминал. Принимаем Visa, Mastercard и МИР.</p>
            <ul><li><i class="fa-solid fa-check"></i> Без комиссии</li><li><i class="fa-solid fa-check"></i> Чек приходит на email</li></ul>
        </div>
        <div class="info-card">
            <div class="icon-tile"><i class="fa-solid fa-qrcode"></i></div>
            <h3>СБП по QR-коду</h3>
            <p>Отсканируйте QR-код в приложении вашего банка — оплата за пару секунд без карты.</p>
            <ul><li><i class="fa-solid fa-check"></i> Мгновенное зачисление</li><li><i class="fa-solid fa-check"></i> Более 200 банков</li></ul>
        </div>
        <div class="info-card">
            <div class="icon-tile"><i class="fa-solid fa-file-invoice"></i></div>
            <h3>Безнал для юрлиц</h3>
            <p>Выставим счёт с НДС, подготовим договор и закрывающие документы для вашей бухгалтерии.</p>
            <ul><li><i class="fa-solid fa-check"></i> Счёт в течение часа</li><li><i class="fa-solid fa-check"></i> УПД и счёт-фактура</li></ul>
        </div>
    </div>

    <div class="note info"><i class="fa-solid fa-lock"></i><span><b>Безопасность платежей.</b> Оплата картой проходит через защищённый терминал с подтверждением 3-D Secure. Данные карты не хранятся и не передаются магазину. Соединение защищено шифрованием TLS.</span></div>

    <h2 class="section-title"><i class="fa-solid fa-list-ol"></i>Как проходит оплата</h2>
    <p class="section-subtitle">Три простых шага</p>
    <div class="steps">
        <div class="step"><div class="icon-tile"><i class="fa-solid fa-cart-shopping"></i></div><h3>Выберите способ</h3><p>При оформлении заказа укажите удобный способ оплаты: наличные, карта или СБП.</p></div>
        <div class="step"><div class="icon-tile"><i class="fa-solid fa-box-open"></i></div><h3>Проверьте заказ</h3><p>При получении осмотрите товар и убедитесь в комплектности — оплата только после проверки.</p></div>
        <div class="step"><div class="icon-tile"><i class="fa-solid fa-receipt"></i></div><h3>Получите чек</h3><p>Оплатите заказ и получите кассовый чек — бумажный или электронный на ваш email.</p></div>
    </div>

    <h2 class="section-title"><i class="fa-solid fa-circle-question"></i>Частые вопросы</h2>
    <div class="acc">
        <div class="acc-item">
            <button class="acc-head" aria-expanded="false">Есть ли комиссия при оплате картой?<i class="fa-solid fa-chevron-down"></i></button>
            <div class="acc-body"><div class="acc-body-inner">Нет. Цена товара одинакова при любом способе оплаты — все комиссии магазин берёт на себя.</div></div>
        </div>
        <div class="acc-item">
            <button class="acc-head" aria-expanded="false">Можно ли оплатить заказ другого человека?<i class="fa-solid fa-chevron-down"></i></button>
            <div class="acc-body"><div class="acc-body-inner">Да. При оформлении укажите в комментарии ФИО получателя. Для оплаты картой курьеру достаточно присутствия получателя с телефоном, на который оформлен заказ.</div></div>
        </div>
        <div class="acc-item">
            <button class="acc-head" aria-expanded="false">Как вернуть деньги при возврате товара?<i class="fa-solid fa-chevron-down"></i></button>
            <div class="acc-body"><div class="acc-body-inner">Наличные возвращаем сразу при возврате в пункте выдачи. На карту и по СБП — в течение 3–10 рабочих дней в зависимости от вашего банка. Подробнее — в разделе <a href="/warranty">Гарантия</a>.</div></div>
        </div>
    </div>

    <div class="cta-band">
        <h2>Готовы собрать свой ПК?</h2>
        <p>Видеокарты, процессоры, память и охлаждение — в наличии с гарантией</p>
        <a href="/catalog" class="btn btn-primary btn-lg"><i class="fa-solid fa-boxes-stacked"></i> Перейти в каталог</a>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>