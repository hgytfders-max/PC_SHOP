<?php
/**
 * install.php — установка БД и загрузка фото.
 * http://sitepc/install.php          — установка
 * http://sitepc/install.php?warmup=1 — скачать фото всех товаров
 * УДАЛИТЕ файл после использования.
 */
error_reporting(E_ALL);
ini_set('display_errors', '1');
set_time_limit(300);

$DB_HOST = '127.0.0.1';
$DB_PORT = '3306';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'pc_shop';

$ADMIN_EMAIL = 'admin@pcshop.ru';
$ADMIN_PASS  = 'admin123';
$ADMIN_NAME  = 'admin';

require __DIR__ . '/includes/images.php';

function pageHead(string $title): void {
    echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
        . '<title>' . htmlspecialchars($title) . '</title>'
        . '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">'
        . '<style>'
        . 'body{font-family:"Segoe UI",sans-serif;background:#0f0f23;color:#fff;padding:40px 20px;margin:0}'
        . '.box{max-width:860px;margin:0 auto;background:#1a1a2e;border:1px solid rgba(255,255,255,.1);border-radius:16px;padding:32px}'
        . 'h1{margin:0 0 20px}h2{margin:26px 0 12px;font-size:19px}'
        . '.line{padding:10px 14px;border-radius:8px;margin-bottom:8px;font-size:14px;background:rgba(255,255,255,.04);word-break:break-word;display:flex;gap:10px;align-items:flex-start}'
        . '.line i{margin-top:3px}.ok i{color:#48bb78}.warn i{color:#ecc94b}.fail i{color:#f56565}'
        . '.fail{background:rgba(245,101,101,.12);color:#feb2b2}.warn{background:rgba(236,201,75,.1);color:#faf089}'
        . '.banner{padding:16px;border-radius:10px;margin:20px 0;font-weight:600}'
        . '.banner.success{background:rgba(72,187,120,.15);color:#9ae6b4}.banner.error{background:rgba(245,101,101,.15);color:#feb2b2}'
        . '.creds{background:#16213e;border-radius:10px;padding:16px;margin:16px 0;font-size:14px}'
        . '.danger{color:#fc8181;font-weight:700;margin-top:20px}a{color:#667eea}'
        . 'code{background:rgba(255,255,255,.1);padding:2px 8px;border-radius:6px}'
        . '.btn{display:inline-flex;align-items:center;gap:9px;padding:13px 26px;border-radius:10px;font-size:15px;font-weight:600;text-decoration:none;color:#fff;background:linear-gradient(135deg,#667eea,#764ba2);margin:6px 8px 6px 0}'
        . '.btn.green{background:linear-gradient(135deg,#48bb78,#38a169)}'
        . '.btn.gray{background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15)}'
        . '</style></head><body><div class="box">';
}
function pageFoot(): void { echo '</div></body></html>'; }
function line(string $t, string $m): void {
    $ic = $t === 'ok' ? 'fa-circle-check' : ($t === 'warn' ? 'fa-triangle-exclamation' : 'fa-circle-xmark');
    echo '<div class="line ' . $t . '"><i class="fa-solid ' . $ic . '"></i><span>' . htmlspecialchars($m, ENT_QUOTES, 'UTF-8') . '</span></div>';
}

/* ---------- Режим загрузки фото ---------- */
if (isset($_GET['warmup'])) {
    pageHead('Загрузка фото — PC Shop');
    echo '<h1><i class="fa-solid fa-images" style="color:#667eea;"></i> Загрузка фото товаров</h1>';
    $force = !empty($_GET['force']);
    try {
        $pdo = new PDO("mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4", $DB_USER, $DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $dir = pcimg_dir();
        line(is_writable($dir) ? 'ok' : 'fail', 'Папка кэша: ' . $dir . (is_writable($dir) ? ' (доступна для записи)' : ' (НЕТ прав на запись)'));
        line(function_exists('curl_init') ? 'ok' : 'warn', function_exists('curl_init') ? 'cURL включён' : 'cURL выключен, allow_url_fopen=' . (ini_get('allow_url_fopen') ? 'on' : 'off'));

        $rows = $pdo->query("SELECT p.slug, p.name, p.brand, c.slug AS category_slug FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.id")->fetchAll();
        $ok = 0; $fail = 0; $streak = 0;
        echo '<h2>Результаты (' . count($rows) . ' товаров)</h2>';
        foreach ($rows as $r) {
            $res = pcimg_resolve($r, $force);
            if (!empty($res['ok'])) { $ok++; $streak = 0; line('ok', $r['name'] . ' — ' . $res['source'] . ($res['cached'] ? ' (из кэша)' : '')); }
            else { $fail++; $streak++; line('warn', $r['name'] . ' — ' . ($res['reason'] ?: 'нет источника')); }
            if ($streak >= 3 && $ok === 0) { line('fail', 'Сеть с сервера недоступна: остальные попытки пропущены. Проверьте интернет, прокси и фаервол.'); break; }
            @ob_flush(); @flush();
        }
        echo '<div class="banner ' . ($fail ? 'error' : 'success') . '">Загружено: ' . $ok . ' · без фото: ' . $fail . '</div>';
        echo '<p style="color:#a0aec0;font-size:14px;">Товары без фото показывают фирменную карточку. Повторить попытку можно через 30 минут или кнопкой ниже.</p>';
        echo '<a class="btn green" href="/install.php?warmup=1&force=1"><i class="fa-solid fa-rotate"></i> Перезагрузить все принудительно</a>';
        echo '<a class="btn gray" href="/"><i class="fa-solid fa-arrow-left"></i> На сайт</a>';
        echo '<p class="danger"><i class="fa-solid fa-triangle-exclamation"></i> Удалите install.php после настройки.</p>';
    } catch (Throwable $e) {
        line('fail', $e->getMessage());
        echo '<a class="btn gray" href="/install.php"><i class="fa-solid fa-arrow-left"></i> К установке</a>';
    }
    pageFoot();
    exit;
}

/* ---------- Установка ---------- */
$log = [];
$fatal = null;
function ok($m)   { global $log; $log[] = ['ok', $m]; }
function warn($m) { global $log; $log[] = ['warn', $m]; }
function fail($m) { global $log; $log[] = ['fail', $m]; }
function uuidv4(): string {
    $d = random_bytes(16);
    $d[6] = chr(ord($d[6]) & 0x0f | 0x40);
    $d[8] = chr(ord($d[8]) & 0x3f | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($d), 4));
}

try {
    $pdo = new PDO("mysql:host={$DB_HOST};port={$DB_PORT};charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    ok("Подключение к MySQL ({$DB_HOST}:{$DB_PORT}) установлено");

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$DB_NAME}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$DB_NAME}`");
    ok("База данных `{$DB_NAME}` готова");

    $tables = [];
    $tables['users'] = <<<'SQL'
CREATE TABLE IF NOT EXISTS users (
    id CHAR(36) PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    salt VARCHAR(128) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    phone VARCHAR(20) NULL,
    address TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL;
    $tables['categories'] = <<<'SQL'
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    icon VARCHAR(50) DEFAULT 'fa-microchip',
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL;
    $tables['products'] = <<<'SQL'
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT NULL,
    price DECIMAL(10,2) NOT NULL,
    old_price DECIMAL(10,2) NULL,
    image VARCHAR(255) DEFAULT '',
    stock INT DEFAULT 0,
    brand VARCHAR(100),
    specifications TEXT NULL,
    is_featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL;
    $tables['cart'] = <<<'SQL'
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id CHAR(36) NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL;
    $tables['orders'] = <<<'SQL'
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id CHAR(36) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    shipping_address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    comment TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL;
    $tables['order_items'] = <<<'SQL'
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL;

    foreach ($tables as $name => $sql) {
        try { $pdo->exec($sql); ok("Таблица `{$name}` готова"); }
        catch (PDOException $e) { fail("Таблица `{$name}`: " . $e->getMessage()); $fatal = 'Не все таблицы созданы. Исправьте ошибку и обновите страницу.'; }
    }
    if ($fatal) throw new RuntimeException($fatal);

    $cols = $pdo->query("SHOW COLUMNS FROM users")->fetchAll(PDO::FETCH_COLUMN);
    foreach (['role' => "ENUM('user','admin') DEFAULT 'user'", 'phone' => "VARCHAR(20) NULL", 'address' => "TEXT NULL"] as $col => $def) {
        if (!in_array($col, $cols)) { $pdo->exec("ALTER TABLE users ADD COLUMN {$col} {$def}"); ok("В `users` добавлено поле `{$col}`"); }
    }

    if ((int)$pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn() === 0) {
        $cats = [
            ['Видеокарты', 'videokarty', 'fa-gamepad', 'Графические процессоры для игр и работы'],
            ['Процессоры', 'protsessory', 'fa-microchip', 'Центральные процессоры Intel и AMD'],
            ['Материнские платы', 'materinskie-platy', 'fa-server', 'Основы для сборки ПК'],
            ['Оперативная память', 'operativnaya-pamyat', 'fa-memory', 'Модули RAM DDR4 и DDR5'],
            ['Накопители', 'nakopiteli', 'fa-hard-drive', 'SSD и HDD диски'],
            ['Блоки питания', 'bloki-pitaniya', 'fa-plug', 'Надёжное питание для вашего ПК'],
            ['Корпуса', 'korpusa', 'fa-computer', 'Корпуса для компьютеров'],
            ['Охлаждение', 'ohlazhdenie', 'fa-fan', 'Системы охлаждения CPU'],
        ];
        $st = $pdo->prepare("INSERT INTO categories (name, slug, icon, description) VALUES (?,?,?,?)");
        foreach ($cats as $c) $st->execute($c);
        ok('Добавлено 8 категорий');
    } else warn('Категории уже есть — пропускаем');

    if ((int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn() === 0) {
        $catIds = $pdo->query("SELECT slug, id FROM categories")->fetchAll(PDO::FETCH_KEY_PAIR);
        $products = [
            ['videokarty', 'NVIDIA GeForce RTX 4090', 'rtx-4090', 'Флагманская видеокарта для 4K гейминга и профессиональной работы', 159990, 179990, 5, 'NVIDIA', 1, ['VRAM'=>'24GB GDDR6X','Шина'=>'384-bit','TDP'=>'450W']],
            ['videokarty', 'NVIDIA GeForce RTX 4070 Ti', 'rtx-4070-ti', 'Мощная видеокарта для 1440p гейминга', 79990, 89990, 12, 'NVIDIA', 1, ['VRAM'=>'12GB GDDR6X','Шина'=>'192-bit','TDP'=>'285W']],
            ['videokarty', 'AMD Radeon RX 7900 XTX', 'rx-7900-xtx', 'Топовая видеокарта от AMD с поддержкой трассировки лучей', 99990, null, 8, 'AMD', 0, ['VRAM'=>'24GB GDDR6','Шина'=>'384-bit','TDP'=>'355W']],
            ['protsessory', 'Intel Core i9-14900K', 'i9-14900k', '24-ядерный флагманский процессор для энтузиастов', 54990, 59990, 15, 'Intel', 1, ['Ядра'=>'24 (8P+16E)','Потоки'=>'32','Частота'=>'6.0 GHz','TDP'=>'125W']],
            ['protsessory', 'AMD Ryzen 9 7950X', 'ryzen-9-7950x', '16-ядерный процессор для многозадачности и игр', 49990, null, 10, 'AMD', 1, ['Ядра'=>'16','Потоки'=>'32','Частота'=>'5.7 GHz','TDP'=>'170W']],
            ['protsessory', 'Intel Core i5-14600K', 'i5-14600k', 'Отличный процессор для игр и работы', 27990, 31990, 20, 'Intel', 0, ['Ядра'=>'14 (6P+8E)','Потоки'=>'20','Частота'=>'5.3 GHz','TDP'=>'125W']],
            ['materinskie-platy', 'ASUS ROG Maximus Z790 Hero', 'asus-z790-hero', 'Топовая материнская плата для Intel', 49990, null, 7, 'ASUS', 0, ['Сокет'=>'LGA 1700','Чипсет'=>'Z790','RAM'=>'DDR5','Форм-фактор'=>'ATX']],
            ['materinskie-platy', 'MSI MAG B650 TOMAHAWK', 'msi-b650-tomahawk', 'Надёжная плата для AMD Ryzen 7000', 19990, 22990, 15, 'MSI', 1, ['Сокет'=>'AM5','Чипсет'=>'B650','RAM'=>'DDR5','Форм-фактор'=>'ATX']],
            ['operativnaya-pamyat', 'Kingston Fury Beast 32GB DDR5', 'kingston-32gb-ddr5', 'Быстрая оперативная память DDR5-6000', 12990, 14990, 25, 'Kingston', 1, ['Объём'=>'32GB (2x16GB)','Частота'=>'6000 MHz','Тайминги'=>'CL36','Тип'=>'DDR5']],
            ['operativnaya-pamyat', 'Corsair Vengeance 16GB DDR4', 'corsair-16gb-ddr4', 'Надёжная память для бюджетных сборок', 4990, null, 30, 'Corsair', 0, ['Объём'=>'16GB (2x8GB)','Частота'=>'3200 MHz','Тайминги'=>'CL16','Тип'=>'DDR4']],
            ['nakopiteli', 'Samsung 990 PRO 2TB', 'samsung-990-pro-2tb', 'Сверхбыстрый NVMe SSD для профессионалов', 18990, 21990, 18, 'Samsung', 1, ['Объём'=>'2TB','Интерфейс'=>'NVMe M.2','Чтение'=>'7450 MB/s','Запись'=>'6900 MB/s']],
            ['nakopiteli', 'WD Black SN850X 1TB', 'wd-sn850x-1tb', 'Игровой SSD с высокой скоростью', 9990, null, 22, 'WD', 0, ['Объём'=>'1TB','Интерфейс'=>'NVMe M.2','Чтение'=>'7300 MB/s','Запись'=>'6300 MB/s']],
            ['bloki-pitaniya', 'Corsair RM1000x', 'corsair-rm1000x', 'Модульный блок питания 80+ Gold', 16990, 18990, 12, 'Corsair', 1, ['Мощность'=>'1000W','Сертификат'=>'80+ Gold','Модульный'=>'Да','Гарантия'=>'10 лет']],
            ['bloki-pitaniya', 'be quiet! Straight Power 12 850W', 'bequiet-850w', 'Тихий и надёжный блок питания', 14990, null, 9, 'be quiet!', 0, ['Мощность'=>'850W','Сертификат'=>'80+ Platinum','Модульный'=>'Да','Гарантия'=>'10 лет']],
            ['korpusa', 'NZXT H7 Flow', 'nzxt-h7-flow', 'Просторный корпус с отличным охлаждением', 11990, null, 8, 'NZXT', 1, ['Форм-фактор'=>'Mid-Tower','Материал'=>'Сталь + Стекло','Вентиляторы'=>'2x 120мм','USB'=>'USB-C']],
            ['korpusa', 'Lian Li O11 Dynamic EVO', 'lianli-o11-evo', 'Премиальный корпус с двойным стеклом', 15990, 17990, 6, 'Lian Li', 0, ['Форм-фактор'=>'Mid-Tower','Материал'=>'Алюминий + Стекло','Вентиляторы'=>'Нет','USB'=>'USB-C x2']],
            ['ohlazhdenie', 'Noctua NH-D15', 'noctua-nh-d15', 'Легендарный двухбашенный кулер', 9990, null, 14, 'Noctua', 1, ['Тип'=>'Башенный','Вентиляторы'=>'2x 140мм','TDP'=>'250W','Шум'=>'24.6 dB']],
            ['ohlazhdenie', 'Arctic Liquid Freezer II 360', 'arctic-lf2-360', 'Мощная система жидкостного охлаждения', 12990, 14990, 10, 'Arctic', 1, ['Тип'=>'СЖО 360мм','Вентиляторы'=>'3x 120мм','TDP'=>'300W+','Совместимость'=>'Все сокеты']],
        ];
        $st = $pdo->prepare("INSERT INTO products (category_id, name, slug, description, price, old_price, image, stock, brand, is_featured, specifications) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        foreach ($products as $p) {
            [$cs, $name, $slug, $desc, $price, $old, $stock, $brand, $feat, $specs] = $p;
            $st->execute([$catIds[$cs], $name, $slug, $desc, $price, $old, '', $stock, $brand, $feat, json_encode($specs, JSON_UNESCAPED_UNICODE)]);
        }
        ok('Добавлено ' . count($products) . ' товаров');
    } else warn('Товары уже есть — пропускаем');

    $st = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $st->execute([$ADMIN_EMAIL]);
    if (!$st->fetch()) {
        $salt = bin2hex(random_bytes(32));
        $hash = password_hash($ADMIN_PASS . $salt, PASSWORD_BCRYPT, ['cost' => 12]);
        $pdo->prepare("INSERT INTO users (id, username, email, password_hash, salt, role) VALUES (?,?,?,?,?,'admin')")
            ->execute([uuidv4(), $ADMIN_NAME, $ADMIN_EMAIL, $hash, $salt]);
        ok("Администратор создан: {$ADMIN_EMAIL} / {$ADMIN_PASS}");
    } else {
        $pdo->prepare("UPDATE users SET role='admin' WHERE email=?")->execute([$ADMIN_EMAIL]);
        warn('Администратор уже существует — роль обновлена, пароль не менялся');
    }

    $dir = pcimg_dir();
    ok(is_writable($dir) ? 'Папка кэша фото готова: assets/img/cache' : 'Папка кэша фото недоступна для записи: assets/img/cache');

    $tc = count($pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN));
    $pc = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    ok("Проверка: таблиц — {$tc} (нужно 6), товаров — {$pc}");
    if ($tc < 6) $fatal = 'Созданы не все таблицы.';
} catch (Throwable $e) {
    $fatal = $e->getMessage();
    fail($fatal);
}

pageHead('Установка PC Shop');
echo '<h1><i class="fa-solid fa-screwdriver-wrench" style="color:#667eea;"></i> Установка PC Shop</h1>';
foreach ($log as [$t, $m]) line($t, $m);
if (!$fatal) {
    echo '<div class="banner success"><i class="fa-solid fa-circle-check"></i> Установка завершена. Осталось загрузить фото товаров.</div>';
    echo '<div class="creds"><strong>Вход администратора:</strong><br>Email: <code>' . htmlspecialchars($ADMIN_EMAIL) . '</code><br>Пароль: <code>' . htmlspecialchars($ADMIN_PASS) . '</code></div>';
    echo '<a class="btn green" href="/install.php?warmup=1"><i class="fa-solid fa-images"></i> Загрузить фото товаров</a>';
    echo '<a class="btn" href="/"><i class="fa-solid fa-arrow-right"></i> Открыть магазин</a>';
    echo '<p class="danger"><i class="fa-solid fa-triangle-exclamation"></i> Удалите install.php после загрузки фото.</p>';
} else {
    echo '<div class="banner error"><i class="fa-solid fa-circle-xmark"></i> Установка не завершена: ' . htmlspecialchars($fatal) . '</div>';
    echo '<p>Исправьте ошибку и обновите страницу — установщик безопасно запускать повторно.</p>';
}
pageFoot();