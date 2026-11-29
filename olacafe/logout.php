<?php
require __DIR__ . '/includes/bootstrap.php';
if (is_post() && csrf_ok()) logout_user();
redirect('index.php');
