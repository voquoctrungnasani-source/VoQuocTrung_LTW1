<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 2 - Test 2</title>
    
    <!-- 1. Nhúng thư viện Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <!-- KHAI BÁO DỮ LIỆU PHP -->
    <?php
    // Mảng 1 chiều cho Thanh Menu
    $menus = ["Trang chủ", "Sản phẩm", "Tin tức", "Liên hệ", "Giới thiệu"];

    // Mảng 2 chiều chứa Danh sách sản phẩm
    $products = [
        ["name" => "Laptop Dell XPS", "price" => 25000000, "image" => "images/default-product.jpg"],
        ["name" => "Chuột Logitech G Pro", "price" => 1800000, "image" => "images/default-product.jpg"],
        ["name" => "Bàn phím cơ Akko", "price" => 1500000, "image" => "images/default-product.jpg"],
        ["name" => "Màn hình LG 27 inch", "price" => 5200000, "image" => "images/default-product.jpg"]
    ];

    // Mảng chứa Thương hiệu
    $brands = ["Dell", "Logitech", "ASUS", "Samsung", "Apple", "LG"];

    // Mảng chứa Danh mục sản phẩm cho Form
    $categories = ["Laptop & Máy tính", "Linh kiện PC", "Màn hình", "Phụ kiện"];
    ?>


    <!-- 1. THANH MENU (NAVBAR) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand fw-bold" href="#">🛒 MyStore</a>
            
            <!-- Nút thu gọn menu di động -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu chạy bằng foreach -->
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


    <!-- 2. BANNER GIỚI THIỆU (Không dùng mảng) -->
    <div class="container my-4">
        <div class="p-5 text-center bg-light border rounded">
            <h1 class="text-primary fw-bold">Chào mừng đến với MyStore</h1>
            <p class="lead text-muted mt-2">
                Chuyên cung cấp các sản phẩm công nghệ chất lượng cao với giá cả ưu đãi nhất.
            </p>
        </div>
    </div>


    <!-- 3. DANH SÁCH SẢN PHẨM (Mảng nhiều chiều + Bootstrap Grid & Card) -->
    <div class="container my-5">
        <h3 class="mb-4 text-center">Danh Sách Sản Phẩm</h3>
        <div class="row">
            <?php foreach ($products as $p) { ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <!-- Thẻ img dùng onerror để phòng trường hợp chưa có file ảnh thật -->
                        <img src="<?php echo $p['image']; ?>" class="card-img-top" alt="Sản phẩm" onerror="this.src='https://via.placeholder.com/200'">
                        <div class="card-body text-center d-flex flex-column">
                            <h5 class="card-title"><?php echo $p['name']; ?></h5>
                            <!-- Format giá tiền có dấu phân cách hàng nghìn -->
                            <p class="card-text text-danger fw-bold fs-5">
                                <?php echo number_format($p['price'], 0, ',', '.'); ?> VNĐ
                            </p>
                            <div class="mt-auto d-flex justify-content-between">
                                <a href="#" class="btn btn-sm btn-outline-primary">Xem chi tiết</a>
                                <a href="#" class="btn btn-sm btn-success">Mua ngay</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>


    <!-- 4. THƯƠNG HIỆU NỔI BẬT -->
    <div class="container my-5">
        <h3 class="mb-4 text-center">Thương Hiệu Nổi Bật</h3>
        <div class="row text-center">
            <?php foreach ($brands as $brand) { ?>
                <div class="col-6 col-md-2 mb-3">
                    <div class="p-3 border rounded bg-light fw-bold text-secondary">
                        <?php echo $brand; ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>


    <!-- 5. FORM ĐĂNG KÝ NHẬN BÁO GIÁ -->
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card p-4 shadow-sm">
                    <h3 class="mb-4 text-center text-primary">Đăng Ký Nhận Báo Giá</h3>
                    
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Họ và tên:</label>
                            <input type="text" class="form-control" placeholder="Nhập họ và tên">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email:</label>
                            <input type="email" class="form-control" placeholder="Nhập địa chỉ email">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Số điện thoại:</label>
                            <input type="text" class="form-control" placeholder="Nhập số điện thoại">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Địa chỉ:</label>
                            <input type="text" class="form-control" placeholder="Nhập địa chỉ">
                        </div>

                        <!-- Danh mục quan tâm (Lấy từ mảng bằng foreach) -->
                        <div class="mb-3">
                            <label class="form-label">Danh mục sản phẩm quan tâm:</label>
                            <select class="form-select">
                                <option value="">-- Chọn danh mục --</option>
                                <?php foreach ($categories as $cat) { ?>
                                    <option value="<?php echo $cat; ?>"><?php echo $cat; ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <!-- Hình thức nhận báo giá (Radio) -->
                        <div class="mb-3">
                            <label class="form-label d-block">Hình thức nhận báo giá:</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="method" id="r_email" value="Email" checked>
                                <label class="form-check-label" for="r_email">Email</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="method" id="r_phone" value="Điện thoại">
                                <label class="form-check-label" for="r_phone">Điện thoại</label>
                            </div>
                        </div>

                        <!-- Thời gian liên hệ (Select) -->
                        <div class="mb-3">
                            <label class="form-label">Thời gian liên hệ:</label>
                            <select class="form-select">
                                <option value="Buổi sáng">Buổi sáng (8h-11h)</option>
                                <option value="Buổi chiều">Buổi chiều (13h-17h)</option>
                            </select>
                        </div>

                        <!-- Nội dung yêu cầu (Textarea) -->
                        <div class="mb-3">
                            <label class="form-label">Nội dung yêu cầu:</label>
                            <textarea class="form-control" rows="4" placeholder="Nhập nội dung yêu cầu..."></textarea>
                        </div>

                        <!-- Nút Submit & Reset -->
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary me-2">Gửi yêu cầu</button>
                            <button type="reset" class="btn btn-secondary">Làm mới</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>


    <!-- 6. FOOTER (Không dùng mảng) -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-1">&copy; 2026 MyStore</p>
            <p class="mb-0 text-secondary" style="font-size: 0.9rem;">
                Địa chỉ: 123 Đường ABC, Quận 1, TP. Hồ Chí Minh 
                Hotline: 0123 456 789
            </p>
        </div>
    </footer>

    <!-- Nhúng thư viện Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>