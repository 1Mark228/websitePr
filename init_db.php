<?php
$dbPath = __DIR__ . '/data/database.sqlite';

if (!file_exists(dirname($dbPath))) {
    mkdir(dirname($dbPath), 0777, true);
}

try {
    $db = new PDO('sqlite:' . $dbPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $db->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL,
            password TEXT NOT NULL
        );

        CREATE TABLE IF NOT EXISTS tasks_results (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER,
            task_name TEXT,
            result TEXT,
            date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
    ");

    echo 'База данных успешно создана в ' . $dbPath . PHP_EOL;

} catch (PDOException $e) {
    echo 'Ошибка при создании базы: ' . $e->getMessage() . PHP_EOL;
}