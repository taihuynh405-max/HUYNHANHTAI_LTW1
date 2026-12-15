<?php
header("Content-Type: text/html; charset=utf-8");

$database = __DIR__ . "/data/student_db.sqlite";
$conn = null;
$stmt = null;

try {
    $dsn = "sqlite:$database";
    $conn = new PDO($dsn);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p>Kết nối SQLite thành công!</p>";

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
