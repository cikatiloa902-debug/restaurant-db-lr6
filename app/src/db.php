<?php
declare(strict_types=1);

require_once __DIR__ . '/validation.php';
// Налаштування захисту і підключення до навчальної БД.

// --- 1. Помилки: користувачеві — загальне повідомлення, деталі — у журнал ---
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// --- 2. Захисні HTTP-заголовки ---
header("Content-Security-Policy: default-src 'self'; frame-ancestors 'none'; form-action 'self'");
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

// --- 3. Безпечні cookie сесії ---
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
$https = in_array(strtolower((string)($_SERVER['HTTPS'] ?? '')), ['on', '1'], true);
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => $https]);
session_start();

// --- 4. Підключення до БД: обліковий запис із мінімальними правами, справжні підготовлені запити ---
try {
    $pdo = new PDO(
        sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            getenv('DB_HOST') ?: 'db', getenv('DB_PORT') ?: '3306', getenv('DB_NAME') ?: 'secdemo'),
        getenv('DB_USER') ?: 'app_sec', getenv('DB_PASS') ?: '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]
    );
} catch (PDOException $e) {
    error_log('DB connect: ' . $e->getMessage());
    http_response_code(500); exit('Сервіс тимчасово недоступний');
}

set_exception_handler(function (Throwable $e): void {
    error_log((string)$e);
    http_response_code(500);
    echo 'Сталася внутрішня помилка. Спробуйте пізніше.';
});

// --- Допоміжні функції ---
function h(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '">'; }
function csrf_check(): void {
    $token = $_POST['csrf'] ?? null;
    $ok = is_string($token) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
    if (!$ok) { http_response_code(403); exit('Недійсний CSRF-токен'); }
}

// --- Валідація (на сервері, за принципом «білого списку») ---
function page_start(string $title): void {
    echo '<!doctype html><html lang="uk"><head><meta charset="utf-8"><title>' . h($title) . '</title></head><body>';
    echo '<h1>' . h($title) . '</h1><p><a href="/">Головна</a> | <a href="/login.php">Вхід</a> | <a href="/search.php">Пошук студентів</a> | '
       . '<a href="/guestbook.php">Гостьова книга</a> | <a href="/profile.php">Профіль</a> | '
       . '<a href="/transfer.php">Переказ</a> | <a href="/upload.php">Файли</a></p><hr>';
}
function page_end(): void { echo '</body></html>'; }
function require_login(): void {
    if (!isset($_SESSION['uid'])) { http_response_code(401); page_start('Потрібен вхід'); echo 'Спершу увійдіть.'; page_end(); exit; }
}
