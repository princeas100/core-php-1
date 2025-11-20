<?php
declare(strict_types=1);

/**
 * index.php
 * Simple PHP entrypoint intended for use inside a Docker container.
 * Exposes a JSON health endpoint and a basic info page that reads common
 * container environment variables.
 */

function jsonResponse(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

if ($uri === '/health' || $uri === '/healthz') {
    jsonResponse([
        'status' => 'ok',
        'time' => date(DATE_ATOM),
        'uptime_seconds' => round(microtime(true) - ($_SERVER['REQUEST_TIME_FLOAT'] ?? ($_SERVER['REQUEST_TIME'] ?? time())), 3),
    ]);
}

if ($uri === '/' || $uri === '/info') {
    $env = [
        'APP_ENV' => getenv('APP_ENV') ?: 'production',
        'APP_DEBUG' => getenv('APP_DEBUG') ?: '0',
        'APP_NAME' => getenv('APP_NAME') ?: 'php-app',
        'HOSTNAME' => gethostname() ?: 'unknown',
        'CONTAINER_ID' => (getenv('HOSTNAME') ?: '') !== '' ? getenv('HOSTNAME') : null,
        'PHP_VERSION' => phpversion(),
        'SERVER_SOFTWARE' => $_SERVER['SERVER_SOFTWARE'] ?? null,
    ];

    jsonResponse([
        'message' => 'PHP application running in Docker',
        'environment' => $env,
        'requested_uri' => $uri,
        'timestamp' => date(DATE_ATOM),
    ]);
}

// Fallback: 404 JSON
jsonResponse(['error' => 'Not Found', 'path' => $uri], 404);