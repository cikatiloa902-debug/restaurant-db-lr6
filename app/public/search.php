<?php require __DIR__ . '/../src/db.php';
$raw = $_GET['q'] ?? '';
$q = $raw === '' ? null : v_query($raw);
if ($raw !== '' && $q === null) http_response_code(400);
page_start('Пошук студентів');
?>
<form method="get"><input name="q" maxlength="50"> <button>Шукати</button></form>
<?php
if ($raw !== '') {
    if ($q === null) {
        echo '<p>Некоректний запит: дозволені літери, цифри, пробіл, дефіс (до 50 символів).</p>';
    } else {
        echo '<p>Результати для: ' . h($q) . '</p>';                                       // екранування виводу
        $like = '%' . addcslashes($q, '%_\\') . '%';                                       // спецсимволи LIKE — як літерали
        $st = $pdo->prepare('SELECT id, full_name, group_name, email FROM students WHERE full_name LIKE ?');
        $st->execute([$like]);
        echo '<table border="1"><tr><th>ID</th><th>ПІБ</th><th>Група</th><th>Email</th></tr>';
        foreach ($st as $r) echo '<tr><td>' . (int)$r['id'] . '</td><td>' . h($r['full_name']) . '</td><td>' . h($r['group_name']) . '</td><td>' . h($r['email']) . '</td></tr>';
        echo '</table>';
    }
}
page_end();
