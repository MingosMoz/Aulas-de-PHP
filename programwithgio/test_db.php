<?php
try {
    $pdo = new PDO(
        "mysql:host=programwithgio-db;port=3306;dbname=programwithgio;charset=utf8mb4",
        "root",
        "root"
    );
    echo "Connected! Invoices: " . $pdo->query("SELECT COUNT(*) FROM invoices")->fetchColumn();
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}