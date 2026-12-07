<?php require __DIR__ . '/../src/db.php'; page_start('Навчальний застосунок (виправлений)');
echo isset($_SESSION['login']) ? 'Ви увійшли як ' . h($_SESSION['login']) : 'Ви не авторизовані';
page_end();
