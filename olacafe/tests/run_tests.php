<?php
/**
 * Автотесты через HTTP. Запуск (сайт должен работать, БД — с тестовыми данными из sql/seed.sql):
 *   php tests/run_tests.php http://localhost:8080
 * Переменные окружения DB_HOST/DB_NAME/DB_USER/DB_PASS — как в config.php (нужны только для очистки тестовых записей).
 */
$base = rtrim($argv[1] ?? 'http://127.0.0.1:8080', '/');
require __DIR__ . '/../config.php';
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);

class Client {
  public string $jar; public string $base; public array $last = [];
  function __construct(string $base) { $this->base = $base; $this->jar = tempnam(sys_get_temp_dir(), 'jar'); }
  function req(string $method, string $path, $data = null, bool $json = false, ?string $csrf = null): array {
    $ch = curl_init($this->base . '/' . ltrim($path, '/'));
    $h = ['Accept: ' . ($json ? 'application/json' : 'text/html')];
    if ($csrf) $h[] = 'X-CSRF-Token: ' . $csrf;
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_COOKIEJAR => $this->jar, CURLOPT_COOKIEFILE => $this->jar, CURLOPT_HEADER => true, CURLOPT_FOLLOWLOCATION => false, CURLOPT_TIMEOUT => 15]);
    if ($method === 'POST') {
      curl_setopt($ch, CURLOPT_POST, true);
      if ($json) { $h[] = 'Content-Type: application/json'; curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data)); }
      else curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, $h);
    $raw = curl_exec($ch); $hs = curl_getinfo($ch, CURLINFO_HEADER_SIZE); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
    $head = substr($raw, 0, $hs); $body = substr($raw, $hs);
    preg_match('/^Location:\s*(.+)$/mi', $head, $m);
    return $this->last = ['code' => $code, 'body' => $body, 'loc' => trim($m[1] ?? ''), 'json' => json_decode($body, true)];
  }
  function get(string $p, bool $json = false) { return $this->req('GET', $p, null, $json); }
  function token(): string { $r = $this->get('index.php'); preg_match('/name="csrf-token" content="([a-f0-9]+)"/', $r['body'], $m); return $m[1] ?? ''; }
  function post(string $p, array $d, ?string $tok = null) { $d['_csrf'] = $tok ?? $this->token(); return $this->req('POST', $p, $d); }
  function api(string $p, array $d, ?string $tok = null) { return $this->req('POST', $p, $d, true, $tok ?? $this->token()); }
  function login(string $email, string $pass) { return $this->post('login.php', ['email' => $email, 'password' => $pass]); }
}

$pass = 0; $fail = 0; $n = 0;
function t(string $name, bool $ok, string $info = '') { global $pass, $fail, $n; $n++; $ok ? $pass++ : $fail++; printf("%s TC%02d  %s%s\n", $ok ? '✅' : '❌', $n, $name, ($ok || !$info) ? '' : "  ← $info"); }

$stamp = (string)time(); $emailA = "test_a_$stamp@mail.com"; $emailB = "test_b_$stamp@mail.com";
$A = new Client($base); $B = new Client($base); $G = new Client($base); $ADM = new Client($base);

echo "== Регистрация и вход ==\n";
$r = $G->post('register.php', ['first_name' => 'Тест', 'last_name' => 'Один', 'email' => $emailA, 'password' => 'secret1', 'confirm' => 'secret1']);
t('Регистрация с валидными данными → редирект на вход, пользователь в БД', $r['code'] === 302 && str_contains($r['loc'], 'login.php') && $pdo->query("SELECT COUNT(*) c FROM users WHERE email='$emailA'")->fetch()['c'] == 1, "code={$r['code']}");
$hash = $pdo->query("SELECT password_hash FROM users WHERE email='$emailA'")->fetch()['password_hash'];
t('Пароль хранится как bcrypt-хеш, а не открытым текстом', str_starts_with($hash, '$2y$') && $hash !== 'secret1');
$r = $G->post('register.php', ['first_name' => 'Т', 'last_name' => '', 'email' => 'не-почта', 'password' => '123', 'confirm' => '456']);
t('Регистрация с неверными данными → 200 и сообщения об ошибках', $r['code'] === 200 && str_contains($r['body'], 'Введите корректный email') && str_contains($r['body'], 'не короче 6') && str_contains($r['body'], 'Пароли не совпадают') && str_contains($r['body'], 'Введите фамилию'));
$r = $G->post('register.php', ['first_name' => 'Тест', 'last_name' => 'Один', 'email' => strtoupper($emailA), 'password' => 'secret1', 'confirm' => 'secret1']);
t('Повторная регистрация того же email (в другом регистре) отклоняется', $r['code'] === 200 && str_contains($r['body'], 'уже зарегистрирован'));
$r = $G->get("api/check_email.php?email=" . urlencode($emailA), true);
t('AJAX-проверка email: занятый → available=false, свободный → true', $r['json']['available'] === false && $G->get('api/check_email.php?email=free_' . $stamp . '@mail.com', true)['json']['available'] === true);
$r = $A->login($emailA, 'wrongpass');
t('Вход с неверным паролем → ошибка, сессия не создаётся', $r['code'] === 200 && str_contains($r['body'], 'Неверный пароль') && $A->get('profile.php')['code'] === 302);
$r = $A->post('login.php', ['email' => "' OR '1'='1", 'password' => "' OR '1'='1"]);
t('SQL-инъекция в форме входа не проходит', $r['code'] === 200 && $A->get('profile.php')['code'] === 302);
$r = $A->login($emailA, 'secret1');
t('Вход с верными данными → редирект, профиль доступен', $r['code'] === 302 && $A->get('profile.php')['code'] === 200);

echo "\n== Права доступа ==\n";
t('Гость открывает админку → редирект на вход', $G->get('admin/index.php')['code'] === 302);
t('Обычный пользователь открывает админку → 403', $A->get('admin/index.php')['code'] === 403 && $A->get('admin/users.php')['code'] === 403);
$r = $A->api('api/admin_status.php', ['type' => 'order', 'id' => 1, 'status' => 'served']);
t('Обычный пользователь вызывает admin API → 403 JSON', $r['code'] === 403 && ($r['json']['ok'] ?? true) === false);
$r = $G->req('POST', 'api/cart.php', ['action' => 'add', 'id' => 1], true);
t('POST без CSRF-токена отклоняется (419)', $r['code'] === 419);
$r = $A->req('POST', 'profile.php', ['action' => 'update', 'first_name' => 'Хакер', 'last_name' => 'Х']);
t('Форма без CSRF-токена отклоняется (419), данные не меняются', $r['code'] === 419 && $pdo->query("SELECT first_name FROM users WHERE email='$emailA'")->fetch()['first_name'] === 'Тест');

echo "\n== Меню, поиск, безопасность вывода ==\n";
$r = $G->get('api/menu.php?q=' . urlencode("' OR 1=1 --"), true);
t('SQL-инъекция в поиске меню безвредна (0 результатов, без ошибки)', $r['code'] === 200 && $r['json']['total'] === 0);
t('Некорректная сортировка/категория → 422', $G->get('api/menu.php?sort=DROP', true)['code'] === 422 && $G->get('api/menu.php?cat=nope', true)['code'] === 422);
$r = $G->get('api/menu.php?page=9999', true);
t('Граничный случай: page=9999 сводится к последней странице', $r['code'] === 200 && $r['json']['page'] === $r['json']['pages'] && count($r['json']['items']) > 0);
$r = $G->get('api/menu.php?price=gt&sort=price_asc', true); $prices = array_column($r['json']['items'], 'price');
t('Фильтр цены «от 3000» + сортировка по возрастанию работают', $prices && min($prices) > 3000 && $prices === array_values(array_filter($prices)) && $prices == (function ($p) { sort($p); return $p; })($prices));
$A->post('profile.php', ['action' => 'update', 'first_name' => '<script>alert(1)</script>', 'last_name' => 'Один', 'phone' => '', 'dob' => '']);
$body = $A->get('profile.php')['body'];
t('XSS: <script> в имени выводится экранированным', !str_contains($body, '<script>alert(1)</script>') && str_contains($body, '&lt;script&gt;alert(1)&lt;/script&gt;'));
$A->post('profile.php', ['action' => 'update', 'first_name' => 'Тест', 'last_name' => 'Один', 'phone' => '+7 777 000 00 00', 'dob' => '2000-05-05']);
t('Профиль: обновление имени, телефона и даты сохраняется', $pdo->query("SELECT phone FROM users WHERE email='$emailA'")->fetch()['phone'] === '+7 777 000 00 00');
$r = $A->post('profile.php', ['action' => 'update', 'first_name' => 'Тест', 'last_name' => 'Один', 'phone' => 'abc', 'dob' => '2999-01-01']);
t('Профиль: неверный телефон и дата из будущего отклоняются', $r['code'] === 200 && str_contains($r['body'], 'Неверный номер телефона') && str_contains($r['body'], 'Неверная дата'));

echo "\n== Корзина и заказ ==\n";
$tok = $A->token();
$r = $A->api('api/cart.php', ['action' => 'add', 'id' => 1], $tok); $r2 = $A->api('api/cart.php', ['action' => 'add', 'id' => 9], $tok);
t('Добавление в корзину (AJAX) возвращает счётчик и сумму', $r['json']['count'] === 1 && $r2['json']['count'] === 2 && $r2['json']['total'] === 2800 + 1200);
t('Несуществующее блюдо в корзину → 404', $A->api('api/cart.php', ['action' => 'add', 'id' => 99999], $tok)['code'] === 404);
$r = $A->api('api/cart.php', ['action' => 'change', 'id' => 1, 'delta' => 500], $tok);
t('Граничный случай: количество ограничено 50', $r['json']['lines'][0]['qty'] === 50 || $r['json']['lines'][1]['qty'] === 50);
$A->api('api/cart.php', ['action' => 'change', 'id' => 1, 'delta' => -49], $tok);
$r = $A->post('order.php', ['table_id' => '999', 'waiter_id' => '', 'comment' => str_repeat('я', 201)]);
t('Заказ с неверным столом/официантом/длинным комментарием отклоняется', $r['code'] === 200 && str_contains($r['body'], 'Выберите стол из списка') && str_contains($r['body'], 'Выберите официанта') && str_contains($r['body'], 'не длиннее 200'));
$before = (int)$pdo->query('SELECT COUNT(*) c FROM orders')->fetch()['c'];
$r = $A->post('order.php', ['table_id' => '3', 'waiter_id' => '2', 'comment' => 'тест']);
preg_match('~id=(\d+)~', $r['loc'], $m); $orderId = (int)($m[1] ?? 0);
$o = $pdo->query("SELECT total FROM orders WHERE id=$orderId")->fetch(); $items = $pdo->query("SELECT SUM(quantity*unit_price) s, COUNT(*) c FROM order_items WHERE order_id=$orderId")->fetch();
t('Заказ создан транзакцией: сумма = сумма позиций по ценам из БД', $r['code'] === 302 && $orderId > 0 && (int)$o['total'] === (int)$items['s'] && (int)$items['c'] === 2, "loc={$r['loc']}");
t('После оформления корзина очищена', cart_empty($A));
function cart_empty(Client $c) { $r = $c->get('cart.php'); return str_contains($r['body'], '"lines":[]'); }
$r = $B->post('register.php', ['first_name' => 'Тест', 'last_name' => 'Два', 'email' => $emailB, 'password' => 'secret2', 'confirm' => 'secret2']); $B->login($emailB, 'secret2');
t('Чужой заказ недоступен другому пользователю (404)', $B->get("confirmation.php?type=order&id=$orderId")['code'] === 404 && $B->get("payment.php?id=$orderId")['code'] === 404 && $A->get("confirmation.php?type=order&id=$orderId")['code'] === 200);
$r = $A->post('payment.php', ['id' => $orderId, 'method' => 'bitcoin']);
t('Неверный способ оплаты отклоняется', str_contains($A->get("payment.php?id=$orderId")['body'], 'Способ:') === false);
$A->post('payment.php', ['id' => $orderId, 'method' => 'kaspi']);
t('Оплата: способ сохраняется в таблице payments (pending)', $pdo->query("SELECT status, method FROM payments WHERE order_id=$orderId")->fetch() == ['status' => 'pending', 'method' => 'kaspi']);
$r = $B->post('dish.php?id=1', ['id' => 1, 'rating' => 5, 'body' => 'x']);
t('Отзыв без заказа этого блюда отклоняется', $pdo->query("SELECT COUNT(*) c FROM reviews WHERE user_id=(SELECT id FROM users WHERE email='$emailB')")->fetch()['c'] == 0);
$A->post('dish.php?id=1', ['id' => 1, 'rating' => 5, 'body' => 'Отлично']);
t('Отзыв после заказа сохраняется; повторный — обновляет, а не дублирует', ($A->post('dish.php?id=1', ['id' => 1, 'rating' => 4, 'body' => 'Хорошо']) && $pdo->query("SELECT COUNT(*) c, MAX(rating) r FROM reviews WHERE dish_id=1 AND user_id=(SELECT id FROM users WHERE email='$emailA')")->fetch() == ['c' => 1, 'r' => 4]));

echo "\n== Бронирование ==\n";
$tomorrow = date('Y-m-d', strtotime('+3 days')); $base_res = ['name' => 'Тест Один', 'phone' => '+7 777 000 00 00', 'guests' => '2', 'time' => '19:00', 'date' => $tomorrow, 'preference' => '', 'comment' => ''];
$r = $A->post('reserve.php', ['date' => date('Y-m-d', strtotime('-1 day'))] + $base_res);
t('Бронь на прошедшую дату отклоняется', $r['code'] === 200 && str_contains($r['body'], 'не может быть в прошлом'));
foreach (['0', '21', 'abc'] as $g) $rg[] = str_contains($A->post('reserve.php', ['guests' => $g] + $base_res)['body'], 'от 1 до 20');
t('Граничные значения числа гостей (0, 21, текст) отклоняются', !in_array(false, $rg, true));
$r = $A->post('reserve.php', ['time' => '03:00'] + $base_res);
t('Недопустимое время (вне слотов) отклоняется', str_contains($r['body'], 'Недопустимое время'));
$r = $A->post('reserve.php', ['guests' => '12'] + $base_res);
t('Компания больше самого большого стола (12 > 10) → «нет свободных столов»', str_contains($r['body'], 'нет свободных столов'));
$r = $A->post('reserve.php', $base_res); preg_match('~id=(\d+)~', $r['loc'], $m); $resId = (int)($m[1] ?? 0);
t('Валидная бронь создаётся, стол назначается автоматически', $r['code'] === 302 && $resId > 0 && $pdo->query("SELECT table_id FROM reservations WHERE id=$resId")->fetch()['table_id'] !== null);
$r = $A->post('reserve.php', $base_res);
t('Повторная бронь на то же время тем же гостем отклоняется', str_contains($r['body'], 'уже есть бронь'));
$s = $A->get("api/slots.php?date=$tomorrow&guests=2", true)['json']['slots']; $slot = array_values(array_filter($s, fn($x) => $x['time'] === '19:00'))[0];
t('AJAX-слоты: время 19:00 по-прежнему доступно (свободных столов несколько)', $slot['free'] === true && count($s) === 23);
$A->post('profile.php', ['action' => 'cancel_reservation', 'id' => $resId]);
t('Гость отменяет свою бронь', $pdo->query("SELECT status FROM reservations WHERE id=$resId")->fetch()['status'] === 'cancelled');
$B->post('profile.php', ['action' => 'cancel_reservation', 'id' => 1]);
t('Гость не может отменить чужую бронь', $pdo->query("SELECT status FROM reservations WHERE id=1")->fetch()['status'] !== 'cancelled');

echo "\n== Админка ==\n";
$ADM->login('admin@olacafe.kz', 'admin123');
t('Администратор входит и видит админку', $ADM->get('admin/index.php')['code'] === 200 && $ADM->get('admin/orders.php?status=new&page=1')['code'] === 200);
$r = $ADM->api('api/admin_status.php', ['type' => 'order', 'id' => $orderId, 'status' => 'served']);
t('Смена статуса заказа на «Подан» → платёж становится paid (транзакция)', $r['json']['ok'] === true && $pdo->query("SELECT status FROM payments WHERE order_id=$orderId")->fetch()['status'] === 'paid');
t('Неверный статус → 422, несуществующий заказ → 404', $ADM->api('api/admin_status.php', ['type' => 'order', 'id' => $orderId, 'status' => 'hack'])['code'] === 422 && $ADM->api('api/admin_status.php', ['type' => 'order', 'id' => 999999, 'status' => 'new'])['code'] === 404);
$total = (int)$pdo->query("SELECT total FROM orders WHERE id=$orderId")->fetch()['total'];
$r = $ADM->post('admin/returns.php', ['order_id' => $orderId, 'amount' => $total + 1, 'reason' => 'тест', 'items_text' => '']);
t('Возврат больше суммы заказа отклоняется', str_contains($r['body'], 'больше остатка'));
$r = $ADM->post('admin/returns.php', ['order_id' => $orderId, 'amount' => $total, 'reason' => 'Полный возврат', 'items_text' => '']);
t('Полный возврат: запись в returns и платёж → refunded', $r['code'] === 302 && $pdo->query("SELECT status FROM payments WHERE order_id=$orderId")->fetch()['status'] === 'refunded');
$r = $ADM->post('admin/returns.php', ['order_id' => $orderId, 'amount' => 1, 'reason' => 'ещё', 'items_text' => '']);
t('Повторный возврат сверх остатка отклоняется', str_contains($r['body'], 'больше остатка'));
$ADM->post('admin/menu.php', ['action' => 'delete', 'id' => 1]);
t('Удаление блюда, которое есть в заказах, блокируется внешним ключом и не ломает сайт', (int)$pdo->query('SELECT COUNT(*) c FROM dishes WHERE id=1')->fetch()['c'] === 1 && str_contains($ADM->get('admin/menu.php')['body'], 'удалить нельзя'));
$r = $ADM->post('admin/dish_form.php', ['name' => '', 'category_id' => '', 'price' => '-5']);
t('Форма блюда: пустое название, нет категории, отрицательная цена → ошибки', str_contains($r['body'], 'Название: 1') && str_contains($r['body'], 'Выберите категорию') && str_contains($r['body'], 'целое число'));
$r = $ADM->post('admin/dish_form.php', ['name' => 'Тестовое блюдо ' . $stamp, 'category_id' => '1', 'price' => '999', 'is_visible' => 'on']);
$newId = (int)($pdo->query("SELECT id FROM dishes WHERE name='Тестовое блюдо $stamp'")->fetch()['id'] ?? 0);
t('Админ добавляет блюдо (Create) → оно появляется в API меню', $newId > 0 && in_array($newId, array_column($G->get('api/menu.php?q=' . urlencode("Тестовое блюдо $stamp"), true)['json']['items'], 'id')));
$ADM->post('admin/dish_form.php', ['id' => $newId, 'name' => "Тестовое блюдо $stamp", 'category_id' => '1', 'price' => '1111', 'is_visible' => 'on']);
t('Админ меняет цену блюда (Update)', (int)$pdo->query("SELECT price FROM dishes WHERE id=$newId")->fetch()['price'] === 1111);
$ADM->post('admin/menu.php', ['action' => 'delete', 'id' => $newId]);
t('Админ удаляет блюдо без заказов (Delete)', (int)$pdo->query("SELECT COUNT(*) c FROM dishes WHERE id=$newId")->fetch()['c'] === 0);
$ADM->post('admin/users.php', ['action' => 'delete', 'id' => $pdo->query("SELECT id FROM users WHERE email='admin@olacafe.kz'")->fetch()['id']]);
t('Админ не может удалить сам себя', (int)$pdo->query("SELECT COUNT(*) c FROM users WHERE email='admin@olacafe.kz'")->fetch()['c'] === 1);

echo "\n== Выход ==\n";
$A->get('logout.php');
t('GET-запрос на logout.php не завершает сессию (только POST с токеном)', $A->get('profile.php')['code'] === 200);
$A->post('logout.php', []);
t('Выход (POST + CSRF) уничтожает сессию', $A->get('profile.php')['code'] === 302);

// Очистка тестовых данных
$pdo->exec("DELETE FROM users WHERE email IN ('$emailA','$emailB')");
$pdo->exec("DELETE FROM orders WHERE user_id IS NULL AND id = $orderId");
echo "\nИтого: $pass из $n пройдено" . ($fail ? ", ПРОВАЛЕНО: $fail" : '') . "\n";
exit($fail ? 1 : 0);
