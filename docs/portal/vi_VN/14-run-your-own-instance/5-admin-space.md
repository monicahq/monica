---
id: admin.overview
title: Khu quản trị dùng để làm gì
description: Hiểu một người quản trị làm được gì trong khu quản trị, mỗi khu vực chứa gì, điều gì nằm ngoài tầm với, và mọi hành động được ghi lại ra sao.
slug: khu-quan-tri
section: tu-chay-phien-ban-rieng
last_updated: 2026-12-20
---

# Khu quản trị dùng để làm gì

Khu quản trị là nơi bạn chăm lo cho toàn bộ phiên bản: các tài khoản trên đó, những gì mọi người gửi lên, các thiết lập và nhật ký các quyết định của nó. Trang này giải thích mỗi khu vực làm gì, và những gì một người quản trị không bao giờ làm được.

*Dành cho người quản trị của một phiên bản.*

## Phiên bản, không phải các kho

Mọi người trên Monica đều có một tài khoản riêng, và những gì họ giữ trong đó chỉ thuộc về họ. Một người quản trị nắm thêm một quyền hạn bên cạnh tài khoản của mình: điều hành phiên bản. Đó là quyền hạn nâng cao duy nhất mà Monica có.

Bạn vào bằng nút **Khu quản trị** trên thanh trên cùng, và quay về tài khoản của mình bằng **Rời khu quản trị**. Khi đang ở bên trong, một biểu ngữ nhắc bạn: “Bạn đang xem bản chạy, không phải tài khoản của mình. Mọi thay đổi tại đây áp dụng cho mọi tài khoản trên bản chạy này.”

Để vào lần đầu tiên, xem @doc(admin.first-administrator).

## Các khu vực

Khu quản trị mở ra ở **Tổng quan**. Nó đếm những gì phiên bản đang chứa kể từ khi được cài đặt (tài khoản, người, kho, liên hệ, dung lượng lưu trữ và số email đã gửi), có bao nhiêu bản gửi lên chợ đang chờ quyết định, gần đây có bao nhiêu người đăng nhập hoặc đăng ký, và số phận của các email mà phiên bản đã gửi: đã chuyển đến, bị trả lại, bị đánh dấu là thư rác hay vẫn đang trên đường. **Đếm lại** làm mới các con số.

Các khu vực còn lại được gom theo việc bạn làm ở đó.

**Cần xử lý** chứa những gì đang chờ một quyết định:

- **Duyệt chợ**: các mẫu mà mọi người đã gửi lên @doc(marketplace.overview, "chợ"), để bạn duyệt hoặc từ chối. Xem @doc(admin.moderation).
- **Báo cáo từ tác nhân**: các vấn đề mà tác nhân AI gặp khi làm việc trong tài khoản của ai đó, kèm điều đã được yêu cầu và cách sửa mà tác nhân đề xuất.
- **Danh sách chờ**: các địa chỉ khách truy cập để lại để chờ tài khoản khi đăng ký đang đóng. Cho một người vào sẽ gửi email cho họ một liên kết để tạo tài khoản.

**Người** chứa những ai đang có mặt trên phiên bản:

- **Tài khoản**: tra cứu một tài khoản, đổi các giới hạn của nó, vô hiệu hóa hoặc xóa nó. Xem @doc(admin.accounts).
- **Người quản trị**: tất cả những ai vào được khu quản trị, và là nơi để cấp hoặc thu hồi quyền đó.

**Bản chạy** chứa cách phiên bản vận hành:

- **Cài đặt bản chạy**: những gì điều hành phiên bản, đổi được mà không cần động đến máy chủ. Xem @doc(admin.configuration).
- **Công cụ tìm kiếm**: phiên bản dùng công cụ tìm kiếm nào, nó có trả lời không, và mỗi chỉ mục chứa gì.
- **Thanh toán**: phiên bản có nhận được một khoản thanh toán qua Stripe hay không, và thanh toán đã mang lại gì. Một phiên bản tự lưu trữ không nhận thanh toán, nên màn hình không có gì để hiển thị ở đó.
- **Cờ tính năng**: các tính năng còn đang được xây dựng, bật cho mọi tài khoản hoặc cho một tài khoản. Xem @doc(admin.flags).
- **Nhật ký của người quản trị**: bản ghi mọi việc đã làm trong khu quản trị.

@doc(admin.other-areas) nói về những khu vực không có trang riêng.

## Các khu vực chỉ xuất hiện khi được bật

Hai khu vực không xuất hiện cho đến khi tính năng đứng sau chúng được bật. Cả hai đều tắt theo mặc định.

- **Yêu cầu hỗ trợ** xuất hiện dưới **Cần xử lý** khi mọi người được viết cho những người quản trị từ bên trong Monica. Bạn đọc từng yêu cầu ở đó và trả lời nó. Nó được bật bằng `MONICA_SUPPORT_ENABLED`.
- **Phản hồi về nhật ký thay đổi** xuất hiện khi phiên bản hiển thị Có gì mới. Nó chứa các bình luận và bình chọn mà mọi người để lại ở đó. Nó được bật bằng `MONICA_CHANGELOG_ENABLED`, hoặc từ **Cài đặt bản chạy**.

Khi một trong hai đang tắt, các màn hình của nó trả lời “không tìm thấy”, kể cả với một người quản trị. @doc(hosting.configuration) liệt kê cả hai thiết lập.

## Những gì một người quản trị không bao giờ làm được

Monica hứa với mọi người rằng những gì họ ghi lại về cuộc sống của mình vẫn là của họ. Khu quản trị được xây dựng quanh lời hứa đó.

- Đọc những gì nằm trong một kho. Bạn thấy một tài khoản là gì: ai ở trên đó, họ đăng nhập thế nào, nó chứa bao nhiêu kho và liên hệ, nó dùng bao nhiêu dung lượng lưu trữ. Bạn không bao giờ thấy một liên hệ, một ghi chú, một trường hay một tệp được giữ trong kho, và không màn hình nào liên kết tới chúng. Những gì đến được với bạn là những gì một người đã chọn gửi: nội dung và tệp của một yêu cầu hỗ trợ, và một báo cáo từ tác nhân, do tác nhân viết mà không có tên hay chi tiết nào từ kho.
- Đăng nhập dưới danh nghĩa người khác. Khu quản trị không có cách nào để hành động thay một người khác hoặc mở tài khoản của họ.
- Tự cấp quyền cho mình, hoặc tự lấy lại quyền của mình. Quyền đến từ một người quản trị khác hoặc từ dòng lệnh, và chỉ một người quản trị khác mới thu hồi được.
- Vô hiệu hóa hoặc xóa tài khoản của chính mình từ đây. Điều này giữ cho một người quản trị không vô tình tự khóa mình ở ngoài.
- Thay đổi bản ghi. Không có gì trong nhật ký của người quản trị có thể bị sửa hoặc xóa.

@doc(concepts.privacy) giải thích cùng ranh giới ấy từ phía những người dùng phiên bản của bạn.

## Ai vào được

Chỉ một người quản trị đăng nhập được. Với mọi người khác, mọi địa chỉ của khu quản trị trả lời “không tìm thấy”, như thể nó không tồn tại: một khách truy cập, một người có tài khoản thông thường, và một người quản trị có tài khoản đã bị vô hiệu hóa.

Một số thay đổi yêu cầu bạn xác nhận đúng là bạn trước, bằng mật khẩu, khóa truy cập hoặc một liên kết gửi qua thư, vì chúng ảnh hưởng đến mọi tài khoản: đổi một cài đặt của phiên bản, bật hoặc tắt một cờ tính năng cho mọi tài khoản, và dựng lại một chỉ mục tìm kiếm.

## Nhật ký của người quản trị

Mọi hành động được thực hiện trong khu quản trị đều được ghi vào **Nhật ký của người quản trị**, mới nhất ở trên cùng, cùng với ai đã làm và khi nào. Các mục được gom theo ngày. Bạn có thể thu hẹp bản ghi về một người quản trị, và trang của một tài khoản có một nút, **Xem ghi chép của tài khoản này**, thu hẹp nó về tài khoản đó.

Nhật ký ghi lại:

- duyệt hoặc từ chối một bản gửi lên chợ;
- vô hiệu hóa, bật lại hoặc xóa một tài khoản, và đổi giới hạn dung lượng lưu trữ hoặc quyền dùng vĩnh viễn của nó;
- cấp hoặc thu hồi quyền quản trị, kể cả từ dòng lệnh;
- đổi một cài đặt của phiên bản hoặc khôi phục nó, và đăng ký bot Telegram;
- bật hoặc tắt một cờ tính năng, cho một tài khoản hoặc cho mọi tài khoản;
- bắt đầu dựng lại một chỉ mục tìm kiếm, và đọc lại danh mục Stripe;
- trả lời một yêu cầu hỗ trợ, đổi trạng thái của nó, hoặc để lại một ghi chú trên nó;
- xem xét, ẩn hoặc trả lời một bình luận trên Có gì mới;
- đổi trạng thái của một báo cáo từ tác nhân, hoặc để lại một ghi chú trên nó.

Khi một tài khoản bị xóa, nhật ký giữ số tài khoản của nó và không giữ gì khác về việc nó thuộc về ai.

:::note
Các mục được ghi ở chế độ nền, bởi tiến trình xử lý hàng đợi. Nếu một hành động mới không xuất hiện trong nhật ký, hãy kiểm tra xem tiến trình đó có đang chạy không.
:::
