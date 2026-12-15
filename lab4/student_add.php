<?php
// require_once __DIR__ . "/dao/StudentDAO.php";
// $studentDAO = new StudentDAO();

require_once __DIR__ . "/dao/StudentDAOPDO.php";

$errors = [];
$data = ["studentCode" => "", "fullName" => "", "phone" => "", "gender" => "Nam"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = [
        "studentCode" => trim($_POST["studentCode"] ?? ""),
        "fullName"    => trim($_POST["fullName"] ?? ""),
        "phone"       => trim($_POST["phone"] ?? ""),
        "gender"      => $_POST["gender"] ?? "Nam",
    ];

    try {
        $studentDAO = new StudentDAOPDO();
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
        $errors[] = "Thêm sinh viên thất bại! (Mã sinh viên có thể đã tồn tại)";
    } catch (PDOException $e) {
        $errors[] = "Lỗi: " . $e->getMessage();
    }
}

$pageTitle = "Thêm sinh viên";
$formTitle = "Thêm sinh viên";
$submitText = "Lưu";
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/student_form.php";
require_once __DIR__ . "/includes/footer.php";
