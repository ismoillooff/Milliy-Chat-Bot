<?php
/** Currency JSON adapter. Maintainer: @ismoillooff. */
require_once __DIR__ . '/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
function milliy_currency_response(bool $ok, array $extra): void {
    echo json_encode(array_merge(['status' => $ok, 'Developer' => 't.me/ismoillooff', 'Channel' => 't.me/ismoillooff'], $extra), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
$expected = milliy_env('RATES_API_KEY');
$provided = $_GET['key'] ?? '';
if (!is_string($provided) || !milliy_webhook_authorized($expected, $provided)) {
    http_response_code(403);
    milliy_currency_response(false, ['message' => 'Key topilmadi', 'message_en' => 'Key Not Found']);
    return;
}
$type = $_GET['type'] ?? '';
if ($type !== 'crypto') {
    $data = json_decode(milliy_fetch('https://cbu.uz/oz/arkhiv-kursov-valyut/json/'), true);
    if (!is_array($data)) {
        http_response_code(502);
        milliy_currency_response(false, ['message' => 'Currency provider unavailable']);
    } else {
        milliy_currency_response(true, ['result' => $data]);
    }
    return;
}
$count = filter_var($_GET['count'] ?? 100, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1000]]);
if ($count === false) {
    http_response_code(400);
    milliy_currency_response(false, ['message' => 'count must be between 1 and 1000']);
    return;
}
$url = milliy_env('CRYPTO_PROVIDER_URL', 'https://api.cryptorank.io/v0/coins?locale=en&lifeCycle=traded');
$data = json_decode(milliy_fetch($url), true);
if (!isset($data['data']) || !is_array($data['data'])) {
    http_response_code(502);
    milliy_currency_response(false, ['message' => 'Crypto provider unavailable']);
    return;
}
$result = [];
foreach (array_slice($data['data'], 0, $count) as $coin) {
    if (!in_array($coin['symbol'] ?? '', ['USDT', 'TON', 'NOT', 'SOL', 'LTC', 'BTC', 'ETH', 'BNB'], true)) {
        continue;
    }
    if (!isset($coin['price']['USD']) || !is_numeric($coin['price']['USD'])) {
        continue;
    }
    $result[] = ['id' => $coin['rank'] ?? null, 'title' => $coin['name'] ?? '', 'symbol' => $coin['symbol'], 'price' => number_format((float)$coin['price']['USD'], 5, '.', '')];
}
milliy_currency_response(true, ['result' => $result]);
