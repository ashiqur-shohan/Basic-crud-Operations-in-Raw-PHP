<?php

// database credential
$host = 'localhost';
$port = 3306;
$dbName = 'assignment';
$username = 'root';
$password = '22334455';

$dsn = "mysql:host={$host};port={$port};dbname={$dbName};charset=utf8";

try {
    // Create PDO instance
    $pdo = new PDO($dsn, $username, $password);
    // set PDO to throw exceptions on error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // echo 'Database connected...';
} catch(PDOException $e) {
    // if there is an error, catch it here
    echo 'Connection Failed: ' . $e->getMessage();
}