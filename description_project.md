Tuyệt vời Hương ơi! 👏 Dựa trên danh sách chức năng bạn đưa ra và bối cảnh đề tài “Xây dựng hệ thống quản lý bảo hành & sửa chữa thiết bị cho Công ty TNHH Công nghệ ALMUS Tech”, dưới đây là phân tích actor và chức năng chi tiết theo từng actor, kèm các luồng nghiệp vụ chính và ma trận phân quyền để bạn đưa thẳng vào khóa luận.

1) Actor trong hệ thống
Số lượng actor cốt lõi: 5

Admin hệ thống – Quản trị người dùng, phân quyền, tham số hệ thống, nhật ký.
Nhân viên tiếp nhận – Tạo khách hàng/thiết bị, lập phiếu, in biên nhận, giao tiếp khách.
Kỹ thuật viên – Chẩn đoán, cập nhật tiến độ, sử dụng linh kiện, hoàn tất sửa.
Quản lý – Phân công, duyệt báo giá/linh kiện, theo dõi SLA, dashboard, báo cáo.
Khách hàng – Tra cứu tiến độ/bảo hành, duyệt báo giá, nhận thông báo, đánh giá.


Vai trò mở rộng (tuỳ chọn nếu ALMUS Tech tách nhiệm vụ):
• Kế toán (xuất hóa đơn, đối soát) • Thủ kho (quản lý tồn kho, nhập–xuất–cảnh báo).
Nếu không tách riêng, hai phần này có thể do Quản lý đảm nhiệm.


2) Ma trận phân quyền tổng quan





































































































































Phân hệ / Tác vụAdminNhân viên tiếp nhậnKỹ thuật viênQuản lýKhách hàngĐăng nhập/đăng xuất, quên mật khẩu✔️✔️✔️✔️✔️ (cổng KH)Quản lý người dùng & phân quyền✔️ (CRUD)❌❌🔎 (Xem)❌Quản lý khách hàngR/WR/WRR/WR (của mình)Quản lý thiết bịR/WR/WR/W (cập nhật kỹ thuật)R/WR (của mình)Phiếu bảo hànhR/WTạo + cập nhật tiếp nhậnCập nhật chẩn đoán/tiến độPhân công, duyệtR (của mình)Phiếu sửa chữaR/WTạo + báo giá sơ bộCập nhật kỹ thuật, chi phíDuyệt báo giá, hoàn tấtDuyệt báo giáQuy trình tiếp nhận–sửa chữaCấu hìnhThực hiện tiếp nhậnThực hiện xử lýĐiều phối, phê duyệtCổng tra cứu & duyệtQuản lý linh kiện & tồn khoR/W (tham số)Yêu cầuXuất/sử dụngDuyệt xuất, cảnh báo❌Lịch sử thao tác (log)R/WR (bản thân)R (bản thân)R❌Bảo hành sau sửaR/W (chính sách)Đề xuấtGhi nhận, kích hoạtPhê duyệtR (của mình)Dashboard/báo cáoRR (lọc cục bộ)R (cá nhân)R (tổng hợp)❌Tìm kiếm – lọc thông minhRRRRR (mã phiếu của mình)Thông báo (email/in-app)Cấu hình kênhGửi kháchNhận & cập nhậtGửi & duyệt gửiNhậnIn ấn/xuất fileRIn biên nhận/phiếuIn báo cáo kỹ thuậtIn/xuất báo cáoTải hóa đơn/biên nhậnCổng khách hàngCấu hìnhHỗ trợHỗ trợ kỹ thuậtCấu hình chính sáchSử dụng

R = Read, W = Write, CRUD = Create/Read/Update/Delete.


3) Chức năng chi tiết theo từng Actor
3.1. Admin hệ thống

Quản lý người dùng & phân quyền

Tạo/sửa/xóa người dùng, đặt lại mật khẩu, khóa/mở khóa tài khoản.
Tạo roles: Admin, Nhân viên tiếp nhận, Kỹ thuật viên, Quản lý, Khách hàng.
Gán quyền theo module/theo hành động (view/create/update/delete/approve/export).


Cấu hình hệ thống

Danh mục dùng chung: device_categories, hãng, mẫu, nguồn tiếp nhận (walk-in, online…).
Tham số bảo hành mặc định theo loại thiết bị/hãng.
Mẫu số phiếu tiếp nhận/bảo hành/sửa chữa, mẫu email/sms.


Bảo mật & nhật ký

Bật/khóa 2FA, chính sách mật khẩu, giới hạn đăng nhập sai.
Xem activity_logs: ai tạo/sửa/xóa gì, khi nào; xuất nhật ký phục vụ kiểm tra.


Sao lưu/khôi phục & hiệu năng

Lịch sao lưu, kiểm tra dung lượng file upload (ảnh thiết bị, chữ ký).
Theo dõi job hàng loạt (gửi thông báo, tạo báo cáo định kỳ).



Bảng liên quan: users, roles, activity_logs, device_categories, notifications (mẫu), tham số hệ thống.

3.2. Nhân viên tiếp nhận

Tiếp nhận khách – thiết bị

Tra cứu khách hàng theo SĐT/email; tạo mới nếu chưa có (customers).
Tra cứu/khai báo thiết bị: mã, serial, model, hãng, loại (devices).
Kiểm tra bảo hành theo serial/hoá đơn: còn/hết hạn (warranty_cards).


Lập phiếu

Phiếu bảo hành (còn hạn): tạo warranty_cards/phiếu, ghi nhận lỗi mô tả, trạng thái Mới tiếp nhận, đính kèm ảnh thiết bị, in biên nhận.
Phiếu sửa chữa (ngoài BH): tạo repair_tickets, ghi lỗi, báo giá sơ bộ (nếu có), chuyển Quản lý phân công kỹ thuật viên.
Gắn mã QR lên phiếu để khách tra cứu.


Giao tiếp khách hàng

In phiếu, gửi mail/sms thông báo phiếu mới, hướng dẫn tra cứu.
Nhận/trả thiết bị: thu chữ ký điện tử khi giao/nhận.


Tìm kiếm – lọc – báo cáo công việc

Tìm theo mã phiếu/tên KH/serial; lọc theo trạng thái, ngày tiếp nhận.
Theo dõi các phiếu mình đã tiếp nhận.



Bảng liên quan: customers, devices, warranty_cards, repair_tickets, notifications, activity_logs, file uploads (ảnh, chữ ký).

3.3. Kỹ thuật viên

Tiếp nhận công việc

Nhận phiếu được phân công; xem lịch sử bảo hành/sửa chữa của thiết bị/KH.


Chẩn đoán & cập nhật trạng thái

Cập nhật nguyên nhân, hướng xử lý, đề xuất linh kiện cần thay.
Chuyển trạng thái: Đang kiểm tra → Đang sửa → Chờ linh kiện → Hoàn thành.
Ghi thời gian xử lý, ghi chú kỹ thuật, đính kèm ảnh/video.


Quản lý linh kiện sử dụng

Đề xuất/nhận xuất linh kiện cho phiếu (liên hệ parts, inventory_logs).
Ghi nhận chi phí linh kiện + công sửa (giờ công).


Báo giá & kết thúc

Tạo/điều chỉnh hạng mục kỹ thuật trong báo giá sửa chữa.
Sau khi khách duyệt & quản lý phê duyệt, thực hiện sửa & nghiệm thu kỹ thuật.
Gửi biên bản nghiệm thu, đề xuất bảo hành sau sửa.



Bảng liên quan: repair_tickets, repair_details, parts, inventory_logs, devices, activity_logs, uploads.

3.4. Quản lý

Điều phối – phân công

Phân công kỹ thuật viên theo kỹ năng/tải công việc; đổi phân công khi cần.


Phê duyệt quan trọng

Duyệt báo giá (số tiền, hạng mục), duyệt xuất linh kiện, duyệt hoàn thành.
Duyệt/thiết lập bảo hành sau sửa (ví dụ: 30–90 ngày theo hạng mục).


Giám sát SLA & cảnh báo

Theo dõi phiếu chậm tiến độ, phiếu tồn trạng thái, chờ linh kiện quá lâu.
Nhận cảnh báo khi sắp hết hàng linh kiện, sắp hết hạn bảo hành.


Báo cáo – dashboard

Tổng số phiếu đang xử lý, số đang bảo hành, số hoàn thành theo khoảng thời gian.
Doanh thu theo tháng/quý/năm; kỹ thuật viên xử lý nhiều nhất; linh kiện dùng nhiều nhất.
Xuất Excel/PDF: báo cáo doanh thu, tồn kho, hiệu suất kỹ thuật viên.


Chính sách & cấu hình nghiệp vụ

Quy tắc kiểm tra bảo hành theo hãng/serial/hoá đơn.
Quy tắc tính công kỹ thuật, khung thời gian SLA theo trạng thái.



Bảng liên quan: tất cả bảng nghiệp vụ ở chế độ duyệt/tổng hợp: repair_tickets, repair_details, warranty_cards, parts, inventory_logs, notifications, activity_logs, invoices.

3.5. Khách hàng (Cổng tra cứu)

Tra cứu phiếu

Nhập mã phiếu (hoặc quét QR) + xác thực (SĐT/email/OTP) để xem.


Xem thông tin

Trạng thái hiện tại, lịch sử cập nhật, chi phí dự kiến.
Lịch sử bảo hành và sửa chữa của thiết bị.


Tương tác

Duyệt báo giá (chấp nhận/từ chối) – log chữ ký/OTP.
Nhận thông báo khi: phiếu mới, cần duyệt báo giá, sửa xong, sắp hết hạn bảo hành.
Gửi ghi chú bổ sung (triệu chứng, mong muốn), đánh giá hài lòng sau khi hoàn tất.


Tài liệu

Tải biên nhận, hóa đơn, biên bản nghiệm thu.



Bảng liên quan: repair_tickets, warranty_cards, notifications, invoices, activity_logs (sự kiện duyệt của KH).

4) Luồng nghiệp vụ chính (End-to-End)
4.1. Quy trình tiếp nhận – sửa chữa

Tiếp nhận: Nhân viên tiếp nhận tra cứu/tạo KH & thiết bị → kiểm tra còn bảo hành.
Lập phiếu:

Nếu còn bảo hành → Phiếu bảo hành (trạng thái Mới tiếp nhận).
Nếu hết bảo hành → Phiếu sửa chữa + báo giá sơ bộ.


Phân công: Quản lý gán kỹ thuật viên, đặt SLA.
Chẩn đoán: Kỹ thuật viên kiểm tra → cập nhật lỗi/nguyên nhân → đề xuất linh kiện.
Báo giá & phê duyệt:

KT viên cập nhật chi phí linh kiện + công → gửi Quản lý duyệt.
Hệ thống gửi KH duyệt báo giá (cổng KH).


Thực hiện sửa: KT viên xuất linh kiện, sửa chữa, cập nhật tiến độ.
Nghiệm thu: Kiểm thử → trạng thái Hoàn thành → Quản lý duyệt.
Giao thiết bị: Nhân viên tiếp nhận in biên bản, lấy chữ ký điện tử khi trả hàng.
Hóa đơn & bảo hành sau sửa: Xuất hóa đơn; kích hoạt bảo hành sau sửa (nếu có).
Khảo sát hài lòng: Gửi form đánh giá; lưu kết quả.

4.2. Kiểm tra bảo hành (tự động)

Theo serial + ngày mua/thẻ bảo hành/chính sách hãng → tính còn/hết hạn.
Quy tắc cấu hình bởi Quản lý/Admin (ví dụ: +30 ngày ân hạn, BH theo hạng mục).

4.3. Xuất linh kiện cho phiếu sửa chữa

KT viên đề xuất → Quản lý duyệt → trừ tồn trong parts + ghi inventory_logs.
Nếu thiếu hàng → tạo cảnh báo sắp hết → đề nghị nhập hàng.

4.4. Thông báo & nhắc việc

Sự kiện: phiếu mới, cần duyệt báo giá, chậm SLA, sửa xong, sắp hết BH.
Kênh: Email/In-app (có thể bổ sung SMS), lịch gửi theo cron.


5) Bản đồ chức năng → Bảng dữ liệu (traceability)

















































Chức năngBảng chính liên quanQuản lý người dùng, phân quyềnusers, roles, activity_logsKhách hàngcustomersThiết bịdevices, device_categoriesPhiếu bảo hànhwarranty_cards, devices, customersPhiếu sửa chữarepair_tickets, repair_details, devices, customersLinh kiện & tồn khoparts, inventory_logsThông báonotifications (log + template/kênh)Nhật ký thao tácactivity_logsHóa đơninvoicesDashboard/báo cáoTổng hợp từ repair_tickets, repair_details, parts, invoices

6) User stories tiêu biểu (đưa vào khóa luận)
Admin

“Là Admin, tôi muốn tạo vai trò Kỹ thuật viên và gán quyền cập nhật tiến độ, để đảm bảo chỉ KT viên mới chỉnh sửa được trạng thái xử lý.”

Nhân viên tiếp nhận

“Là Nhân viên tiếp nhận, tôi muốn quét serial và biết ngay còn/hết BH, để hướng dẫn khách lập phiếu bảo hành hay sửa chữa hợp lý.”
“Là Nhân viên tiếp nhận, tôi muốn in biên nhận có QR để khách tra cứu nhanh.”

Kỹ thuật viên

“Là Kỹ thuật viên, tôi muốn thay đổi trạng thái Đang kiểm tra → Chờ linh kiện, để hệ thống tự nhắc Quản lý duyệt xuất linh kiện.”

Quản lý

“Là Quản lý, tôi muốn duyệt báo giá trước khi gửi khách, để đảm bảo chi phí đúng chính sách.”
“Là Quản lý, tôi muốn xem dashboard doanh thu theo tháng và top kỹ thuật viên, để đánh giá hiệu suất.”

Khách hàng

“Là Khách hàng, tôi muốn duyệt báo giá ngay trên cổng tra cứu, để tiết kiệm thời gian chờ.”


7) Tiêu chí hoàn thành (Acceptance Criteria) theo một số chức năng chính


Tra cứu tiến độ của khách hàng

Nhập đúng mã phiếu + OTP → hiển thị: trạng thái hiện tại, lịch sử cập nhật, chi phí dự kiến.
Không có OTP → chỉ hiển thị thông tin tối thiểu (tên thiết bị, trạng thái tổng quát).



Kiểm tra bảo hành

Nhập serial và ngày mua (hoặc mã thẻ BH) → trả kết quả còn/hết hạn, ngày hết hạn, chính sách áp dụng.
Sai/không tìm thấy → hiển thị gợi ý tạo mới bảo hành (nếu có chính sách phù hợp).



Xuất linh kiện

Khi Quản lý duyệt, tồn kho trừ chính xác theo từng mã linh kiện; sinh inventory_logs.
Nếu tồn < ngưỡng → sinh cảnh báo “sắp hết hàng”.



Báo giá sửa chữa

Báo giá gồm chi phí linh kiện + công sửa; có thể gửi khách duyệt.
Khi khách chấp nhận, trạng thái phiếu đổi sang Chờ sửa; khi từ chối, chuyển Chờ xử lý tiếp.




8) Gợi ý “ăn điểm” bám sát đề tài (dễ demo)

QR tra cứu trên biên nhận/phiếu: khách scan → vào cổng, xem tiến độ.
Chữ ký điện tử khi giao/nhận thiết bị (vẽ trên màn hình, lưu file).
Tự động nhắc BH sắp hết hạn (ví dụ: trước 7 ngày) → tạo lead chăm sóc sau bán.
Dashboard trực quan: biểu đồ cột doanh thu theo tháng, donut tỉ lệ trạng thái phiếu, top 5 linh kiện.
Responsive: tối ưu mobile cho nhân viên tiếp nhận & khách hàng.


9) Tóm tắt nhanh (đưa vào phần “Phạm vi”)

Actor cốt lõi: 5 (Admin, Nhân viên tiếp nhận, Kỹ thuật viên, Quản lý, Khách hàng).
Chức năng chính: Quản trị người dùng; quản lý KH/thiết bị; phiếu bảo hành/sửa chữa; quy trình tiếp nhận–sửa; quản lý linh kiện; log & thông báo; in ấn/xuất file; cổng khách hàng tra cứu & duyệt báo giá.
Bám ALMUS Tech: nhấn mạnh tra cứu BH theo serial, phân công kỹ thuật viên, dashboard doanh thu & hiệu suất, bảo hành sau sửa.