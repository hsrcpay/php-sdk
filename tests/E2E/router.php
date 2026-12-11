<?php

declare(strict_types=1);

/*
 * Router for `php -S`: answers each request with the next scripted reply and logs what it received.
 *
 * The scenario directory holds `replies.json` (a list of {status, headers, body, delay}), `cursor` (the index of
 * the next reply; the last reply repeats) and `requests.jsonl` (one line per request received).
 */

$dir = getenv('HSRCPAY_E2E_DIR');
if (!is_string($dir) || '' === $dir || !is_dir($dir)) {
    http_response_code(500);
    echo 'HSRCPAY_E2E_DIR is not set';

    return true;
}

$headers = [];
foreach ($_SERVER as $name => $value) {
    if (str_starts_with($name, 'HTTP_') && is_string($value)) {
        $headers[strtolower(str_replace('_', '-', substr($name, 5)))] = $value;
    }
}
foreach (['CONTENT_TYPE' => 'content-type', 'CONTENT_LENGTH' => 'content-length'] as $name => $header) {
    if (isset($_SERVER[$name]) && is_string($_SERVER[$name])) {
        $headers[$header] = $_SERVER[$name];
    }
}
ksort($headers);

file_put_contents($dir.'/requests.jsonl', json_encode([
    'method' => $_SERVER['REQUEST_METHOD'] ?? '',
    'uri' => $_SERVER['REQUEST_URI'] ?? '',
    'headers' => $headers,
    'body' => file_get_contents('php://input'),
], \JSON_UNESCAPED_SLASHES)."\n", \FILE_APPEND | \LOCK_EX);

/** @var list<array{status?: int, headers?: array<string, string>, body?: mixed, delay?: float}> $replies */
$replies = json_decode((string) file_get_contents($dir.'/replies.json'), true, 512, \JSON_THROW_ON_ERROR);
$cursor = (int) file_get_contents($dir.'/cursor');
file_put_contents($dir.'/cursor', (string) ($cursor + 1));
$reply = $replies[min($cursor, count($replies) - 1)];

if (isset($reply['delay'])) {
    usleep((int) ($reply['delay'] * 1_000_000));
}
http_response_code($reply['status'] ?? 200);
foreach ($reply['headers'] ?? [] as $name => $value) {
    header("{$name}: {$value}");
}
if (array_key_exists('body', $reply)) {
    header('Content-Type: application/json');
    echo is_string($reply['body']) ? $reply['body'] : json_encode($reply['body'], \JSON_UNESCAPED_SLASHES);
}

return true;
