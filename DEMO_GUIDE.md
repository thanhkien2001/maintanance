# Hướng dẫn Luồng Demo Dự án ALMUS Tech

Tài liệu này hướng dẫn bạn cách demo các tính năng chính của hệ thống Quản lý Bảo hành và Sửa chữa cho Hội đồng chấm đồ án hoặc Khách hàng.

---

## 1. Chuẩn bị (Setup)
*   **Trình duyệt:** Mở `http://127.0.0.1:8000`
*   **Dữ liệu mẫu:** Đảm bảo bạn đã chạy `php artisan migrate:fresh --seed` để có dữ liệu khởi tạo.
*   **Tài khoản đăng nhập (Mật khẩu chung: `password`):**

| Vai trò | Email | Ghi chú |
| :--- | :--- | :--- |
| **Admin** | `admin@almus.tech` | Toàn quyền hệ thống |
| **Quản lý** | `manager@almus.tech` | Xem báo cáo & thống kê |
| **Kỹ thuật viên** | `tech@almus.tech` | Xử lý quy trình sửa chữa |

---

## 2. Luồng Demo 1: Quản trị hệ thống (Admin/Manager)
*Mục tiêu: Show khả năng quản lý tài khoản, danh mục và kho.*

1.  **Dashboard:** Truy cập `/admin/dashboard`.
    *   Show biểu đồ doanh thu và phân bổ phiếu.
    *   Show cảnh báo linh kiện sắp hết (màu đỏ).
2.  **Quản lý nhân viên:** Truy cập `/admin/users`.
    *   Thêm mới 1 nhân viên (VD: Nguyễn Văn Kỹ Thuật).
    *   Show danh sách nhân viên hiện có.
3.  **Quản lý kho:** Truy cập `/admin/parts`.
    *   Show danh sách linh kiện, giá tiền và tồn kho.
    *   Nhấn mạnh tính năng cảnh báo khi tồn kho thấp.

---

## 3. Luồng Demo 2: Workshop Kỹ thuật viên (Nghiệp vụ cốt lõi)
*Mục tiêu: Show quy trình tiếp nhận và sửa chữa.*

1.  **Tiếp nhận máy mới:** Truy cập `/tech/tickets/create`.
    *   Chọn một khách hàng có sẵn (Hoặc tạo mới).
    *   Nhập thông tin thiết bị (Hãng: Apple, Model: iPhone 13 Pro, Serial: SN-12345).
    *   Nhập mô tả lỗi: "Bể màn hình, cảm ứng không nhạy".
    *   Nhấn **Tạo phiếu**.
2.  **Quản lý phiếu:** Sau khi tạo, bạn sẽ được chuyển đến trang chi tiết phiếu.
    *   **In biên nhận:** Nhấn "In biên nhận" để show mẫu phiếu in chuyên nghiệp (có mã QR).
    *   **Upload ảnh:** Tải lên ảnh thực tế của thiết bị (màn hình bể) để lưu hồ sơ.
    *   **Cập nhật trạng thái:** Chuyển từ "Mới tiếp nhận" sang "Đang sửa".
    *   **Thêm linh kiện:** 
        *   Nhấn "Thêm linh kiện".
        *   Chọn "Màn hình iPhone 13" -> Số lượng: 1.
        *   **Hệ thống tự động:** Trừ kho 1 màn hình và cộng tiền vào tổng chi phí phiếu.

---

## 4. Luồng Demo 3: Khách hàng (Trải nghiệm người dùng)
*Mục tiêu: Show sự hiện đại và tin cậy của dịch vụ.*

1.  **Tra cứu:** Truy cập `/track`.
2.  **Nhập mã:** Copy mã phiếu vừa tạo ở bước trên (VD: ALMUS-XXXXXX) dán vào ô tìm kiếm.
3.  **Kết quả:**
    *   Show **Timeline** động (Khách thấy máy mình đang ở bước nào).
    *   Show **Hình ảnh** thiết bị đã được kỹ thuật viên chụp.
    *   Show **Mã QR** dự phòng để khách lưu lại trên điện thoại.

---

## 5. Các điểm nhấn "Ăn điểm" (Wow Factors)
*   **QR Code:** Giải thích rằng khách chỉ cần quét mã trên phiếu in là xem được tiến độ, không cần nhớ mã.
*   **Inventory Automation:** Kỹ thuật viên dùng đồ trong kho thì kho tự trừ, Quản lý tự thấy cảnh báo.
*   **Premium UI:** Giao diện sạch sẽ, màu sắc hiện đại (Blue/Dark Slate), font chữ Outfit cao cấp.
*   **Data Integrity:** Mối quan hệ mật thiết giữa Khách hàng - Thiết bị - Phiếu sửa chữa - Kho linh kiện.

---
**ALMUS Tech - Chuyên nghiệp từ những chi tiết nhỏ nhất.**
