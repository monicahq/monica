---
id: admin.accounts
title: Quản lý tài khoản
description: Tìm một tài khoản từ khu quản trị, đổi giới hạn dung lượng lưu trữ hoặc quyền dùng vĩnh viễn của nó, chặn chủ tài khoản đăng nhập, bật hoặc tắt một cờ tính năng cho nó, hoặc xóa nó vĩnh viễn.
slug: quan-ly-tai-khoan
section: tu-chay-phien-ban-rieng
last_updated: 2026-12-05
---

# Quản lý tài khoản

Từ khu quản trị, bạn có thể tìm bất kỳ tài khoản nào trên phiên bản của mình và tác động lên nó. Trang này đi qua từng việc bạn làm được, và điều nó thay đổi với người sở hữu tài khoản.

*Dành cho người quản trị của một phiên bản.*

Bạn thấy một tài khoản là gì, không bao giờ thấy những gì nằm trong các kho của nó. @doc(admin.overview) giải thích ranh giới đó. Mọi việc bạn làm ở đây đều được ghi vào nhật ký của người quản trị, dưới tên bạn.

## Tìm một tài khoản

Trong khu quản trị, chọn **Tài khoản**. Danh sách cho thấy mọi tài khoản, mới nhất ở trên cùng, mặc định 20 tài khoản một trang. Mỗi hàng nêu tên và địa chỉ của người đó, ngày họ tham gia, và “đã vô hiệu hóa” hoặc “đã xóa” khi có.

Gõ một phần địa chỉ hoặc tên vào **Địa chỉ hoặc tên**, rồi chọn **Tra cứu**. Bạn có thể thu hẹp danh sách thêm:

- **Trạng thái**: các tài khoản đăng nhập được, các tài khoản đã bị vô hiệu hóa, các tài khoản mà người đó đã bị xóa, hoặc các tài khoản không có ai.
- **Đã tham gia**: 7 ngày, 30 ngày hoặc 12 tháng gần đây.
- **Cờ tính năng**: các tài khoản mà một cờ tính năng nhất định được bật.
- **Quyền truy cập**: cách tài khoản nắm giữ sản phẩm đầy đủ. Bộ lọc này không có trên một phiên bản tự lưu trữ, vốn không tính tiền ai.

**Xóa** đưa cả danh sách trở lại. Chọn một tên để mở tài khoản.

## Đọc trang của tài khoản

**Tài khoản** cho thấy nó được tạo khi nào, nó chứa bao nhiêu kho và liên hệ, và nó chạy ở đâu. **Người đó** cho thấy tên, địa chỉ của họ và địa chỉ đó đã được xác nhận chưa, họ đăng nhập thế nào, xác thực hai yếu tố có bật không, và họ đăng nhập lần cuối khi nào.

Trên một phiên bản tính tiền người dùng, một bảng **Thanh toán** thêm vào những gì tài khoản trả tiền. Một phiên bản tự lưu trữ không hiển thị nó.

:::note
Một phiên bản chỉ được coi là tự lưu trữ khi `MONICA_SELF_HOSTED` được bật, và mặc định nó tắt. Cho đến khi bạn bật nó, phiên bản của bạn đo dung lượng lưu trữ và hiển thị các màn hình thanh toán. Xem @doc(hosting.configuration).
:::

Khi tài khoản là của chính bạn, một thông báo cho biết điều đó. Bạn có thể đổi giới hạn dung lượng lưu trữ và quyền dùng vĩnh viễn của chính mình, nhưng không thể vô hiệu hóa hay xóa chính mình từ đây.

## Đổi giới hạn dung lượng lưu trữ

Dưới **Giới hạn và quyền truy cập**, hàng **Bộ lưu trữ** cho thấy tài khoản đang chứa bao nhiêu, và giới hạn của nó nếu có.

::::steps
:::step title="Mở biểu mẫu"
Chọn **Đổi giới hạn**.
:::

:::step title="Gõ giới hạn"
Gõ giới hạn mới vào **Giới hạn tính bằng byte**. Để trống nếu không muốn giới hạn nào cả.
:::

:::step title="Lưu"
Chọn **Lưu giới hạn**.
:::
::::

Một giới hạn thấp hơn những gì tài khoản đang chứa không xóa gì cả. Nó từ chối lần tải lên kế tiếp cho đến khi tài khoản xuống dưới giới hạn. @doc(reference.limits) liệt kê các giới hạn mà một tài khoản bắt đầu với chúng.

Trên một phiên bản tự lưu trữ, không tài khoản nào bị đo. Hàng này ghi “không giới hạn”, và dù nút vẫn ở đó, con số bạn lưu không được áp dụng.

## Cấp hoặc thu hồi quyền dùng vĩnh viễn

Quyền dùng vĩnh viễn cho một tài khoản sản phẩm đầy đủ, không thanh toán và không hóa đơn, như thể giao dịch mua một lần đã được thực hiện.

Ở hàng **Quyền dùng vĩnh viễn**, chọn **Cấp quyền dùng vĩnh viễn**, rồi **Cấp quyền**. Nó có hiệu lực ngay lập tức.

Để lấy lại, chọn **Thu hồi quyền dùng vĩnh viễn**, rồi **Thu hồi nó**. Tài khoản quay về gói miễn phí. Nếu quyền này từng được mua, đơn hàng vẫn nằm trong bản ghi, được đánh dấu là đã hoàn tiền. Không có gì bị xóa.

Trên một phiên bản tự lưu trữ, các giới hạn của gói miễn phí không áp dụng với ai, nên các nút vẫn ở đó nhưng việc cấp quyền không thay đổi gì cho người đó.

## Vô hiệu hóa một tài khoản

Vô hiệu hóa ngăn một người dùng Monica mà không xóa gì. Hãy dùng nó khi bạn cần chặn ai đó ở ngoài và có thể muốn cho họ vào lại.

:::warning
Vô hiệu hóa chặn người đó ngay lập tức, trên mọi thiết bị và qua mọi khóa. Không có gì bị xóa, và bạn có thể hoàn tác bất cứ lúc nào.
:::

Dưới **Vô hiệu hóa tài khoản này**, chọn **Vô hiệu hóa tài khoản**, rồi **Vô hiệu hóa người này**. Từ lúc đó:

- Họ không đăng nhập được, dù bằng mật khẩu, một liên kết gửi qua thư, một khóa truy cập hay một nhà cung cấp như Google.
- Một phiên họ đang mở dừng lại ở lần nhấn kế tiếp của họ, và đưa họ về trang đăng nhập.
- @doc(security.api-keys, "Khóa API") của họ bị từ chối. Điều này gồm cả các thiết bị đồng bộ liên hệ qua CardDAV, vì chúng dùng một khóa API.
- @doc(security.assistants, "Các trợ lý đã kết nối") và @doc(security.mobile-app, "ứng dụng di động") của họ bị từ chối.

Các kho, liên hệ, khóa API và kết nối của họ đều vẫn ở nguyên chỗ. Không cái nào bị thu hồi.

Để hoàn tác, mở tài khoản, chọn **Bật lại tài khoản**, rồi **Bật lại người này**. Họ đăng nhập lại được, và các khóa cùng kết nối của họ hoạt động như trước.

## Bật hoặc tắt một cờ tính năng cho một tài khoản

Phần **Cờ tính năng** trên trang của tài khoản liệt kê mọi cờ kèm **Bật** hoặc **Tắt**. Một cờ được bật hoặc tắt ở đây chỉ áp dụng cho riêng tài khoản này, cho đến khi ai đó bật hoặc tắt nó cho mọi tài khoản. @doc(admin.flags) giải thích cờ tính năng dùng để làm gì.

## Xóa một tài khoản

Xóa gỡ tài khoản và mọi thứ trong đó: mọi kho, mọi liên hệ, mọi tệp nó đã lưu, mọi khóa API và mọi phiên. Trên một phiên bản tính tiền người dùng, một gói đăng ký đang chạy được dừng trước, và những ngày đã trả tiền không được hoàn lại.

Bạn xóa được bất kỳ tài khoản nào trừ tài khoản của chính mình. Để xóa tài khoản của bạn, xem @doc(account.delete).

:::warning
Xóa một tài khoản không thể hoàn tác. Không có gì khôi phục được sau đó, dù bởi bạn hay bởi người đó. Nếu bạn chỉ cần chặn ai đó ở ngoài, hãy vô hiệu hóa tài khoản thay vì xóa.
:::

::::steps
:::step title="Mở hộp xác nhận"
Ở cuối trang của tài khoản, dưới **Xóa tài khoản này**, chọn **Xóa tài khoản**.
:::

:::step title="Gõ địa chỉ"
Trong **Địa chỉ thư**, gõ địa chỉ của tài khoản đúng như hộp thoại hiển thị, chẳng hạn `rachel.green@fortunata.example`. Chữ hoa không quan trọng. Khi không có ai trên tài khoản, hộp thoại hỏi **Số tài khoản** thay vào đó.
:::

:::step title="Xác nhận"
Chọn **Xóa tài khoản**. Bạn được đưa về danh sách, kèm thông báo “Tài khoản đã được xóa.”
:::
::::

Nhật ký của người quản trị giữ số của tài khoản và không giữ gì khác về việc nó thuộc về ai. Nếu có gì trục trặc, chẳng hạn không liên lạc được với Stripe để dừng gói đăng ký, không có gì bị xóa và hộp thoại bảo bạn thử lại.
