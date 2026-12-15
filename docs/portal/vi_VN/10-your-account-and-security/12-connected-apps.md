---
id: security.assistants
title: Quản lý các ứng dụng đã kết nối
description: Xem mọi ứng dụng bạn đã cho phép truy cập tài khoản, ứng dụng Monica trên điện thoại hay trợ lý AI, và ngắt kết nối những ứng dụng bạn không còn dùng.
slug: ung-dung-da-ket-noi
section: tai-khoan-va-bao-mat
last_updated: 2026-12-10
---

# Quản lý các ứng dụng đã kết nối

Một số ứng dụng truy cập tài khoản của bạn bằng cách yêu cầu bạn đăng nhập và chấp thuận, thay vì dùng khóa API: ứng dụng Monica trên điện thoại, hoặc một trợ lý AI như Claude hay ChatGPT. Mỗi lần chấp thuận là một kết nối. Ứng dụng hành động thay bạn cho đến khi nó đăng xuất, không được dùng trong 30 ngày, hoặc bạn ngắt kết nối nó.

Mọi ứng dụng đăng nhập theo cùng một cách. Monica mở trang đăng nhập của nó, bạn đăng nhập như vẫn làm, rồi Monica hỏi **Kết nối** theo sau là tên ứng dụng, cùng địa chỉ mà nó sẽ đưa bạn quay lại. Chỉ chọn **Cho phép** nếu chính bạn đã bắt đầu kết nối, vì một ứng dụng tự đặt tên cho mình. Monica hỏi điều này mỗi lần một ứng dụng kết nối, kể cả ứng dụng bạn đã cho phép trước đó.

Để kết nối ứng dụng trên điện thoại, xem @doc(security.mobile-app). [Hướng dẫn MCP](/docs/mcp) giải thích cách kết nối một trợ lý.

## Xem các ứng dụng đã kết nối

Mở phần thiết lập của bạn và chọn **Bảo mật và quyền truy cập**. Dưới **Những gì hành động thay bạn**, mở **Ứng dụng đã kết nối**. Nó liệt kê từng kết nối, mới nhất trước. Chẳng hạn điện thoại của bạn hiện là **Pixel 9**, theo sau là **Monica for mobile**, những gì nó được phép làm, thời điểm kết nối và thời điểm dùng lần cuối. Một trợ lý hiện dưới tên riêng của nó. Khi chưa có gì được kết nối, nó nói **Chưa có ứng dụng nào được kết nối**.

Mỗi lần đăng nhập là một kết nối riêng. Hai điện thoại là hai dòng, và một trợ lý bạn kết nối hai lần cũng là hai dòng. Ứng dụng dùng khóa API thì được liệt kê dưới **Khóa API**. Xem @doc(security.api-keys).

:::note
Một trợ lý bạn đã kết nối trước khi các kết nối được liệt kê sẽ hiện thành một dòng cho toàn bộ quyền truy cập của nó. Nó vẫn hoạt động, và ngắt kết nối nó là cắt toàn bộ quyền đó.
:::

## Ngắt kết nối một ứng dụng

Hãy làm việc này khi bạn làm mất điện thoại, bán nó, hoặc không còn dùng một trợ lý.

:::warning
Ứng dụng mất quyền truy cập ngay lập tức và phải hỏi lại bạn trước khi có thể quay lại.
:::

::::steps
:::step title="Bắt đầu"
Chọn **Ngắt kết nối** trên ứng dụng.
:::

:::step title="Xác nhận"
Monica cho biết ứng dụng mất quyền truy cập ngay lập tức và các kết nối khác của bạn giữ nguyên. Chọn **Ngắt kết nối**. Trước tiên Monica yêu cầu bạn xác nhận đúng là bạn.
:::
::::

Monica cho biết ứng dụng đã được ngắt kết nối. Các điện thoại khác, các trợ lý và các khóa API của bạn vẫn hoạt động. Đăng xuất từ trong ứng dụng cũng làm điều tương tự cho đúng kết nối đó.

## Khi một trợ lý báo có vấn đề

Khi một công cụ của Monica lỗi, thiếu hoặc làm một trợ lý hiểu sai, trợ lý có thể gửi một báo cáo cho những người quản trị Monica của bạn, để họ sửa công cụ đó. Nó được yêu cầu mô tả yêu cầu của bạn bằng lời của chính nó và bỏ qua tên, ngày tháng và các chi tiết khác từ kho của bạn. Báo cáo cho biết nó đến từ tài khoản nào.

Mỗi báo cáo xuất hiện trong nhật ký tài khoản của bạn, và lệnh gọi xuất hiện trong hoạt động tích hợp của bạn.

## Xem một ứng dụng hay một khóa đã làm gì

Mở phần thiết lập của bạn, chọn **Bảo mật và quyền truy cập**, mở **Ứng dụng đã kết nối**, rồi chọn **Xem hoạt động tích hợp**. Nó liệt kê mọi yêu cầu mà một khóa API, một ứng dụng đã kết nối hoặc một trợ lý đã gửi tới tài khoản của bạn, mới nhất trước, kể cả những gì nó chỉ đọc và những gì Monica từ chối. Chọn **Hoạt động** bên cạnh một khóa hoặc một ứng dụng để chỉ xem các yêu cầu của nó.

Mỗi yêu cầu cho biết khóa hay ứng dụng nào gửi nó, nó yêu cầu gì, nó kết thúc ra sao và mất bao lâu. Mở rộng nó để xem địa chỉ internet nó đến từ đâu và các thay đổi nó đã thực hiện, những thay đổi này cũng xuất hiện trong @doc(account.logs). Một ứng dụng hoặc khóa bạn đã gỡ vẫn giữ tên ở đây, được ghi **Không còn kết nối**.

Monica chỉ giữ định danh của các bản ghi mà một yêu cầu nêu tên, không bao giờ giữ những gì nó đã gửi hay nhận. Các yêu cầu bị xóa sau 90 ngày, hoặc khoảng thời gian mà bản chạy của bạn đặt.
