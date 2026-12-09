<?php
require_once __DIR__ . "/dao/StudentDAO.php";

// Không có tham số id trên URL -> quay về danh sách
if (!isset($_GET["id"])) {
    header("Location: student_index.php");
    exit;
}

// Chỉ chấp nhận id là số nguyên dương, ngược lại coi như không tìm thấy
$id = filter_var($_GET["id"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

$student = null;
if ($id !== false) {
    $studentDAO = new StudentDAO();
    $student = $studentDAO->getById($id);
}

$pageTitle = "Chi tiết sinh viên";
require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <section class="mb-5">
        <?php if ($student === null) { ?>
            <div class="alert alert-warning">
                Không tìm thấy thông tin sinh viên!
            </div>
            <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
        <?php } else { ?>
            <h2 class="mb-4">Chi tiết sinh viên</h2>

            <table class="table table-bordered">
                <tr>
                    <th width="200">Mã sinh viên</th>
                    <td><?= htmlspecialchars($student->studentCode) ?></td>
                </tr>
                <tr>
                    <th>Họ và tên</th>
                    <td><?= htmlspecialchars($student->fullName) ?></td>
                </tr>
                <tr>
                    <th>Số điện thoại</th>
                    <td>
                        <?php if ($student->phone === null || $student->phone === "") { ?>
                            <span class="text-muted">Chưa cập nhật</span>
                        <?php } else { ?>
                            <?= htmlspecialchars($student->phone) ?>
                        <?php } ?>
                    </td>
                </tr>
                <tr>
                    <th>Giới tính</th>
                    <td><?= htmlspecialchars($student->gender) ?></td>
                </tr>
                <tr>
                    <th>Ngày tạo</th>
                    <td>
                        <?= $student->createdAt
                            ? date("d/m/Y H:i", strtotime($student->createdAt))
                            : "" ?>
                    </td>
                </tr>
            </table>

            <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
            <a href="student_edit.php?id=<?= $student->id ?>" class="btn btn-warning">Sửa</a>
            <form action="student_delete.php" method="post" class="d-inline"
                  onsubmit="return confirm('Bạn có chắc muốn xóa sinh viên này?');">
                <input type="hidden" name="id" value="<?= $student->id ?>">
                <button type="submit" class="btn btn-danger">Xóa</button>
            </form>
        <?php } ?>
    </section>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>