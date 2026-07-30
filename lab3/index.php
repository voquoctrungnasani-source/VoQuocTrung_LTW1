<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>

    <!-- Nhúng Bootstrap 5 CSS (CDN) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body>

    <!-- ================= HEADER / NAVBAR ================= -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Navbar scroll</a>

              
                <!-- Thanh điều hướng (Menu) -->
                <div class="collapse navbar-collapse" id="navbarContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" href="#">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Liên kết 1</a>
                        </li>
                        <!-- Menu dạng thả xuống (Dropdown) -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                Liên kết 2
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Mục 2.1</a></li>
                                <li><a class="dropdown-item" href="#">Mục 2.2</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link disabled" href="#">Liên kết 3</a>
                        </li>
                    </ul>

                    <!-- Ô tìm kiếm bên phải -->
                    <form class="d-flex">
                        <input class="form-control me-2" type="search" placeholder="Nhập ...">
                        <button class="btn btn-outline-success" type="submit">Tìm</button>
                    </form>
                </div>
            </div>
        </nav>
    </header>
<?php
// require "includes/header.php";
require "functions/common.php";

// Danh sách Laptop
$products_C1 = [
    ["id" => "LT001", "proname" => "Dell Inspiron 15", "quantity" => 10, "price" => 16500000, "image" => "dell.jpg"],
    ["id" => "LT002", "proname" => "HP Pavilion 14", "quantity" => 8, "price" => 17200000, "image" => "hp.jpg"],
    ["id" => "LT003", "proname" => "Asus Vivobook 15", "quantity" => 12, "price" => 14900000, "image" => "asus.jpg"],
    ["id" => "LT004", "proname" => "Lenovo Ideapad 3", "quantity" => 15, "price" => 13500000, "image" => "lenovo.jpg"],
    ["id" => "LT005", "proname" => "Acer Aspire 5", "quantity" => 7, "price" => 15800000, "image" => "acer.jpg"],
    ["id" => "LT006", "proname" => "MacBook Air M1", "quantity" => 5, "price" => 18900000, "image" => "macbook.jpg"],
    ["id" => "LT007", "proname" => "MSI Modern 14", "quantity" => 9, "price" => 12800000, "image" => "msi.jpg"],
    ["id" => "LT008", "proname" => "Gigabyte G5 Gaming", "quantity" => 6, "price" => 19500000, "image" => "gigabyte.jpg"],
    ["id" => "LT009", "proname" => "Asus TUF Gaming F15", "quantity" => 11, "price" => 21000000, "image" => "tuf.jpg"],
    ["id" => "LT010", "proname" => "Dell Latitude 3520", "quantity" => 4, "price" => 16000000, "image" => "latitude.jpg"],
];

// Danh sách Phụ kiện
$products_C2 = [
    ["id" => "PK001", "proname" => "Chuột Logitech M331", "quantity" => 30, "price" => 320000, "image" => "m331.jpg"],
    ["id" => "PK002", "proname" => "Bàn phím DareU EK87", "quantity" => 20, "price" => 690000, "image" => "ek87.jpg"],
    ["id" => "PK003", "proname" => "Tai nghe Kingston HyperX", "quantity" => 15, "price" => 1250000, "image" => "hyperx.jpg"],
    ["id" => "PK004", "proname" => "Lót chuột Razer Goliathus", "quantity" => 50, "price" => 150000, "image" => "razer.jpg"],
    ["id" => "PK005", "proname" => "Webcam Logitech C920", "quantity" => 10, "price" => 1850000, "image" => "c920.jpg"],
    ["id" => "PK006", "proname" => "Ổ cứng SSD Kingston 500GB", "quantity" => 25, "price" => 950000, "image" => "ssd.jpg"],
    ["id" => "PK007", "proname" => "Thẻ nhớ Sandisk 64GB", "quantity" => 40, "price" => 220000, "image" => "sandisk.jpg"],
    ["id" => "PK008", "proname" => "Đế tản nhiệt Cooler Master", "quantity" => 18, "price" => 450000, "image" => "coolermaster.jpg"],
    ["id" => "PK009", "proname" => "Bàn phím cơ Akko 3087", "quantity" => 12, "price" => 1350000, "image" => "akko.jpg"],
    ["id" => "PK010", "proname" => "Chuột Razer DeathAdder Essential", "quantity" => 22, "price" => 580000, "image" => "deathadder.jpg"],
];
?>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="container my-5">

    <!-- Bảng 1: Danh sách Laptop -->
    <section class="mb-5">
        <?php showProductTable($products_C1, "Danh sách Loại C1"); ?>
    </section>

    <!-- Bảng 2: Danh sách Phụ kiện -->
    <section class="mb-5">
        <?php showProductTable($products_C2, "Danh sách Loại C2"); ?>
    </section>
        <!-- Đoạn 1 -->
        <div class="mb-5">
            <h2>Lorem ipsum dolor sit amet.</h2>
            <p class="text-secondary">
                Lorem ipsum dolor sit amet consectetur, adipisicing elit. Aliquam id quasi voluptas saepe! Quasi repellat aliquid est dolorum quidem tenetur error ad similique, molestias non, iste exercitationem suscipit ex minima molestiae corrupti eligendi quibusdam voluptatibus facilis nobis et ducimus esse! Rerum sapiente ut asperiores laudantium, aut quia quam nisi accusamus explicabo vero numquam maxime, neque obcaecati, iusto incidunt eligendi ab voluptas eum. Consequuntur voluptate voluptatum totam pariatur nostrum asperiores deserunt consectetur ipsa iste delectus! Iusto, totam hic suscipit est earum magni quisquam blanditiis eveniet numquam eum laboriosam sed tempora unde ipsum delectus mollitia sequi dolorem explicabo. Harum in minima possimus!.
            </p>
        </div>

        <!-- Đoạn 2 -->
        <div class="mb-5">
            <h2>Lorem ipsum dolor sit amet.</h2>
            <p class="text-secondary">
                Lorem ipsum dolor sit amet consectetur, adipisicing elit. Aliquam id quasi voluptas saepe! Quasi repellat aliquid est dolorum quidem tenetur error ad similique, molestias non, iste exercitationem suscipit ex minima molestiae corrupti eligendi quibusdam voluptatibus facilis nobis et ducimus esse! Rerum sapiente ut asperiores laudantium, aut quia quam nisi accusamus explicabo vero numquam maxime, neque obcaecati, iusto incidunt eligendi ab voluptas eum. Consequuntur voluptate voluptatum totam pariatur nostrum asperiores deserunt consectetur ipsa iste delectus! Iusto, totam hic suscipit est earum magni quisquam blanditiis eveniet numquam eum laboriosam sed tempora unde ipsum delectus mollitia sequi dolorem explicabo. Harum in minima possimus!.
            </p>
        </div>

        <!-- Đoạn 3 -->
        <div class="mb-5">
            <h2>Lorem ipsum dolor sit amet.</h2>
            <p class="text-secondary">
                Lorem ipsum dolor sit amet consectetur, adipisicing elit. Aliquam id quasi voluptas saepe! Quasi repellat aliquid est dolorum quidem tenetur error ad similique, molestias non, iste exercitationem suscipit ex minima molestiae corrupti eligendi quibusdam voluptatibus facilis nobis et ducimus esse! Rerum sapiente ut asperiores laudantium, aut quia quam nisi accusamus explicabo vero numquam maxime, neque obcaecati, iusto incidunt eligendi ab voluptas eum. Consequuntur voluptate voluptatum totam pariatur nostrum asperiores deserunt consectetur ipsa iste delectus! Iusto, totam hic suscipit est earum magni quisquam blanditiis eveniet numquam eum laboriosam sed tempora unde ipsum delectus mollitia sequi dolorem explicabo. Harum in minima possimus!.
            </p>
        </div>
    </main>


    <!-- ================= FOOTER ================= -->
    <footer class="bg-dark text-white pt-5 pb-3">
        <div class="container">
            <div class="row">
                <!-- Cột 1: Thông tin website -->
                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold">Website PHP</h5>
                    <p class="small text-secondary">
                        Website thực hành môn PHP, sử dụng Bootstrap 5 và kỹ thuật nhúng file với include, require.
                    </p>
                </div>

                <!-- Cột 2: Các liên kết -->
                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold">Liên kết</h5>
                    <ul class="list-unstyled small">
                        <li><a href="#" class="text-decoration-none text-secondary">Liên kết 1</a></li>
                        <li><a href="#" class="text-decoration-none text-secondary">Liên kết 2</a></li>
                        <li><a href="#" class="text-decoration-none text-secondary">Liên kết 3</a></li>
                        <li><a href="#" class="text-decoration-none text-secondary">Liên kết 4</a></li>
                    </ul>
                </div>

                <!-- Cột 3: Thông tin sinh viên -->
                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold">Thông tin sinh viên</h5>
                    <p class="small mb-1">Họ tên: Nguyễn Văn A</p>
                    <p class="small mb-1">MSSV: 22123456</p>
                    <p class="small mb-0">Email: nguyenvana@example.com</p>
                </div>
            </div>

            <hr class="border-secondary my-4">

            <!-- Dòng bản quyền dưới cùng -->
            <div class="text-center small text-secondary">
                &copy; 2026 Website PHP. All Rights Reserved.
            </div>
        </div>
    </footer>


    <!-- Nhúng Bootstrap 5 Bundle JS (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>