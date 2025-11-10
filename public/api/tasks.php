<?php
header('Content-Type: application/json; charset=utf-8');

// Правильные ответы
$correct = [
  "task1" => 60,
  "task2" => "yes",
  "task3" => 24,
  "task4" => 7,
  "task5" => "10pi",
  "task6" => "2pi",
  "task7" => 14.7,
  "task8" => 5,
  "task9" => 20,
  "task10" => 5,
  "task11" => 5,
  "task12" => 5,
  "task13" => 5
];

$data = json_decode(file_get_contents('php://input'), true);
$task = $data['task'] ?? '';
$answer = trim(strtolower($data['answer'] ?? ''));

// Если задания нет — ошибка
if (!isset($correct[$task])) {
  echo json_encode(["error" => "Неизвестное задание"]);
  exit;
}

$right = $correct[$task];

// Проверяем ответ
$isCorrect = false;

if (is_numeric($right)) {
  $isCorrect = abs(floatval(str_replace(',', '.', $answer)) - $right) < 0.0001;
} else {
  $normalized = str_replace([' ', '*', 'π'], ['', '', 'pi'], $answer);
  $isCorrect = ($normalized === strtolower($right));
}

// Отправляем результат
echo json_encode(["correct" => $isCorrect]);