<?php
declare(strict_types=1);
require_once __DIR__ . '/../config.php';

error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');

session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_name('olasess');
session_start();
if (isset($_SESSION['last']) && time() - $_SESSION['last'] > 7200) { session_unset(); session_regenerate_id(true); }  // 2 ч бездействия
$_SESSION['last'] = time();

header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

define('IS_API', str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/api/'));

function detect_base(): string {
  $root = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
  $proj = realpath(__DIR__ . '/..') ?: '';
  if ($root !== '' && str_starts_with($proj, $root)) return rtrim(str_replace('\\', '/', substr($proj, strlen($root))), '/');
  return '';
}
define('BASE_URL', detect_base());

const ORDER_STATUS = ['new' => 'Принят', 'cooking' => 'Готовится', 'ready' => 'Готов', 'served' => 'Подан', 'cancelled' => 'Отменён'];
const RES_STATUS   = ['new' => 'Новая', 'confirmed' => 'Подтверждена', 'cancelled' => 'Отменена'];
const PAY_METHODS  = ['kaspi' => ['Kaspi', '🔴', '#f14635', 'https://kaspi.kz'], 'halyk' => ['Halyk Bank', '🟢', '#2b9e5b', 'https://halykbank.kz'], 'cash' => ['Наличными официанту', '💵', '#c9a87c', '']];
const TIME_SLOTS   = ['11:00','11:30','12:00','12:30','13:00','13:30','14:00','14:30','15:00','15:30','16:00','16:30','17:00','17:30','18:00','18:30','19:00','19:30','20:00','20:30','21:00','21:30','22:00'];

/* ---------- общие помощники ---------- */
function e($s): string { return htmlspecialchars((string)($s ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $path = ''): string { return BASE_URL . '/' . ltrim($path, '/'); }
function money($n): string { return number_format((float)$n, 0, '', ' ') . ' ₸'; }
function redirect(string $path): never { header('Location: ' . (str_starts_with($path, 'http') ? $path : url($path))); exit; }
function len(string $s): int { return function_exists('mb_strlen') ? mb_strlen($s) : strlen($s); }
function fmt_date(?string $d): string {
  if (!$d) return '—';
  $m = ['января','февраля','марта','апреля','мая','июня','июля','августа','сентября','октября','ноября','декабря'];
  $t = strtotime($d); return date('j', $t) . ' ' . $m[(int)date('n', $t) - 1] . ' ' . date('Y', $t);
}
function today(): string { return date('Y-m-d'); }
function flash(string $type, string $msg): void { $_SESSION['flash'][] = [$type, $msg]; }
function take_flash(): array { $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f; }

function json_out(array $data, int $code = 200): never {
  http_response_code($code);
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  exit;
}
function json_error(string $msg, int $code = 400): never { json_out(['ok' => false, 'error' => $msg], $code); }
function json_input(): array { $d = json_decode(file_get_contents('php://input') ?: '', true); return is_array($d) ? $d : []; }

/* ---------- база данных ---------- */
function db(): PDO {
  static $pdo = null;
  if ($pdo) return $pdo;
  $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ]);
  return $pdo;
}
function q(string $sql, array $p = []): PDOStatement { $st = db()->prepare($sql); $st->execute($p); return $st; }
function one(string $sql, array $p = []): ?array { return q($sql, $p)->fetch() ?: null; }
function all(string $sql, array $p = []): array { return q($sql, $p)->fetchAll(); }
function val(string $sql, array $p = []) { $r = q($sql, $p)->fetchColumn(); return $r === false ? null : $r; }

/* ---------- обработка ошибок ---------- */
function fail_page(int $code, string $title, string $msg): never {
  if (IS_API) json_error($msg, $code);
  http_response_code($code);
  $page = 'error'; $pageTitle = $title;
  require __DIR__ . '/header.php';
  echo '<div class="page active"><div class="narrow"><div class="info-box" style="margin:40px 0"><h1 class="sec-title">' . e($title) . '</h1><p>' . e($msg) . '</p><a class="lnk" href="' . e(url('index.php')) . '">На главную</a></div></div></div>';
  require __DIR__ . '/footer.php';
  exit;
}
set_exception_handler(function (Throwable $ex) {
  error_log('[ola-cafe] ' . $ex->getMessage() . ' @ ' . $ex->getFile() . ':' . $ex->getLine());
  $msg = APP_DEBUG ? $ex->getMessage() : 'Что-то пошло не так на сервере. Попробуйте ещё раз позже.';
  if ($ex instanceof PDOException && !APP_DEBUG) $msg = 'Ошибка базы данных. Попробуйте ещё раз позже.';
  fail_page(500, 'Ошибка сервера', $msg);
});

/* ---------- CSRF ---------- */
function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">'; }
function csrf_ok(): bool {
  $t = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
  return is_string($t) && hash_equals(csrf_token(), $t);
}
function csrf_require(): void { if (!csrf_ok()) fail_page(419, 'Сессия устарела', 'Обновите страницу и повторите действие.'); }
function is_post(): bool { return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'; }

/* ---------- авторизация и роли ---------- */
function current_user(bool $fresh = false): ?array {
  static $u = false;
  if ($u !== false && !$fresh) return $u;
  $id = $_SESSION['uid'] ?? null;
  if (!$id) return $u = null;
  $u = one('SELECT id, first_name, last_name, email, phone, dob, role FROM users WHERE id = ?', [$id]);
  if (!$u) unset($_SESSION['uid']);
  return $u;
}
function require_login(): array {
  $u = current_user();
  if ($u) return $u;
  if (IS_API) json_error('Войдите в аккаунт', 401);
  $_SESSION['next'] = $_SERVER['REQUEST_URI'] ?? '';
  redirect('login.php');
}
function require_admin(): array {
  $u = require_login();
  if ($u['role'] !== 'admin') fail_page(403, 'Доступ запрещён', 'Эта страница только для администраторов.');
  return $u;
}
function login_user(int $id): void { session_regenerate_id(true); $_SESSION['uid'] = $id; unset($_SESSION['fails'], $_SESSION['lock']); }
function logout_user(): void {
  $_SESSION = [];
  if (ini_get('session.use_cookies')) { $p = session_get_cookie_params(); setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'] ?? '', (bool)$p['secure'], true); }
  session_destroy();
}

/* ---------- валидация ---------- */
function v_email(string $s): bool { return (bool)filter_var($s, FILTER_VALIDATE_EMAIL) && len($s) <= 120; }
function v_phone(string $s): bool { return (bool)preg_match('/^\+?[0-9\s()-]{7,16}$/', $s); }
function v_date(string $s): bool { $d = DateTime::createFromFormat('Y-m-d', $s); return $d && $d->format('Y-m-d') === $s; }
function post(string $k): string { $v = $_POST[$k] ?? ''; return is_string($v) ? trim($v) : ''; }
function old(array $src, string $k, string $d = ''): string { return e($src[$k] ?? $d); }
function err_html(array $errors, string $k): string { return isset($errors[$k]) ? '<div class="field-err">⚠ ' . e($errors[$k]) . '</div>' : ''; }
function inv(array $errors, string $k): string { return isset($errors[$k]) ? ' invalid' : ''; }

/* ---------- корзина (сессия) ---------- */
function cart_get(): array { return $_SESSION['cart'] ?? []; }
function cart_count(): int { return array_sum(array_column(cart_get(), 'qty')); }
/** Строки корзины с актуальными ценами из БД (цены с клиента не принимаются). */
function cart_lines(): array {
  $cart = cart_get(); if (!$cart) return [];
  $ids = array_keys($cart);
  $rows = all('SELECT id, name, price, emoji, photo_url FROM dishes WHERE is_visible = 1 AND id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')', $ids);
  $lines = [];
  foreach ($rows as $r) { $c = $cart[$r['id']]; $r['photo_url'] = photo_src($r['photo_url']); $lines[] = $r + ['qty' => $c['qty'], 'comment' => $c['comment'], 'sum' => $r['price'] * $c['qty']]; }
  // выкинуть из сессии блюда, которых больше нет
  $_SESSION['cart'] = array_intersect_key($cart, array_column($lines, null, 'id'));
  return $lines;
}
function cart_total(array $lines): int { return (int)array_sum(array_column($lines, 'sum')); }

/* ---------- Telegram (необязательно) ---------- */
function telegram(string $text): void {
  if (!TELEGRAM_TOKEN || !TELEGRAM_CHAT_ID) return;
  try {
    $ctx = stream_context_create(['http' => ['method' => 'POST', 'timeout' => 3, 'header' => "Content-Type: application/json\r\n", 'content' => json_encode(['chat_id' => TELEGRAM_CHAT_ID, 'text' => $text], JSON_UNESCAPED_UNICODE)]]);
    @file_get_contents('https://api.telegram.org/bot' . TELEGRAM_TOKEN . '/sendMessage', false, $ctx);
  } catch (Throwable $e) { error_log('telegram: ' . $e->getMessage()); }
}

require_once __DIR__ . '/queries.php';
require_once __DIR__ . '/view.php';
