<?php
putenv('RATES_API_KEY=expected-test-key');
$_GET = ['key' => 'invalid-test-key', 'type' => 'crypto'];
ob_start();
require __DIR__ . '/../crypto.php';
$data = json_decode(ob_get_clean(), true);
if (http_response_code() !== 403 || ($data['status'] ?? true) !== false || ($data['Developer'] ?? '') !== 't.me/ismoillooff') {
    throw new RuntimeException('Currency authentication failure');
}
echo "currency: invalid key rejected before network access\n";
