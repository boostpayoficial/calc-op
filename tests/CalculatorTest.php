<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/src/Calculator.php';
require_once dirname(__DIR__) . '/src/Database.php';

function assertAlmostEqual(float $expected, float $actual, string $label, float $delta = 0.01): void
{
    if (abs($expected - $actual) > $delta) {
        fwrite(STDERR, "FAIL [$label]: expected $expected, got $actual\n");
        exit(1);
    }
}

function assertTrue(bool $cond, string $label): void
{
    if (!$cond) {
        fwrite(STDERR, "FAIL [$label]: condition is false\n");
        exit(1);
    }
}

// Teste 1: Cálculo básico com múltiplas taxas (% e R$)
$result = Calculator::calculate([
    'ad_spend' => 500,
    'ad_tax_percent' => 10, // R$ 50
    'avg_ticket' => 200,
    'cpa' => 50,            // 10 vendas -> Faturamento R$ 2000
    'period_days' => 1,
    'fees' => [
        ['name' => 'Gateway', 'type' => 'percent', 'value' => 5], // 5% de 2000 = 100
        ['name' => 'Taxa fixa', 'type' => 'fixed', 'value' => 2], // 2 * 10 = 20
    ],
]);

assertAlmostEqual(10.0, $result['summary']['conversions'], 'conversions');
assertAlmostEqual(2000.0, $result['summary']['gross_revenue'], 'gross_revenue');
assertAlmostEqual(50.0, $result['summary']['ad_tax_amount'], 'ad_tax_amount');
assertAlmostEqual(120.0, $result['summary']['total_transaction_fees'], 'total_transaction_fees');
assertAlmostEqual(670.0, $result['summary']['total_cost'], 'total_cost');
assertAlmostEqual(1330.0, $result['summary']['net_profit'], 'net_profit');
assertAlmostEqual(4.0, $result['summary']['roas'], 'roas');

// Projeções para 7, 15, 30 dias
assertAlmostEqual(1330.0 * 7, $result['projections']['7']['net_profit'], 'proj_7_profit');
assertAlmostEqual(1330.0 * 15, $result['projections']['15']['net_profit'], 'proj_15_profit');
assertAlmostEqual(1330.0 * 30, $result['projections']['30']['net_profit'], 'proj_30_profit');
assertAlmostEqual(10.0 * 30, $result['projections']['30']['conversions'], 'proj_30_conversions');

// Teste 2: Persistência SQLite em arquivo temporário
$tmpDb = sys_get_temp_dir() . '/calc_op_test_' . uniqid() . '.db';
$db = new Database($tmpDb);
$id = $db->saveCalculation('Teste Campanha', $result);
assertTrue($id > 0, 'sqlite_insert');

$items = $db->listCalculations();
assertTrue(count($items) === 1, 'sqlite_list_count');
assertTrue($items[0]['label'] === 'Teste Campanha', 'sqlite_label');
assertAlmostEqual(1330.0, (float) $items[0]['net_profit'], 'sqlite_net_profit');

$deleted = $db->deleteCalculation($id);
assertTrue($deleted, 'sqlite_delete');
assertTrue(count($db->listCalculations()) === 0, 'sqlite_list_after_delete');

@unlink($tmpDb);
@unlink($tmpDb . '-wal');
@unlink($tmpDb . '-shm');

echo "ALL TESTS PASSED\n";
