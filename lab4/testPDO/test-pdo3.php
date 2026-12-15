<?php
header("Content-Type: text/html; charset=utf-8");
require_once __DIR__ . "/../models/Student.php";

$host = "localhost";
$port = 3306;
$database = "huynhanhtai_mydb1";
$username = "root";
$password = "";

$keyword = trim($_GET["keyword"] ?? "");
$students = [];
$error = "";
$conn = null;
$stmt = null;

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($keyword === "") {
        $stmt = $conn->query("SELECT * FROM students ORDER BY id");
    } else {
        $sql = "SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":keyword", "%" . $keyword . "%", PDO::PARAM_STR);
        $stmt->execute();

    }

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $student = new Student(
            $row["studentcode"],
            $row["fullname"],
            $row["phone"],
            $row["gender"]
        );
        $student->id = (int)$row["id"];
        $student->createdAt = $row["created_at"];
        $students[] = $student;
    }
} catch (PDOException $e) {
    $error = "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tìm kiếm sinh viên - PDO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5" style="max-width: 800px;">
    <h5 class="text-uppercase mb-3">Danh sách sinh viên</h5>

    <form method="get" class="d-flex gap-2 mb-3">
        <input type="text" name="keyword" class="form-control"
               placeholder="Nhập họ tên cần tìm..." value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit" class="btn btn-primary text-nowrap">Tìm kiếm</button>
    </form>

    <?php if ($error !== "") { ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php } else { ?>
        <p class="text-muted small">Tìm thấy <?= count($students) ?> sinh viên</p>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã SV</th>
                    <th>Họ tên</th>
                    <th>Điện thoại</th>
                    <th>Giới tính</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($students) == 0) { ?>
                    <tr><td colspan="5" class="text-center text-muted">Không có sinh viên phù hợp.</td></tr>
                <?php } ?>
                <?php foreach ($students as $key => $s) { ?>
                    <tr>
                        <td><?= $key + 1 ?></td>
                        <td><?= htmlspecialchars($s->studentCode) ?></td>
                        <td><?= htmlspecialchars($s->fullName) ?></td>
                        <td><?= htmlspecialchars((string)$s->phone) ?></td>
                        <td><?= htmlspecialchars($s->gender) ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</div>
</body>
</html>
