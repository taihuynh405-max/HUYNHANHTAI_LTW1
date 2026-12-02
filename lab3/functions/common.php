<?php


// ==========================================
// 1. FORMAT PRICE
// ==========================================

function formatPrice($price, $currency = "đ", $decimals = 0)
{
    return number_format(
        $price,
        $decimals,
        ",",
        "."
    ) . " " . $currency;
}


// ==========================================
// 2. GET TOTAL QUANTITY
// ==========================================

function getTotalQuantity($products)
{
    $total = 0;

    foreach ($products as $product) {

        $total += $product["quantity"];

    }

    return $total;
}


// ==========================================
// 3. GET TOTAL PRICE
// ==========================================

function getTotalPrice($products)
{
    $total = 0;

    foreach ($products as $product) {

        $total +=
            $product["quantity"]
            *
            $product["price"];

    }

    return $total;
}


// ==========================================
// 4. SHOW PRODUCT TABLE
// ==========================================

function showProductTable(
    $products,
    $tableTitle,
    $currency = "đ",
    $decimals = 0
) {

    echo "<section class='mb-5'>";


    // Tiêu đề bảng
    echo "
        <h4 class='table-title'>
            $tableTitle
        </h4>
    ";


    // Mở bảng
    echo "
        <table class='table table-bordered table-hover table-striped align-middle'>
    ";


    // Header bảng
    echo "
        <thead class='table-dark'>

            <tr>

                <th width='50'>
                    STT
                </th>

                <th width='120'>
                    Mã SP
                </th>

                <th>
                    Tên sản phẩm
                </th>

                <th width='120'>
                    Số lượng
                </th>

                <th width='180' class='text-end'>
                    Giá nhập
                </th>

            </tr>

        </thead>
    ";


    // Body
    echo "<tbody>";


    foreach ($products as $key => $product) {

        echo "

            <tr>

                <td>
                    " . ($key + 1) . "
                </td>

                <td>
                    " . $product["id"] . "
                </td>

                <td>
                    " . $product["proname"] . "
                </td>

                <td class='text-center'>
                    " . $product["quantity"] . "
                </td>

                <td class='text-end'>
                    "
                    .
                    formatPrice(
                        $product["price"],
                        $currency,
                        $decimals
                    )
                    .
                    "
                </td>

            </tr>

        ";
    }


    echo "</tbody>";


    // Footer bảng
    echo "

        <tfoot>

            <tr>

                <td
                    colspan='3'
                    class='text-end'
                >
                    Tổng cộng
                </td>

                <td class='text-center'>

                    "
                    .
                    getTotalQuantity($products)
                    .
                    "

                </td>

                <td class='text-end'>

                    "
                    .
                    formatPrice(
                        getTotalPrice($products),
                        $currency,
                        $decimals
                    )
                    .
                    "

                </td>

            </tr>

        </tfoot>

    ";


    echo "</table>";

    echo "</section>";
}

?>