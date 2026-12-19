<?php
require __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/images.php';

function generateUUIDv4(): string {
    $data = random_bytes(16);
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}
function generateSalt(int $length = 32): string { return bin2hex(random_bytes($length)); }
function jsonResponse(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
function getJsonInput(): array {
    $d = json_decode(file_get_contents('php://input'), true);
    return is_array($d) ? $d : [];
}
function getRoute(): string {
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    return preg_replace('#^/api#', '', rtrim($uri, '/'));
}
function isLoggedIn(): bool { return isset($_SESSION['user_id']); }
function isAdmin(): bool { return ($_SESSION['role'] ?? '') === 'admin'; }
function requireAuth() { if (!isLoggedIn()) jsonResponse(['error' => 'Необходима авторизация'], 401); }
function requireAdmin() { if (!isAdmin()) jsonResponse(['error' => 'Доступ запрещён'], 403); }
function transliterate($text) {
    $map = ['а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d','е'=>'e','ё'=>'yo','ж'=>'zh','з'=>'z','и'=>'i','й'=>'y','к'=>'k','л'=>'l','м'=>'m','н'=>'n','о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t','у'=>'u','ф'=>'f','х'=>'h','ц'=>'ts','ч'=>'ch','ш'=>'sh','щ'=>'sch','ъ'=>'','ы'=>'y','ь'=>'','э'=>'e','ю'=>'yu','я'=>'ya',' '=>'-' ];
    $text = strtr(mb_strtolower($text), $map);
    $text = trim(preg_replace('/[^a-z0-9-]/', '', $text), '-');
    return $text !== '' ? $text : 'tovar';
}
function normalizeSpecs($raw): string {
    if (is_array($raw)) return json_encode($raw, JSON_UNESCAPED_UNICODE);
    $t = trim((string)$raw);
    if ($t === '') return '{}';
    $d = json_decode($t, true);
    if (!is_array($d)) jsonResponse(['error' => 'Характеристики должны быть JSON-объектом'], 400);
    return json_encode($d, JSON_UNESCAPED_UNICODE);
}

$method = $_SERVER['REQUEST_METHOD'];
$route  = getRoute();

/* Авторизация */

if ($method === 'POST' && $route === '/users/register') {
    $in = getJsonInput();
    $username = trim($in['username'] ?? '');
    $email    = trim($in['email'] ?? '');
    $password = $in['password'] ?? '';
    if ($username === '' || $email === '' || $password === '') jsonResponse(['error' => 'Все поля обязательны'], 400);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) jsonResponse(['error' => 'Некорректный email'], 400);
    if (mb_strlen($username) < 3) jsonResponse(['error' => 'Имя должно быть минимум 3 символа'], 400);
    if (strlen($password) < 6) jsonResponse(['error' => 'Пароль минимум 6 символов'], 400);
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) jsonResponse(['error' => 'Пользователь с таким email уже существует'], 409);
    $userId = generateUUIDv4();
    $salt   = generateSalt(32);
    $hash   = password_hash($password . $salt, PASSWORD_BCRYPT, ['cost' => 12]);
    try {
        $pdo->prepare("INSERT INTO users (id, username, email, password_hash, salt) VALUES (?,?,?,?,?)")
            ->execute([$userId, $username, $email, $hash, $salt]);
    } catch (PDOException $e) { jsonResponse(['error' => 'Ошибка сервера'], 500); }
    jsonResponse(['success' => true, 'message' => 'Пользователь успешно зарегистрирован',
        'user' => ['id' => $userId, 'username' => $username, 'email' => $email]], 201);
}

if ($method === 'POST' && $route === '/users/login') {
    $in = getJsonInput();
    $email = trim($in['email'] ?? '');
    $password = $in['password'] ?? '';
    if ($email === '' || $password === '') jsonResponse(['error' => 'Email и пароль обязательны'], 400);
    $stmt = $pdo->prepare("SELECT id, username, email, password_hash, salt, role FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($password . $user['salt'], $user['password_hash']))
        jsonResponse(['error' => 'Неверный email или пароль'], 401);
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    jsonResponse(['success' => true, 'message' => 'Успешный вход',
        'user' => ['id' => $user['id'], 'username' => $user['username'], 'email' => $user['email'], 'role' => $user['role']]]);
}

if ($method === 'GET' && $route === '/users/me') {
    requireAuth();
    jsonResponse(['user' => ['id' => $_SESSION['user_id'], 'username' => $_SESSION['username'],
        'email' => $_SESSION['email'], 'role' => $_SESSION['role'] ?? 'user']]);
}

if ($method === 'POST' && $route === '/users/logout') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    jsonResponse(['success' => true, 'message' => 'Вы вышли из системы']);
}

/* Категории */

if ($method === 'GET' && $route === '/categories') {
    jsonResponse(['categories' => $pdo->query("SELECT id, name, slug FROM categories ORDER BY id")->fetchAll()]);
}

/* Корзина */

if ($method === 'GET' && $route === '/cart') {
    requireAuth();
    $stmt = $pdo->prepare("SELECT c.id, c.quantity, p.id AS product_id, p.name, p.slug, p.price, p.image, p.stock, p.brand, cat.slug AS category_slug
        FROM cart c JOIN products p ON c.product_id = p.id JOIN categories cat ON p.category_id = cat.id
        WHERE c.user_id = ? ORDER BY c.created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $items = $stmt->fetchAll();
    $total = 0;
    foreach ($items as &$it) { $it['subtotal'] = $it['price'] * $it['quantity']; $total += $it['subtotal']; }
    unset($it);
    jsonResponse(['items' => $items, 'total' => $total, 'count' => count($items)]);
}

if ($method === 'POST' && $route === '/cart/add') {
    requireAuth();
    $in = getJsonInput();
    $pid = (int)($in['product_id'] ?? 0);
    $qty = (int)($in['quantity'] ?? 1);
    if ($pid <= 0 || $qty <= 0) jsonResponse(['error' => 'Некорректные данные'], 400);
    $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt->execute([$pid]);
    $product = $stmt->fetch();
    if (!$product) jsonResponse(['error' => 'Товар не найден'], 404);
    $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$_SESSION['user_id'], $pid]);
    $existing = $stmt->fetch();
    $newQty = $existing ? $existing['quantity'] + $qty : $qty;
    if ($newQty > $product['stock']) jsonResponse(['error' => 'Недостаточно товара на складе'], 400);
    if ($existing) $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?")->execute([$newQty, $existing['id']]);
    else $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?,?,?)")->execute([$_SESSION['user_id'], $pid, $qty]);
    jsonResponse(['success' => true, 'message' => 'Товар добавлен в корзину']);
}

if ($method === 'PUT' && $route === '/cart/update') {
    requireAuth();
    $in = getJsonInput();
    $cid = (int)($in['cart_id'] ?? 0);
    $qty = (int)($in['quantity'] ?? 1);
    if ($cid <= 0 || $qty <= 0) jsonResponse(['error' => 'Некорректные данные'], 400);
    $stmt = $pdo->prepare("SELECT c.id, p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.id = ? AND c.user_id = ?");
    $stmt->execute([$cid, $_SESSION['user_id']]);
    $item = $stmt->fetch();
    if (!$item) jsonResponse(['error' => 'Товар не найден в корзине'], 404);
    if ($qty > $item['stock']) jsonResponse(['error' => 'Недостаточно товара на складе'], 400);
    $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?")->execute([$qty, $cid]);
    jsonResponse(['success' => true, 'message' => 'Количество обновлено']);
}

if ($method === 'DELETE' && $route === '/cart/remove') {
    requireAuth();
    $cid = (int)(getJsonInput()['cart_id'] ?? 0);
    if ($cid <= 0) jsonResponse(['error' => 'Некорректные данные'], 400);
    $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?")->execute([$cid, $_SESSION['user_id']]);
    jsonResponse(['success' => true, 'message' => 'Товар удалён из корзины']);
}

if ($method === 'DELETE' && $route === '/cart/clear') {
    requireAuth();
    $pdo->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$_SESSION['user_id']]);
    jsonResponse(['success' => true, 'message' => 'Корзина очищена']);
}

/* Заказы */

if ($method === 'POST' && $route === '/orders') {
    requireAuth();
    $in = getJsonInput();
    $address = trim($in['address'] ?? '');
    $phone   = trim($in['phone'] ?? '');
    $comment = trim($in['comment'] ?? '');
    if ($address === '' || $phone === '') jsonResponse(['error' => 'Адрес и телефон обязательны'], 400);
    $stmt = $pdo->prepare("SELECT c.product_id, c.quantity, p.name, p.price, p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $cartItems = $stmt->fetchAll();
    if (!$cartItems) jsonResponse(['error' => 'Корзина пуста'], 400);
    foreach ($cartItems as $it)
        if ($it['stock'] < $it['quantity']) jsonResponse(['error' => "Товар '{$it['name']}' закончился на складе"], 400);
    $total = 0;
    foreach ($cartItems as $it) $total += $it['price'] * $it['quantity'];
    $pdo->beginTransaction();
    try {
        $pdo->prepare("INSERT INTO orders (user_id, total, shipping_address, phone, comment) VALUES (?,?,?,?,?)")
            ->execute([$_SESSION['user_id'], $total, $address, $phone, $comment]);
        $orderId = $pdo->lastInsertId();
        $ins = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity) VALUES (?,?,?,?,?)");
        $upd = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
        foreach ($cartItems as $it) {
            $ins->execute([$orderId, $it['product_id'], $it['name'], $it['price'], $it['quantity']]);
            $upd->execute([$it['quantity'], $it['product_id']]);
        }
        $pdo->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$_SESSION['user_id']]);
        $pdo->commit();
        jsonResponse(['success' => true, 'message' => 'Заказ #' . $orderId . ' успешно оформлен!', 'order_id' => $orderId], 201);
    } catch (Exception $e) {
        $pdo->rollBack();
        jsonResponse(['error' => 'Ошибка при оформлении заказа'], 500);
    }
}

if ($method === 'GET' && $route === '/orders') {
    requireAuth();
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $orders = $stmt->fetchAll();
    $ins = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
    foreach ($orders as &$o) { $ins->execute([$o['id']]); $o['items'] = $ins->fetchAll(); }
    unset($o);
    jsonResponse(['orders' => $orders]);
}

/* Гарантия */

if ($method === 'GET' && $route === '/warranty') {
    requireAuth();
    $oid = (int)($_GET['order_id'] ?? 0);
    if ($oid <= 0) jsonResponse(['error' => 'Укажите номер заказа'], 400);
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$oid, $_SESSION['user_id']]);
    $order = $stmt->fetch();
    if (!$order) jsonResponse(['error' => 'Заказ не найден или принадлежит другому пользователю'], 404);
    $stmt = $pdo->prepare("SELECT oi.product_name, oi.quantity, c.slug AS category_slug, c.name AS category_name
        FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id LEFT JOIN categories c ON p.category_id = c.id
        WHERE oi.order_id = ?");
    $stmt->execute([$oid]);
    $rows = $stmt->fetchAll();
    $purchase = new DateTime($order['created_at']);
    $now = new DateTime();
    $items = [];
    foreach ($rows as $r) {
        $months = warrantyMonths($r['category_slug'] ?? '');
        $expires = (clone $purchase)->modify("+$months months");
        $days = (int)$now->diff($expires)->format('%r%a');
        $items[] = [
            'product_name' => $r['product_name'],
            'quantity' => (int)$r['quantity'],
            'category_name' => $r['category_name'] ?? '—',
            'warranty_months' => $months,
            'purchased_at' => $purchase->format('Y-m-d'),
            'expires_at' => $expires->format('Y-m-d'),
            'days_left' => max(0, $days),
            'active' => $order['status'] !== 'cancelled' && $days >= 0,
        ];
    }
    jsonResponse(['order' => ['id' => (int)$order['id'], 'created_at' => $order['created_at'],
        'status' => $order['status'], 'total' => $order['total']], 'items' => $items]);
}

/* Фото товаров */

if ($method === 'POST' && $route === '/admin/images/warmup') {
    requireAdmin();
    set_time_limit(300);
    $force = !empty(getJsonInput()['force']);
    $rows = $pdo->query("SELECT p.slug, p.name, p.brand, c.slug AS category_slug
        FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.id")->fetchAll();
    $ok = 0; $fail = 0; $report = []; $streak = 0;
    foreach ($rows as $r) {
        $res = pcimg_resolve($r, $force);
        if (!empty($res['ok'])) {
            $ok++; $streak = 0;
            $report[] = ['name' => $r['name'], 'ok' => true, 'info' => $res['source'] . ($res['cached'] ? ' (кэш)' : '')];
        } else {
            $fail++; $streak++;
            $report[] = ['name' => $r['name'], 'ok' => false, 'info' => $res['reason'] ?: 'нет источника'];
        }
        if ($streak >= 3 && $ok === 0) {
            $report[] = ['name' => 'Остальные товары', 'ok' => false, 'info' => 'Сеть недоступна с сервера — попытки остановлены'];
            break;
        }
    }
    jsonResponse(['success' => true, 'ok' => $ok, 'failed' => $fail, 'report' => $report,
        'writable' => is_writable(pcimg_dir()), 'curl' => function_exists('curl_init')]);
}

if ($method === 'POST' && $route === '/admin/images/refresh') {
    requireAdmin();
    set_time_limit(120);
    $pid = (int)(getJsonInput()['product_id'] ?? 0);
    if ($pid <= 0) jsonResponse(['error' => 'Некорректный товар'], 400);
    $stmt = $pdo->prepare("SELECT p.slug, p.name, p.brand, c.slug AS category_slug FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
    $stmt->execute([$pid]);
    $p = $stmt->fetch();
    if (!$p) jsonResponse(['error' => 'Товар не найден'], 404);
    $res = pcimg_resolve($p, true);
    $paths = pcimg_paths(pcimg_key($p['slug'], $p['name']));
    $url = '/image.php?slug=' . rawurlencode($p['slug']) . '&name=' . rawurlencode($p['name'])
         . '&brand=' . rawurlencode($p['brand'] ?? '') . '&cat=' . rawurlencode($p['category_slug'])
         . '&v=' . (is_file($paths['bin']) ? filemtime($paths['bin']) : time());
    jsonResponse(['success' => $res['ok'], 'url' => $url,
        'message' => $res['ok'] ? 'Фото обновлено: ' . $res['source'] : 'Источник не найден — показана фирменная карточка',
        'reason' => $res['reason']]);
}

/* Админ */

if ($method === 'GET' && $route === '/admin/products') {
    requireAdmin();
    jsonResponse(['products' => $pdo->query("SELECT p.*, c.name AS category_name, c.slug AS category_slug
        FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC")->fetchAll()]);
}

if ($method === 'POST' && $route === '/admin/products') {
    requireAdmin();
    $in = getJsonInput();
    $name = trim($in['name'] ?? '');
    $cid = (int)($in['category_id'] ?? 0);
    $price = (float)($in['price'] ?? 0);
    if ($name === '' || $cid <= 0 || $price <= 0) jsonResponse(['error' => 'Заполните обязательные поля'], 400);
    $old = (float)($in['old_price'] ?? 0) ?: null;
    $specs = normalizeSpecs($in['specifications'] ?? '{}');
    $slug = transliterate($name) . '-' . time();
    $pdo->prepare("INSERT INTO products (category_id, name, slug, description, price, old_price, image, stock, brand, specifications, is_featured) VALUES (?,?,?,?,?,?,?,?,?,?,?)")
        ->execute([$cid, $name, $slug, trim($in['description'] ?? ''), $price, $old,
            trim($in['image'] ?? ''), (int)($in['stock'] ?? 0), trim($in['brand'] ?? ''), $specs, !empty($in['is_featured']) ? 1 : 0]);
    jsonResponse(['success' => true, 'message' => 'Товар добавлен'], 201);
}

if ($method === 'PUT' && preg_match('#^/admin/products/(\d+)$#', $route, $m)) {
    requireAdmin();
    $in = getJsonInput();
    $name = trim($in['name'] ?? '');
    $cid = (int)($in['category_id'] ?? 0);
    $price = (float)($in['price'] ?? 0);
    if ($name === '' || $cid <= 0 || $price <= 0) jsonResponse(['error' => 'Заполните обязательные поля'], 400);
    $pdo->prepare("UPDATE products SET name=?, category_id=?, description=?, price=?, old_price=?, image=?, stock=?, brand=?, specifications=?, is_featured=? WHERE id=?")
        ->execute([$name, $cid, trim($in['description'] ?? ''), $price, (float)($in['old_price'] ?? 0) ?: null,
            trim($in['image'] ?? ''), (int)($in['stock'] ?? 0), trim($in['brand'] ?? ''),
            normalizeSpecs($in['specifications'] ?? '{}'), !empty($in['is_featured']) ? 1 : 0, $m[1]]);
    jsonResponse(['success' => true, 'message' => 'Товар обновлён']);
}

if ($method === 'DELETE' && preg_match('#^/admin/products/(\d+)$#', $route, $m)) {
    requireAdmin();
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM order_items WHERE product_id = ?");
    $stmt->execute([$m[1]]);
    if ((int)$stmt->fetchColumn() > 0)
        jsonResponse(['error' => 'Товар участвует в заказах — удаление запрещено. Обнулите остаток или отредактируйте товар.'], 409);
    $pdo->prepare("DELETE FROM cart WHERE product_id = ?")->execute([$m[1]]);
    $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$m[1]]);
    jsonResponse(['success' => true, 'message' => 'Товар удалён']);
}

if ($method === 'GET' && $route === '/admin/orders') {
    requireAdmin();
    $orders = $pdo->query("SELECT o.*, u.username, u.email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC")->fetchAll();
    $ins = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
    foreach ($orders as &$o) { $ins->execute([$o['id']]); $o['items'] = $ins->fetchAll(); }
    unset($o);
    jsonResponse(['orders' => $orders]);
}

if ($method === 'PUT' && preg_match('#^/admin/orders/(\d+)/status$#', $route, $m)) {
    requireAdmin();
    $status = getJsonInput()['status'] ?? '';
    if (!in_array($status, ['pending', 'processing', 'shipped', 'delivered', 'cancelled'], true))
        jsonResponse(['error' => 'Некорректный статус'], 400);
    $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$status, $m[1]]);
    jsonResponse(['success' => true, 'message' => 'Статус обновлён']);
}

if ($method === 'GET' && $route === '/admin/stats') {
    requireAdmin();
    jsonResponse([
        'total_orders'   => (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
        'total_revenue'  => (float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status != 'cancelled'")->fetchColumn(),
        'total_users'    => (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
        'total_products' => (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn(),
    ]);
}

jsonResponse(['error' => 'Endpoint not found'], 404);