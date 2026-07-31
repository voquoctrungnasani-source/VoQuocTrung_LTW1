========================================================================
                      BÁO CÁO THỰC HÀNH: PHƯƠNG THỨC GET VÀ POST
========================================================================

1. KẾT QUẢ KHI LẤY DỮ LIỆU HỌ TÊN BẰNG $_GET['fullname'] TRONG FORM POST
- Hiện tượng: Biến $fullname sẽ không nhận được dữ liệu (hoặc bị báo lỗi Undefined array key "fullname" / Undefined index tùy cấu hình PHP).
- Giải thích: Khi Form dùng method="post", dữ liệu được gửi trong HTTP Request Body chứ không đưa lên URL, do đó mảng $_GET sẽ hoàn toàn rỗng.

2. SO SÁNH PHƯƠNG THỨC GET VÀ POST

+---------------------+---------------------------------+---------------------------------+
| Tiêu chí            | Phương thức GET                 | Phương thức POST                |
+---------------------+---------------------------------+---------------------------------+
| Cách gửi dữ liệu    | Đính kèm tham số trực tiếp      | Gửi ngầm trong thân HTTP        |
|                     | lên thanh địa chỉ URL.          | Request (HTTP Request Body).    |
+---------------------+---------------------------------+---------------------------------+
| Hiển thị trên URL   | CÓ. Dữ liệu lộ rõ trên thanh    | KHÔNG. Dữ liệu ẩn hoàn toàn     |
|                     | địa chỉ URL.                    | trên thanh địa chỉ.             |
+---------------------+---------------------------------+---------------------------------+
| Trường hợp nên dùng | Dùng cho các chức năng tìm kiếm,| Dùng khi gửi dữ liệu nhạy cảm   |
|                     | lọc dữ liệu, phân trang (cần    | (mật khẩu, thông tin cá nhân),  |
|                     | lưu/chia sẻ URL).               | thêm/sửa/xóa dữ liệu, upload.  |
+---------------------+---------------------------------+---------------------------------+

========================================================================