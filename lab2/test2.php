<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang giới thiệu sản phẩm - Test2</title>
    
    <!-- Nhúng CSS của Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    

</head>
<body>

    <!-- KHAI BÁO MẢNG PHP CHO MENU -->
    <?php
    $menus = ["Trang chủ", "Sản phẩm", "Tin tức", "Liên hệ", "Giới thiệu"];
    ?>

    <!-- 1. THANH MENU (NAVBAR) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <!-- Logo cửa hàng -->
            <a class="navbar-brand fw-bold" href="#">
                🛒 MyStore
            </a>
            
            <!-- Nút thu nhỏ menu trên điện thoại -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Danh sách Menu hiển thị bằng foreach -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php foreach ($menus as $item) { ?>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="#"><?php echo $item; ?></a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- 2. BANNER GIỚI THIỆU CỬA HÀNG -->
    <div class="container my-4">
        <div class="hero-banner text-center border">
            <h1 class="display-5 fw-bold text-primary">Chào mừng đến với MyStore</h1>
            <p class="lead text-secondary mt-3">
                Chuyên cung cấp các sản phẩm công nghệ và linh kiện máy tính chất lượng cao với giá cả ưu đãi nhất.
            </p>
            <a href="#" class="btn btn-primary btn-lg mt-2">Khám phá ngay</a>
        </div>
    </div>

    <!-- Nhúng JS của Bootstrap 5 (dùng để thu phóng menu trên di động) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>