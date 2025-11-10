<?php
function get_db() {
    $path = __DIR__ . '/../data/database.sqlite';
    $dsn = "sqlite:$path";
    $opts = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    return new PDO($dsn, null, null, $opts);
}