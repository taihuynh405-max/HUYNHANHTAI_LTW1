<?php
session_start();

// require_once __DIR__ . "/dao/StudentDAO.php";
// $studentDAO = new StudentDAO();

require_once __DIR__ . "/dao/StudentDAOPDO.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["id"])) {
    header("Location: student_index.php");
    exit;
}

$id = filter_var($_POST["id"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

if ($id === false) {
    $_SESSION["flash"] = ["type" => "danger", "message" => "Mã sinh viên không hợp lệ!"];
} else {
    try {
        $studentDAO = new StudentDAOPDO();
        $student = $studentDAO->getById($id);

        if ($student === null) {
            $_SESSION["flash"] = ["type" => "warning", "message" => "Không tìm thấy sinh viên cần xóa!"];
        } elseif ($studentDAO->delete($id)) {
            $_SESSION["flash"] = [
                "type" => "success",
                "message" => "Đã xóa sinh viên " . $student->studentCode . " - " . $student->fullName . "."
            ];
        } else {
            $_SESSION["flash"] = ["type" => "danger", "message" => "Xóa sinh viên thất bại!"];
        }
    } catch (PDOException $e) {
        $_SESSION["flash"] = ["type" => "danger", "message" => "Lỗi: " . $e->getMessage()];
    }
}

header("Location: student_index.php");
exit;
