<?php
require_once __DIR__ . '/../includes/db.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Only POST allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$taskCode = isset($input['task']) ? $input['task'] : null;
$given = isset($input['answer']) ? $input['answer'] : null;
$userId = null;

if (!$taskCode || $given === null) {
    http_response_code(400);
    echo json_encode(['error' => 'missing data']);
    exit;
}

$db = get_db();
$stmt = $db->prepare('SELECT correct_answer FROM tasks WHERE code = ?');
$stmt->execute([$taskCode]);
$row = $stmt->fetch();

if (!$row) {
    http_response_code(404);
    echo json_encode(['error' => 'task not found']);
    exit;
}

$correct = $row['correct_answer'];
$isCorrect = 0;
$givenTrim = trim((string)$given);
$correctTrim = trim((string)$correct);

if (is_numeric($givenTrim) && is_numeric($correctTrim)) {
    $g = floatval($givenTrim);
    $c = floatval($correctTrim);
    $isCorrect = (abs($g - $c) < 0.0001) ? 1 : 0;
} else {
    $isCorrect = (mb_strtolower($givenTrim) === mb_strtolower($correctTrim)) ? 1 : 0;
}

$ins = $db->prepare('INSERT INTO attempts (user_id, task_code, given_answer, correct) VALUES (?, ?, ?, ?)');
$ins->execute([$userId, $taskCode, (string)$given, $isCorrect]);

echo json_encode(['correct' => (bool)$isCorrect]);