<?php
// Routes of the built-in web server: /health for the deploy check, everything else is index.php.
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if ($path === '/health') {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'ok']);
    return true;
}
require __DIR__ . '/index.php';
