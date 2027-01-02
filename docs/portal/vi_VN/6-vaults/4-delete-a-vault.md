---
id: vaults.delete
title: Xóa một kho
description: Tìm hiểu việc xóa một kho gỡ bỏ những gì cùng với nó, cần kiểm tra gì trước, và các bước để xóa nó vĩnh viễn.
slug: xoa-mot-kho
section: kho
last_updated: 2027-01-01
---

# Xóa một kho

Gỡ bỏ một kho bạn không còn cần, cùng mọi thứ trong đó.

:::warning
Xóa một kho sẽ xóa mọi liên hệ và mọi hồ sơ trong đó, cùng mọi điều đã viết về họ. Không có gì trong Monica khôi phục được một kho, nên việc này không thể hoàn tác.
:::

## Những gì đi cùng kho

- **Mọi liên hệ trong đó**, cùng các mục, quan hệ, hoạt động và lời nhắc của họ. Các lời nhắc của họ dừng lại.
- **Mọi hồ sơ trong đó**, chẳng hạn thú cưng của bạn.
- **Mọi liên kết chia sẻ đến các liên hệ của nó.** Ai đang giữ một trong các liên kết đó sẽ không mở được nó nữa.

Các kho khác của bạn không bị ảnh hưởng, cũng như các mẫu, các loại quan hệ và loại hoạt động, hay cài đặt tài khoản của bạn.

## Trước khi xóa

Nếu bạn muốn giữ lại ai đó, bạn có thể lưu họ trước. Trên trang của họ, mở menu cạnh **Sửa liên hệ** và chọn **Xuất dưới dạng vCard**. Việc này lưu từng liên hệ một thành một tệp mà điện thoại hoặc sổ địa chỉ của bạn đọc được.

## Xóa kho

::::steps
:::step title="Mở thiết lập của kho"
Trong thanh bên của kho, chọn **Thiết lập kho**.
:::

:::step title="Bắt đầu việc xóa"
Trong **Xóa kho này**, chọn **Xóa kho này**.

::screenshot{label="Bảng Xóa kho này, cho biết mọi thứ được lưu trong kho sẽ bị xóa cùng nó và không có gì khôi phục được một kho" src="1-vaults.settings.index.webp"}
:::

:::step title="Đọc phần xác nhận"
Monica hỏi **Xóa “Công việc”?**, kèm tên kho của bạn, và cho biết có bao nhiêu liên hệ bị xóa cùng nó.
:::

:::step title="Xác nhận"
Chọn **Xóa kho**. Để dừng lại, chọn **Giữ lại**.
:::
::::

Monica báo **Đã xóa kho.** và đưa bạn đến kho mặc định, hoặc trở lại **Kho của bạn** nếu bạn đã bật danh sách kho.

## Nếu đó là kho mặc định của bạn

Khi kho bạn xóa là kho mặc định, một kho khác của bạn trở thành mặc định, và các bản ghi mới vào đó. Phần xác nhận cho biết điều này trước khi bạn chọn.

## Nếu nút bị mờ

Khi danh sách kho đang tắt, như với tài khoản mới, kho mặc định của bạn không thể bị xóa, vì đó là nơi Monica đưa bạn đến khi bạn đăng nhập. **Xóa kho này** bị mờ và cho biết như vậy. Hãy bật **Hiển thị danh sách kho** trong **Tùy chọn**, rồi xóa kho. @doc(account.preferences) giải thích thiết lập này.

## Nếu đó là kho duy nhất của bạn

Khi danh sách kho đã bật, bạn có thể xóa kho cuối cùng của mình. Phần xác nhận cảnh báo bạn rằng tài khoản sẽ không còn chứa gì. **Kho của bạn** ghi **Chưa có kho nào**, và **Tạo cái đầu tiên** bắt đầu một kho mới, kho này trở thành mặc định.

## Các bước tiếp theo

- @doc(vaults.create, "Tạo một kho") để bắt đầu lại.
- Đọc @doc(concepts.model) để biết các kho khớp với phần còn lại của Monica thế nào.
