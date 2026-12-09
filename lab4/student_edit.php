<?php
require_once __DIR__ . "/dao/StudentDAO.php";
require_once __DIR__ . "/includes/validation.php";

$studentDAO = new StudentDAO();

if (!isset($_GET["id"])) {
    header("Location: student_index.php");
    exit;
}

$id = (int)$_GET["id"];
$student = $studentDAO->getById($id);
$errors = [];
$data = ["studentCode" => "", "fullName" => "", "phone" => "", "gender" => "Nam"];

if ($student != null) {
    // Hiển thị thông tin hiện tại lên form
    $data = [
        "studentCode" => $student->studentCode,
        "fullName"    => $student->fullName,
        "phone"       => (string)$student->phone,
        "gender"      => $student->gender,
    ];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $data = getStudentInput(); // giữ lại dữ liệu đã nhập
        $errors = validateStudent($data);

        if (empty($errors) && $studentDAO->existsCode($data["studentCode"], $id)) {
            $errors[] = "Mã sinh viên đã tồn tại.";
        }

        if (empty($errors)) {
            $student->studentCode = $data["studentCode"];
            $student->fullName = $data["fullName"];
            $student->phone = $data["phone"] === "" ? null : $data["phone"];
            $student->gender = $data["gender"];

            if ($studentDAO->update($student)) {
                header("Location: student_index.php");
                exit;
            }
            $errors[] = "Cập nhật sinh viên thất bại!";
        }
    }
}

$pageTitle = "Sửa sinh viên";
$formTitle = "Cập nhật sinh viên";
$submitText = "Cập nhật";
require_once __DIR__ . "/includes/header.php";

if ($student == null) { ?>
    <main class="container my-5">
        <div class="alert alert-warning">Không tìm thấy thông tin sinh viên!</div>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </main>
<?php
} else {
    require_once __DIR__ . "/includes/student_form.php";
}
require_once __DIR__ . "/includes/footer.php";
