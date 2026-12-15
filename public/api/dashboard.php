<?php

declare(strict_types=1);

use App\Database\Connection;
use App\Repositories\DashboardRepository;

require_once dirname(__DIR__, 2) . '/src/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    echo json_encode(['success' => false, 'message' => 'Metodo nao permitido.']);
    exit;
}

$carteira = $_GET['carteira'] ?? 'VEICULOS';
if (!is_string($carteira) || !in_array($carteira, ['VEICULOS', 'RCI', 'SIM CP', 'SIM CONSUMER'], true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Carteira invalida.']);
    exit;
}

try {
    $repository = new DashboardRepository(Connection::get(), $carteira);

    echo json_encode([
        'success' => true,
        'data' => [
            'carteira' => $carteira,
            'resumo' => $repository->buscarResumo(),
            'comparacao_mensal' => $repository->buscarComparacaoMensal(),
            'ultimos_dias' => $repository->buscarUltimosDias(),
            'acordos_tempo_real' => $repository->buscarAcordosTempoReal(),
            'grafico_linha' => $repository->buscarGraficoLinha(),
            'atualizado_em' => date(DATE_ATOM),
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION);
} catch (Throwable $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Nao foi possivel carregar o dashboard. Consulte o log do servidor.',
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

