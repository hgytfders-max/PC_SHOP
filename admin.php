<?php
require __DIR__ . '/includes/helpers.php';
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') { header('Location: /'); exit; }
$pageTitle = 'Админ-панель — PC Shop';
$active = '';
include __DIR__ . '/includes/header.php';
?>
<div class="container" style="padding-top:40px;">
    <h1 class="section-title"><i class="fa-solid fa-sliders"></i>Админ-панель</h1>
    <p class="section-subtitle">Управление магазином</p>

    <div class="admin-stats" id="admin-stats"><div class="center-load"><div class="loader"></div></div></div>

    <div class="admin-tabs">
        <button class="btn btn-primary btn-sm" id="tab-products" onclick="showTab('products')"><i class="fa-solid fa-boxes-stacked"></i> Товары</button>
        <button class="btn btn-secondary btn-sm" id="tab-orders" onclick="showTab('orders')"><i class="fa-solid fa-box"></i> Заказы</button>
        <button class="btn btn-secondary btn-sm" id="tab-add" onclick="showTab('add-product')"><i class="fa-solid fa-plus"></i> Добавить товар</button>
        <button class="btn btn-success btn-sm" id="btn-warmup" onclick="warmupPhotos(false)" style="margin-left:auto;"><i class="fa-solid fa-images"></i> Загрузить фото</button>
    </div>

    <div id="tab-content-products">
        <div class="filters-bar" style="margin-bottom:16px;">
            <div class="filter-group" style="flex:1;">
                <input type="text" id="p-search" placeholder="Поиск по названию или бренду…" style="flex:1;min-width:220px;">
            </div>
            <div class="filter-group">
                <select id="p-sort">
                    <option value="new">Сначала новые</option>
                    <option value="name">По названию</option>
                    <option value="price_asc">Сначала дешёвые</option>
                    <option value="price_desc">Сначала дорогие</option>
                    <option value="stock">Мало на складе</option>
                </select>
            </div>
        </div>
        <div class="admin-table" id="products-table"><div class="center-load"><div class="loader"></div></div></div>
    </div>

    <div id="tab-content-orders" style="display:none;">
        <div class="admin-table" id="orders-table"><div class="center-load"><div class="loader"></div></div></div>
    </div>

    <div id="tab-content-add-product" style="display:none;">
        <div class="form-card" style="max-width:720px;">
            <h2><i class="fa-solid fa-plus" style="color:var(--primary);margin-right:8px;"></i>Новый товар</h2>
            <p style="color:var(--text-secondary);font-size:14px;margin-bottom:20px;">Фото скачается автоматически по названию. Можно указать свой URL.</p>
            <form id="add-product-form">
                <div class="form-group"><label>Название *</label><input type="text" name="name" required></div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group"><label>Категория *</label><select name="category_id" required class="cat-select"></select></div>
                    <div class="form-group"><label>Бренд</label><input type="text" name="brand"></div>
                </div>
                <div class="form-group"><label>Описание</label><textarea name="description"></textarea></div>
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">
                    <div class="form-group"><label>Цена *</label><input type="number" name="price" step="0.01" min="1" required></div>
                    <div class="form-group"><label>Старая цена</label><input type="number" name="old_price" step="0.01" min="0"></div>
                    <div class="form-group"><label>На складе *</label><input type="number" name="stock" min="0" required></div>
                </div>
                <div class="form-group"><label>URL картинки (необязательно)</label><input type="text" name="image" placeholder="https://…"></div>
                <div class="form-group"><label>Характеристики, JSON (необязательно)</label><textarea name="specifications" placeholder='{"VRAM": "16GB", "TDP": "300W"}'></textarea></div>
                <div class="form-group"><label style="display:flex;align-items:center;gap:10px;text-transform:none;"><input type="checkbox" name="is_featured" style="width:auto;"> Хит продаж</label></div>
                <button type="submit" class="btn btn-success" style="width:100%;justify-content:center;"><i class="fa-solid fa-circle-check"></i> Добавить товар</button>
            </form>
        </div>
    </div>
</div>

<div class="modal-overlay" id="edit-modal">
    <div class="modal" style="position:relative;max-width:640px;">
        <button class="modal-close" onclick="hideModal('edit-modal')" aria-label="Закрыть"><i class="fa-solid fa-xmark"></i></button>
        <h2 style="text-align:left;"><i class="fa-solid fa-pen" style="color:var(--primary);margin-right:8px;"></i>Редактировать товар</h2>
        <form id="edit-product-form" style="margin-top:20px;">
            <input type="hidden" name="product_id">
            <div class="form-group"><label>Название *</label><input type="text" name="name" required></div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group"><label>Категория *</label><select name="category_id" required class="cat-select"></select></div>
                <div class="form-group"><label>Бренд</label><input type="text" name="brand"></div>
            </div>
            <div class="form-group"><label>Описание</label><textarea name="description"></textarea></div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">
                <div class="form-group"><label>Цена *</label><input type="number" name="price" step="0.01" min="1" required></div>
                <div class="form-group"><label>Старая цена</label><input type="number" name="old_price" step="0.01" min="0"></div>
                <div class="form-group"><label>На складе *</label><input type="number" name="stock" min="0" required></div>
            </div>
            <div class="form-group"><label>URL картинки</label><input type="text" name="image"></div>
            <div class="form-group"><label>Характеристики, JSON</label><textarea name="specifications"></textarea></div>
            <div class="form-group"><label style="display:flex;align-items:center;gap:10px;text-transform:none;"><input type="checkbox" name="is_featured" style="width:auto;"> Хит продаж</label></div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;"><i class="fa-solid fa-floppy-disk"></i> Сохранить</button>
        </form>
    </div>
</div>

<div class="modal-overlay" id="order-modal">
    <div class="modal" style="position:relative;max-width:640px;">
        <button class="modal-close" onclick="hideModal('order-modal')" aria-label="Закрыть"><i class="fa-solid fa-xmark"></i></button>
        <h2 style="text-align:left;"><i class="fa-solid fa-box" style="color:var(--primary);margin-right:8px;"></i>Заказ <span id="om-id"></span></h2>
        <div id="om-body" style="margin-top:18px;"></div>
    </div>
</div>

<div class="modal-overlay" id="photo-modal">
    <div class="modal" style="position:relative;max-width:680px;">
        <button class="modal-close" onclick="hideModal('photo-modal')" aria-label="Закрыть"><i class="fa-solid fa-xmark"></i></button>
        <h2 style="text-align:left;"><i class="fa-solid fa-images" style="color:var(--primary);margin-right:8px;"></i>Загрузка фото</h2>
        <div id="photo-body" style="margin-top:18px;"></div>
        <button class="btn btn-secondary btn-sm" style="margin-top:18px;" onclick="warmupPhotos(true)"><i class="fa-solid fa-rotate"></i> Перезагрузить все принудительно</button>
    </div>
</div>
<?php
$pageScript = <<<'JS'
let CATEGORIES = [];
let PRODUCTS = [];
let ORDERS = [];

function showTab(tab) {
    ['products', 'orders', 'add-product'].forEach(t => {
        document.getElementById('tab-content-' + t).style.display = 'none';
        document.getElementById('tab-' + (t === 'add-product' ? 'add' : t)).className = 'btn btn-secondary btn-sm';
    });
    document.getElementById('tab-content-' + tab).style.display = 'block';
    document.getElementById('tab-' + (tab === 'add-product' ? 'add' : tab)).className = 'btn btn-primary btn-sm';
}

async function warmupPhotos(force) {
    const btn = document.getElementById('btn-warmup');
    const orig = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Загрузка…';
    const r = await API.post('admin/images/warmup', { force: !!force });
    btn.disabled = false; btn.innerHTML = orig;
    if (!r.ok) { Toast.error(r.data.error || 'Ошибка загрузки фото'); return; }
    const d = r.data;
    let rows = '';
    d.report.forEach(x => {
        rows += '<tr><td>' + esc(x.name) + '</td><td>'
            + (x.ok ? '<span class="order-status status-delivered"><i class="fa-solid fa-circle-check"></i> OK</span>'
                    : '<span class="order-status status-cancelled"><i class="fa-solid fa-circle-xmark"></i> Нет</span>')
            + '</td><td style="font-size:12px;color:var(--text-secondary);">' + esc(x.info) + '</td></tr>';
    });
    document.getElementById('photo-body').innerHTML =
        '<div class="note ' + (d.failed ? 'warn' : 'success') + '"><i class="fa-solid ' + (d.failed ? 'fa-triangle-exclamation' : 'fa-circle-check') + '"></i>'
        + '<span>Загружено: <b>' + d.ok + '</b>, без фото: <b>' + d.failed + '</b>. '
        + (d.writable ? '' : 'Папка кэша недоступна для записи — фото не сохраняются. ')
        + (d.curl ? '' : 'cURL выключен, используется file_get_contents. ')
        + 'Без фото показывается фирменная карточка.</span></div>'
        + '<div class="admin-table"><table style="min-width:520px;"><thead><tr><th>Товар</th><th>Статус</th><th>Источник</th></tr></thead><tbody>' + rows + '</tbody></table></div>';
    showModal('photo-modal');
    loadProducts();
}

async function refreshPhoto(id) {
    const img = document.getElementById('pimg-' + id);
    const r = await API.post('admin/images/refresh', { product_id: id });
    if (r.ok && r.data.success) { Toast.success(r.data.message); if (img) { img.dataset.fbUsed = ''; img.src = r.data.url; } }
    else Toast.info(r.data.message || r.data.reason || 'Источник не найден');
}

async function loadCategories() {
    const r = await API.get('categories');
    if (!r.ok) return;
    CATEGORIES = r.data.categories;
    document.querySelectorAll('.cat-select').forEach(sel => {
        sel.innerHTML = CATEGORIES.map(c => '<option value="' + c.id + '">' + esc(c.name) + '</option>').join('');
    });
}

async function loadStats() {
    const r = await API.get('admin/stats');
    if (!r.ok) return;
    const s = r.data;
    document.getElementById('admin-stats').innerHTML =
        '<div class="stat-card"><div class="stat-icon blue"><i class="fa-solid fa-boxes-stacked"></i></div><div class="stat-info"><h3>' + s.total_products + '</h3><p>Товаров</p></div></div>'
        + '<div class="stat-card"><div class="stat-icon green"><i class="fa-solid fa-box"></i></div><div class="stat-info"><h3>' + s.total_orders + '</h3><p>Заказов</p></div></div>'
        + '<div class="stat-card"><div class="stat-icon purple"><i class="fa-solid fa-users"></i></div><div class="stat-info"><h3>' + s.total_users + '</h3><p>Пользователей</p></div></div>'
        + '<div class="stat-card"><div class="stat-icon orange"><i class="fa-solid fa-sack-dollar"></i></div><div class="stat-info"><h3>' + formatPrice(s.total_revenue) + '</h3><p>Выручка</p></div></div>';
}

function renderProducts() {
    const box = document.getElementById('products-table');
    const q = (document.getElementById('p-search').value || '').toLowerCase().trim();
    const sort = document.getElementById('p-sort').value;
    let list = PRODUCTS.filter(p => !q || (p.name + ' ' + (p.brand || '') + ' ' + p.category_name).toLowerCase().includes(q));
    if (sort === 'name') list.sort((a, b) => a.name.localeCompare(b.name, 'ru'));
    else if (sort === 'price_asc') list.sort((a, b) => a.price - b.price);
    else if (sort === 'price_desc') list.sort((a, b) => b.price - a.price);
    else if (sort === 'stock') list.sort((a, b) => a.stock - b.stock);
    if (!list.length) { box.innerHTML = '<div class="empty-state" style="padding:50px 20px;"><div class="empty-state-icon" style="font-size:44px;"><i class="fa-solid fa-magnifying-glass"></i></div><h3 style="font-size:19px;">Ничего не найдено</h3></div>'; return; }
    let html = '<table><thead><tr><th>Фото</th><th>Название</th><th>Категория</th><th>Цена</th><th>Остаток</th><th>Хит</th><th>Действия</th></tr></thead><tbody>';
    list.forEach(p => {
        html += '<tr>'
            + '<td>' + productImgTag(p, 'admin-thumb').replace('<img ', '<img id="pimg-' + p.id + '" ') + '</td>'
            + '<td><strong>' + esc(p.name) + '</strong><br><small style="color:var(--text-muted)">' + esc(p.brand || '') + '</small></td>'
            + '<td>' + esc(p.category_name) + '</td>'
            + '<td>' + formatPrice(p.price) + '</td>'
            + '<td>' + p.stock + ' шт.</td>'
            + '<td>' + (p.is_featured == 1 ? '<i class="fa-solid fa-star" style="color:var(--warning);"></i>' : '—') + '</td>'
            + '<td style="white-space:nowrap;">'
            + '<button class="btn btn-secondary btn-sm" onclick="refreshPhoto(' + p.id + ')" title="Обновить фото" aria-label="Обновить фото"><i class="fa-solid fa-rotate"></i></button> '
            + '<button class="btn btn-secondary btn-sm" onclick="openEdit(' + p.id + ')" aria-label="Изменить"><i class="fa-solid fa-pen"></i></button> '
            + '<button class="btn btn-danger btn-sm" onclick="deleteProduct(' + p.id + ')" aria-label="Удалить"><i class="fa-solid fa-trash-can"></i></button></td></tr>';
    });
    box.innerHTML = html + '</tbody></table>';
}

async function loadProducts() {
    const r = await API.get('admin/products');
    if (!r.ok) { document.getElementById('products-table').innerHTML = '<p style="padding:20px;">Ошибка загрузки</p>'; return; }
    PRODUCTS = r.data.products;
    renderProducts();
}

function openEdit(id) {
    const p = PRODUCTS.find(x => x.id == id);
    if (!p) return;
    const el = document.getElementById('edit-product-form').elements;
    el.product_id.value = p.id;
    el.name.value = p.name;
    el.category_id.value = p.category_id;
    el.brand.value = p.brand || '';
    el.description.value = p.description || '';
    el.price.value = p.price;
    el.old_price.value = p.old_price || '';
    el.stock.value = p.stock;
    el.image.value = (p.image && p.image !== 'placeholder.png') ? p.image : '';
    el.specifications.value = p.specifications || '{}';
    el.is_featured.checked = p.is_featured == 1;
    showModal('edit-modal');
}

async function deleteProduct(id) {
    const p = PRODUCTS.find(x => x.id == id);
    if (!confirm('Удалить товар «' + (p ? p.name : '') + '»?')) return;
    const r = await API.delete('admin/products/' + id);
    if (r.ok) { Toast.success('Товар удалён'); loadProducts(); loadStats(); }
    else Toast.error(r.data.error || 'Ошибка удаления');
}

async function loadOrders() {
    const r = await API.get('admin/orders');
    const box = document.getElementById('orders-table');
    if (!r.ok) { box.innerHTML = '<p style="padding:20px;">Ошибка загрузки</p>'; return; }
    ORDERS = r.data.orders;
    if (!ORDERS.length) { box.innerHTML = '<div class="empty-state" style="padding:50px 20px;"><div class="empty-state-icon" style="font-size:44px;"><i class="fa-solid fa-box-open"></i></div><h3 style="font-size:19px;">Заказов пока нет</h3></div>'; return; }
    let html = '<table><thead><tr><th>ID</th><th>Покупатель</th><th>Состав</th><th>Сумма</th><th>Статус</th><th>Дата</th></tr></thead><tbody>';
    ORDERS.forEach(o => {
        const opts = ['pending', 'processing', 'shipped', 'delivered', 'cancelled']
            .map(s => '<option value="' + s + '" ' + (o.status === s ? 'selected' : '') + '>' + getStatusText(s) + '</option>').join('');
        html += '<tr><td>#' + o.id + '</td>'
            + '<td>' + esc(o.username) + '<br><small style="color:var(--text-muted)">' + esc(o.email) + '</small></td>'
            + '<td><button class="btn btn-secondary btn-sm" onclick="openOrder(' + o.id + ')"><i class="fa-solid fa-box"></i> ' + o.items.length + ' поз.</button></td>'
            + '<td>' + formatPrice(o.total) + '</td>'
            + '<td><select onchange="updateOrderStatus(' + o.id + ', this.value)" style="font-size:12px;min-width:150px;">' + opts + '</select></td>'
            + '<td style="font-size:13px;">' + formatDate(o.created_at) + '</td></tr>';
    });
    box.innerHTML = html + '</tbody></table>';
}

function openOrder(id) {
    const o = ORDERS.find(x => x.id == id);
    if (!o) return;
    document.getElementById('om-id').textContent = '#' + o.id;
    let rows = '';
    o.items.forEach(i => {
        rows += '<tr><td>' + esc(i.product_name) + '</td><td>' + i.quantity + '</td><td>' + formatPrice(i.price) + '</td><td>' + formatPrice(i.price * i.quantity) + '</td></tr>';
    });
    document.getElementById('om-body').innerHTML =
        '<div class="info-rows" style="margin-top:0;">'
        + '<div class="info-row"><span class="lbl"><i class="fa-solid fa-user"></i> Покупатель</span><span class="val">' + esc(o.username) + ' · ' + esc(o.email) + '</span></div>'
        + '<div class="info-row"><span class="lbl"><i class="fa-solid fa-calendar"></i> Дата</span><span class="val">' + formatDate(o.created_at) + '</span></div>'
        + '<div class="info-row"><span class="lbl"><i class="fa-solid fa-location-dot"></i> Адрес</span><span class="val">' + esc(o.shipping_address) + '</span></div>'
        + '<div class="info-row"><span class="lbl"><i class="fa-solid fa-phone"></i> Телефон</span><span class="val">' + esc(o.phone) + '</span></div>'
        + (o.comment ? '<div class="info-row"><span class="lbl"><i class="fa-solid fa-comment"></i> Комментарий</span><span class="val">' + esc(o.comment) + '</span></div>' : '')
        + '<div class="info-row"><span class="lbl"><i class="fa-solid fa-circle-info"></i> Статус</span><span class="val"><span class="order-status status-' + o.status + '"><i class="fa-solid ' + getStatusIcon(o.status) + '"></i> ' + getStatusText(o.status) + '</span></span></div>'
        + '</div>'
        + '<table class="specs-table" style="margin-top:18px;"><tr><td style="width:46%;"><b>Товар</b></td><td><b>Кол-во</b></td><td><b>Цена</b></td><td><b>Сумма</b></td></tr>' + rows + '</table>'
        + '<div class="summary-row total"><span>Итого:</span><span>' + formatPrice(o.total) + '</span></div>';
    showModal('order-modal');
}

async function updateOrderStatus(id, status) {
    const r = await API.put('admin/orders/' + id + '/status', { status });
    if (r.ok) { Toast.success('Статус обновлён'); loadStats(); const o = ORDERS.find(x => x.id == id); if (o) o.status = status; }
    else { Toast.error(r.data.error || 'Ошибка'); loadOrders(); }
}

function formData(f) {
    const d = Object.fromEntries(new FormData(f));
    d.is_featured = f.elements.is_featured.checked;
    return d;
}

document.getElementById('p-search').addEventListener('input', renderProducts);
document.getElementById('p-sort').addEventListener('change', renderProducts);
document.getElementById('add-product-form').addEventListener('submit', async e => {
    e.preventDefault();
    const r = await API.post('admin/products', formData(e.target));
    if (r.ok) { Toast.success('Товар добавлен! Фото подберётся автоматически.'); e.target.reset(); showTab('products'); loadProducts(); loadStats(); }
    else Toast.error(r.data.error || 'Ошибка');
});
document.getElementById('edit-product-form').addEventListener('submit', async e => {
    e.preventDefault();
    const d = formData(e.target);
    const r = await API.put('admin/products/' + d.product_id, d);
    if (r.ok) { Toast.success('Товар обновлён'); hideModal('edit-modal'); loadProducts(); loadStats(); }
    else Toast.error(r.data.error || 'Ошибка');
});

document.addEventListener('DOMContentLoaded', () => { loadCategories(); loadStats(); loadProducts(); loadOrders(); });
JS;
include __DIR__ . '/includes/footer.php';
?>