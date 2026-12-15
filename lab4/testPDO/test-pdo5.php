<?php
header("Content-Type: text/html; charset=utf-8");

$server   = "localhost\\SQLEXPRESS";
$database = "student_db";
$username = "sa";
$password = "your_password";

$conn = null;

try {
    if (!in_array("sqlsrv", PDO::getAvailableDrivers())) {
        throw new PDOException("Chưa cài hoặc chưa bật PDO Driver pdo_sqlsrv.");
    }

    $dsn = "sqlsrv:Server=$server;Database=$database;TrustServerCertificate=1";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Kết nối SQL Server thành công";
} catch (PDOException $e) {
    echo "Kết nối SQL Server thất bại: " . htmlspecialchars($e->getMessage());
} finally {
    $conn = null;
}
