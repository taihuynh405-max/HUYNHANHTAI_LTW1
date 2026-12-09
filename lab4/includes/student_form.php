<?php
// Form dùng chung cho student_add.php và student_edit.php
// Cần có: $formTitle, $submitText, $data (mảng), $errors (mảng)
?>
<div class="container mt-4">
    <h2><?= htmlspecialchars($formTitle) ?></h2>

    <?php if (!empty($errors)) { ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $err) { ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label" for="studentCode">Mã sinh viên</label>
            <input type="text" id="studentCode" name="studentCode" class="form-control"
                   value="<?= htmlspecialchars($data["studentCode"]) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label" for="fullName">Họ và tên</label>
            <input type="text" id="fullName" name="fullName" class="form-control"
                   value="<?= htmlspecialchars($data["fullName"]) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label" for="phone">Số điện thoại</label>
            <input type="text" id="phone" name="phone" class="form-control"
                   value="<?= htmlspecialchars($data["phone"]) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label d-block">Giới tính</label>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" id="genderNam"
                       value="Nam" <?= $data["gender"] === "Nam" ? "checked" : "" ?>>
                <label class="form-check-label" for="genderNam">Nam</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" id="genderNu"
                       value="Nữ" <?= $data["gender"] === "Nữ" ? "checked" : "" ?>>
                <label class="form-check-label" for="genderNu">Nữ</label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary"><?= htmlspecialchars($submitText) ?></button>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
