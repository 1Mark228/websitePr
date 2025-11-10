<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$dbPath = __DIR__ . '/../../data/database.sqlite';
$db = new PDO('sqlite:' . $dbPath);

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['task']) || !isset($data['result'])) {
    echo json_encode(['status' => 'error', 'message' => 'Некорректные данные']);
    exit;
}

$stmt = $db->prepare("INSERT INTO tasks_results (task_name, result) VALUES (:task, :result)");
$stmt->execute([
    ':task' => $data['task'],
    ':result' => $data['result']
]);

echo json_encode(['status' => 'success']);
