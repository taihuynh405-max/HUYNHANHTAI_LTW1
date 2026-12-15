<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

set_exception_handler(function (Throwable $e) {
    if (!headers_sent()) {
        http_response_code(500);
    }

    $hint = "";
    if ($e instanceof mysqli_sql_exception) {
        switch ($e->getCode()) {
            case 1049:
                $hint = "Chưa có CSDL này. Hãy kiểm tra tên CSDL trong config/Database.php "
                      . "và đảm bảo đã tạo CSDL trong phpMyAdmin.";
                break;
            case 1146:
                $hint = "CSDL đang kết nối chưa có bảng cần dùng. Hãy chọn đúng CSDL trong phpMyAdmin, "
                      . "vào tab Import và nạp file database/hotenkhongdau_mydb1.sql.";
                break;
            case 1045:
                $hint = "Sai tên đăng nhập hoặc mật khẩu MySQL (XAMPP mặc định: root, mật khẩu rỗng).";
                break;
            case 2002:
                $hint = "Không kết nối được MySQL. Hãy bật MySQL trong XAMPP và kiểm tra port (mặc định 3306).";
                break;
        }
    }

    echo '<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><title>Lỗi</title>'
       . '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">'
       . '</head><body><div class="container my-5">'
       . '<div class="alert alert-danger"><h5 class="alert-heading">Đã xảy ra lỗi</h5>'
       . '<p class="mb-1">' . htmlspecialchars($e->getMessage()) . '</p>';
    if ($hint !== "") {
        echo '<hr><p class="mb-0"><strong>Gợi ý:</strong> ' . htmlspecialchars($hint) . '</p>';
    }
    echo '</div><a href="index.php" class="btn btn-secondary">Về trang chủ</a></div></body></html>';
});

class Database
{
    private string $host = "localhost";
    private int $port = 3306;
    private string $username = "root";
    private string $password = "";
    private string $database = "huynhanhtai_mydb1";

    public function getConnection(): mysqli
    {
        $conn = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database,
            $this->port
        );
        $conn->set_charset("utf8mb4");
        return $conn;
    }
}
