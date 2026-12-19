<?php
require __DIR__ . '/includes/helpers.php';
if (!isset($_SESSION['user_id'])) { header('Location: /catalog'); exit; }
$pageTitle = 'Корзина — PC Shop';
$active = 'cart';
include __DIR__ . '/includes/header.php';
?>
<div class="container" style="padding-top:40px;">
    <h1 class="section-title"><i class="fa-solid fa-cart-shopping"></i>Корзина</h1>
    <p class="section-subtitle" id="cart-subtitle">Загрузка…</p>
    <div class="cart-layout" id="cart-container">
        <div class="center-load" style="grid-column:1/-1;"><div class="loader"></div></div>
    </div>
</div>
<?php
$pageScript = <<<'JS'
async function renderCart() {
    const r = await API.get('cart');
    const box = document.getElementById('cart-container');
    const sub = document.getElementById('cart-subtitle');
    if (!r.ok) { box.innerHTML = '<div class="empty-state"><div class="empty-state-icon"><i class="fa-solid fa-triangle-exclamation"></i></div><h3>Ошибка загрузки</h3></div>'; return; }
    const { items, total, count } = r.data;
    sub.textContent = 'Товаров: ' + count;
    if (!count) {
        box.innerHTML = '<div class="empty-state"><div class="empty-state-icon"><i class="fa-solid fa-cart-shopping"></i></div><h3>Корзина пуста</h3><p>Добавьте товары из каталога</p><a href="/catalog" class="btn btn-primary"><i class="fa-solid fa-boxes-stacked"></i> Перейти в каталог</a></div>';
        return;
    }
    let html = '<div class="cart-items">';
    items.forEach(it => {
        html += '<div class="cart-item">'
            + '<div class="cart-item-image">' + productImgTag(it) + '</div>'
            + '<div class="cart-item-info"><h3 class="cart-item-name">' + esc(it.name) + '</h3><p class="cart-item-price">' + formatPrice(it.price) + ' за шт.</p></div>'
            + '<div class="cart-item-actions">'
            + '<div class="quantity-selector" style="margin:0;">'
            + '<button class="quantity-btn" onclick="Cart.update(' + it.id + ',' + (it.quantity - 1) + ')" ' + (it.quantity <= 1 ? 'disabled' : '') + ' aria-label="Уменьшить"><i class="fa-solid fa-minus"></i></button>'
            + '<span style="width:40px;text-align:center;font-weight:600;">' + it.quantity + '</span>'
            + '<button class="quantity-btn" onclick="Cart.update(' + it.id + ',' + (it.quantity + 1) + ')" ' + (it.quantity >= it.stock ? 'disabled' : '') + ' aria-label="Увеличить"><i class="fa-solid fa-plus"></i></button>'
            + '</div>'
            + '<span class="cart-item-total">' + formatPrice(it.price * it.quantity) + '</span>'
            + '<button class="cart-item-remove" onclick="Cart.remove(' + it.id + ')" aria-label="Удалить"><i class="fa-solid fa-trash-can"></i></button>'
            + '</div></div>';
    });
    html += '</div>';
    html += '<div class="cart-summary"><h3><i class="fa-solid fa-receipt" style="color:var(--primary);margin-right:8px;"></i>Итого</h3>'
        + '<div class="summary-row"><span>Товаров:</span><span>' + count + '</span></div>'
        + '<div class="summary-row"><span>Сумма:</span><span>' + formatPrice(total) + '</span></div>'
        + '<div class="summary-row"><span>Доставка:</span><span style="color:var(--success);">' + (total >= 50000 ? 'Бесплатно' : 'от 290 ₽') + '</span></div>'
        + '<div class="summary-row total"><span>К оплате:</span><span>' + formatPrice(total) + '</span></div>'
        + '<a href="/checkout" class="btn btn-success" style="width:100%;margin-top:20px;justify-content:center;"><i class="fa-solid fa-arrow-right"></i> Оформить заказ</a>'
        + '<button class="btn btn-secondary btn-sm" style="width:100%;margin-top:10px;justify-content:center;" onclick="clearCart()"><i class="fa-solid fa-trash-can"></i> Очистить корзину</button>'
        + '<div class="free-note"><i class="fa-solid fa-truck-fast"></i><span>Бесплатная доставка курьером от 50 000 ₽. <a href="/delivery">Подробнее</a></span></div>'
        + '</div>';
    box.innerHTML = html;
}
async function clearCart() { if (confirm('Очистить корзину?')) { await Cart.clear(); renderCart(); } }
document.addEventListener('DOMContentLoaded', renderCart);
JS;
include __DIR__ . '/includes/footer.php';
?>