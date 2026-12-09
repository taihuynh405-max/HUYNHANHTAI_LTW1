<?php
require_once __DIR__ . "/dao/StudentDAO.php";
require_once __DIR__ . "/includes/validation.php";

$studentDAO = new StudentDAO();
$errors = [];
$data = ["studentCode" => "", "fullName" => "", "phone" => "", "gender" => "Nam"];

// Xử lý khi người dùng nhấn nút Lưu
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = getStudentInput();
    $errors = validateStudent($data);

    if (empty($errors) && $studentDAO->existsCode($data["studentCode"])) {
        $errors[] = "Mã sinh viên đã tồn tại.";
    }

    if (empty($errors)) {
        $student = new Student(
            $data["studentCode"],
            $data["fullName"],
            $data["phone"] === "" ? null : $data["phone"],
            $data["gender"]
        );

        if ($studentDAO->insert($student)) {
            header("Location: student_index.php");
            exit;
        }
        $errors[] = "Thêm sinh viên thất bại!";
    }
}

$pageTitle = "Thêm sinh viên";
$formTitle = "Thêm sinh viên";
$submitText = "Lưu";
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/student_form.php";
require_once __DIR__ . "/includes/footer.php";
