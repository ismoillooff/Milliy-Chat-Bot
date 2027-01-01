<?php
require __DIR__ . '/../bootstrap.php';
function check(bool $condition, string $label): void {
    if (!$condition) { throw new RuntimeException($label); }
}
putenv('MILLIY_TEST_VALUE');
check(milliy_env('MILLIY_TEST_VALUE', 'fallback') === 'fallback', 'missing env');
putenv('MILLIY_TEST_VALUE=hello');
check(milliy_env('MILLIY_TEST_VALUE') === 'hello', 'configured env');
check(!milliy_webhook_authorized('', ''), 'empty secret denied');
check(!milliy_webhook_authorized('expected', 'wrong'), 'wrong secret denied');
check(milliy_webhook_authorized('expected', 'expected'), 'valid secret accepted');
check(milliy_fetch('http://example.com') === '{}', 'non-HTTPS denied');
putenv('AI_ENDPOINT'); putenv('RATES_ENDPOINT');
check(milliy_ai('private text') === '{}', 'AI disabled by default');
check(milliy_rates() === '{}', 'rates disabled by default');
echo "bootstrap: 8 checks passed\n";
