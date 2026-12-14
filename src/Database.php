<?php

declare(strict_types=1);

class Database
{
    private SQLite3 $db;

    public function __construct(?string $dbPath = null)
    {
        $path = $dbPath ?? dirname(__DIR__) . '/data/calc.db';
        $dir = dirname($path);

        if (!is_dir($dir)) {
            if (!mkdir($dir, 0775, true) && !is_dir($dir)) {
                throw new RuntimeException('Não foi possível criar o diretório do banco de dados: ' . $dir);
            }
        }

        $this->db = new SQLite3($path);
        $this->db->busyTimeout(5000);
        $this->db->exec('PRAGMA journal_mode = WAL;');
        $this->migrate();
    }

    private function migrate(): void
    {
        $sql = <<<'SQL'
        CREATE TABLE IF NOT EXISTS calculations (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            label TEXT NOT NULL DEFAULT '',
            ad_spend REAL NOT NULL,
            ad_tax_percent REAL NOT NULL,
            avg_ticket REAL NOT NULL,
            cpa REAL NOT NULL,
            period_days INTEGER NOT NULL DEFAULT 1,
            fees_json TEXT NOT NULL DEFAULT '[]',
            result_json TEXT NOT NULL,
            net_profit REAL NOT NULL,
            created_at TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
        );
        SQL;

        $this->db->exec($sql);
    }

    public function saveCalculation(string $label, array $result): int
    {
        $inputs = $result['inputs'];
        $summary = $result['summary'];

        $stmt = $this->db->prepare(
            'INSERT INTO calculations (label, ad_spend, ad_tax_percent, avg_ticket, cpa, period_days, fees_json, result_json, net_profit)
             VALUES (:label, :ad_spend, :ad_tax_percent, :avg_ticket, :cpa, :period_days, :fees_json, :result_json, :net_profit)'
        );

        $stmt->bindValue(':label', trim($label), SQLITE3_TEXT);
        $stmt->bindValue(':ad_spend', (float) $inputs['ad_spend'], SQLITE3_FLOAT);
        $stmt->bindValue(':ad_tax_percent', (float) $inputs['ad_tax_percent'], SQLITE3_FLOAT);
        $stmt->bindValue(':avg_ticket', (float) $inputs['avg_ticket'], SQLITE3_FLOAT);
        $stmt->bindValue(':cpa', (float) $inputs['cpa'], SQLITE3_FLOAT);
        $stmt->bindValue(':period_days', (int) $inputs['period_days'], SQLITE3_INTEGER);
        $stmt->bindValue(':fees_json', json_encode($inputs['fees'], JSON_UNESCAPED_UNICODE), SQLITE3_TEXT);
        $stmt->bindValue(':result_json', json_encode($result, JSON_UNESCAPED_UNICODE), SQLITE3_TEXT);
        $stmt->bindValue(':net_profit', (float) $summary['net_profit'], SQLITE3_FLOAT);

        $stmt->execute();

        return $this->db->lastInsertRowID();
    }

    public function listCalculations(int $limit = 50): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, label, ad_spend, ad_tax_percent, avg_ticket, cpa, period_days, fees_json, result_json, net_profit, created_at
             FROM calculations
             ORDER BY id DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':limit', $limit, SQLITE3_INTEGER);
        $res = $stmt->execute();

        $rows = [];
        while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
            $row['fees'] = json_decode((string) $row['fees_json'], true) ?? [];
            $row['result'] = json_decode((string) $row['result_json'], true) ?? [];
            unset($row['fees_json'], $row['result_json']);
            $rows[] = $row;
        }

        return $rows;
    }

    public function deleteCalculation(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM calculations WHERE id = :id');
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $stmt->execute();

        return $this->db->changes() > 0;
    }
}
