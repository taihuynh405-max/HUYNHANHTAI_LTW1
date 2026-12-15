<?php
header("Content-Type: text/html; charset=utf-8");

$host = "localhost";
$port = 3306;
$database = "huynhanhtai_mydb1";
$username = "root";
$password = "";

$conn = null;
$stmt = null;

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p>Kết nối MySQL thành công!</p>";

    $sql = "SELECT * FROM students";
    $stmt = $conn->query($sql);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>";
    print_r($students);
    echo "</pre>";
} catch (PDOException $e) {
    echo "Lỗi: " . htmlspecialchars($e->getMessage());
} finally {
    $stmt = null;
    $conn = null;
}
