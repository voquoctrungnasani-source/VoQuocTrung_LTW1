<?php
require "includes/header.php";
?>

<!-- main -->
<main class="container my-5">
    <section class="mb-5 shadow p-4 mx-auto" style="width: 600px;">
        <h2 class="mb-4 text-center">Thông tin chi tiết</h2>
        
        <!-- Form upload file bắt buộc phải có enctype="multipart/form-data" -->
        <form action="form-post-validation-more.php" method="post" enctype="multipart/form-data">
            
            <!-- Họ và tên (TextBox) -->
            <div class="mb-3">
                <label for="fullname" class="form-label">Họ và tên</label>
                <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Họ và tên" value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>">
            </div>

            <!-- Tuổi (Number) -->
            <div class="mb-3">
                <label for="birthyear" class="form-label">Tuổi</label>
                <input type="number" class="form-control" id="birthyear" name="birthyear" placeholder="Tuổi" value="<?= htmlspecialchars($_POST['birthyear'] ?? '') ?>">
            </div>

            <!-- Email (Email) -->
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <!-- Giới tính (Radio Button) -->
            <div class="mb-3">
                <label class="form-label d-block">Giới tính: </label>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="gender1" name="gender" value="1" <?= (isset($_POST['gender']) && $_POST['gender'] == '1') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="gender1">Nam</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="gender2" name="gender" value="2" <?= (isset($_POST['gender']) && $_POST['gender'] == '2') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="gender2">Nữ</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="gender3" name="gender" value="3" <?= (isset($_POST['gender']) && $_POST['gender'] == '3') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="gender3">Khác</label>
                </div>
            </div>

            <!-- Lớp (Select) -->
            <div class="mb-3">
                <label for="mclass" class="form-label">Lớp</label>
                <select name="mclass" id="mclass" class="form-select">
                    <option value="">-- Chọn lớp --</option>
                    <option value="C25A" <?= (isset($_POST['mclass']) && $_POST['mclass'] == 'C25A') ? 'selected' : '' ?>>Lớp C25A</option>
                    <option value="C25E" <?= (isset($_POST['mclass']) && $_POST['mclass'] == 'C25E') ? 'selected' : '' ?>>Lớp C25E</option>
                    <option value="C25F" <?= (isset($_POST['mclass']) && $_POST['mclass'] == 'C25F') ? 'selected' : '' ?>>Lớp C25F</option>
                </select>
            </div>

            <!-- Sở thích (Checkbox) -->
            <div class="mb-3">
                <label class="form-label d-block">Sở thích:</label>
                <?php $selectedHobbies = $_POST['hobbies'] ?? []; ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="hobbies[]" id="hobby1" value="Đọc sách" <?= in_array('Đọc sách', $selectedHobbies) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="hobby1">Đọc sách</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="hobbies[]" id="hobby2" value="Chơi thể thao" <?= in_array('Chơi thể thao', $selectedHobbies) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="hobby2">Chơi thể thao</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="hobbies[]" id="hobby3" value="Nghe nhạc" <?= in_array('Nghe nhạc', $selectedHobbies) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="hobby3">Nghe nhạc</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="hobbies[]" id="hobby4" value="Du lịch" <?= in_array('Du lịch', $selectedHobbies) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="hobby4">Du lịch</label>
                </div>
            </div>

            <!-- Địa chỉ (Textarea) -->
            <div class="mb-3">
                <label for="address" class="form-label">Địa chỉ</label>
                <textarea class="form-control" id="address" name="address" rows="3" placeholder="Nhập địa chỉ..."><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
            </div>

            <!-- Ngày sinh (Date) -->
            <div class="mb-3">
                <label for="dob" class="form-label">Ngày sinh</label>
                <input type="date" class="form-control" id="dob" name="dob" value="<?= htmlspecialchars($_POST['dob'] ?? '') ?>">
            </div>

            <!-- Ảnh đại diện (File Upload) -->
            <div class="mb-3">
                <label for="avatar" class="form-label">Ảnh đại diện</label>
                <input type="file" class="form-control" id="avatar" name="avatar">
            </div>

            <!-- Nút Submit và Reset -->
            <div class="d-flex justify-content-center gap-3 mt-4">
                <button type="submit" class="btn btn-primary">Gửi</button>
                <button type="reset" class="btn btn-secondary">Làm lại</button>
            </div>

        </form>

        <!-- PHẦN XỬ LÝ SERVER-SIDE VALIDATION PHÍA DƯỚI FORM -->
        <?php
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Lấy dữ liệu chuỗi
            $fullname  = trim($_POST['fullname'] ?? '');
            $birthyear = trim($_POST['birthyear'] ?? '');
            $email     = trim($_POST['email'] ?? '');
            $gender    = $_POST['gender'] ?? '';
            $mclass    = $_POST['mclass'] ?? '';
            $hobbies   = $_POST['hobbies'] ?? [];
            $address   = trim($_POST['address'] ?? '');
            $dob       = trim($_POST['dob'] ?? '');

            // 1. Kiểm tra Họ và tên
            if (empty($fullname)) {
                $errors[] = "Họ tên không được để trống.";
            } elseif (mb_strlen($fullname) < 5) {
                $errors[] = "Họ tên phải có ít nhất 5 ký tự.";
            }

            // 2. Kiểm tra Tuổi
            if (empty($birthyear)) {
                $errors[] = "Tuổi không được để trống.";
            } elseif (!is_numeric($birthyear)) {
                $errors[] = "Tuổi phải là số.";
            } else {
                $age = (int)$birthyear;
                if ($age < 18 || $age > 60) {
                    $errors[] = "Tuổi phải nằm trong khoảng từ 18 đến 60.";
                }
            }

            // 3. Kiểm tra Email
            if (empty($email)) {
                $errors[] = "Email không được để trống.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Email không đúng định dạng.";
            }

            // 4. Kiểm tra Giới tính
            if (empty($gender)) {
                $errors[] = "Giới tính bắt buộc chọn.";
            }

            // 5. Kiểm tra Lớp
            if (empty($mclass)) {
                $errors[] = "Lớp bắt buộc chọn.";
            }

            // 6. Kiểm tra Sở thích
            if (empty($hobbies)) {
                $errors[] = "Chọn ít nhất một sở thích.";
            }

            // 7. Kiểm tra Địa chỉ
            if (empty($address)) {
                $errors[] = "Địa chỉ không được để trống.";
            }

            // 8. Kiểm tra Ngày sinh
            if (empty($dob)) {
                $errors[] = "Ngày sinh không được để trống.";
            }

            // 9. Kiểm tra Ảnh đại diện ($_FILES['avatar'])
            if (empty($_FILES['avatar']['name'])) {
                $errors[] = "Ảnh đại diện bắt buộc chọn.";
            } else {
                $fileName = $_FILES['avatar']['name'];
                $fileSize = $_FILES['avatar']['size'];
                $fileError = $_FILES['avatar']['error'];

                // Lấy đuôi mở rộng của file và chuyển sang chữ thường
                $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

                // Kiểm tra có lỗi upload không
                if ($fileError !== UPLOAD_ERR_OK) {
                    $errors[] = "Có lỗi xảy ra trong quá trình tải tệp tin lên.";
                } elseif (!in_array($fileExt, $allowedExts)) {
                    $errors[] = "Chỉ chấp nhận các định dạng ảnh: jpg, jpeg, png, gif, webp.";
                } elseif ($fileSize > 200 * 1024) { // 200KB = 200 * 1024 bytes
                    $errors[] = "Kích thước ảnh không được vượt quá 200KB.";
                }
            }

            // HIỂN THỊ KẾT QUẢ VÀ LỖI
            if (count($errors) > 0) {
            ?>
                <!-- Hiển thị Bootstrap Alert nếu mảng $errors có dữ liệu -->
                <div class="alert alert-danger mt-4">
                    <ul class="mb-0">
                        <?php
                        foreach ($errors as $error) {
                            echo "<li>{$error}</li>";
                        }
                        ?>
                    </ul>
                </div>
            <?php
            } else {
                // Xử lý dữ liệu hiển thị khi hợp lệ
                $genderText = ($gender == "1") ? "Nam" : (($gender == "2") ? "Nữ" : "Khác");
                
                // Nối danh sách sở thích thành chuỗi phân cách bởi dấu phẩy bằng hàm implode()
                $hobbiesText = implode(', ', array_map('htmlspecialchars', $hobbies));
            ?>
                <!-- Hiển thị toàn bộ thông tin đã nhập khi hợp lệ -->
                <div class="card mt-4 border-success">
                    <div class="card-header bg-success text-white fw-bold">
                        Thông tin đã nhập hợp lệ
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered mb-0">
                            <tr>
                                <th>Họ và tên</th>
                                <td><?= htmlspecialchars($fullname) ?></td>
                            </tr>
                            <tr>
                                <th>Tuổi</th>
                                <td><?= htmlspecialchars($birthyear) ?></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td><?= htmlspecialchars($email) ?></td>
                            </tr>
                            <tr>
                                <th>Giới tính</th>
                                <td><?= $genderText ?></td>
                            </tr>
                            <tr>
                                <th>Lớp</th>
                                <td><?= htmlspecialchars($mclass) ?></td>
                            </tr>
                            <tr>
                                <th>Sở thích</th>
                                <td><?= $hobbiesText ?></td>
                            </tr>
                            <tr>
                                <th>Địa chỉ</th>
                                <td><?= nl2br(htmlspecialchars($address)) ?></td>
                            </tr>
                            <tr>
                                <th>Ngày sinh</th>
                                <td><?= htmlspecialchars($dob) ?></td>
                            </tr>
                            <tr>
                                <th>Tên tệp ảnh</th>
                                <td><?= htmlspecialchars($_FILES['avatar']['name']) ?> (<?= round($_FILES['avatar']['size'] / 1024, 2) ?> KB)</td>
                            </tr>
                        </table>
                    </div>
                </div>
            <?php
            }
        }
        ?>

    </section>
</main>

<?php
require "includes/footer.php";
?>