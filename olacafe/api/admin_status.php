<?php
/** POST JSON {type: order|reservation, id, status} — смена статуса. Только администратор (проверка на сервере). */
require __DIR__ . '/../includes/bootstrap.php';
if (!is_post()) json_error('Только POST', 405);
if (!csrf_ok()) json_error('Сессия устарела, обновите страницу', 419);
require_admin();
$in = json_input(); $type = $in['type'] ?? ''; $id = (int)($in['id'] ?? 0); $status = $in['status'] ?? '';
if ($type === 'order') {
  if (!isset(ORDER_STATUS[$status])) json_error('Неверный статус', 422);
  $pdo = db(); $pdo->beginTransaction();
  try {
    $n = q('UPDATE orders SET status = ? WHERE id = ?', [$status, $id])->rowCount();
    if (!one('SELECT id FROM orders WHERE id = ?', [$id])) { $pdo->rollBack(); json_error('Заказ не найден', 404); }
    // бизнес-логика: «Подан» → платежи считаются оплаченными; «Отменён» → неоплаченные платежи удаляются
    if ($status === 'served') q("UPDATE payments SET status = 'paid', paid_at = NOW() WHERE order_id = ? AND status = 'pending'", [$id]);
    if ($status === 'cancelled') q("DELETE FROM payments WHERE order_id = ? AND status = 'pending'", [$id]);
    $pdo->commit();
  } catch (Throwable $ex) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $ex; }
  json_out(['ok' => true, 'label' => ORDER_STATUS[$status]]);
}
if ($type === 'reservation') {
  if (!isset(RES_STATUS[$status])) json_error('Неверный статус', 422);
  $n = q('UPDATE reservations SET status = ? WHERE id = ?', [$status, $id])->rowCount();
  if (!one('SELECT id FROM reservations WHERE id = ?', [$id])) json_error('Бронь не найдена', 404);
  json_out(['ok' => true, 'label' => RES_STATUS[$status]]);
}
json_error('Неизвестный тип', 422);
