<?php
require __DIR__ . '/includes/helpers.php';
if (!isset($_SESSION['user_id'])) { header('Location: /catalog'); exit; }
$pageTitle = 'Оформление заказа — PC Shop';
$active = 'cart';
include __DIR__ . '/includes/header.php';
?>
<div class="container" style="padding-top:40px;">
    <h1 class="section-title"><i class="fa-solid fa-box-open"></i>Оформление заказа</h1>
    <p class="section-subtitle">Заполните данные для доставки</p>
    <div class="cart-layout">
        <div class="form-card" style="max-width:100%;">
            <h2><i class="fa-solid fa-location-dot" style="color:var(--primary);margin-right:8px;"></i>Данные доставки</h2>
            <form id="checkout-form" style="margin-top:24px;">
                <div class="form-group">
                    <label>Адрес доставки *</label>
                    <textarea name="address" placeholder="Город, улица, дом, квартира" required></textarea>
                </div>
                <div class="form-group">
                    <label>Телефон *</label>
                    <input type="tel" name="phone" placeholder="+7 (999) 123-45-67" required>
                </div>
                <div class="form-group">
                    <label>Способ оплаты</label>
                    <div class="calc-methods" id="pay-methods">
                        <label class="calc-method selected"><input type="radio" name="payment" value="Наличные при получении" checked hidden><i class="fa-solid fa-money-bill-wave"></i><div><b>Наличные</b><span>При получении</span></div></label>
                        <label class="calc-method"><input type="radio" name="payment" value="Карта при получении" hidden><i class="fa-solid fa-credit-card"></i><div><b>Картой</b><span>Курьеру при получении</span></div></label>
                        <label class="calc-method"><input type="radio" name="payment" value="СБП при получении" hidden><i class="fa-solid fa-qrcode"></i><div><b>СБП</b><span>QR-код при получении</span></div></label>
                    </div>
                </div>
                <div class="form-group">
                    <label>Комментарий к заказу</label>
                    <textarea name="comment" placeholder="Дополнительные пожелания…"></textarea>
                </div>
                <button type="submit" class="btn btn-success btn-lg" style="width:100%;justify-content:center;" id="btn-checkout">
                    <i class="fa-solid fa-circle-check"></i> Подтвердить заказ
                </button>
            </form>
        </div>
        <div class="cart-summary">
            <h3><i class="fa-solid fa-receipt" style="color:var(--primary);margin-right:8px;"></i>Ваш заказ</h3>
            <div id="checkout-items"></div>
            <div class="summary-row total"><span>Итого:</span><span id="checkout-total">0 ₽</span></div>
            <div class="free-note"><i class="fa-solid fa-shield-halved"></i><span>Гарантия на все товары — от 24 месяцев. <a href="/warranty">Условия</a></span></div>
        </div>
    </div>
</div>
<?php
$pageScript = <<<'JS'
document.querySelectorAll('#pay-methods .calc-method').forEach(m => {
    m.addEventListener('click', () => {
        document.querySelectorAll('#pay-methods .calc-method').forEach(x => x.classList.remove('selected'));
        m.classList.add('selected');
        m.querySelector('input').checked = true;
    });
});
async function loadCheckout() {
    const r = await API.get('cart');
    if (!r.ok || r.data.count === 0) { location.href = '/cart'; return; }
    let html = '';
    r.data.items.forEach(it => {
        html += '<div class="summary-row"><span>' + esc(it.name) + ' × ' + it.quantity + '</span><span>' + formatPrice(it.price * it.quantity) + '</span></div>';
    });
    document.getElementById('checkout-items').innerHTML = html;
    document.getElementById('checkout-total').textContent = formatPrice(r.data.total);
}
document.getElementById('checkout-form').addEventListener('submit', async e => {
    e.preventDefault();
    const btn = document.getElementById('btn-checkout');
    const orig = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Оформление…';
    const d = Object.fromEntries(new FormData(e.target));
    const r = await API.post('orders', {
        address: d.address, phone: d.phone,
        comment: '[Оплата: ' + d.payment + '] ' + (d.comment || '')
    });
    btn.disabled = false; btn.innerHTML = orig;
    if (r.ok) { Toast.success(r.data.message); await Cart.load(); setTimeout(() => location.href = '/orders', 1400); }
    else Toast.error(r.data.error || 'Ошибка оформления');
});
document.addEventListener('DOMContentLoaded', loadCheckout);
JS;
include __DIR__ . '/includes/footer.php';
?>