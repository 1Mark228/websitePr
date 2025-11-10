<?php
header('Content-Type: application/json; charset=utf-8');

$dbPath = __DIR__ . '/../../data/database.sqlite';

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("DELETE FROM results");

    echo json_encode(['status' => 'ok', 'message' => 'Все результаты успешно удалены.']);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}