---
id: admin.moderation
title: Kiểm duyệt các bản gửi lên chợ
description: Đọc những gì ai đó đã gửi lên chợ, cho nó vào danh mục hoặc từ chối kèm lý do, và biết tác giả được báo những gì.
slug: kiem-duyet-ban-gui-len-cho
section: tu-chay-phien-ban-rieng
last_updated: 2026-12-05
---

# Kiểm duyệt các bản gửi lên chợ

Không gì đến được chợ của phiên bản bạn trước khi một người quản trị đọc nó. Trang này chỉ nơi các bản gửi chờ, cách chấp nhận hoặc từ chối một bản, và những gì tác giả nhận được.

*Dành cho người quản trị của một phiên bản.*

@doc(marketplace.overview, "Chợ") là danh mục công khai các mẫu và mục mà mọi người đã tạo và đưa ra cho tất cả những người còn lại trên phiên bản.

## Hiện giờ hàng đợi còn trống

Mọi người chưa thể gửi gì lên. Màn hình nơi ai đó chia sẻ một mẫu nói **Việc viết tin đăng chưa mở**, và không cài đặt nào của phiên bản mở nó sớm hơn. Cho đến khi việc đăng được xây dựng xong, **Duyệt chợ** hiển thị **Không có gì đang chờ**, và mọi thứ dưới đây mô tả những gì bạn sẽ làm khi các bản gửi bắt đầu đến.

Bản thân danh mục đang bị giữ lại bởi cờ tính năng `marketplace`. @doc(admin.flags) giải thích cách bật một cờ.

## Nơi các bản gửi chờ

Trong khu quản trị, chọn **Duyệt chợ**, dưới **Cần xử lý**. **Tổng quan** cũng cho biết có bao nhiêu bản gửi đang chờ, kèm một liên kết tên **Mở kiểm duyệt**.

Danh sách chứa mọi phiên bản đang chờ một quyết định, cũ nhất ở trên cùng. Mỗi tác giả gửi một phiên bản của một tin đăng, nên một tin đăng đã có trong danh mục sẽ quay lại đây mỗi khi tác giả của nó gửi một phiên bản mới. Một dòng nêu tên tin đăng, tác giả, danh mục, số phiên bản, ngày gửi và nó đã chờ bao lâu.

## Đọc một bản gửi

::::steps
:::step title="Mở bản gửi"
Chọn **Đọc nó** trên dòng của bản gửi. Phần đầu màn hình nhắc lại tác giả, danh mục, phiên bản và ngày gửi.
:::

:::step title="Đọc những gì tác giả nói"
**Tác giả nói gì** chứa **Tóm tắt** và **Mô tả** mà mọi người sẽ đọc trong danh mục. Khi tác giả có giải thích về một bản cập nhật, **Bản này có gì thay đổi** hiển thị nó.
:::

:::step title="Đọc những gì người ta sẽ cài"
**Những gì người ta sẽ cài** cho thấy cấu trúc mà phiên bản này sao chép vào một tài khoản, đúng như lúc nó được gửi. Nó được hiển thị dưới dạng văn bản có cấu trúc (JSON), không phải bản xem trước của mẫu. Hãy kiểm tra rằng nó khớp với mô tả và không có trường nào chứa thứ không nên công khai.
:::

:::step title="Quyết định"
**Quyết định của bạn** chứa hai lựa chọn được mô tả dưới đây.
:::
::::

:::warning
Một quyết định là cuối cùng. Khi một phiên bản đã được chấp nhận hoặc từ chối, màn hình chỉ nói ai đã quyết định, và khu quản trị không có cách nào đảo ngược nó.
:::

## Cho nó vào danh mục

Chọn **Cho nó vào danh mục**. Monica xác nhận bằng **Nó đã ở trong danh mục.**

- Phiên bản đó trở thành phiên bản mà mọi người cài từ danh mục, kể từ lúc ấy.
- Không ai đang giữ một phiên bản cũ hơn bị chuyển. Một bản sao mà ai đó đã cài vẫn giữ nguyên.
- Tác giả nhận một email có tiêu đề là tên của tin đăng theo sau là **đã có trên chợ**. Nó nêu phiên bản đã được duyệt và có một nút, **Xem nó trên chợ**.

## Từ chối nó

Viết lý do vào **Vì sao nó bị từ chối**, rồi chọn **Từ chối bản này**. Lý do là bắt buộc, và tác giả đọc nó từng chữ, nên hãy viết những gì họ cần sửa.

Chẳng hạn, Ross Geller gửi phiên bản 2 của một mẫu tên Đồng nghiệp bảo tàng, và một trường hỏi địa chỉ nhà mà phần mô tả không hề nhắc tới. Bạn có thể viết: “Trường Địa chỉ nhà không được nhắc tới trong phần mô tả. Hãy gỡ nó hoặc giải thích nó dùng để làm gì, rồi gửi một phiên bản mới.”

- Phiên bản đó vẫn ở ngoài danh mục.
- Khi một phiên bản cũ hơn của cùng tin đăng đã có trong danh mục, phiên bản cũ đó vẫn ở lại và mọi người vẫn tiếp tục cài nó.
- Tác giả nhận một email nói rằng phiên bản không được chấp nhận và hiển thị lý do của bạn. Nó cũng cho họ biết rằng không gì họ đã xây dựng bị đụng tới và không gì bị gỡ khỏi tài khoản của họ.

Tác giả đáp lại một lời từ chối bằng cách gửi một phiên bản mới, và nó quay về hàng đợi này.

## Những gì được giữ lại

Cả hai quyết định đều được ghi vào **Nhật ký của người quản trị**, kèm tên bạn, số phiên bản và tên của tin đăng. Tin đăng cũng giữ tên của người quản trị đã quyết định, đó là điều một người quản trị khác thấy khi mở một phiên bản đã được quyết định.

## Các bước tiếp theo

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
