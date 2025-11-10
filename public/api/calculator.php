<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['formula'])) {
    echo json_encode(['error' => 'Формула не указана']);
    exit;
}

switch ($data['formula']) {
    case 'triangle-area':
        $res = 0.5 * $data['a'] * $data['h'];
        break;
    case 'circle-circumference':
        $res = 2 * M_PI * $data['R'];
        break;
    case 'circle-area':
        $res = M_PI * $data['R'] ** 2;
        break;
    case 'polygon-area':
        $res = ($data['n'] * $data['a'] ** 2) / (4 * tan(M_PI / $data['n']));
        break;
    default:
        echo json_encode(['error' => 'Неизвестная формула']);
        exit;
}

echo json_encode(['result' => round($res, 2)]);
