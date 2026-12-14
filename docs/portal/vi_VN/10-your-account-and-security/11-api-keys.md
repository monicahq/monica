---
id: security.api-keys
title: Tạo khóa API
description: Tạo một khóa cho phép tập lệnh, trợ lý AI hoặc sổ địa chỉ trên điện thoại hành động thay bạn, và biết vì sao Monica chỉ hiện nó một lần.
slug: khoa-api
section: tai-khoan-va-bao-mat
last_updated: 2026-11-20
---

# Tạo khóa API

Khóa API cho phép một tập lệnh, một trợ lý AI hoặc ứng dụng liên hệ trên điện thoại hành động thay bạn, với đúng quyền truy cập bạn có. @doc(integrations.overview) giải thích bạn cần loại nào.

## Tạo một khóa

::::steps
:::step title="Mở phần thiết lập bảo mật"
Mở phần thiết lập của bạn, chọn **Bảo mật và quyền truy cập**, mở **Khóa API** dưới **Những gì hành động thay bạn**, và chọn **Tạo khóa**.

::screenshot{label="Phần Khóa API của thiết lập bảo mật, với nút Tạo khóa và chưa có khóa nào" src="1-settings.security.index.webp"}
:::

:::step title="Đặt tên cho nó"
Trong **Tên**, gõ một cái tên bạn vẫn nhận ra sau một năm, chẳng hạn `Sổ địa chỉ trên điện thoại` hoặc tên của tập lệnh.
:::

:::step title="Cho biết thứ gì sẽ dùng nó"
Trong **Cái gì sẽ dùng khóa này**, chọn **Tập lệnh cá nhân** hoặc **Trợ lý AI**. Việc này chỉ để phân biệt các khóa của bạn trong danh sách và trong nhật ký. Nó không thay đổi gì về những thứ khóa chạm tới được.
:::

:::step title="Quyết định về các trường nhạy cảm"
Hãy để tắt **Cho khóa này đọc giá trị của các trường được đánh dấu là nhạy cảm** trừ khi một thiết bị cần chúng. Sổ địa chỉ trên điện thoại có thể bị các ứng dụng khác trên đó đọc.
:::

:::step title="Tạo nó"
Chọn **Tạo khóa**. Trước tiên Monica yêu cầu bạn xác nhận đúng là bạn.
:::
::::

:::warning
Hãy chép khóa ngay bây giờ, bằng **Chép vào bộ nhớ tạm**. Đây là lần duy nhất Monica có thể hiện nó: nó chỉ giữ một phiên bản đã xáo trộn. Nếu bạn làm mất nó, hãy thu hồi và tạo khóa khác.
:::

Khóa không bao giờ tự hết hạn. Danh sách cho biết mỗi khóa được tạo và được dùng lần cuối khi nào.

## Dùng nó trên điện thoại

Mở **Ứng dụng liên hệ và lịch**, sau **Khóa API**, để xem địa chỉ. Trong ứng dụng liên hệ của điện thoại hoặc máy tính, hãy dùng địa chỉ đó, địa chỉ thư của bạn, và một khóa API làm mật khẩu. Mật khẩu tài khoản của bạn không dùng được ở đó. [CardDAV và CalDAV](/docs/carddav) hướng dẫn từng thiết bị.

Với tập lệnh, [tài liệu tham khảo API](/docs/api) giải thích cách gửi khóa.

## Thu hồi một khóa

Chọn **Thu hồi** trên khóa, rồi xác nhận. Mọi thứ còn đang dùng nó ngừng hoạt động ngay lập tức, và không thể khôi phục khóa.
