<?php
require __DIR__ . '/includes/helpers.php';
if (!isset($_SESSION['user_id'])) { header('Location: /catalog'); exit; }
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
if (!$user) { session_destroy(); header('Location: /'); exit; }
$pageTitle = 'Профиль — PC Shop';
$active = '';
include __DIR__ . '/includes/header.php';
?>
<div class="container" style="padding-top:40px;">
    <div class="profile-layout">
        <div class="profile-sidebar">
            <div class="profile-avatar"><?= e(mb_strtoupper(mb_substr($user['username'], 0, 1))) ?></div>
            <h2 class="profile-name"><?= e($user['username']) ?></h2>
            <p class="profile-email"><?= e($user['email']) ?></p>
            <span class="profile-role"><i class="fa-solid <?= $user['role'] === 'admin' ? 'fa-shield-halved' : 'fa-user' ?>"></i> <?= $user['role'] === 'admin' ? 'Администратор' : 'Покупатель' ?></span>
            <ul class="profile-menu">
                <li><a href="/profile" class="active"><i class="fa-solid fa-user"></i> Профиль</a></li>
                <li><a href="/orders"><i class="fa-solid fa-box"></i> Мои заказы</a></li>
                <li><a href="/cart"><i class="fa-solid fa-cart-shopping"></i> Корзина</a></li>
                <li><a href="/warranty"><i class="fa-solid fa-shield-halved"></i> Гарантия</a></li>
                <?php if ($user['role'] === 'admin'): ?><li><a href="/admin"><i class="fa-solid fa-sliders"></i> Админ-панель</a></li><?php endif; ?>
                <li><a href="#" onclick="Auth.logout();return false;"><i class="fa-solid fa-right-from-bracket"></i> Выйти</a></li>
            </ul>
        </div>
        <div>
            <div class="form-card" style="max-width:100%;">
                <h2><i class="fa-solid fa-id-card" style="color:var(--primary);margin-right:8px;"></i>Личная информация</h2>
                <div class="stat-chips" id="profile-stats">
                    <div class="stat-chip"><b id="ps-orders">—</b><span>Заказов</span></div>
                    <div class="stat-chip"><b id="ps-spent">—</b><span>Потрачено</span></div>
                </div>
                <div class="info-rows">
                    <div class="info-row"><span class="lbl"><i class="fa-solid fa-user"></i> Имя пользователя</span><span class="val"><?= e($user['username']) ?></span></div>
                    <div class="info-row"><span class="lbl"><i class="fa-solid fa-envelope"></i> Email</span><span class="val"><?= e($user['email']) ?></span></div>
                    <div class="info-row"><span class="lbl"><i class="fa-solid fa-fingerprint"></i> UUID</span><span class="val" style="font-size:12px;"><?= e($user['id']) ?></span></div>
                    <div class="info-row"><span class="lbl"><i class="fa-solid fa-calendar"></i> Дата регистрации</span><span class="val"><?= date('d.m.Y H:i', strtotime($user['created_at'])) ?></span></div>
                    <div class="info-row"><span class="lbl"><i class="fa-solid fa-circle-check"></i> Статус</span><span class="val" style="color:var(--success);">Активен</span></div>
                    <div class="info-row"><span class="lbl"><i class="fa-solid fa-lock"></i> Безопасность</span><span class="val">Bcrypt + Salt (cost=12)</span></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$pageScript = <<<'JS'
document.addEventListener('DOMContentLoaded', async () => {
    const r = await API.get('orders');
    if (!r.ok) return;
    const orders = r.data.orders.filter(o => o.status !== 'cancelled');
    document.getElementById('ps-orders').textContent = r.data.orders.length;
    document.getElementById('ps-spent').textContent = formatPrice(orders.reduce((s, o) => s + parseFloat(o.total), 0));
});
JS;
include __DIR__ . '/includes/footer.php';
?>