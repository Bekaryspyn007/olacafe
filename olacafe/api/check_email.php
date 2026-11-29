<?php
require __DIR__ . '/../includes/bootstrap.php';
$email = mb_strtolower(trim($_GET['email'] ?? ''));
if (!v_email($email)) json_error('Некорректный email');
json_out(['ok' => true, 'available' => !val('SELECT 1 FROM users WHERE email = ?', [$email])]);
