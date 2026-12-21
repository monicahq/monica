---
id: admin.configuration
title: Đổi cài đặt phiên bản từ khu quản trị
description: Đổi một thiết lập của phiên bản từ khu quản trị, khôi phục nó về giá trị của bản triển khai, đọc các cảnh báo, và đăng ký bot Telegram.
slug: doi-cai-dat-phien-ban
section: tu-chay-phien-ban-rieng
last_updated: 2026-12-20
---

# Đổi cài đặt phiên bản từ khu quản trị

Màn hình **Cài đặt bản chạy** cho phép bạn đổi cách phiên bản vận hành mà không cần terminal và không cần khởi động lại. Trang này chỉ cách đổi một thiết lập, cách khôi phục nó, và những gì màn hình cho bạn biết trong lúc đó.

*Dành cho người quản trị của một phiên bản.*

Mọi thiết lập trên màn hình này cũng có một biến môi trường. @doc(hosting.configuration) liệt kê tất cả, cùng giá trị mặc định. Hãy dùng màn hình khi bạn muốn một thay đổi ngay bây giờ, và dùng môi trường khi bạn muốn nó được ghi lại cùng phần còn lại của bản triển khai.

## Mở màn hình

Chọn **Khu quản trị** trên thanh trên cùng, rồi **Cài đặt bản chạy**, dưới **Bản chạy** ở thanh bên. Nếu bạn không thấy **Khu quản trị**, nghĩa là bạn chưa phải người quản trị: xem @doc(admin.first-administrator).

Các thiết lập được xếp thành nhóm: **Máy chủ này**, **Tài khoản**, **Đăng nhập**, **Đăng nhập bằng nhà cung cấp bên ngoài**, **Lời nhắc và thông báo**, **Các tệp**, **API**, **Có gì mới** và **Dịch vụ gửi đi**. Dưới chúng là bảng **Bot Telegram** và, khi có gì trong đó, **Không còn dùng**.

## Mỗi thiết lập cho thấy gì

Mỗi thiết lập là một dòng, với một câu nói nó quyết định điều gì và một trường chứa giá trị mà phiên bản của bạn đang tuân theo. Bên cạnh chúng:

- **Biến môi trường**: tên của biến cung cấp giá trị khi chưa ai đổi nó ở đây, chẳng hạn `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Khôi phục**: nút này chỉ có khi giá trị đã được đổi trên màn hình này. Một thiết lập không có nút vẫn chạy theo giá trị của bản triển khai.
- Một câu như “Máy chủ này được triển khai với 5. Giá trị đó không còn hiệu lực.”, khi giá trị được lưu ở đây khác với giá trị trong môi trường.

## Đổi một thiết lập

Giả sử các liên kết đăng nhập hết hạn quá nhanh với những người trên phiên bản của bạn. Mặc định một liên kết dùng được trong 5 phút, và bạn muốn 15.

::::steps
:::step title="Tìm thiết lập"
Dưới **Đăng nhập**, tìm “Một liên kết đăng nhập còn dùng được bao lâu.”
:::

:::step title="Gõ giá trị mới"
Thay giá trị bằng `15`, rồi chọn **Lưu**. Một thiết lập bật hoặc tắt đưa ra **Đồng ý** và **Không** thay cho một trường.
:::

:::step title="Xác nhận đúng là bạn"
Một thẻ tên **Xác nhận đúng là bạn** hỏi mật khẩu của bạn. Bạn cũng có thể dùng một khóa truy cập nếu có, hoặc chọn **Gửi cho tôi liên kết xác nhận** để nhận một liên kết qua thư. Khi bạn đã xác nhận, Monica lưu thiết lập. Bạn không bị hỏi lại trong một lúc.
:::
::::

Thay đổi áp dụng cho mọi tài khoản. Nó có hiệu lực từ trang kế tiếp mà bất kỳ ai mở, và công việc chạy nền nhận nó trong khoảng một phút. Công việc đang chạy sẽ kết thúc theo giá trị cũ.

Monica từ chối một giá trị vô lý, và nói lý do dưới trường. Một con số phải là số nguyên từ 1 trở lên. Kích thước trang mặc định của API không được lớn hơn trang lớn nhất của nó, và giới hạn dung lượng miễn phí không được lớn hơn giới hạn trả phí.

## Khôi phục một thiết lập

Một giá trị được lưu ở đây được ưu tiên hơn biến môi trường chừng nào nó còn được lưu. Sửa môi trường không có tác dụng với thiết lập đó cho đến khi bạn gỡ giá trị đã lưu.

Để gỡ nó, chọn **Khôi phục**, rồi **Khôi phục**, và xác nhận đúng là bạn. Phiên bản quay về giá trị mà bản triển khai của nó cung cấp, và nút **Khôi phục** biến mất.

## Khóa bí mật

Một khóa bí mật, chẳng hạn mật khẩu của máy chủ thư của bạn, không bao giờ được hiển thị lại. Trường vẫn để trống, và màn hình chỉ nói “Đã đặt một khoá bí mật. Nó không bao giờ được hiển thị lại.” hoặc “Chưa đặt khoá bí mật nào.”

Để thay một khóa bí mật, hãy gõ khóa mới, chẳng hạn `your-new-secret`, và lưu. Lưu một trường trống giữ nguyên khóa bí mật. Để bỏ một khóa bí mật được lưu ở đây, chọn **Xóa**, rồi **Xoá**. Nếu môi trường cung cấp một khóa bí mật, phiên bản lại dùng khóa đó.

## Các thiết lập bạn không đổi được ở đây

Một thiết lập bạn không đổi được vẫn nằm trên màn hình, kèm lý do bên dưới:

- “Do bản triển khai của máy chủ này quyết định.” Thiết lập mô tả chính bản triển khai. Phiên bản có tự lưu trữ hay không là thiết lập duy nhất thuộc loại này, và chỉ môi trường quyết định nó.
- “Không dùng được trên máy chủ này, vì gói của nó chưa được cài.” Thiết lập thuộc về thứ cần một gói tùy chọn: Telegram, tin nhắn văn bản, hoặc một trong các nhà cung cấp đăng nhập bên ngoài. Hãy cài gói trước.

## Cảnh báo trước một thay đổi rủi ro

Một vài thay đổi lấy đi một thứ gì đó. Với chúng, lần nhấn đầu tiên vào **Lưu** hiện một cảnh báo, và bạn chọn **Lưu** lần nữa để tiếp tục.

| Thay đổi | Điều xảy ra |
| --- | --- |
| Tắt liên kết đăng nhập | Các liên kết đã gửi qua thư ngừng hoạt động, và ai đang giữ một liên kết cần một cách khác để vào. |
| Mở đăng ký | Bất kỳ ai tới được phiên bản đều tạo được tài khoản cho đến khi bạn đóng lại. |
| Tắt nhận xét | Không ai còn chia sẻ hoặc sửa được nhận xét nữa. |
| Giữ thông báo trong ít tháng hơn | Các thông báo cũ hơn bị gỡ ở lần dọn dẹp kế tiếp, vĩnh viễn. |
| Giữ các tệp không còn gắn trong ít ngày hơn | Các tệp đã tách ra lâu hơn thế có thể bị gỡ, và việc khôi phục một bản ghi không đưa chúng trở lại nữa. |
| Thay token hoặc khóa bí mật của bot Telegram | Telegram ngừng liên lạc với phiên bản cho đến khi bạn đăng ký lại bot. |

Cảnh báo về Telegram chỉ hiện khi bot đã được đăng ký và còn cập nhật.

## Bảng bot Telegram

Mọi người kết nối Telegram bằng cách trò chuyện với một bot, và Telegram chỉ chuyển những gì họ nói khi nó biết địa chỉ của phiên bản bạn. Bảng **Bot Telegram** báo cho Telegram địa chỉ đó.

Bảng cho biết bot đã được đăng ký chưa và từ khi nào, cùng **Địa chỉ đã báo cho Telegram**. Nếu có gì thay đổi kể từ lần đăng ký (địa chỉ của phiên bản, token của bot hoặc khóa bí mật), nó nói rằng việc đăng ký đã cũ và yêu cầu bạn đăng ký lại.

:::note
Telegram cần gói `laravel-notification-channels/telegram`, mà image Docker không kèm theo. Nếu thiếu nó, ba thiết lập Telegram chỉ đọc được và các nút của bảng không làm gì.
:::

1. Dưới **Dịch vụ gửi đi**, lưu token của bot của bạn.
2. Chọn **Tạo khoá bí mật**. Monica lưu một khóa bí mật ngẫu nhiên mới, để Telegram chứng minh các lệnh gọi của nó. Bạn không bao giờ thấy nó. Nếu một lần đăng ký dựa vào khóa bí mật hiện tại, một cảnh báo yêu cầu bạn chọn **Tạo khoá bí mật** lần thứ hai.
3. Chọn **Đăng ký với Telegram** và xác nhận đúng là bạn.

Khi **Đăng ký với Telegram** không dùng được, bảng nói còn thiếu gì: “Hãy đặt mã của bot trước.”, “Hãy đặt khoá bí mật trước.”, hoặc rằng Telegram chỉ gọi tới một địa chỉ HTTPS mà nó truy cập được từ internet. Nếu địa chỉ của bot đang trống, việc đăng ký điền nó từ những gì Telegram báo lại.

**Kiểm tra với Telegram** không thay đổi gì và chỉ cần token. Nó cho bạn biết Telegram hiện gửi tin nhắn tới đâu (tới phiên bản này, một nơi khác, hay không đâu cả) và lần chuyển gần nhất có thất bại không. Nó không xác nhận được khóa bí mật, vì Telegram không nói nó đang giữ khóa nào.

## Các giá trị không còn dùng

Khi một phiên bản Monica mới hơn bỏ một thiết lập, giá trị bạn đã lưu cho nó vẫn được lưu, và không còn gì đọc nó nữa. Monica giữ nó và liệt kê nó dưới **Không còn dùng** theo tên, để một lần nâng cấp không bao giờ lặng lẽ gỡ đi một quyết định của bạn.

Để dọn màn hình, chọn **Bỏ**, rồi **Bỏ nó**, và xác nhận đúng là bạn. Việc này không thay đổi gì về cách phiên bản vận hành.

## Những gì được ghi lại

Mọi thay đổi, mọi giá trị được khôi phục, mọi giá trị được gỡ và mọi lần đăng ký bot đều được ghi vào **Nhật ký của người quản trị**. Với một khóa bí mật, nhật ký nói rằng nó đã đổi và không bao giờ nói nó chứa gì.

## Các bước tiếp theo

- @doc(hosting.configuration) cho mọi thiết lập và giá trị mặc định của chúng.
- @doc(admin.flags) để phát hành một tính năng còn đang được xây dựng.
- @doc(admin.overview) cho phần còn lại của khu quản trị.
