<?php


require __DIR__ . "/includes/header.php";



require_once __DIR__ . "/functions/common.php";




$products_C1 = [

    [
        "id" => "LT001",
        "proname" => "Dell Inspiron 15",
        "quantity" => 10,
        "price" => 16500000
    ],

    [
        "id" => "LT002",
        "proname" => "HP Pavilion 14",
        "quantity" => 8,
        "price" => 17200000
    ]
];




$products_C2 = [

    [
        "id" => "PK001",
        "proname" => "Chuột Logitech M331",
        "quantity" => 30,
        "price" => 320000
    ],

    [
        "id" => "PK002",
        "proname" => "Bàn phím DareU EK87",
        "quantity" => 20,
        "price" => 690000
    ],

    [
        "id" => "PK003",
        "proname" => "Tai nghe Gaming",
        "quantity" => 15,
        "price" => 850000
    ]

];

?>




<main class="container py-4">


    <!-- DANH SÁCH 1 -->

    <section class="mb-5">

        <?php

        showProductTable(
            $products_C1,
            "Danh sách Loại C1"
        );

        ?>

    </section>


    <!-- DANH SÁCH 2 -->

    <section class="mb-5">

        <?php

        showProductTable(
            $products_C2,
            "Danh sách Loại C2",
            "VNĐ",
            2
        );

        ?>

    </section>


    <!-- LOREM -->

    <section class="mb-5">

        <h2>
            Lorem ipsum dolor sit amet.
        </h2>

        <p>

            Lorem ipsum dolor sit amet consectetur,
            adipisicing elit. Aliquam id quasi voluptas
            saepe? Quasi repellat aliquid est dolorum
            quidem tenetur error ad similique, molestias
            non, exercitationem suscipit ex minima molestiae
            corrupti eligendi quibusdam voluptatibus facilis
            nobis et ducimus esse! Rerum sapiente ut asperiores
            laudantium, aut quia quam nisi accusamus explicabo
            vero numquam maxime, neque obcaecati, iusto incidunt
            eligendi ab voluptas eum. Consequuntur voluptate
            voluptatum nam pariatur nostrum asperiores
            laudantium aut quia quam nisi accusamus explicabo
            vero numquam maxime.

        </p>

    </section>


</main>


<?php



require __DIR__ . "/includes/footer.php";

?>