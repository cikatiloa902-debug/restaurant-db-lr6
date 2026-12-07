<?php require __DIR__ . '/../src/db.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $login = v_login($_POST['login'] ?? null);
    $pass = $_POST['password'] ?? '';
    $pass = is_string($pass) && strlen($pass) <= 72 && !str_contains($pass, "\0") ? $pass : '';
    $user  = null;
    if ($login !== null && $pass !== '') {
        $st = $pdo->prepare('SELECT id, login, password_hash FROM users WHERE login = ?');   // підготовлений запит
        $st->execute([$login]);
        $user = $st->fetch(PDO::FETCH_ASSOC) ?: null;
    }
    // Однакова відповідь і bcrypt-перевірка для невідомого логіна та хибного пароля.
    $hash = $user['password_hash'] ?? '$2y$10$0pEw5CNpzTO3notMYi4kteFvEwlMuGA.7qhRcIug9eJQa7z72.Una';
    if (password_verify($pass, $hash) && $user) {
        session_regenerate_id(true);                                  // захист від фіксації сесії
        $_SESSION['uid'] = (int)$user['id']; $_SESSION['login'] = $user['login'];
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        $msg = 'Вітаю, ' . h($user['login']) . '!';
    } else {
        $msg = 'Невірний логін або пароль';
    }
}
page_start('Вхід');
echo '<p>' . $msg . '</p>';
?>
<form method="post"><?= csrf_field() ?>
  Логін: <input name="login" maxlength="30"> Пароль: <input name="password" type="password" maxlength="72">
  <button>Увійти</button>
</form>
<?php page_end();
