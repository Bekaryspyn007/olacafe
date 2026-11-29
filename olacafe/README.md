# Ola Cafe — сайт ресторана (PHP + MySQL)

Меню, корзина, заказ и оплата, бронь стола, личный кабинет и админ-панель. End-term проект по веб-программированию.
Стек: **PHP 8+, MySQL/MariaDB, HTML/CSS, JavaScript (fetch/AJAX, JSON)**. Без фреймворков.

## Запуск на своём компьютере (XAMPP / OpenServer / MAMP)

1. Скопируйте папку проекта в `htdocs` (например `C:\xampp\htdocs\ola-cafe`). Запустите Apache и MySQL.
2. Откройте **phpMyAdmin → Импорт** и по очереди загрузите `sql/schema.sql`, затем `sql/seed.sql`.
   Либо в терминале: `mysql -u root < sql/schema.sql && mysql -u root < sql/seed.sql`
3. При необходимости поправьте доступ к БД в `config.php` (по умолчанию `root` без пароля, база `ola_cafe`).
4. Откройте http://olacafe.42web.io/index.php

Без Apache: `php -S localhost:8080` в папке проекта, затем http://localhost:8080/

Нужны расширения PHP `pdo_mysql` и `mbstring`, в XAMPP они уже включены. Для автотестов нужен ещё `curl`.

## Тест-аккаунты

| Роль | Email | Пароль |
|---|---|---|
| Администратор | admin@olacafe.kz | admin123 |
| Гость | aigerim@mail.com | demo123 |
| Гость | daniyar@mail.com | demo123 |

## Размещение на хостинге

1. Загрузите файлы по FTP/через менеджер файлов (папка `uploads/` должна быть доступна на запись).
2. Создайте базу в панели хостинга и импортируйте `schema.sql` (строки `CREATE DATABASE`/`USE` удалите или замените на имя вашей базы) и `seed.sql`.
3. Впишите данные БД в `config.php` или задайте переменные окружения `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
4. Telegram-уведомления (необязательно): `TG_TOKEN` и `TG_CHAT_ID` в `config.php`. Токен лежит на сервере, а не в браузере.

## Структура

```
config.php              настройки
includes/               bootstrap (БД, сессии, CSRF, роли), SQL-запросы, шаблоны header/footer
api/                    JSON-эндпоинты: menu, cart, slots, check_email, admin_status, stats
admin/                  панель администратора: обзор, заказы, меню, брони, пользователи, возвраты, официанты
assets/{css,js,images}  стили и скрипты
sql/                    schema.sql, seed.sql, queries.sql (12 запросов с пояснениями)
tests/                  run_tests.php — 54 автотеста
docs/                   REQUIREMENTS.md (соответствие требованиям), TEST_CASES.md
uploads/                фото блюд, загруженные администратором
*.php (корень)          страницы сайта
```

## Тесты

```
php tests/run_tests.php http://localhost/ola-cafe
```
Подробности и разбор ошибок: `docs/TEST_CASES.md`. Соответствие требованиям эндки: `docs/REQUIREMENTS.md`.

## Что изменилось по сравнению с прежней версией

Раньше все данные жили в `localStorage` браузера (и пароли тоже), а админ-доступ проверялся в JavaScript, то есть обходился в консоли. Теперь:
данные хранятся в MySQL; пароли хешируются; права проверяются на сервере; цены заказа берутся из БД; добавлены отзывы, возвраты, платежи, столы и автоматический подбор стола при брони; дизайн и классы CSS сохранены.
