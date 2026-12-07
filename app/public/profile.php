<?php require __DIR__ . '/../src/db.php'; require_login();
$id = isset($_GET['id']) ? v_int($_GET['id']) : (int)$_SESSION['uid'];
$st = $pdo->prepare('SELECT role FROM users WHERE id = ?'); $st->execute([$_SESSION['uid']]);
$isAdmin = $st->fetchColumn() === 'admin';
if ($id === null || ($id !== (int)$_SESSION['uid'] && !$isAdmin)) {        // авторизація: лише власний профіль (або admin)
    http_response_code(403); page_start('Профіль'); echo 'Доступ заборонено'; page_end(); exit;
}
$st = $pdo->prepare('SELECT login, email, secret_note, balance FROM users WHERE id = ?');
$st->execute([$id]); $row = $st->fetch(PDO::FETCH_ASSOC);
if (!$row) http_response_code(404);
page_start('Профіль');
if ($row) {
    echo '<p>Логін: ' . h($row['login']) . '<br>Email: ' . h($row['email']) . '<br>Баланс: ' . h($row['balance']) . '<br>Нотатка: ' . h($row['secret_note']) . '</p>';
} else echo 'Не знайдено';
page_end();
