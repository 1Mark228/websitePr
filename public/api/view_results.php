<?php
$dbPath = __DIR__ . '/../../data/database.sqlite';

if (!file_exists($dbPath)) {
    die('❌ Файл базы данных не найден: ' . htmlspecialchars($dbPath));
}

try {
    $db = new PDO('sqlite:' . $dbPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $db->query("SELECT * FROM tasks_results ORDER BY id DESC");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo '<!DOCTYPE html>
    <html lang="ru">
    <head>
      <meta charset="UTF-8">
      <title>Результаты заданий</title>
      <style>
        body { font-family: Arial, sans-serif; background: #f8f9fa; padding: 20px; }
        h1 { color: #333; }
        table { border-collapse: collapse; width: 100%; background: #fff; box-shadow: 0 0 5px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ccc; padding: 8px 10px; text-align: left; }
        th { background: #eee; }
      </style>
    </head>
    <body>
      <h1>Результаты выполнения задач</h1>';

    if (count($rows) > 0) {
        echo '<table>
              <tr><th>ID</th><th>Задача</th><th>Результат</th><th>Дата</th></tr>';
        foreach ($rows as $r) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($r['id']) . '</td>';
            echo '<td>' . htmlspecialchars($r['task_name']) . '</td>';
            echo '<td>' . htmlspecialchars($r['result']) . '</td>';
            echo '<td>' . htmlspecialchars($r['date']) . '</td>';
            echo '</tr>';
        }
        echo '</table>';
    } else {
        echo '<p>Пока нет сохранённых результатов.</p>';
    }

    echo '</body></html>';

} catch (PDOException $e) {
    echo 'Ошибка базы данных: ' . htmlspecialchars($e->getMessage());
}

