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


    <!-- ================= MAIN CONTENT ================= -->
    <main class="container my-5">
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