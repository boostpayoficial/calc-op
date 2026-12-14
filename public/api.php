<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/src/Calculator.php';
require_once dirname(__DIR__) . '/src/Database.php';

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

try {
    $db = new Database();

    if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'list') {
        echo json_encode([
            'ok' => true,
            'items' => $db->listCalculations(),
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'calculate') {
        $raw = file_get_contents('php://input');
        $payload = json_decode($raw ?: '{}', true);

        if (!is_array($payload)) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'JSON inválido.'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $result = Calculator::calculate($payload);
        $savedId = null;

        if (!empty($payload['save'])) {
            $label = trim((string) ($payload['label'] ?? ''));
            $savedId = $db->saveCalculation($label, $result);
        }

        echo json_encode([
            'ok' => true,
            'saved_id' => $savedId,
            'data' => $result,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if (($_SERVER['REQUEST_METHOD'] === 'DELETE' || $_SERVER['REQUEST_METHOD'] === 'POST') && $action === 'delete') {
        $id = (int) ($_GET['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'ID inválido.'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $deleted = $db->deleteCalculation($id);
        echo json_encode(['ok' => $deleted], JSON_UNESCAPED_UNICODE);
        exit;
    }

    http_response_code(404);
    echo json_encode(['ok' => false, 'error' => 'Ação não encontrada.'], JSON_UNESCAPED_UNICODE);
} catch (InvalidArgumentException $e) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Erro interno: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
