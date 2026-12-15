# Lab 4 - PHP & MySQL

Ứng dụng quản lý sinh viên (MySQLi Object-Oriented + Bootstrap 5).

## Trả lời câu hỏi

1. **MySQL và phpMyAdmin**: MySQL là hệ quản trị cơ sở dữ liệu (lưu trữ, xử lý dữ liệu).
   phpMyAdmin là công cụ web giúp quản lý MySQL bằng giao diện đồ họa.
2. **Database, Table, Record, Field**: Database là tập hợp các bảng; Table là bảng dữ liệu
   gồm các hàng và cột; Record là một hàng (một bản ghi); Field là một cột (một thuộc tính).
3. **PRIMARY KEY** định danh duy nhất mỗi bản ghi, không NULL, không trùng.
   **AUTO_INCREMENT** tự động tăng giá trị số khi thêm bản ghi.
   **UNIQUE** không cho phép trùng giá trị (cho phép NULL), một bảng có thể có nhiều UNIQUE.
4. **MySQLi Procedural và Object-Oriented**: Procedural dùng hàm, ví dụ `mysqli_query($conn, $sql)`;
   Object-Oriented dùng đối tượng, ví dụ `$conn->query($sql)`, gọn và dễ tổ chức theo lớp.
5. **fetch_assoc() và fetch_all()**: `fetch_assoc()` lấy từng dòng một dưới dạng mảng kết hợp
   (thường dùng với vòng lặp `while`); `fetch_all()` lấy toàn bộ kết quả vào một mảng.
6. **Export và Import**: Export để sao lưu/chia sẻ cơ sở dữ liệu ra file `.sql`;
   Import để phục hồi hoặc chuyển cơ sở dữ liệu sang máy/CSDL khác.

## Cách chạy

1. Bật Apache và MySQL trong XAMPP.
2. Tạo CSDL, import file `database/hotenkhongdau_mydb1.sql`.
3. Sửa tên CSDL trong `config/Database.php`.
4. Truy cập `http://localhost/<thu-muc>/Lab4/student_index.php`.

---

# Lab 5 - PDO

## Giải thích
- `PDO::ATTR_ERRMODE`: thuộc tính quy định cách PDO xử lý lỗi.
- `PDO::ERRMODE_EXCEPTION`: khi có lỗi PDO ném `PDOException`, bắt được bằng `try...catch`.
  (Các chế độ khác: `ERRMODE_SILENT`, `ERRMODE_WARNING`.)
- `query()` thực thi SQL và trả về `PDOStatement`; `fetchAll()` đọc toàn bộ kết quả;
  `PDO::FETCH_ASSOC` trả về mảng kết hợp.
- PDO không có `close()`: gán `$stmt = null; $conn = null;` (thường đặt trong `finally`) để đóng kết nối.
- Prepared Statement: **Positional** dùng `?`, **Named** dùng `:name` (dễ đọc hơn, ưu tiên dùng).

## Giống và khác nhau khi dùng PDO với MySQL và SQLite
**Giống nhau:** cùng một bộ API (`new PDO`, `setAttribute`, `query`, `prepare`, `execute`,
`fetch`, `fetchAll`), cùng cách bắt lỗi bằng `PDOException`, cùng cú pháp Prepared Statement.

**Khác nhau:**
| | MySQL | SQLite |
|---|---|---|
| DSN | `mysql:host=...;port=...;dbname=...;charset=utf8mb4` | `sqlite:/đường/dẫn/file.sqlite` |
| Server | Cần khởi động MySQL Server | Không cần, dữ liệu nằm trong 1 file |
| Tài khoản | Cần username, password | Không cần |
| Tạo CSDL | Phải tạo trước | Tự tạo file khi kết nối |
| Kiểu dữ liệu / cú pháp | `AUTO_INCREMENT`, `VARCHAR`, `TIMESTAMP` | `AUTOINCREMENT`, `TEXT`, `INTEGER` (kiểu động) |

## So sánh DSN
| CSDL | DSN |
|---|---|
| MySQL | `mysql:host=localhost;port=3306;dbname=huynhanhtai_mydb1;charset=utf8mb4` |
| SQLite | `sqlite:C:/xampp/htdocs/.../data/student_db.sqlite` |
| SQL Server | `sqlsrv:Server=localhost\SQLEXPRESS;Database=student_db` |

## Cài PDO Driver cho SQL Server (pdo_sqlsrv)
1. Tải Microsoft Drivers for PHP for SQL Server, chọn file `php_pdo_sqlsrv_<phiên bản PHP>_ts_x64.dll`
   đúng với phiên bản PHP/XAMPP (xem bằng `phpinfo()`).
2. Chép vào `C:\xampp\php\ext\`, thêm `extension=php_pdo_sqlsrv_xx_ts_x64.dll` vào `php.ini`.
3. Cài ODBC Driver 17/18 for SQL Server, khởi động lại Apache.
4. Tạo CSDL (SSMS: `CREATE DATABASE student_db;`) và bật đăng nhập SQL Server (TCP/IP, tài khoản `sa`).

## Thay MySQLi bằng PDO
Thêm `config/DatabasePDO.php` và `dao/StudentDAOPDO.php`; các trang quản lý sinh viên chỉ đổi
`StudentDAO` thành `StudentDAOPDO` (code MySQLi cũ được giữ lại dưới dạng comment). Giao diện,
Model `Student` và cơ sở dữ liệu giữ nguyên.
