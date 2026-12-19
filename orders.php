<?php
require __DIR__ . '/includes/helpers.php';
if (!isset($_SESSION['user_id'])) { header('Location: /catalog'); exit; }
$pageTitle = 'Мои заказы — PC Shop';
$active = '';
include __DIR__ . '/includes/header.php';
?>
<div class="container" style="padding-top:40px;">
    <h1 class="section-title"><i class="fa-solid fa-box"></i>Мои заказы</h1>
    <p class="section-subtitle">История ваших покупок</p>
    <div class="orders-list" id="orders-container">
        <div class="center-load"><div class="loader"></div></div>
    </div>
</div>
<?php
$pageScript = <<<'JS'
async function loadOrders() {
    const r = await API.get('orders');
    const box = document.getElementById('orders-container');
    if (!r.ok) { box.innerHTML = '<div class="empty-state"><div class="empty-state-icon"><i class="fa-solid fa-triangle-exclamation"></i></div><h3>Ошибка загрузки</h3></div>'; return; }
    const orders = r.data.orders;
    if (!orders.length) {
        box.innerHTML = '<div class="empty-state"><div class="empty-state-icon"><i class="fa-solid fa-box-open"></i></div><h3>У вас нет заказов</h3><p>Перейдите в каталог, чтобы оформить первый заказ</p><a href="/catalog" class="btn btn-primary"><i class="fa-solid fa-boxes-stacked"></i> В каталог</a></div>';
        return;
    }
    let html = '';
    orders.forEach(o => {
        const tags = o.items.map(i => '<span class="order-item-tag">' + esc(i.product_name) + ' × ' + i.quantity + '</span>').join('');
        const wLink = o.status !== 'cancelled'
            ? '<a href="/warranty?order=' + o.id + '" class="chip"><i class="fa-solid fa-shield-halved"></i> Гарантия</a>' : '';
        html += '<div class="order-card">'
            + '<div class="order-header"><div><span class="order-id">Заказ #' + o.id + '</span><span class="order-date">' + formatDate(o.created_at) + '</span></div>'
            + '<span class="order-status status-' + o.status + '"><i class="fa-solid ' + getStatusIcon(o.status) + '"></i> ' + getStatusText(o.status) + '</span></div>'
            + '<div class="order-items-list">' + tags + '</div>'
            + '<div class="order-footer">'
            + '<span style="color:var(--text-secondary);font-size:14px;"><i class="fa-solid fa-location-dot" style="color:var(--primary);"></i> ' + esc(o.shipping_address) + ' &nbsp; <i class="fa-solid fa-phone" style="color:var(--primary);"></i> ' + esc(o.phone) + '</span>'
            + '<div style="display:flex;align-items:center;gap:14px;">' + wLink + '<span class="order-total">' + formatPrice(o.total) + '</span></div>'
            + '</div></div>';
    });
    box.innerHTML = html;
}
document.addEventListener('DOMContentLoaded', loadOrders);
JS;
include __DIR__ . '/includes/footer.php';
?>