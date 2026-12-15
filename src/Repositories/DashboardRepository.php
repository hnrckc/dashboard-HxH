<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;
final class DashboardRepository
{
    public function __construct(
        private readonly PDO $database,
        private readonly string $carteira = 'VEICULOS',
    )
    {
        if (!in_array($carteira, ['VEICULOS', 'RCI', 'SIM CP', 'SIM CONSUMER'], true)) {
            throw new \InvalidArgumentException('Carteira invalida.');
        }
    }

    public function buscarResumo(): array
    {
        $sql = <<<'SQL'
            -- Consulta atualizada Dashboard 1.1
            SELECT
            DISTINCT COUNT(A.IDACORDO) AS quantidade_promessas,
            COALESCE(SUM(A.VLRACORDO), 0) AS valor_promessas,
            COALESCE(AVG(A.VLRNEGOCIADO), 0) AS tkm,
            COALESCE(SUM(A.VLRNEGOCIADO), 0) AS valor_honorarios
            FROM CO131 A
            WHERE A.CODUSERIDCAD <> 'ROBOT01'
            AND A.STAACORDO = 'AP'
            AND A.DATCADASTRO >= :data_inicio 
            AND A.DATCADASTRO < :data_fim
            AND EXISTS (
                SELECT 1
                FROM AU135 C
                WHERE C.NUMCONTRDIV = A.NUMCONTRDIV
                AND C.CODEMPRESA = 1001
                AND C.CARTEIRA = :carteira
                AND C.VARIAVEL19 = '0'
            );
        SQL;
        return $this->buscarUmaLinha($sql, [
        'carteira' => $this->carteira,
        'data_inicio' => '2026-11-25 00:00:00', // Alterar datas
        'data_fim' => '2026-11-26 00:00:00',
        ]);

        return [
            'quantidade_promessas' => null,
            'valor_promessas' => null,
            'tkm' => null,
            'valor_honorarios' => null,
        ];
    }

    public function buscarComparacaoMensal(): array
    {
       // teste Consulta em desenvolvimento

        return ['labels' => [], 'valores' => []];
    }

    public function buscarUltimosDias(): array
    {
        // teste Consulta em desenvolvimento

        return ['labels' => [], 'valores' => []];
    }

    public function buscarAcordosTempoReal(): array
    {
        // teste Consulta em desenvolvimento

        return [
            'total' => null,
            'labels' => [],
            'valores' => [],
        ];
    }

    public function buscarGraficoLinha(): array
    {
       // teste Consulta em desenvolvimento

        return ['labels' => [], 'valores' => []];
    }

    private function buscarUmaLinha(string $sql, array $parametros = []): array
    {
        $statement = $this->database->prepare($sql);
        $statement->execute($parametros);

        return $statement->fetch() ?: [];
    }

    private function buscarVariasLinhas(string $sql, array $parametros = []): array
    {
        $statement = $this->database->prepare($sql);
        $statement->execute($parametros);

        return $statement->fetchAll();
    }

    private function converterParaGrafico(array $linhas): array
    {
        return [
            'labels' => array_column($linhas, 'rotulo'),
            'valores' => array_map('floatval', array_column($linhas, 'valor')),
        ];
    }
}

