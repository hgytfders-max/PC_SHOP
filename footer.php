</main>

<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <span class="logo-text"><i class="fa-solid fa-microchip"></i> PC Shop</span>
                <p>Интернет-магазин комплектующих для персональных компьютеров. Оригинальные товары, быстрая доставка, честные цены и гарантия до 10 лет.</p>
            </div>
            <div class="footer-col">
                <h4>Каталог</h4>
                <a href="/catalog?category=videokarty">Видеокарты</a>
                <a href="/catalog?category=protsessory">Процессоры</a>
                <a href="/catalog?category=materinskie-platy">Материнские платы</a>
                <a href="/catalog?category=operativnaya-pamyat">Оперативная память</a>
            </div>
            <div class="footer-col">
                <h4>Покупателям</h4>
                <a href="/delivery"><i class="fa-solid fa-truck-fast"></i> Доставка</a>
                <a href="/payment"><i class="fa-solid fa-credit-card"></i> Оплата</a>
                <a href="/warranty"><i class="fa-solid fa-shield-halved"></i> Гарантия</a>
                <a href="/about"><i class="fa-solid fa-building"></i> О компании</a>
            </div>
            <div class="footer-col">
                <h4>Контакты</h4>
                <a href="tel:+79991234567"><i class="fa-solid fa-phone"></i> +7 (999) 123-45-67</a>
                <a href="mailto:info@pcshop.ru"><i class="fa-solid fa-envelope"></i> info@pcshop.ru</a>
                <a href="/about#contacts"><i class="fa-solid fa-location-dot"></i> Москва, ул. Цифровая, 12</a>
                <a href="/about#contacts"><i class="fa-solid fa-clock"></i> Ежедневно 9:00–21:00</a>
            </div>
        </div>
        <div class="footer-bottom">
            © 2026 PC Shop · Курсовой проект · PHP 8 + MySQL
            <a href="https://github.com/hgytfders-max/AuthWithSalt-Qwen-" target="_blank" rel="noopener" style="margin-left:12px;color:var(--primary);text-decoration:none;">
                <i class="fa-brands fa-github"></i> Модуль авторизации
            </a>
        </div>
    </div>
</footer>

<div class="modal-overlay" id="login-modal">
    <div class="modal" style="position:relative;">
        <button class="modal-close" onclick="hideModal('login-modal')" aria-label="Закрыть"><i class="fa-solid fa-xmark"></i></button>
        <div class="modal-head-icon"><i class="fa-solid fa-right-to-bracket"></i></div>
        <h2>Вход в аккаунт</h2>
        <form id="login-form" style="margin-top:20px;">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="your@email.com" required>
            </div>
            <div class="form-group">
                <label>Пароль</label>
                <div class="input-eye">
                    <input type="password" name="password" placeholder="Введите пароль" required>
                    <button type="button" class="eye-btn" onclick="toggleEye(this)" aria-label="Показать пароль"><i class="fa-solid fa-eye"></i></button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;" id="btn-login">
                <i class="fa-solid fa-right-to-bracket"></i> Войти
            </button>
        </form>
        <div class="form-footer">
            Нет аккаунта? <a href="#" onclick="hideModal('login-modal');showModal('register-modal');return false;">Зарегистрироваться</a>
        </div>
    </div>
</div>

<div class="modal-overlay" id="register-modal">
    <div class="modal" style="position:relative;">
        <button class="modal-close" onclick="hideModal('register-modal')" aria-label="Закрыть"><i class="fa-solid fa-xmark"></i></button>
        <div class="modal-head-icon"><i class="fa-solid fa-user-plus"></i></div>
        <h2>Создать аккаунт</h2>
        <form id="register-form" style="margin-top:20px;">
            <div class="form-group">
                <label>Имя пользователя</label>
                <input type="text" name="username" placeholder="Ваше имя" required minlength="3">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="your@email.com" required>
            </div>
            <div class="form-group">
                <label>Пароль</label>
                <div class="input-eye">
                    <input type="password" name="password" placeholder="Минимум 6 символов" required minlength="6">
                    <button type="button" class="eye-btn" onclick="toggleEye(this)" aria-label="Показать пароль"><i class="fa-solid fa-eye"></i></button>
                </div>
            </div>
            <div class="form-group">
                <label>Подтверждение пароля</label>
                <div class="input-eye">
                    <input type="password" name="password2" placeholder="Повторите пароль" required>
                    <button type="button" class="eye-btn" onclick="toggleEye(this)" aria-label="Показать пароль"><i class="fa-solid fa-eye"></i></button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;" id="btn-register">
                <i class="fa-solid fa-user-plus"></i> Зарегистрироваться
            </button>
        </form>
        <div class="form-footer">
            Уже есть аккаунт? <a href="#" onclick="hideModal('register-modal');showModal('login-modal');return false;">Войти</a>
        </div>
    </div>
</div>

<script src="/assets/js/app.js?v=7"></script>
<script>
function toggleEye(btn) {
    const input = btn.parentElement.querySelector('input');
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.innerHTML = '<i class="fa-solid ' + (show ? 'fa-eye-slash' : 'fa-eye') + '"></i>';
}
document.getElementById('login-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = document.getElementById('btn-login');
    const orig = btn.innerHTML;
    btn.disabled = true; btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Вход…';
    const data = Object.fromEntries(new FormData(e.target));
    const result = await Auth.login(data.email, data.password);
    btn.disabled = false; btn.innerHTML = orig;
    if (result.success) { hideModal('login-modal'); e.target.reset(); }
});
document.getElementById('register-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(e.target));
    if (data.password !== data.password2) { Toast.error('Пароли не совпадают!'); return; }
    const btn = document.getElementById('btn-register');
    const orig = btn.innerHTML;
    btn.disabled = true; btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Создание…';
    const result = await Auth.register(data.username, data.email, data.password);
    btn.disabled = false; btn.innerHTML = orig;
    if (result.success) { hideModal('register-modal'); e.target.reset(); showModal('login-modal'); }
});
</script>
<?php if (!empty($pageScript)) echo "<script>\n" . $pageScript . "\n</script>"; ?>
</body>
</html>