<?php
/** GET → JSON со сводкой для дашборда (Q3, Q9 + счётчики). Только администратор. */
require __DIR__ . '/../includes/bootstrap.php';
require_admin();
$days = array_reverse(report_revenue_by_day(14));
$net = report_net_revenue(30);
json_out(['ok' => true,
  'kpi' => [
    'users'  => (int)val('SELECT COUNT(*) FROM users'),
    'dishes' => (int)val('SELECT COUNT(*) FROM dishes'),
    'orders' => (int)val('SELECT COUNT(*) FROM orders'),
    'new_res' => (int)val("SELECT COUNT(*) FROM reservations WHERE status = 'new'"),
    'today'  => (int)val("SELECT COALESCE(SUM(total),0) FROM orders WHERE status <> 'cancelled' AND DATE(created_at) = CURDATE()"),
    'gross30' => (int)$net['gross'], 'refunded30' => (int)$net['refunded'], 'net30' => (int)$net['gross'] - (int)$net['refunded'],
  ],
  'days' => array_map(fn($d) => ['day' => $d['day'], 'orders' => (int)$d['orders_cnt'], 'revenue' => (int)$d['revenue'], 'avg' => (int)$d['avg_check']], $days),
]);
