<?php require __DIR__ . '/../src/db.php'; require_login();
$dir = '/var/www/storage';                           // ПОЗА публічним каталогом
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $f = $_FILES['f'] ?? null;
    $allowed = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'pdf' => 'application/pdf'];     // білий список
    if (!is_array($f) || ($f['error'] ?? null) !== UPLOAD_ERR_OK
        || !is_string($f['name'] ?? null) || !is_string($f['tmp_name'] ?? null)
        || !is_int($f['size'] ?? null) || $f['size'] < 1 || $f['size'] > 1024 * 1024
        || !is_uploaded_file($f['tmp_name'])) {
        $msg = 'Файл не завантажено або перевищує 1 МБ.';
    } else {
        $ext  = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);                       // реальний тип за вмістом
        if (!isset($allowed[$ext]) || $allowed[$ext] !== $mime) {
            $msg = 'Дозволені лише JPG, PNG та PDF (перевіряється вміст файлу).';
        } else {
            $name = bin2hex(random_bytes(16)) . '.' . $ext;                                  // випадкове ім'я
            $path = "$dir/$name";
            if (!move_uploaded_file($f['tmp_name'], $path)) {
                throw new RuntimeException('Помилка збереження завантаженого файлу');
            }
            chmod($path, 0600);
            $msg = 'Файл збережено: ' . h($name);
        }
    }
}
page_start('Завантаження файлів');
echo '<p>' . $msg . '</p>';
?>
<form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="file" name="f"> <button>Завантажити</button></form>
<?php page_end();
