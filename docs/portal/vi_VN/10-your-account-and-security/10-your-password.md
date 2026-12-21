---
id: security.password
title: Đổi, đặt hoặc xóa mật khẩu của bạn
description: Đổi mật khẩu khi bạn biết nó, đặt một mật khẩu nếu tài khoản chưa có, hoặc xóa nó và dựa vào các cách đăng nhập khác.
slug: mat-khau-cua-ban
section: tai-khoan-va-bao-mat
last_updated: 2026-12-20
---

# Đổi, đặt hoặc xóa mật khẩu của bạn

Mở phần thiết lập của bạn và chọn **Bảo mật và quyền truy cập**. Dưới **Đăng nhập**, mở **Mật khẩu**. Nó cho thấy điều áp dụng cho tài khoản của bạn: một biểu mẫu để đổi mật khẩu, một biểu mẫu để đặt mật khẩu, hoặc một cách để xóa nó. Mỗi thay đổi đều yêu cầu bạn xác nhận đúng là bạn trước, bằng mật khẩu, một khóa truy cập hoặc một liên kết Monica gửi qua thư, và sau đó Monica để yên cho bạn trong ba giờ theo mặc định.

Hãy chọn một mật khẩu bạn không dùng ở đâu khác. Mật khẩu dài tốt hơn mật khẩu phức tạp.

## Đổi mật khẩu

::::steps
:::step title="Nhập mật khẩu hiện tại"
Gõ nó vào **Mật khẩu hiện tại**.

::screenshot{label="Phần Mật khẩu của thiết lập bảo mật, với các ô mật khẩu hiện tại, mới và xác nhận, cùng nút Lưu" src="1-settings.security.index.webp"}
:::

:::step title="Nhập mật khẩu mới"
Gõ nó vào **Mật khẩu mới** và gõ lại vào **Xác nhận mật khẩu mới**. Mật khẩu cần ít nhất 12 ký tự, gồm chữ hoa, chữ thường, một chữ số và một ký hiệu, và không được là mật khẩu đã biết từ một vụ rò rỉ dữ liệu.
:::

:::step title="Lưu"
Chọn **Lưu**.
:::
::::

Monica nói **Đã đổi mật khẩu của bạn.** Bạn vẫn đăng nhập, và mật khẩu mới là thứ bạn gõ lần sau. Monica gửi thư cho bạn với chủ đề **Mật khẩu Monica của bạn đã được đổi**. **Đổi lần cuối** dưới biểu mẫu cho biết lần gần nhất bạn đổi nó.

Đổi mật khẩu đăng xuất bạn khỏi mọi trình duyệt khác mà bạn đã đăng nhập. Các ứng dụng đã kết nối và khóa API vẫn hoạt động.

Nếu bạn quên mật khẩu hiện tại, hãy làm theo @doc(signin.forgot-password).

## Đặt mật khẩu

Một tài khoản được tạo bằng dịch vụ bên ngoài hoặc khóa truy cập thì không có mật khẩu. Khi đó dòng **Mật khẩu** ghi **Chưa đặt**, và khi mở ra thì ghi **Tài khoản này không có mật khẩu.** Để thêm một mật khẩu, gõ nó vào **Mật khẩu mới** và **Xác nhận mật khẩu mới**, theo cùng các quy tắc, và chọn **Đặt mật khẩu**.

Monica nói **Đã đặt mật khẩu của bạn.** và gửi thư cho bạn với chủ đề **Đã đặt mật khẩu trên tài khoản Monica của bạn**.

## Xóa mật khẩu

Mật khẩu là thứ duy nhất người ta có thể lừa lấy của bạn. Nếu bạn đăng nhập bằng khóa truy cập, hoặc bằng dịch vụ bên ngoài, bạn có thể không cần đến nó.

::::steps
:::step title="Bắt đầu"
Chọn **Xóa mật khẩu**.
:::

:::step title="Xác nhận"
Đọc cảnh báo, rồi chọn **Xóa mật khẩu** lần nữa. Để dừng lại, chọn **Giữ mật khẩu của tôi**.
:::
::::

Monica nói **Đã bỏ mật khẩu của bạn.** và gửi thư cho bạn với chủ đề **Mật khẩu Monica của bạn đã bị bỏ**. Các khóa truy cập, dịch vụ đã kết nối và liên kết gửi tới địa chỉ thư của bạn vẫn đăng nhập được cho bạn. Bạn có thể đặt lại mật khẩu bất cứ lúc nào.

Lựa chọn này chỉ xuất hiện khi tài khoản của bạn có một cách vào khác. Nếu không, Monica từ chối, chẳng hạn: **Hãy thêm khóa truy cập trước. Xóa mật khẩu mà chưa có khóa thì chỉ còn lại liên kết gửi qua thư.**
