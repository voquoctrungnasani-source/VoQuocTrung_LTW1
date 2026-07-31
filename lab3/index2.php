<?php
require "includes/header.php";
require_once "classes/Student.php";

// Tạo mảng chứa danh sách đối tượng Student (khởi tạo đầy đủ 5 sinh viên như ảnh)
$students = [
    new Student("SV001", "Nguyễn Văn A", "Nam", 2005, 8.5, 9.0, 7.5),
    new Student("SV002", "Trần Thị B", "Nữ", 2004, 9.0, 8.0, 9.5),
    new Student("SV003", "Lê Văn C", "Nam", 2005, 7.5, 8.0, 8.5),
    new Student("SV004", "Phạm Thị D", "Nữ", 2006, 6.5, 7.5, 8.0),
    new Student("SV005", "Hoàng Văn E", "Nam", 2005, 8.0, 8.5, 9.0),
    new Student("SV006", "Đặng Minh F", "Nam", 2004, 9.5, 9.5, 9.0),
    new Student("SV007", "Vũ Mỹ G", "Nữ", 2005, 5.0, 6.0, 5.5),
    new Student("SV008", "Bùi Hoàng H", "Nam", 2006, 4.0, 4.5, 3.5),
    new Student("SV009", "Đỗ Thanh I", "Nữ", 2004, 8.0, 8.0, 8.5),
    new Student("SV0010", "Ngô Quốc K", "Nam", 2005, 7.0, 7.5, 6.5),
    new Student("SV011", "Dương Thu L", "Nữ", 2005, 9.0, 9.0, 9.5),
    new Student("SV012", "Lý Văn M", "Nam", 2004, 6.0, 6.5, 7.0),
    new Student("SV013", "Mai Ngọc N", "Nữ", 2006, 8.5, 7.0, 8.0),
    new Student("SV014", "Hồ Tiến O", "Nam", 2005, 3.5, 4.0, 5.0),
    new Student("SV015", "Trịnh Như P", "Nữ", 2005, 9.5, 10.0, 9.5),
    new Student("SV016", "Phan Bảo Q", "Nam", 2004, 7.5, 7.0, 7.5),
    new Student("SV017", "Đoàn Tấn R", "Nam", 2006, 8.0, 8.5, 8.0),
    new Student("SV018", "Tạ Thị S", "Nữ", 2005, 6.0, 5.5, 6.5),
    new Student("SV019", "Lương Đức T", "Nam", 2004, 9.0, 8.5, 9.0),
    new Student("SV020", "Cao Cẩm U", "Nữ", 2005, 5.5, 6.5, 6.0)
];

// ==========================================
// 2. CÁC HÀM THỐNG KÊ (DASHBOARD FUNCTIONS)
// ==========================================

function countStudents($students) {
    return count($students);
}

function countMaleStudents($students) {
    $count = 0;
    foreach ($students as $student) {
        if ($student->gender === "Nam") $count++;
    }
    return $count;
}

function countFemaleStudents($students) {
    $count = 0;
    foreach ($students as $student) {
        if ($student->gender === "Nữ") $count++;
    }
    return $count;
}

function countScholarshipStudents($students) {
    $count = 0;
    foreach ($students as $student) {
        // Gọi lại phương thức getScholarship() của đối tượng
        if (str_contains($student->getScholarship(), 'bg-success')) {
            $count++;
        }
    }
    return $count;
}

function countExcellentStudents($students) {
    $count = 0;
    foreach ($students as $student) {
        // Gọi lại phương thức getRank() của đối tượng
        if ($student->getRank() === "Xuất sắc") $count++;
    }
    return $count;
}

function getAverageScore($students) {
    if (empty($students)) return 0;
    $total = 0;
    foreach ($students as $student) {
        // Gọi lại phương thức getAverage() của đối tượng
        $total += $student->getAverage();
    }
    return round($total / count($students), 2);
}

function getHighestAverage($students) {
    if (empty($students)) return 0;
    $max = 0;
    foreach ($students as $student) {
        $avg = $student->getAverage();
        if ($avg > $max) $max = $avg;
    }
    return $max;
}

function getLowestAverage($students) {
    if (empty($students)) return 0;
    $min = $students[0]->getAverage();
    foreach ($students as $student) {
        $avg = $student->getAverage();
        if ($avg < $min) $min = $avg;
    }
    return $min;
}
?>




<!-- main -->
<main class="container my-5">
    <section class="mb-5">
        <h3 class="mb-3">Danh sách sinh viên</h3>
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Mã SV</th>
                    <th>Họ tên</th>
                    <th>Giới tính</th>
                    <th>Năm sinh</th>
                    <th>HTML</th>
                    <th>CSS</th>
                    <th>PHP</th>
                    <th>Tổng điểm</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($students as $student) {
                    $student->showInfo();
                }
                ?>
            </tbody>
        </table>
    </section>
</main>

<?php require "includes/footer.php"; ?>