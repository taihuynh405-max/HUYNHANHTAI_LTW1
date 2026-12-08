<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lab 3 - PHP</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- CSS riêng -->
    <link
        rel="stylesheet"
        href="./assets/style.css?v=2"
    >

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container-fluid">

        <a class="navbar-brand" href="index.php">
            Navbar scroll
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div
            class="collapse navbar-collapse"
            id="navbarMenu"
        >

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link active" href="index.php">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Liên kết 1
                    </a>
                </li>

                <li class="nav-item dropdown">

                    <a
                        class="nav-link dropdown-toggle"
                        href="#"
                        data-bs-toggle="dropdown"
                    >
                        Liên kết 2
                    </a>

                    <ul class="dropdown-menu">

                        <li>
                            <a class="dropdown-item" href="#">
                                Link 1
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="#">
                                Link 2
                            </a>
                        </li>

                    </ul>

                </li>

                <li class="nav-item">
                    <a class="nav-link" href="about.php">
                        Giới thiệu
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index2.php">
                    Danh sách SV
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="form-get.php">
                        Form GET
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="form-post.php">
                        Form POST
                    </a>
                </li>
                <li class="nav-item">

                    <a class="nav-link" href="student-search.php">
                         Tìm kiếm SV
                    </a>
                </li>
            </ul>


            <form class="d-flex">

                <input
                    class="form-control me-2"
                    type="search"
                    placeholder="Nhập ..."
                >

                <button
                    class="btn btn-outline-success"
                    type="submit"
                >
                    Tìm
                </button>

            </form>

        </div>

    </div>

</nav>  