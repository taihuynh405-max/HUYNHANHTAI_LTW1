<?php

require __DIR__ . "/includes/header.php";
require_once __DIR__ . "/classes/Student.php";


// ==================================================
// DANH SÁCH SINH VIÊN
// ==================================================

$students = [

    new Student("SV001", "Nguyễn Văn An", "Nam", 2006, 8.5, 8.0, 9.0),
    new Student("SV002", "Trần Thị Bình", "Nữ", 2007, 7.5, 8.0, 8.5),
    new Student("SV003", "Lê Văn Cường", "Nam", 2006, 6.5, 7.0, 7.5),
    new Student("SV004", "Phạm Thị Dung", "Nữ", 2007, 9.0, 9.5, 9.0),
    new Student("SV005", "Hoàng Văn Em", "Nam", 2005, 5.5, 6.0, 5.0),
    new Student("SV006", "Võ Thị Hoa", "Nữ", 2006, 8.5, 9.0, 8.0),
    new Student("SV007", "Đặng Văn Minh", "Nam", 2007, 7.0, 6.5, 7.5),
    new Student("SV008", "Nguyễn Thị Lan", "Nữ", 2006, 9.0, 8.5, 9.5),
    new Student("SV009", "Trương Văn Nam", "Nam", 2005, 6.0, 5.5, 6.5),
    new Student("SV010", "Huỳnh Thị Mai", "Nữ", 2007, 8.0, 7.5, 8.5)

];


// ==================================================
// GÁN LỚP CHO SINH VIÊN
// ==================================================

$classes = [

    "SV001" => "CNTT01",
    "SV002" => "CNTT02",
    "SV003" => "CNTT03",
    "SV004" => "CNTT01",
    "SV005" => "CNTT02",
    "SV006" => "CNTT03",
    "SV007" => "CNTT01",
    "SV008" => "CNTT02",
    "SV009" => "CNTT03",
    "SV010" => "CNTT01"

];


// ==================================================
// NHẬN DỮ LIỆU TỪ FORM GET
// ==================================================

$keyword = trim($_GET["keyword"] ?? "");

$gender = $_GET["gender"] ?? "";

$mclass = $_GET["mclass"] ?? "";


// Kiểm tra đã bấm nút tìm kiếm chưa

$isSearch = isset($_GET["search"]);


// Mảng lỗi

$errors = [];


// Mảng kết quả

$results = [];


// ==================================================
// VALIDATION
// ==================================================

if ($isSearch) {


    // Kiểm tra họ tên

    if ($keyword != "" && mb_strlen($keyword) < 2) {

        $errors[] =
            "Họ tên phải có ít nhất 2 ký tự.";

    }


    // Kiểm tra giới tính

    if (
        $gender != "" &&
        $gender != "Nam" &&
        $gender != "Nữ"
    ) {

        $errors[] =
            "Giới tính không hợp lệ.";

    }


    // Kiểm tra lớp

    if (
        $mclass != "" &&
        $mclass != "CNTT01" &&
        $mclass != "CNTT02" &&
        $mclass != "CNTT03"
    ) {

        $errors[] =
            "Lớp không hợp lệ.";

    }


    // ==================================================
    // TÌM KIẾM
    // ==================================================

    if (count($errors) == 0) {


        foreach ($students as $student) {


            // ------------------------------------------
            // TÌM THEO HỌ TÊN
            // ------------------------------------------

            $matchName = true;

            if ($keyword != "") {

                if (
                    mb_stripos(
                        $student->fullName,
                        $keyword
                    ) === false
                ) {

                    $matchName = false;

                }

            }


            // ------------------------------------------
            // TÌM THEO GIỚI TÍNH
            // ------------------------------------------

            $matchGender = true;

            if ($gender != "") {

                if ($student->gender != $gender) {

                    $matchGender = false;

                }

            }


            // ------------------------------------------
            // LẤY LỚP SINH VIÊN
            // ------------------------------------------

            $studentClass =
                $classes[$student->studentId];


            // ------------------------------------------
            // TÌM THEO LỚP
            // ------------------------------------------

            $matchClass = true;

            if ($mclass != "") {

                if ($studentClass != $mclass) {

                    $matchClass = false;

                }

            }


            // ------------------------------------------
            // THỎA TẤT CẢ ĐIỀU KIỆN
            // ------------------------------------------

            if (
                $matchName &&
                $matchGender &&
                $matchClass
            ) {

                $results[] = $student;

            }

        }

    }

}

?>


<!-- ==================================================
     TIÊU ĐỀ
================================================== -->

<div class="text-center mb-4">

    <h2>
        Tìm kiếm sinh viên
    </h2>

    <p>
        Tìm kiếm theo họ tên, giới tính và lớp
    </p>

</div>


<!-- ==================================================
     FORM TÌM KIẾM
================================================== -->

<form
    action="student-search.php"
    method="get"
    class="border rounded p-4 mb-4 bg-white"
>


    <!-- HỌ TÊN -->

    <div class="mb-3">

        <label class="form-label">
            Họ và tên
        </label>

        <input
            type="text"
            name="keyword"
            class="form-control"
            placeholder="Nhập họ tên..."
            value="<?php echo htmlspecialchars($keyword); ?>"
        >

    </div>


    <!-- GIỚI TÍNH -->

    <div class="mb-3">

        <label class="form-label">
            Giới tính
        </label>

        <select
            name="gender"
            class="form-select"
        >

            <option value="">
                -- Tất cả --
            </option>


            <option
                value="Nam"

                <?php

                if ($gender == "Nam") {
                    echo "selected";
                }

                ?>

            >
                Nam
            </option>


            <option
                value="Nữ"

                <?php

                if ($gender == "Nữ") {
                    echo "selected";
                }

                ?>

            >
                Nữ
            </option>

        </select>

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
                -- Tất cả --
            </option>


            <option
                value="CNTT01"

                <?php

                if ($mclass == "CNTT01") {
                    echo "selected";
                }

                ?>

            >
                CNTT01
            </option>


            <option
                value="CNTT02"

                <?php

                if ($mclass == "CNTT02") {
                    echo "selected";
                }

                ?>

            >
                CNTT02
            </option>


            <option
                value="CNTT03"

                <?php

                if ($mclass == "CNTT03") {
                    echo "selected";
                }

                ?>

            >
                CNTT03
            </option>

        </select>

    </div>


    <!-- NÚT TÌM KIẾM -->

    <button
        type="submit"
        name="search"
        value="1"
        class="btn btn-primary"
    >
        Tìm kiếm
    </button>


    <!-- NÚT XÓA -->

    <a
        href="student-search.php"
        class="btn btn-secondary"
    >
        Xóa tìm kiếm
    </a>


</form>


<?php


// ==================================================
// HIỂN THỊ LỖI
// ==================================================

if (
    $isSearch &&
    count($errors) > 0
) {

?>

    <div class="alert alert-danger">

        <strong>
            Lỗi:
        </strong>

        <ul class="mb-0">

            <?php

            foreach ($errors as $error) {

                echo "<li>";

                echo htmlspecialchars($error);

                echo "</li>";

            }

            ?>

        </ul>

    </div>

<?php

}


// ==================================================
// HIỂN THỊ KẾT QUẢ
// ==================================================

if (
    $isSearch &&
    count($errors) == 0
) {

?>


    <div class="alert alert-info">

        Tìm thấy

        <strong>
            <?php echo count($results); ?>
        </strong>

        sinh viên.

    </div>


<?php


    // ==================================================
    // CÓ KẾT QUẢ
    // ==================================================

    if (count($results) > 0) {

?>

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>

                        <th>STT</th>

                        <th>Mã SV</th>

                        <th>Họ tên</th>

                        <th>Giới tính</th>

                        <th>Lớp</th>

                        <th>Năm sinh</th>

                        <th>HTML</th>

                        <th>CSS</th>

                        <th>PHP</th>

                        <th>Điểm TB</th>

                        <th>Xếp loại</th>

                    </tr>

                </thead>


                <tbody>

                    <?php

                    $stt = 1;


                    foreach ($results as $student) {

                    ?>

                        <tr>

                            <td>

                                <?php echo $stt; ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $student->studentId
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $student->fullName
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $student->gender
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo $classes[
                                    $student->studentId
                                ];

                                ?>

                            </td>


                            <td>

                                <?php

                                echo $student->birthYear;

                                ?>

                            </td>


                            <td>

                                <?php

                                echo $student->scoreHtml;

                                ?>

                            </td>


                            <td>

                                <?php

                                echo $student->scoreCss;

                                ?>

                            </td>


                            <td>

                                <?php

                                echo $student->scorePhp;

                                ?>

                            </td>


                            <td>

                                <?php

                                echo number_format(
                                    $student->getAverage(),
                                    2
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $student->getRank()
                                );

                                ?>

                            </td>

                        </tr>

                    <?php

                        $stt++;

                    }

                    ?>

                </tbody>

            </table>

        </div>


<?php

    }

    // ==================================================
    // KHÔNG CÓ KẾT QUẢ
    // ==================================================

    else {

?>

        <div class="alert alert-warning">

            Không tìm thấy sinh viên phù hợp.

        </div>

<?php

    }

}


require __DIR__ . "/includes/footer.php";

?>