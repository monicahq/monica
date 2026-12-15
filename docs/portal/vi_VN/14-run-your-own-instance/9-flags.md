---
id: admin.flags
title: Bật và tắt cờ tính năng
description: Tìm hiểu cờ tính năng là gì, và bật hoặc tắt một cờ cho mọi tài khoản hoặc cho một tài khoản, từ khu quản trị hoặc từ dòng lệnh.
slug: co-tinh-nang
section: tu-chay-phien-ban-rieng
last_updated: 2026-12-05
---

# Bật và tắt cờ tính năng

Một cờ tính năng giữ một tính năng còn đang được xây dựng khuất tầm mắt cho đến khi bạn bật nó. Trang này giải thích cờ tính năng là gì, và cách bật hoặc tắt một cờ cho mọi người hoặc cho một tài khoản.

*Dành cho người quản trị của một phiên bản.*

## Cờ tính năng là gì

Một số phần của Monica được phát hành trước khi hoàn thiện. Mỗi phần nằm sau một cờ tính năng, và một cờ tắt cho đến khi người quản trị bật nó. Bạn có thể thử một tính năng trên tài khoản của chính mình trước, rồi trao nó cho mọi người khi bạn đã tin tưởng.

:::note
Trên một phiên bản mới, mọi cờ trừ `mcp-server` đều tắt với mọi tài khoản. Các tính năng đứng sau những cờ còn lại không có với mọi người trên phiên bản của bạn cho đến khi bạn bật chúng.
:::

Một cờ tính năng chỉ nói về mức độ sẵn sàng và không gì khác. Nó không bao giờ phụ thuộc vào một gói, và nó hoạt động như nhau trên một phiên bản tự lưu trữ cũng như ở mọi nơi khác.

Cờ tính năng chỉ tạm thời. Khi một tính năng hoàn thiện, một phiên bản Monica mới trao nó cho mọi người và cờ của nó biến mất. Vì vậy danh sách thay đổi từ phiên bản này sang phiên bản khác, và nó có thể trống. Tại thời điểm viết, nó chứa những tên như `groups`, `carddav` và `vcard-export`. Chỉ nên xem chúng là ví dụ.

## Mọi người thấy gì khi một cờ tắt

Người có cờ tắt không thấy gì của tính năng đó: không mục menu, không nút, không trang. Monica không hiển thị nó ở dạng mờ.

Tắt một cờ không xóa gì. Mọi thứ người ta đã tạo bằng tính năng được giữ lại, và nó trở lại khi cờ được bật lại.

## Mở màn hình Cờ tính năng

Chọn **Khu quản trị** trên thanh trên cùng, rồi **Cờ tính năng**, dưới **Bản chạy** ở thanh bên.

Màn hình liệt kê mọi cờ theo tên. Dưới tên, một dòng như “Bật cho 3 trong 12 tài khoản” cho biết có bao nhiêu tài khoản có nó. Một huy hiệu ghi **Bật cho mọi tài khoản** hoặc **Tắt cho mọi tài khoản**. Nếu màn hình ghi **Chưa khai báo cờ tính năng nào**, mọi tính năng của phiên bản bạn đã sẵn có cho mọi người.

## Bật một cờ cho mọi tài khoản

::::steps
:::step title="Chọn cờ"
Cạnh cờ, chọn **Kích hoạt cho mọi tài khoản**.
:::

:::step title="Đọc xem nó làm gì"
Một thẻ nói điều sắp xảy ra. Chọn **Kích hoạt nó**.
:::

:::step title="Xác nhận đúng là bạn"
Đưa mật khẩu của bạn, dùng một khóa truy cập nếu có, hoặc chọn **Gửi cho tôi liên kết xác nhận**. Bạn không bị hỏi lại trong một lúc.
:::
::::

Tính năng xuất hiện với mọi tài khoản từ trang kế tiếp mà mỗi người mở. Các tài khoản tạo sau cũng có nó.

Để lấy lại, chọn **Vô hiệu hóa cho mọi tài khoản**, rồi **Vô hiệu hóa nó**.

:::warning
Vô hiệu hóa một cờ cho mọi tài khoản gỡ tính năng khỏi mọi người cùng một lúc, từ trang kế tiếp họ mở. Dữ liệu của họ được giữ lại, nhưng họ không truy cập được cho đến khi cờ được bật lại.
:::

## Bật một cờ cho một tài khoản

Giả sử Rachel Green đã xin thử một tính năng trước mọi người.

Mở **Tài khoản** ở thanh bên và chọn tài khoản của cô ấy (xem @doc(admin.accounts)). Trong phần **Cờ tính năng**, mỗi cờ hiện **Bật** hoặc **Tắt** cho tài khoản này. Chọn **Bật** hoặc **Tắt**. Thay đổi có hiệu lực ngay, và thao tác này không đòi mật khẩu.

Liên kết **Cờ tính năng cho mọi tài khoản** trong phần đó đưa bạn về màn hình chính.

## Lần bật hoặc tắt gần nhất có hiệu lực

Một cờ được bật hoặc tắt cho một tài khoản chỉ áp dụng cho riêng tài khoản đó, cho đến khi ai đó bật hoặc tắt cờ cho mọi tài khoản. Bật hoặc tắt cho mọi tài khoản thay thế mọi lựa chọn đã làm cho từng tài khoản, theo cả hai chiều.

Chẳng hạn, bạn bật `groups` cho Rachel, rồi tắt cho mọi tài khoản. Rachel cũng mất nó. Bật lại cho cô ấy thì chỉ mình cô ấy có.

## Từ dòng lệnh

Hai lệnh làm việc tương tự từ một terminal trên máy chủ. Chúng không đòi mật khẩu.

`monica:list-flags` cho thấy mọi cờ, cờ đó có bật cho mọi tài khoản không, và có bao nhiêu tài khoản có nó:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

Một phiên bản thật liệt kê nhiều cờ hơn ví dụ rút gọn này. Nếu không có cờ nào, lệnh trả lời `No flag is declared.`

`monica:switch-flag` nhận tên của cờ, rồi `on` hoặc `off`, rồi đúng một trong hai tùy chọn: `--email=` với địa chỉ của người có tài khoản bạn muốn nói tới, hoặc `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

Lệnh từ chối một cờ không tồn tại, một địa chỉ không ai dùng trên phiên bản, một trạng thái không phải `on` hay `off`, và một lệnh gọi có cả hai tùy chọn hoặc không có tùy chọn nào. Địa chỉ được so khớp bất kể chữ hoa.

## Công tắc máy chủ MCP

Có một cờ khác biệt: `mcp-server`. Nó không chờ được hoàn thiện. Nó bật từ đầu và ở lại trong danh sách vĩnh viễn. Đó là cách của bạn để thu hồi máy chủ MCP, thứ cho phép trợ lý AI truy cập một tài khoản (xem @doc(security.assistants)), khỏi một tài khoản hoặc khỏi mọi người.

Khi nó tắt với một tài khoản, các trợ lý không còn truy cập được tài khoản đó, không thể kết nối thêm trợ lý mới, và các trang về máy chủ MCP biến mất. Các trợ lý đã kết nối được giữ lại, và người đó đọc được trong phần thiết lập bảo mật của mình rằng máy chủ MCP hiện không khả dụng.

## Những gì được ghi lại

Mỗi lần bật tắt được ghi vào **Nhật ký của người quản trị**, kèm tên của cờ và, với một tài khoản đơn lẻ, tên của người đó. Một lần bật tắt thực hiện từ dòng lệnh cũng được ghi ở đó.

## Các bước tiếp theo

- @doc(admin.accounts) để mở một tài khoản và xem các cờ của nó.
- @doc(admin.configuration) cho những thiết lập không phải cờ tính năng.
- @doc(admin.overview) cho phần còn lại của khu quản trị.
