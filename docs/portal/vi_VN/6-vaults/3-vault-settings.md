---
id: vaults.settings
title: Đổi tên, màu, mẫu mặc định và các mục của kho
description: Đổi tên một kho, đổi màu và mô tả của nó, chọn mẫu mà các liên hệ mới trong đó bắt đầu từ đó, và chọn các mục nó hiển thị.
slug: doi-ten-mau-mau-mac-dinh-va-cac-muc-cua-kho
section: kho
last_updated: 2026-11-25
---

# Đổi tên, màu, mẫu mặc định và các mục của kho

Mỗi kho có thiết lập riêng: tên của nó, màu của nó, mẫu mà các liên hệ mới trong đó bắt đầu từ đó, và các mục nó hiển thị.

Các thiết lập này nằm ở thẻ **Chung**. Thẻ **Thùng rác** bên cạnh chứa những gì bạn đã xóa khỏi kho: @doc(vaults.trash) giải thích về nó.

Để mở chúng, vào kho và chọn **Thiết lập kho** trong thanh bên của nó.

::screenshot{label="Màn hình Thiết lập kho của kho Cá nhân, với Kho này tên là gì, Một liên hệ mới bắt đầu từ đâu, Kho này hiển thị gì và Xóa kho này" src="1-vaults.settings.index.webp"}

## Đổi tên hoặc đổi màu

::::steps
:::step title="Thay đổi các chi tiết"
Trong **Kho này tên là gì**, đổi **Tên**, **Mô tả** hoặc **Màu**.
:::

:::step title="Lưu"
Chọn **Lưu thay đổi** dưới bảng đó.
:::
::::

Monica báo **Đã lưu kho.** Tên và màu mới xuất hiện ngay trong bộ chuyển kho và trong **Kho của bạn**. Không có gì bên trong kho thay đổi.

## Chọn mẫu mà một liên hệ mới bắt đầu từ đó

Một mẫu quyết định trang của một liên hệ có những thẻ, mục và trường nào. Mỗi kho có một mẫu mặc định cho các liên hệ mới, và **Thêm một người** dùng nó trừ khi bạn chọn mẫu khác trên biểu mẫu. @doc(concepts.model) giải thích về các mẫu.

::::steps
:::step title="Chọn mẫu"
Trong **Một liên hệ mới bắt đầu từ đâu**, mở **Mẫu mặc định**. Danh sách nhóm các phiên bản đã công bố của từng mẫu liên hệ của bạn, và đánh dấu phiên bản mới nhất là **(mới nhất)**.
:::

:::step title="Lưu"
Chọn **Lưu thay đổi** dưới bảng đó.
:::
::::

Monica báo **Đã lưu mẫu.** Chỉ những liên hệ bạn thêm từ giờ trở đi mới bắt đầu từ nó: các liên hệ đã có trong kho giữ mẫu mà chúng đã được viết theo. Để chuyển một liên hệ sang phiên bản khác, xem @doc(contacts.edit).

Chỉ các phiên bản đã công bố mới xuất hiện trong danh sách. Một bản nháp bạn đang làm dở sẽ không được đưa ra cho đến khi bạn công bố nó.

Nếu bạn xóa một mẫu mà một kho đang dùng làm mặc định, kho đó sẽ không còn mẫu mặc định. Khi đó biểu mẫu cho một liên hệ mới ghi **Kho này không có mẫu nào để liên hệ mới bắt đầu từ đó.** cho đến khi bạn chọn một mẫu mặc định khác ở đây.

## Chọn các mục mà kho hiển thị

Thanh bên của một kho có ba mục bên dưới **Trang tổng quan**, **Lời nhắc** và **Thiết lập kho**:

| Mục | Nó chứa gì |
| --- | --- |
| **Người** | Các liên hệ của kho, những loại bản ghi bạn tự đặt ra, và các nhóm của nó |
| **Đồ vật** | Các tài sản của kho. Nó chỉ xuất hiện khi tài khoản của bạn có một loại tài sản |
| **Kiến thức** | Các ghi chú và danh sách của kho |

Nếu bạn không bao giờ dùng một trong số chúng trong kho này, bạn có thể ẩn nó.

::::steps
:::step title="Gạt các công tắc"
Trong **Kho này hiển thị gì**, tắt từng mục bạn không dùng. Chữ bên cạnh mỗi công tắc ghi **Đang hiển thị** hoặc **Đang ẩn**.
:::

:::step title="Lưu"
Chọn **Lưu thay đổi** dưới bảng đó.
:::
::::

Monica báo **Đã lưu kho.** Các mục bị ẩn rời khỏi thanh bên của kho này, và mục **Người** bị ẩn cũng rời khỏi tìm kiếm: những người của kho này không được tìm thấy từ tìm kiếm của nó, cũng như khi bạn tìm trong mọi kho. Thanh bên của các kho khác của bạn không bị ảnh hưởng.

Ẩn một mục không xóa gì, và không bao giờ là cách để giữ điều gì đó riêng tư:

- Một liên hệ, một tài sản hoặc một ghi chú vẫn mở được từ một liên kết, một lời nhắc hoặc một dấu trang.
- API và các trợ lý bạn kết nối vẫn đọc và thay đổi mọi thứ trong mục đó.
- Bật công tắc trở lại và lưu sẽ đưa mục đó về như cũ.

## Các bước tiếp theo

- @doc(vaults.delete, "Xóa một kho") mà bạn không còn cần.
- @doc(contacts.add, "Thêm một người") với mẫu mặc định mới.
