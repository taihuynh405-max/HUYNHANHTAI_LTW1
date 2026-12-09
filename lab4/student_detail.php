<?php
require_once __DIR__ . "/dao/StudentDAO.php";

// Chỉ chấp nhận phương thức POST
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["id"])) {
    header("Location: student_index.php");
    exit;
}

$studentDAO = new StudentDAO();
$id = (int)$_POST["id"];
$error = "";

if ($id <= 0 || $studentDAO->getById($id) === null) {
    $error = "Không tìm thấy sinh viên cần xóa!";
} elseif ($studentDAO->delete($id)) {
    header("Location: student_index.php");
    exit;
} else {
    $error = "Xóa sinh viên thất bại!";
}

$pageTitle = "Xóa sinh viên";
require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
