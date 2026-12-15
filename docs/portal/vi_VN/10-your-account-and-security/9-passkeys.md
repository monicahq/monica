---
id: security.passkeys
title: Thêm và xóa khóa truy cập
description: Thêm một khóa truy cập vào tài khoản, đặt cho nó một cái tên bạn nhận ra, và xóa nó khi bạn không còn dùng thiết bị đó.
slug: khoa-truy-cap
section: tai-khoan-va-bao-mat
last_updated: 2026-11-01
---

# Thêm và xóa khóa truy cập

Khóa truy cập được giữ trên điện thoại, máy tính hoặc khóa bảo mật của bạn, và được mở bằng vân tay, khuôn mặt hoặc mã PIN của thiết bị. Không có gì để gõ, nên không có gì để bị lừa lấy mất. Khi đã thêm một khóa, bạn có thể @doc(signin.passkey, "đăng nhập bằng nó").

Khóa truy cập cần một kết nối an toàn, tức địa chỉ bắt đầu bằng `https`. Nếu không có, dòng **Khóa truy cập** trong thiết lập bảo mật của bạn ghi **Không khả dụng**, và khi mở ra thì nêu lý do và không đưa ra gì khác.

## Thêm một khóa truy cập

::::steps
:::step title="Mở phần thiết lập bảo mật"
Mở phần thiết lập của bạn và chọn **Bảo mật và quyền truy cập**.
:::

:::step title="Thêm nó"
Mở **Khóa truy cập**, dưới **Đăng nhập**, và chọn **Thêm một khóa truy cập**. Trước tiên Monica yêu cầu bạn xác nhận đúng là bạn.
:::

:::step title="Xác nhận trên thiết bị của bạn"
Trình duyệt hoặc thiết bị yêu cầu bạn tạo khóa truy cập, bằng vân tay, khuôn mặt hoặc khóa của nó.
:::
::::

Khóa truy cập được liệt kê cùng tên thiết bị chứa nó, và thời điểm nó được thêm và được dùng lần cuối. Monica gửi thư cho bạn với chủ đề **Đã thêm một khóa truy cập vào tài khoản Monica của bạn**.

Nếu bạn đóng hộp thoại của thiết bị, Monica nói **Không có khóa truy cập nào được thêm. Hộp thoại đã bị bỏ qua.** Nếu thiết bị này đã có một khóa, Monica nói **Thiết bị này đã có một khóa truy cập ở đây.**

## Đổi tên một khóa truy cập

Chọn **Đổi tên** trên khóa truy cập, gõ một cái tên bạn sẽ nhận ra, chẳng hạn `Máy tính ở cơ quan`, và chọn **Lưu**.

## Xóa một khóa truy cập

Chọn **Bỏ** trên khóa truy cập, rồi chọn **Bỏ** lần nữa để xác nhận. Thiết bị đó không còn đăng nhập cho bạn. Monica gửi thư cho bạn với chủ đề **Đã xóa một khóa truy cập khỏi tài khoản Monica của bạn**.

:::warning
Nếu đó là khóa truy cập cuối cùng và tài khoản của bạn không có mật khẩu, một liên kết gửi tới địa chỉ thư của bạn trở thành cách đăng nhập duy nhất. Monica cảnh báo bạn trước khi xóa. Hãy đặt mật khẩu trước, như @doc(security.password) hướng dẫn, nếu bạn muốn có một cách vào khác.
:::

## Chỉ đăng nhập bằng khóa truy cập

Với một khóa truy cập trên thiết bị bạn giữ, bạn có thể bỏ hẳn mật khẩu, để không còn gì để bị lừa lấy mất. Xem @doc(security.password).
