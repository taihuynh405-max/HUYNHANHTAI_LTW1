<?php
session_start();
header("Content-Type: text/html; charset=utf-8");
require_once __DIR__ . "/../models/Student.php";

$host = "localhost";
$port = 3306;
$database = "huynhanhtai_mydb1";
$username = "root";
$password = "";

$action = $_GET["action"] ?? "list";
$keyword = trim($_GET["keyword"] ?? "");
$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);

$students = [];
$errors = [];
$error = "";
$data = ["studentCode" => "", "fullName" => "", "phone" => "", "gender" => "Nam"];
$editId = 0;
$conn = null;
$stmt = null;

function backToList(string $type, string $message, string $keyword = ""): void
{
    $_SESSION["flash"] = ["type" => $type, "message" => $message];
    $url = "test-pdo4.php" . ($keyword !== "" ? "?keyword=" . urlencode($keyword) : "");
    header("Location: $url");
    exit;
}

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $do = $_POST["do"] ?? "";

        if ($do === "delete") {
            $id = filter_var($_POST["id"] ?? 0, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
            if ($id === false) {
                backToList("danger", "Mã sinh viên không hợp lệ!", $keyword);
            }
            $stmt = $conn->prepare("DELETE FROM students WHERE id = :id");
            $stmt->execute([":id" => $id]);
            if ($stmt->rowCount() > 0) {
                backToList("success", "Xóa sinh viên thành công!", $keyword);
            }
            backToList("warning", "Không tìm thấy sinh viên cần xóa!", $keyword);
        }

        if ($do === "insert" || $do === "update") {
            $data = [
                "studentCode" => trim($_POST["studentCode"] ?? ""),
                "fullName"    => trim($_POST["fullName"] ?? ""),
                "phone"       => trim($_POST["phone"] ?? ""),
                "gender"      => $_POST["gender"] ?? "Nam",
            ];
            $editId = (int)($_POST["id"] ?? 0);
            $action = ($do === "insert") ? "add" : "edit";

            if (empty($errors)) {
                $student = new Student(
                    $data["studentCode"],
                    $data["fullName"],
                    $data["phone"] === "" ? null : $data["phone"],
                    $data["gender"]
                );

                if ($do === "insert") {
                    $sql = "INSERT INTO students (studentcode, fullname, phone, gender)
                            VALUES (:studentcode, :fullname, :phone, :gender)";
                    $params = [
                        ":studentcode" => $student->studentCode,
                        ":fullname"    => $student->fullName,
                        ":phone"       => $student->phone,
                        ":gender"      => $student->gender,
                    ];
                    $stmt = $conn->prepare($sql);
                    $stmt->execute($params);
                    backToList("success", "Thêm sinh viên thành công!", $keyword);
                } else {
                    $sql = "UPDATE students
                            SET studentcode = :studentcode, fullname = :fullname,
                                phone = :phone, gender = :gender
                            WHERE id = :id";
                    $params = [
                        ":studentcode" => $student->studentCode,
                        ":fullname"    => $student->fullName,
                        ":phone"       => $student->phone,
                        ":gender"      => $student->gender,
                        ":id"          => $editId,
                    ];
                    $stmt = $conn->prepare($sql);
                    $stmt->execute($params);
                    backToList("success", "Cập nhật sinh viên thành công!", $keyword);
                }
            }
        }
    }

    if ($action === "edit" && $_SERVER["REQUEST_METHOD"] !== "POST") {
        $editId = (int)($_GET["id"] ?? 0);
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([":id" => $editId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            backToList("warning", "Không tìm thấy sinh viên cần sửa!", $keyword);
        }
        $data = [
            "studentCode" => $row["studentcode"],
            "fullName"    => $row["fullname"],
            "phone"       => (string)$row["phone"],
            "gender"      => $row["gender"],
        ];
    }

    if ($action === "list") {
        if ($keyword === "") {
            $stmt = $conn->query("SELECT * FROM students ORDER BY id");
        } else {
            $stmt = $conn->prepare("SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id");
            $stmt->execute([":keyword" => "%" . $keyword . "%"]);
        }
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $student = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
            $student->id = (int)$row["id"];
            $student->createdAt = $row["created_at"];
            $students[] = $student;
        }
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
    <title>Quản lý sinh viên - PDO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5" style="max-width: 800px;">

    <?php if ($error !== "") { ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php } ?>

    <?php if ($flash) { ?>
        <div class="alert alert-<?= htmlspecialchars($flash["type"]) ?> alert-dismissible fade show">
            <?= htmlspecialchars($flash["message"]) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

<?php if ($action === "add" || $action === "edit") { ?>

    <h5 class="text-uppercase mb-3"><?= $action === "add" ? "Thêm sinh viên" : "Sửa sinh viên" ?></h5>

    <?php if (!empty($errors)) { ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $err) { ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <form method="post">
        <input type="hidden" name="do" value="<?= $action === "add" ? "insert" : "update" ?>">
        <input type="hidden" name="id" value="<?= (int)$editId ?>">

        <div class="mb-3">
            <label class="form-label">Mã sinh viên</label>
            <input type="text" name="studentCode" class="form-control" required
                   value="<?= htmlspecialchars($data["studentCode"]) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Họ và tên</label>
            <input type="text" name="fullName" class="form-control" required
                   value="<?= htmlspecialchars($data["fullName"]) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control"
                   value="<?= htmlspecialchars($data["phone"]) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label d-block">Giới tính</label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gender" id="gNam" value="Nam"
                       <?= $data["gender"] === "Nam" ? "checked" : "" ?>>
                <label class="form-check-label" for="gNam">Nam</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gender" id="gNu" value="Nữ"
                       <?= $data["gender"] === "Nữ" ? "checked" : "" ?>>
                <label class="form-check-label" for="gNu">Nữ</label>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Lưu</button>
        <a href="test-pdo4.php" class="btn btn-secondary">Quay lại</a>
    </form>

<?php } else { ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="text-uppercase mb-0">Danh sách sinh viên</h5>
        <a href="?action=add" class="btn btn-success">+ Thêm sinh viên</a>
    </div>

    <form method="get" class="d-flex gap-2 mb-3">
        <input type="text" name="keyword" class="form-control"
               placeholder="Nhập họ tên cần tìm..." value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit" class="btn btn-primary text-nowrap">Tìm kiếm</button>
    </form>

    <p class="text-muted small">Tìm thấy <?= count($students) ?> sinh viên</p>

    <table class="table table-hover">
        <thead>
            <tr>
                <th>STT</th>
                <th>Mã SV</th>
                <th>Họ tên</th>
                <th>Giới tính</th>
                <th>Thao tác</th>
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
                    <td><?= htmlspecialchars($s->gender) ?></td>
                    <td>
                        <a href="?action=edit&id=<?= $s->id ?><?= $keyword !== "" ? "&keyword=" . urlencode($keyword) : "" ?>"
                           class="btn btn-warning btn-sm">Sửa</a>
                        <form method="post" class="d-inline"
                              onsubmit="return confirm('Bạn có chắc muốn xóa sinh viên này?');">
                            <input type="hidden" name="do" value="delete">
                            <input type="hidden" name="id" value="<?= $s->id ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

<?php } ?>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
