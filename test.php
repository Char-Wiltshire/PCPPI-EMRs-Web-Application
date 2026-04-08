<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = '127.0.0.1';
$port = '3306';         // change this to your Workbench port if different
$user = 'root';
$pass = 'VwxyZ_123_^.^';  // put your actual MySQL password here
$db   = 'clinic_db';

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4",
        $user, $pass
    );
    echo "✅ Connected successfully to clinic_db!";

    $count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    echo "<br>✅ Users table found. Row count: $count";

} catch (PDOException $e) {
    echo "❌ Connection failed: " . $e->getMessage();
}
?>