<?php

declare(strict_types=1);

use App\Database\Connection;

require_once dirname(__DIR__, 2) . '/src/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    echo json_encode(['success' => false, 'message' => 'Metodo nao permitido.']);
    exit;
}

try {
    $result = Connection::get()->query('SELECT 1 AS ok')->fetch();

    echo json_encode([
        'success' => (int) ($result['ok'] ?? 0) === 1,
        'database' => 'connected',
        'checked_at' => date(DATE_ATOM),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $error) {
    error_log($error->getMessage());
    http_response_code(503);
    echo json_encode([
        'success' => false,
        'database' => 'unavailable',
        'message' => 'Nao foi possivel conectar ao banco. Consulte o log do servidor.',
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

