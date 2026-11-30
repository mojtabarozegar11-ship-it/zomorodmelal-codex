<?php
declare(strict_types=1);

/**
 * Read-only cPanel host health endpoint.
 * No file contents, secrets, directory listings, or mutation operations are exposed.
 */
const APP_ROOT = '/home/zomorodm/zomorodmelal-app';
const TOKEN_FILE = '/home/zomorodm/.host_bridge_token';

function reply(int $status, array $body): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, max-age=0');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($body, JSON_UNESCAPED_SLASHES);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    header('Allow: GET');
    reply(405, ['ok' => false, 'error' => 'GET_required']);
}

// Do not trust arbitrary X-Forwarded-Proto headers. Configure HTTPS at the host.
if (strtolower((string)($_SERVER['HTTPS'] ?? '')) !== 'on') {
    reply(400, ['ok' => false, 'error' => 'https_required']);
}

$tokenPath = getenv('HOST_BRIDGE_TOKEN_FILE') ?: TOKEN_FILE;
$expected = is_readable($tokenPath) ? trim((string)file_get_contents($tokenPath)) : '';
$header = (string)($_SERVER['HTTP_AUTHORIZATION'] ?? '');
if ($header === '' && function_exists('getallheaders')) {
    foreach (getallheaders() as $name => $value) {
        if (strcasecmp((string)$name, 'Authorization') === 0) {
            $header = (string)$value;
            break;
        }
    }
}
$provided = preg_match('/^Bearer\s+(.+)$/i', trim($header), $matches) ? trim($matches[1]) : '';
if ($expected === '' || $provided === '' || !hash_equals($expected, $provided)) {
    reply(401, ['ok' => false, 'error' => 'unauthorized']);
}

$root = realpath(getenv('HOST_BRIDGE_ROOT') ?: APP_ROOT);
if ($root === false || !is_dir($root)) {
    reply(503, ['ok' => false, 'service' => 'zomorodmelal-host-health', 'ok_root' => false]);
}

$checks = [
    'app_root' => is_dir($root),
    'passenger_entrypoint' => is_file($root . '/passenger_wsgi.py'),
    'django_project' => is_dir($root . '/django_project'),
    'requirements' => is_file($root . '/requirements-host.txt'),
    'restart_directory' => is_dir($root . '/tmp') && is_writable($root . '/tmp'),
];
$healthy = !in_array(false, $checks, true);
reply($healthy ? 200 : 503, [
    'ok' => $healthy,
    'service' => 'zomorodmelal-host-health',
    'checks' => $checks,
    'checked_at' => gmdate('c'),
]);
