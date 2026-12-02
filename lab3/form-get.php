<?php
require_once "includes/header.php";
?>

<main class="container">

    <section class="mb-5 shadow p-3 mx-auto" style="max-width: 500px;">

        <h2>Thông tin sinh viên</h2>

        <form action="form-get.php" method="get">

            <!-- HỌ VÀ TÊN -->
            <div class="mb-3">
                <label for="fullname" class="form-label">
                    Họ và tên
                </label>

                <input type="text"
                       class="form-control"
                       id="fullname"
                       name="fullname"
                       required>
            </div>


            <!-- TUỔI -->
            <div class="mb-3">
                <label for="age" class="form-label">
                    Tuổi
                </label>

                <input type="number"
                       class="form-control"
                       id="age"
                       name="age"
                       required>
            </div>


            <!-- EMAIL -->
            <div class="mb-3">
                <label for="email" class="form-label">
                    Email
                </label>

                <input type="email"
                       class="form-control"
                       id="email"
                       name="email"
                       required>
            </div>


            <!-- GIỚI TÍNH -->
            <div class="mb-3">

                <label class="form-label">
                    Giới tính
                </label>

                <div>

                    <div class="form-check form-check-inline">

                        <input class="form-check-input"
                               type="radio"
                               name="gender"
                               id="nam"
                               value="1"
                               required>

                        <label class="form-check-label" for="nam">
                            Nam
                        </label>

                    </div>


                    <div class="form-check form-check-inline">

                        <input class="form-check-input"
                               type="radio"
                               name="gender"
                               id="nu"
                               value="2">

                        <label class="form-check-label" for="nu">
                            Nữ
                        </label>

                    </div>


                    <div class="form-check form-check-inline">

                        <input class="form-check-input"
                               type="radio"
                               name="gender"
                               id="khac"
                               value="3">

                        <label class="form-check-label" for="khac">
                            Khác
                        </label>

                    </div>

                </div>

            </div>


            <!-- LỚP -->
            <div class="mb-3">

                <label for="mclass" class="form-label">
                    Lớp
                </label>

                <select class="form-select"
                        id="mclass"
                        name="mclass"
                        required>

                    <option value="">
                        -- Chọn lớp --
                    </option>

                    <option value="CCQ2511C">
                        CCQ2511C
                    </option>

                    <option value="CCQ2511D">
                        CCQ2511D
                    </option>

                    <option value="CCQ2511A">
                        CCQ2511A
                    </option>

                    <option value="CCQ2511B">
                        CCQ2511B
                    </option>

                </select>

            </div>


            <!-- NÚT -->
            <div class="d-flex justify-content-center gap-3">

                <button type="submit"
                        class="btn btn-primary">
                    Gửi
                </button>

                <button type="reset"
                        class="btn btn-secondary">
                    Làm lại
                </button>

            </div>

        </form>

    </section>


    <?php

    if (isset($_GET["fullname"])) {

        // Nhận dữ liệu
        $fullname = $_GET["fullname"] ?? "";
        $age = $_GET["age"] ?? "";
        $email = $_GET["email"] ?? "";
        $gender = $_GET["gender"] ?? "";
        $mclass = $_GET["mclass"] ?? "";


        // Xác định giới tính
        if ($gender == "1") {
            $genderText = "Nam";
        } elseif ($gender == "2") {
            $genderText = "Nữ";
        } else {
            $genderText = "Khác";
        }

    ?>

        <!-- HIỂN THỊ KẾT QUẢ -->

        <div class="card mt-4 mb-5">

            <div class="card-header bg-primary text-white">
                Thông tin đã nhập
            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <tr>
                        <th>Họ và tên</th>

                        <td>
                            <?= htmlspecialchars($fullname) ?>
                        </td>
                    </tr>


                    <tr>
                        <th>Tuổi</th>

                        <td>
                            <?= htmlspecialchars($age) ?>
                        </td>
                    </tr>


                    <tr>
                        <th>Email</th>

                        <td>
                            <?= htmlspecialchars($email) ?>
                        </td>
                    </tr>


                    <tr>
                        <th>Giới tính</th>

                        <td>
                            <?= htmlspecialchars($genderText) ?>
                        </td>
                    </tr>


                    <tr>
                        <th>Lớp</th>

                        <td>
                            <?= htmlspecialchars($mclass) ?>
                        </td>
                    </tr>

                </table>

            </div>

        </div>

    <?php
    }

    ?>

</main>


<?php
require_once "includes/footer.php";
?>