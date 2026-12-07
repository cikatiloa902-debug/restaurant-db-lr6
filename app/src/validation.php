<?php
declare(strict_types=1);

function v_login(mixed $value): ?string {
    return is_string($value) && preg_match('/\A[A-Za-z0-9_]{3,30}\z/', $value) ? $value : null;
}

function v_text(mixed $value, int $min, int $max): ?string {
    if (!is_string($value) || strlen($value) > $max * 4 + 1024) return null;
    $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F-\x9F]/u', '', $value);
    if ($clean === null) return null;
    $clean = trim($clean);
    $length = preg_match_all('/./us', $clean);
    return $length !== false && $length >= $min && $length <= $max ? $clean : null;
}

function v_query(mixed $value): ?string {
    if (!is_string($value) || strlen($value) > 200) return null;
    $value = trim($value, ' ');
    return preg_match('/\A[\p{L}\p{N} -]{1,50}\z/u', $value) ? $value : null;
}

function v_int(mixed $value): ?int {
    if (!is_string($value) || !preg_match('/\A[0-9]{1,10}\z/', $value)) return null;
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
    return $id === false ? null : $id;
}

function v_amount(mixed $value): ?string {
    return is_string($value) && preg_match('/\A[0-9]{1,6}(?:\.[0-9]{1,2})?\z/', $value)
        && money_cents($value) > 0 ? $value : null;
}

function money_cents(string $amount): int {
    [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '');
    return (int)$whole * 100 + (int)str_pad($fraction, 2, '0');
}
