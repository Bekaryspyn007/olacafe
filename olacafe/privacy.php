<?php
require __DIR__ . '/includes/bootstrap.php';
$page = 'privacy'; $pageTitle = 'Конфиденциальность';
require __DIR__ . '/includes/header.php';
?>
<div class="page active"><div class="wrap"><div class="sec-head"><div class="eyebrow">Документы</div><h1 class="sec-title">Политика <em>конфиденциальности</em></h1></div>
<div class="doc-card"><h3>Какие данные мы храним</h3><p>Ola Cafe — учебный проект. Аккаунт, заказы и брони хранятся в базе данных MySQL на сервере проекта и не передаются третьим лицам.</p>
<h3>Пароли</h3><p>Пароли не хранятся в открытом виде: используется односторонний хеш (<code>password_hash</code>, bcrypt). Восстановить исходный пароль из базы невозможно.</p>
<h3>Telegram</h3><p>Если администратор подключил Telegram-бота, номер заказа или брони, состав и имя гостя отправляются в чат ресторана.</p>
<h3>Удаление данных</h3><p>Попросите администратора удалить ваш аккаунт — личные данные будут удалены, обезличенная история заказов сохранится для отчётности.</p></div></div></div>
<?php require __DIR__ . '/includes/footer.php';
