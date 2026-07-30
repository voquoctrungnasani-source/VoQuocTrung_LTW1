========================================================================
                      BÁO CÁO  CLASS & OBJECT
========================================================================

1. KHI NÀO NÊN DÙNG FUNCTION / CLASS & OBJECT
- Function: Dùng cho tác vụ độc lập, xử lý tính toán đơn giản, dự án nhỏ.
- Class & Object: Dùng khi cần quản lý thực thể có nhiều thuộc tính (Properties)
  và hành vi (Methods) đi kèm (như Student có Tên, Điểm, Tuổi), dự án lớn.

2. Ý NGHĨA TỪ KHÓA $this
- Đại diện cho "chính đối tượng hiện tại" đang gọi thuộc tính hoặc phương thức
  trong Class (Ví dụ: $this->birthYear).

3. Ý NGHĨA TOÁN TỬ MŨI TÊN (->)
- Dùng để truy cập vào thuộc tính hoặc gọi phương thức của một đối tượng
  (Ví dụ: $student->showInfo() hoặc $this->getAverage()).

4. LỢI ÍCH TÁI SỬ DỤNG PHƯƠNG THỨC (METHOD REUSE)
- Giúp các hàm trong Class gọi lại lẫn nhau (như getRank gọi getAverage).
- Tránh trùng lặp code; khi thay đổi logic chỉ cần sửa ở 1 vị trí duy nhất.

========================================================================