---
id: admin.other-areas
title: Các khu vực khác của khu quản trị
description: Tra cứu các khu vực hỗ trợ, báo cáo từ tác nhân, phản hồi về nhật ký thay đổi và thanh toán dùng để làm gì, điều gì bật từng khu vực, và bạn làm được gì ở đó.
slug: cac-khu-vuc-khac-cua-khu-quan-tri
section: tu-chay-phien-ban-rieng
last_updated: 2026-12-06
---

# Các khu vực khác của khu quản trị

Bốn khu vực của khu quản trị chỉ quan trọng trên một số phiên bản. Với mỗi khu vực, trang này nói nó dùng để làm gì, điều gì bật nó và bạn làm được gì ở đó.

*Dành cho người quản trị của một phiên bản.*

@doc(admin.overview) giới thiệu khu quản trị như một tổng thể. Mọi thay đổi bạn thực hiện trong các khu vực dưới đây đều được ghi vào **Nhật ký của người quản trị**.

## Yêu cầu hỗ trợ

**Dùng để:** đọc và trả lời những gì mọi người gửi từ **Trợ giúp và hỗ trợ**, trong menu dưới ảnh của họ. Hữu ích trên mọi phiên bản mà người quản trị không phải là người duy nhất dùng nó.

**Được bật bởi:** `MONICA_SUPPORT_ENABLED=true` trong môi trường. Mặc định nó tắt và không đổi được từ **Cài đặt bản chạy**. Khi nó tắt, khu vực này và mọi màn hình hỗ trợ đều không có, và các yêu cầu đã viết được giữ lại. Mọi người chỉ thấy mục này khi phiên bản có ít nhất một người quản trị đang hoạt động, để một yêu cầu không bao giờ chờ không ai.

**Bạn làm được gì:**

- **Đọc hàng đợi.** Các chế độ xem là **Cần xử lý**, **Đang chờ người dùng**, **Đã giải quyết** và **Tất cả**. Các yêu cầu mới, và các phản hồi từ những người bạn đang chờ, rơi vào **Cần xử lý**. Bạn có thể tìm kiếm, và lọc theo **Danh mục**, **GitHub** và **Độ tuổi**.
- **Trả lời.** Mở một yêu cầu và viết dưới **Trả lời**. Câu trả lời được gửi qua thư cho người đó và hiển thị trong các yêu cầu của họ, ký tên bạn. **Sau đó chuyển nó sang** chọn trạng thái mà yêu cầu nhận khi bạn chọn **Gửi phản hồi**.
- **Để lại một ghi chú nội bộ.** Chọn **Ghi chú nội bộ**, viết, rồi **Thêm ghi chú**. Chỉ người quản trị thấy nó, và người đó không bao giờ được báo là nó tồn tại.
- **Đổi trạng thái.** Chọn một trạng thái dưới **Trạng thái** và chọn **Chuyển nhà**. **Lịch sử trạng thái** giữ ai đã chuyển nó và khi nào.
- **Liên kết một issue GitHub.** Dưới **Các issue GitHub đã liên kết**, viết issue dưới dạng `owner/repository#number` hoặc dán địa chỉ của nó, rồi chọn **Liên kết**. Không cần tài khoản hay token GitHub: Monica lưu tham chiếu và không bao giờ liên lạc với GitHub. Người đó thấy các issue đã liên kết trên yêu cầu của họ. **Bỏ liên kết** gỡ một issue.
- **Đọc tệp đính kèm.** Các tệp người đó gửi xuất hiện dưới tin nhắn của họ, và bạn tải xuống được. Một câu trả lời không thể mang theo tệp.

**Về yêu cầu này** cho thấy tài khoản, quyền truy cập của nó, ngôn ngữ, phiên bản Monica, tài khoản đang chứa bao nhiêu và nó đăng ký khi nào, kèm **Mở tài khoản này**.

## Báo cáo từ tác nhân

**Dùng để:** đọc những vấn đề mà một trợ lý AI gặp khi làm việc trong tài khoản của ai đó. Khi một công cụ của Monica lỗi, thiếu hoặc được mô tả kém, trợ lý có thể gửi một báo cáo bằng công cụ `submit-feedback`.

**Được bật bởi:** không gì cả. Khu vực này luôn có, và nó trống cho đến khi một trợ lý gửi báo cáo. Các báo cáo ở lại trên phiên bản của bạn và không được gửi đi đâu khác, nên khu vực này hữu ích ở bất cứ nơi nào mọi người kết nối một trợ lý.

**Một báo cáo chứa gì:** một loại (**Lỗi**, **Thiếu công cụ**, **Mô tả chưa rõ** hoặc **Cải tiến**), một mức độ nghiêm trọng (**Chặn tác vụ**, **Cần giải pháp tạm thời** hoặc **Nhẹ**), **Người dùng đã yêu cầu gì** (do trợ lý diễn đạt lại, không có tên hay chi tiết nào từ kho), **Tác nhân đã thử gì**, **Điều gì đã sai** và một **Cách sửa đề xuất** mà chưa ai kiểm tra. Người mà trợ lý làm việc cho thấy một dòng về nó trong nhật ký của chính họ.

**Bạn làm được gì:** lọc theo trạng thái, **Loại** và **Mức độ nghiêm trọng**. Một báo cáo **Mới** có thể được chuyển bằng **Chấp nhận** hoặc **Bỏ qua**, một báo cáo đã chấp nhận bằng **Đánh dấu đã sửa** hoặc **Bỏ qua**, và một báo cáo đã sửa hoặc đã bỏ qua bằng **Mở lại**. **Thêm ghi chú** để lại một ghi chú cho những người quản trị khác. **Sao chép dưới dạng Markdown** sao chép toàn bộ báo cáo, chẳng hạn để dán vào một issue.

## Phản hồi về nhật ký thay đổi

**Dùng để:** đọc các bình luận và bình chọn mà mọi người để lại trên Có gì mới, danh sách các thay đổi đã thực hiện với Monica.

**Được bật bởi:** `MONICA_CHANGELOG_ENABLED=true`, mặc định tắt, hoặc cùng thiết lập đó dưới **Có gì mới** trong **Cài đặt bản chạy** (xem @doc(admin.configuration)). Khi nó tắt, Có gì mới, liên kết của nó và khu vực này đều không có. Các bình luận và bình chọn được giữ lại. Chúng ở lại trên phiên bản của bạn, nên bật nó chỉ hợp lý khi bạn muốn nghe từ những người dùng nó.

**Bạn làm được gì:**

- **Xem xét.** Các bình luận mới chờ dưới **Cần xem xét** cho đến khi bạn chọn **Đánh dấu đã xem xét**. Các chế độ xem khác là **Riêng tư**, **Đang ẩn** và **Tất cả bình luận**.
- **Trả lời.** Một câu trả lời cho một bình luận công khai hiển thị dưới nó cho mọi người, ký tên bạn và kèm huy hiệu **Người quản trị**. Một câu trả lời cho một bình luận riêng tư được gửi qua thư cho tác giả của nó, và không ai khác thấy. Trả lời cũng đánh dấu bình luận là đã xem xét.
- **Ẩn.** **Ẩn khỏi Có gì mới** gỡ một bình luận công khai khỏi trang với mọi người trừ tác giả của nó. **Hiện lại** đưa nó trở lại. Ẩn một bình luận cũng đánh dấu nó là đã xem xét. Một bình luận riêng tư không ẩn được, vì không ai khác thấy nó.
- **Đọc các bình chọn.** **Bình chọn** liệt kê các thay đổi được đăng trong 30 ngày qua, kèm số người thích hoặc không thích từng thay đổi.

## Thanh toán

**Dùng để:** kiểm tra xem một phiên bản bán quyền truy cập có nhận được thanh toán qua Stripe hay không. Điều này hợp lý trên monicahq.com và không hợp lý trên một phiên bản tự lưu trữ thông thường.

**Được bật bởi:** khu vực luôn được hiển thị. Khi `MONICA_SELF_HOSTED` là true, đúng như tệp môi trường ví dụ đặt, màn hình chỉ nói **Phiên bản này không nhận thanh toán, nên không có gì để hiển thị về Stripe.** Giá trị đó được đặt trong môi trường và chỉ đọc được trong **Cài đặt bản chạy**. Nếu thiếu biến này, Monica hoạt động như một phiên bản bán quyền truy cập.

**Nếu không thì nó cho thấy:**

- **Đang bán gì.** Mỗi ưu đãi và số tiền của nó ở từng loại tiền, đọc từ Stripe. Phiên bản đọc lại danh mục này mỗi giờ một lần. **Đọc lại danh mục** đọc nó ngay, để một mức giá đổi trong Stripe đến mọi màn hình bảng giá mà không phải chờ.
- **Xác nhận từ Stripe.** Stripe có giữ một endpoint đang bật cho phiên bản này không, nó không gửi những xác nhận nào, và có bao nhiêu xác nhận đã đến trong 7 và 30 ngày qua.
- **Doanh thu từ thanh toán.** Bao nhiêu tài khoản có quyền truy cập đầy đủ và qua cách nào, tình trạng của các gói đăng ký, hoàn tiền và tranh chấp trong 30 ngày qua, và các khoản thanh toán theo tháng.

**Kiểm tra lại** chạy lại toàn bộ lần kiểm tra một lần nữa.

## Các bước tiếp theo

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)
