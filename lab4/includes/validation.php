<?php
// Kiểm tra dữ liệu sinh viên, trả về mảng thông báo lỗi (rỗng nếu hợp lệ)
function validateStudent(array $data): array
{
    $errors = [];

    if ($data["studentCode"] === "") {
        $errors[] = "Mã sinh viên không được để trống.";
    } elseif (mb_strlen($data["studentCode"]) > 20) {
        $errors[] = "Mã sinh viên tối đa 20 ký tự.";
    }

    if ($data["fullName"] === "") {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($data["fullName"]) > 100) {
        $errors[] = "Họ và tên tối đa 100 ký tự.";
    }

    if ($data["phone"] !== "" && !preg_match('/^[0-9]{9,11}$/', $data["phone"])) {
        $errors[] = "Số điện thoại phải gồm 9-11 chữ số.";
    }

    if (!in_array($data["gender"], ["Nam", "Nữ"], true)) {
        $errors[] = "Giới tính không hợp lệ.";
    }

    return $errors;
}

// Lấy dữ liệu từ $_POST và cắt khoảng trắng
function getStudentInput(): array
{
    return [
        "studentCode" => trim($_POST["studentCode"] ?? ""),
        "fullName"    => trim($_POST["fullName"] ?? ""),
        "phone"       => trim($_POST["phone"] ?? ""),
        "gender"      => $_POST["gender"] ?? "",
    ];
}
