<!-- 1. Sử dụng echo để in ra các thông tin: Họ tên, Ngày sinh, Mã số sinh viên -->
<?php
echo "Họ tên: Võ Quốc Trung<br>";
echo "Ngày sinh : 07/09/2004<br>";
echo " MSSV : 2122110101<br>";
?>
<!-- 2. Khai báo các biến lưu: họ tên, mã số sinh viên, số điện thoại, ngày sinh; sau đó sử dụng
echo để in giá trị của 4 biến trên. -->
<?php
$hoten = "Võ Quốc Trung";
$mssv = "2122110101";
$sdt = "0123456789";
$ngaysinh ="07/09/2004";

echo "Họ tên: " . $hoten. "<br>";
echo "mssv: " . $mssv. "<br>";
echo "sdt: " . $sdt. "<br>";
echo "ngaysinh: " . $ngaysinh. "<br>";
?>
<!-- 3. Khai báo các hằng số lưu thông tin kết nối CSDL: HOST, DATABASE, USERNAME
PASSWORD . Hiển thị giá trị các hằng số vừa khai báo -->
<?php
define("HOST", "localhost");
define("DATABASE, ")


?>
<!-- 4. Viết ví dụ sự khác nhau giữa chuỗi sử dụng dấu nháy kép (" ") và dấu nháy đơn (' ') -->
<?php
$ten = "Trung";

echo "xin chào $ten<br>";
echo 'xin chào $ten<br>';
?>
