<?php
if (getenv('DB_HOST')) {
    $host = getenv('DB_HOST');
    $db = getenv('DB_NAME') ?: 'de03';
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", getenv('DB_USER'), getenv('DB_PASS'));
    $pdo->exec("CREATE TABLE IF NOT EXISTS user (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL)");
} else {
    $pdo = new PDO('sqlite:' . sys_get_temp_dir() . '/de03.sqlite');
    $pdo->exec("CREATE TABLE IF NOT EXISTS user (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL)");
}
