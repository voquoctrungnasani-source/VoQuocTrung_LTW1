
<!-- 1. Khai báo hai số nguyên và thực hiện các phép toán: Cộng, Trừ, Nhân, Chia, Chia lấy dư -->

<?php
$a = 10;
$b = 4;

echo "Số a = $a, Số b = $b<br>";
echo "Tổng (a + b): " . ($a + $b) . "<br>";
echo "Hiệu (a - b): " . ($a - $b) . "<br>";
echo "Tích (a * b): " . ($a * $b) . "<br>";
echo "Thương (a / b): " . ($a / $b) . "<br>";
echo "Chia lấy dư (a % b): " . ($a % $b) . "<br>";
?>

<!-- 2. Khai báo hai biến:
▪ Một số nguyên (int)
▪ Một chuỗi số (string)
- So sánh bằng các toán tử: == ; === ; != ; <>; !== và hiển thị kết quả.
- Comment cho biết sự khác nhau -->

<?php
$num = 10;
$strNum = "10";

echo "Biến \$num = 10 (int)<br>";
echo "Biến \$strNum = \"10\" (string)<br><br>";

echo "\$num == \$strNum : " . var_export($num == $strNum, true) . "<br>";

echo "\$num === \$strNum : " . var_export($num === $strNum, true) . "<br>";

echo "\$num != \$strNum : " . var_export($num != $strNum, true) . "<br>";

echo "\$num <> \$strNum : " . var_export($num <> $strNum, true) . "<br>";

echo "\$num !== \$strNum : " . var_export($num !== $strNum, true) . "<br>";
?>
