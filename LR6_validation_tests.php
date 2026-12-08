<?php
declare(strict_types=1);

$localValidation = __DIR__ . '/app/src/validation.php';
require is_file($localValidation) ? $localValidation : '/var/www/src/validation.php';

$checks = [
    ['Valid login', 'anna', v_login('anna')],
    ['Short login', null, v_login('ab')],
    ['Array instead of login', null, v_login([])],
    ['Ukrainian search', 'Чернігів', v_query('Чернігів')],
    ['Search at length limit', str_repeat('a', 50), v_query(str_repeat('a', 50))],
    ['Search over length limit', null, v_query(str_repeat('a', 51))],
    ['Guestbook text is trimmed', 'Вітаю', v_text('  Вітаю  ', 1, 100)],
    ['Blank guestbook text', null, v_text('   ', 1, 100)],
    ['Positive integer ID', 1, v_int('1')],
    ['ID over maximum', null, v_int('2147483648')],
    ['Positive transfer amount', '10.50', v_amount('10.50')],
    ['Zero transfer amount', null, v_amount('0.00')],
    ['Amount with extra decimal places', null, v_amount('10.501')],
];

$passed = 0;
printf("LR6 fixed version validation tests | PHP %s\n", PHP_VERSION);
foreach ($checks as [$label, $expected, $actual]) {
    $ok = $expected === $actual;
    $passed += (int) $ok;
    printf("[%s] %s\n", $ok ? 'PASS' : 'FAIL', $label);
    if (!$ok) {
        printf("  Expected %s, got %s\n", var_export($expected, true), var_export($actual, true));
    }
}
printf("Total: %d/%d passed\n", $passed, count($checks));
exit($passed === count($checks) ? 0 : 1);
