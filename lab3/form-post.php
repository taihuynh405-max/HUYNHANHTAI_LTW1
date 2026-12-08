<?php

require __DIR__ . "/includes/header.php";


// ==================================================
// KHỞI TẠO
// ==================================================

$errors = [];

$fullname = "";
$age = "";
$email = "";
$gender = "";
$mclass = "";

$submitted = false;


// ==================================================
// KIỂM TRA PHƯƠNG THỨC GỬI FORM
// ==================================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $submitted = true;


    // ==================================================
    // NHẬN DỮ LIỆU TỪ FORM
    // ==================================================

    $fullname = trim($_POST["fullname"] ?? "");

    $age = $_POST["age"] ?? "";

    $email = trim($_POST["email"] ?? "");

    $gender = $_POST["gender"] ?? "";

    $mclass = $_POST["mclass"] ?? "";


    // ==================================================
    // KIỂM TRA HỌ VÀ TÊN
    // ==================================================

    if (empty($fullname)) {

        $errors[] = "Họ và tên không được để trống.";

    }
    elseif (mb_strlen($fullname) < 5) {

        $errors[] = "Họ và tên phải có ít nhất 5 ký tự.";

    }


    // ==================================================
    // KIỂM TRA TUỔI
    // ==================================================

    if ($age === "") {

        $errors[] = "Tuổi không được để trống.";

    }
    elseif (
        !filter_var(
            $age,
            FILTER_VALIDATE_INT
        )
    ) {

        $errors[] = "Tuổi phải là số nguyên.";

    }
    elseif ($age < 18 || $age > 60) {

        $errors[] = "Tuổi phải từ 18 đến 60.";

    }


    // ==================================================
    // KIỂM TRA EMAIL
    // ==================================================

    if (empty($email)) {

        $errors[] = "Email không được để trống.";

    }
    elseif (
        !filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
        )
    ) {

        $errors[] = "Email không hợp lệ.";

    }


    // ==================================================
    // KIỂM TRA GIỚI TÍNH
    // ==================================================

    $validGender = [
        "1",
        "2",
        "3"
    ];

    if (
        !in_array(
            $gender,
            $validGender,
            true
        )
    ) {

        $errors[] = "Vui lòng chọn giới tính hợp lệ.";

    }


    // ==================================================
    // KIỂM TRA LỚP
    // ==================================================

    $validClass = [
        "CNTT01",
        "CNTT02",
        "CNTT03"
    ];

    if (
        !in_array(
            $mclass,
            $validClass,
            true
        )
    ) {

        $errors[] = "Vui lòng chọn lớp hợp lệ.";

    }

}

?>


<!-- ==================================================
     TIÊU ĐỀ
================================================== -->

<div class="text-center mb-4">

    <h2>
        Form thông tin sinh viên
    </h2>

    <p>
        Form POST - Server-side Validation
    </p>

</div>


<!-- ==================================================
     FORM
================================================== -->

<form
    action="form-post.php"
    method="post"
>


    <!-- HỌ VÀ TÊN -->

    <div class="mb-3">

        <label class="form-label">
            Họ và tên
        </label>

        <input
            type="text"
            name="fullname"
            class="form-control"
            value="<?php echo htmlspecialchars($fullname); ?>"
        >

    </div>


    <!-- TUỔI -->

    <div class="mb-3">

        <label class="form-label">
            Tuổi
        </label>

        <input
            type="number"
            name="age"
            class="form-control"
            value="<?php echo htmlspecialchars($age); ?>"
        >

    </div>


    <!-- EMAIL -->

    <div class="mb-3">

        <label class="form-label">
            Email
        </label>

        <input
            type="text"
            name="email"
            class="form-control"
            value="<?php echo htmlspecialchars($email); ?>"
        >

    </div>


    <!-- GIỚI TÍNH -->

    <div class="mb-3">

        <label class="form-label d-block">
            Giới tính
        </label>


        <div class="form-check form-check-inline">

            <input
                class="form-check-input"
                type="radio"
                name="gender"
                value="1"

                <?php

                if ($gender === "1") {

                    echo "checked";

                }

                ?>

            >

            <label class="form-check-label">
                Nam
            </label>

        </div>


        <div class="form-check form-check-inline">

            <input
                class="form-check-input"
                type="radio"
                name="gender"
                value="2"

                <?php

                if ($gender === "2") {

                    echo "checked";

                }

                ?>

            >

            <label class="form-check-label">
                Nữ
            </label>

        </div>


        <div class="form-check form-check-inline">

            <input
                class="form-check-input"
                type="radio"
                name="gender"
                value="3"

                <?php

                if ($gender === "3") {

                    echo "checked";

                }

                ?>

            >

            <label class="form-check-label">
                Khác
            </label>

        </div>

    </div>


    <!-- LỚP -->

    <div class="mb-3">

        <label class="form-label">
            Lớp
        </label>

        <select
            name="mclass"
            class="form-select"
        >

            <option value="">
                -- Chọn lớp --
            </option>


            <option
                value="CNTT01"

                <?php

                if ($mclass === "CNTT01") {

                    echo "selected";

                }

                ?>

            >
                CNTT01
            </option>


            <option
                value="CNTT02"

                <?php

                if ($mclass === "CNTT02") {

                    echo "selected";

                }

                ?>

            >
                CNTT02
            </option>


            <option
                value="CNTT03"

                <?php

                if ($mclass === "CNTT03") {

                    echo "selected";

                }

                ?>

            >
                CNTT03
            </option>

        </select>

    </div>


    <!-- NÚT -->

    <button
        type="submit"
        class="btn btn-primary"
    >
        Gửi thông tin
    </button>


    <button
        type="reset"
        class="btn btn-secondary"
    >
        Nhập lại
    </button>


</form>


<!-- ==================================================
     HIỂN THỊ KẾT QUẢ
================================================== -->

<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    // ==================================================
    // TRƯỜNG HỢP CÓ LỖI
    // ==================================================

    if (count($errors) > 0) {

?>

        <div class="alert alert-danger mt-4">

            <strong>
                Dữ liệu không hợp lệ:
            </strong>

            <ul class="mb-0">

                <?php

                foreach ($errors as $error) {

                ?>

                    <li>

                        <?php

                        echo htmlspecialchars($error);

                        ?>

                    </li>

                <?php

                }

                ?>

            </ul>

        </div>

<?php

    }

    // ==================================================
    // TRƯỜNG HỢP KHÔNG CÓ LỖI
    // ==================================================

    else {


        // Chuyển giới tính

        if ($gender === "1") {

            $genderText = "Nam";

        }
        elseif ($gender === "2") {

            $genderText = "Nữ";

        }
        else {

            $genderText = "Khác";

        }

?>

        <div class="alert alert-success mt-4">

            Dữ liệu hợp lệ!

        </div>


        <h3 class="mt-4 mb-3">

            Thông tin sinh viên

        </h3>


        <div class="table-responsive">

            <table class="table table-bordered table-striped">


                <tr>

                    <th>
                        Họ và tên
                    </th>

                    <td>

                        <?php

                        echo htmlspecialchars(
                            $fullname
                        );

                        ?>

                    </td>

                </tr>


                <tr>

                    <th>
                        Tuổi
                    </th>

                    <td>

                        <?php

                        echo htmlspecialchars(
                            $age
                        );

                        ?>

                    </td>

                </tr>


                <tr>

                    <th>
                        Email
                    </th>

                    <td>

                        <?php

                        echo htmlspecialchars(
                            $email
                        );

                        ?>

                    </td>

                </tr>


                <tr>

                    <th>
                        Giới tính
                    </th>

                    <td>

                        <?php

                        echo $genderText;

                        ?>

                    </td>

                </tr>


                <tr>

                    <th>
                        Lớp
                    </th>

                    <td>

                        <?php

                        echo htmlspecialchars(
                            $mclass
                        );

                        ?>

                    </td>

                </tr>


            </table>

        </div>

<?php

    }

}


require __DIR__ . "/includes/footer.php";

?>