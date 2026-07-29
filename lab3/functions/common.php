<?php
/**
 * Định dạng tiền tệ
 * Tham số mặc định (default parameter)
 * @param mixed $price
 * @param mixed $currency
 * @return string
 */
function formatPrice($price, $currency = "đ")
{
    return number_format($price, 0, ",", ".") . " " . $currency;
}

/**
 * Function: Tính tổng số lượng sản phẩm.
 *
 * @param array $products Mảng chứa danh sách sản phẩm.
 * @return int : trả về tổng số lượng sản phẩm trong danh sách
 */
function getTotalQuantity($products)
{
    $total = 0;

    foreach ($products as $product) {
        $total += $product['quantity'];
    }

    return $total;
}
?>