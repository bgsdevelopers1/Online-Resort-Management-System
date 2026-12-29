<?php
require_once __DIR__ . '/includes/D1Client.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

$client = new D1Client();
if (!$client->isConfigured()) {
    http_response_code(503);
    echo json_encode(array(
        'status' => 'error',
        'database' => 'unconfigured',
    ));
    exit;
}

if ($client->ping()) {
    http_response_code(200);
    echo json_encode(array(
        'status' => 'ok',
        'database' => 'connected',
    ));
    exit;
}

http_response_code(503);
echo json_encode(array(
    'status' => 'error',
    'database' => 'disconnected',
));
