<?php
// require_once __DIR__ . "/dao/StudentDAO.php";
// $studentDAO = new StudentDAO();

require_once __DIR__ . "/dao/StudentDAOPDO.php";

if (!isset($_GET["id"])) {
    header("Location: student_index.php");
    exit;
}

$id = filter_var($_GET["id"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
$student = null;
$errors = [];
$data = ["studentCode" => "", "fullName" => "", "phone" => "", "gender" => "Nam"];

if ($id !== false) {
    try {
        $studentDAO = new StudentDAOPDO();
        $student = $studentDAO->getById($id);

        if ($student !== null) {
            $data = [
                "studentCode" => $student->studentCode,
                "fullName"    => $student->fullName,
                "phone"       => (string)$student->phone,
                "gender"      => $student->gender,
            ];

            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $data = [
                    "studentCode" => trim($_POST["studentCode"] ?? ""),
                    "fullName"    => trim($_POST["fullName"] ?? ""),
                    "phone"       => trim($_POST["phone"] ?? ""),
                    "gender"      => $_POST["gender"] ?? "Nam",
                ];

                $student->studentCode = $data["studentCode"];
                $student->fullName = $data["fullName"];
                $student->phone = $data["phone"] === "" ? null : $data["phone"];
                $student->gender = $data["gender"];

                if ($studentDAO->update($student)) {
                    header("Location: student_index.php");
                    exit;
                }
                $errors[] = "Cập nhật sinh viên thất bại! (Mã sinh viên có thể đã tồn tại)";
            }
        }
    } catch (PDOException $e) {
        $errors[] = "Lỗi: " . $e->getMessage();
    }
}

$pageTitle = "Sửa sinh viên";
$formTitle = "Cập nhật sinh viên";
$submitText = "Cập nhật";
require_once __DIR__ . "/includes/header.php";

if ($student === null) { ?>
    <main class="container my-5">
        <?php foreach ($errors as $err) { ?>
            <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
        <?php } ?>
        <div class="alert alert-warning">Không tìm thấy thông tin sinh viên!</div>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </main>
<?php
} else {
    require_once __DIR__ . "/includes/student_form.php";
}
require_once __DIR__ . "/includes/footer.php";
