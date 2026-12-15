<?php
session_start();

// require_once __DIR__ . "/dao/StudentDAO.php";
// $studentDAO = new StudentDAO();

require_once __DIR__ . "/dao/StudentDAOPDO.php";

$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);

$keyword = trim($_GET["keyword"] ?? "");
$students = [];
$error = "";
try {
    $studentDAO = new StudentDAOPDO();
    if ($keyword === "") {
        $students = $studentDAO->getAll();
    } else {
        $students = $studentDAO->search($keyword);
    }
} catch (PDOException $e) {
    $error = "Lỗi: " . $e->getMessage();
}

$pageTitle = "Danh sách sinh viên";
require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <section class="mb-5">
        <?php if ($error !== "") { ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php } ?>
        <?php if ($flash) { ?>
            <div class="alert alert-<?= htmlspecialchars($flash["type"]) ?> alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($flash["message"]) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php } ?>
        <div class="d-flex justify-content-between mb-3">
            <h4>Danh sách sinh viên</h4>
            <a href="student_add.php" class="btn btn-primary">Thêm sinh viên</a>
        </div>

        <form method="get" class="d-flex gap-2 mb-2">
            <input type="text" name="keyword" class="form-control"
                   placeholder="Nhập họ tên sinh viên cần tìm..."
                   value="<?= htmlspecialchars($keyword) ?>">
            <button type="submit" class="btn btn-primary text-nowrap">Tìm kiếm</button>
            <?php if ($keyword !== "") { ?>
                <a href="student_index.php" class="btn btn-outline-secondary text-nowrap">Xóa lọc</a>
            <?php } ?>
        </form>
        <p class="text-muted small">
            <?php if ($keyword !== "") { ?>
                Tìm thấy <?= count($students) ?> sinh viên với từ khóa "<?= htmlspecialchars($keyword) ?>"
            <?php } else { ?>
                Tổng cộng <?= count($students) ?> sinh viên
            <?php } ?>
        </p>

        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>STT</th>
                    <th>Mã SV</th>
                    <th>Họ và tên</th>
                    <th>Điện thoại</th>
                    <th>Giới tính</th>
                    <th width="220">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($students) == 0) { ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted"><?= $keyword !== "" ? "Không tìm thấy sinh viên phù hợp." : "Chưa có sinh viên nào." ?></td>
                    </tr>
                <?php } ?>
                <?php foreach ($students as $key => $student) { ?>
                    <tr>
                        <td><?= $key + 1 ?></td>
                        <td><?= htmlspecialchars($student->studentCode) ?></td>
                        <td><?= htmlspecialchars($student->fullName) ?></td>
                        <td><?= htmlspecialchars((string)$student->phone) ?></td>
                        <td><?= htmlspecialchars($student->gender) ?></td>
                        <td>
                            <a href="student_detail.php?id=<?= $student->id ?>"
                               class="btn btn-info btn-sm">Chi tiết</a>
                            <a href="student_edit.php?id=<?= $student->id ?>"
                               class="btn btn-warning btn-sm">Sửa</a>
                            <form action="student_delete.php" method="post" class="d-inline"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa sinh viên này?');">
                                <input type="hidden" name="id" value="<?= $student->id ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </section>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
