<?php
// Настройки проекта. На хостинге можно задать через переменные окружения или поменять здесь.
define('DB_HOST', getenv('DB_HOST') ?: 'sql302.infinityfree.com');
define('DB_NAME', getenv('DB_NAME') ?: 'if0_43549124_olacafe');
define('DB_USER', getenv('DB_USER') ?: 'if0_43549124');
define('DB_PASS', getenv('DB_PASS') ?: '0hh4UzelqSM');

define('APP_NAME',  'Ola Cafe');
define('APP_DEBUG', false);            // true — показывать ошибки (только при разработке)
define('PER_PAGE',  8);                // карточек меню на страницу
define('ADMIN_PER_PAGE', 10);

// Необязательно: уведомления о заказах в Telegram (токен хранится на сервере, не в браузере)
define('TELEGRAM_TOKEN',   getenv('TG_TOKEN')   ?: '');
define('TELEGRAM_CHAT_ID', getenv('TG_CHAT_ID') ?: '');

define('RESTAURANT', [
  'name'    => 'Ola Cafe',
  'tagline' => 'когда любовь становится вкусом',
  'phone'   => '+7 700 000 00 00',
  'email'   => 'hello@olacafe.kz',
  'address' => 'Алматы, пр. Абая 12',
  'hours'   => 'Ежедневно 11:00 – 23:00',
]);
