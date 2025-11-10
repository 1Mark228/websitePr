<?php
require_once __DIR__ . '/../includes/db.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Only POST allowed']);
    exit;
}

$payload = json_decode(file_get_contents('php://input'), true);
if (!$payload || !isset($payload['formula'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Bad request, formula required']);
    exit;
}

$formula = $payload['formula'];
$params = isset($payload['params']) ? $payload['params'] : [];

$result = null;
$ok = true;
$err = '';

try {
    switch ($formula) {
        case 'triangle-area':
            if (!isset($params['a']) || !isset($params['h'])) { $ok=false; $err='missing params a or h'; break; }
            $a = floatval($params['a']); $h = floatval($params['h']);
            $result = 0.5 * $a * $h;
            break;
        case 'circle-circumference':
            if (!isset($params['R'])) { $ok=false; $err='missing param R'; break; }
            $R = floatval($params['R']);
            $result = 2 * M_PI * $R;
            break;
        case 'circle-area':
            if (!isset($params['R'])) { $ok=false; $err='missing param R'; break; }
            $R = floatval($params['R']);
            $result = M_PI * $R * $R;
            break;
        case 'polygon-area':
            if (!isset($params['n']) || !isset($params['a'])) { $ok=false; $err='missing params n or a'; break; }
            $n = intval($params['n']); $a = floatval($params['a']);
            if ($n < 3) { $ok=false; $err='n must be >= 3'; break; }
            $result = ($n * $a * $a) / (4 * tan(M_PI / $n));
            break;
        default:
            $ok = false; $err = 'unknown formula';
    }
} catch (Throwable $e) {
    $ok = false;
    $err = $e->getMessage();
}

if (!$ok) {
    http_response_code(400);
    echo json_encode(['error' => $err]);
    exit;
}

echo json_encode(['result' => round($result, 6)]);