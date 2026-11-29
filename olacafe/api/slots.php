<?php
/** GET api/slots.php?date=YYYY-MM-DD&guests=N → свободные слоты времени (Q10 для каждого слота) */
require __DIR__ . '/../includes/bootstrap.php';
require_login();
$date = $_GET['date'] ?? ''; $guests = (int)($_GET['guests'] ?? 0);
if (!v_date($date)) json_error('Неверная дата', 422);
if ($date < today()) json_error('Дата не может быть в прошлом', 422);
if ($guests < 1 || $guests > 20) json_error('Гостей: от 1 до 20', 422);
$now = date('H:i'); $slots = [];
foreach (TIME_SLOTS as $t) {
  $past = $date === today() && $t <= $now;
  $slots[] = ['time' => $t, 'free' => !$past && count(free_tables($date, $t . ':00', $guests)) > 0, 'past' => $past];
}
json_out(['ok' => true, 'date' => $date, 'slots' => $slots]);
