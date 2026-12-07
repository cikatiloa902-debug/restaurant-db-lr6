<?php require __DIR__ . '/../src/db.php'; require_login();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $to = v_int($_POST['to'] ?? null); $amount = v_amount($_POST['amount'] ?? null); $from = (int)$_SESSION['uid'];
    if ($to === null || $amount === null || $to === $from) {
        $msg = 'Некоректні дані: отримувач — інший користувач, сума — додатна, до 2 знаків.';
    } else {
        $pdo->beginTransaction();                                           // обидва оновлення — як одна операція
        try {
            $st = $pdo->prepare('SELECT id, balance FROM users WHERE id IN (?, ?) ORDER BY id FOR UPDATE');   // однаковий порядок блокувань
            $st->execute([$from, $to]);
            $bal = array_column($st->fetchAll(PDO::FETCH_ASSOC), 'balance', 'id');
            if (!isset($bal[$from], $bal[$to])) {
                $msg = 'Користувача не знайдено';
            } elseif (money_cents((string)$bal[$from]) < money_cents($amount)) {
                $msg = 'Недостатньо коштів';
            } elseif (money_cents((string)$bal[$to]) + money_cents($amount) > 9999999999) {
                $msg = 'Баланс отримувача перевищить ліміт';
            }
            if ($msg !== '') {
                $pdo->rollBack();
            } else {
                $u = $pdo->prepare('UPDATE users SET balance = balance + ? WHERE id = ?');
                $u->execute(['-' . $amount, $from]);
                $u->execute([$amount, $to]);
                $pdo->commit();
                $msg = 'Переказано ' . h($amount) . ' користувачу #' . $to;
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }
}
$st = $pdo->prepare('SELECT balance FROM users WHERE id = ?'); $st->execute([$_SESSION['uid']]);
page_start('Переказ коштів');
echo '<p>' . $msg . '</p><p>Ваш баланс: ' . h((string)$st->fetchColumn()) . '</p>';
?>
<form method="post"><?= csrf_field() ?>Кому (ID): <input name="to" size="4"> Сума: <input name="amount" size="8"> <button>Надіслати</button></form>
<?php page_end();
