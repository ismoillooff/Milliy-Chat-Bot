<?php
/** Public configuration helpers. Maintainer: @ismoillooff. */
function milliy_env(string $name, string $default = ''): string {
    $value = getenv($name);
    return $value === false || $value === '' ? $default : $value;
}
function milliy_webhook_authorized(string $expected, string $provided): bool {
    return $expected !== '' && hash_equals($expected, $provided);
}
function milliy_fetch(string $url): string {
    if ($url === '' || parse_url($url, PHP_URL_SCHEME) !== 'https') {
        return '{}';
    }
    $context = stream_context_create(['http' => ['timeout' => 15, 'follow_location' => 0]]);
    $result = @file_get_contents($url, false, $context);
    return $result === false ? '{}' : $result;
}
function milliy_ai(string $text): string {
    $url = milliy_env('AI_ENDPOINT');
    return $url === '' ? '{}' : milliy_fetch($url . (strpos($url, '?') === false ? '?' : '&') . 'savol=' . rawurlencode($text));
}
function milliy_rates(): string {
    $url = milliy_env('RATES_ENDPOINT');
    return $url === '' ? '{}' : milliy_fetch($url . (strpos($url, '?') === false ? '?' : '&') . 'type=crypto&key=' . rawurlencode(milliy_env('RATES_API_KEY')));
}
