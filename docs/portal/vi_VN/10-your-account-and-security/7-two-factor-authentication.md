---
id: security.two-factor
title: Bật xác thực hai lớp
description: Thêm mã sáu chữ số từ ứng dụng xác thực vào bước đăng nhập, để riêng mật khẩu bị đánh cắp cũng không mở được tài khoản của bạn.
slug: xac-thuc-hai-lop
section: tai-khoan-va-bao-mat
last_updated: 2026-12-20
---

# Bật xác thực hai lớp

Mật khẩu có thể bị đoán, bị dùng lại hoặc bị đánh cắp. Khi bật xác thực hai lớp, Monica còn hỏi thêm một mã sáu chữ số từ một ứng dụng trên điện thoại của bạn, một mã đổi mỗi ba mươi giây và không thể lấy từ xa. Ai biết mật khẩu của bạn vẫn không đăng nhập được nếu không có điện thoại của bạn.

Bạn cần một ứng dụng xác thực trên điện thoại, ứng dụng nào cũng được. Một khóa bảo mật làm cùng việc đó mà không cần mã, như giải thích bên dưới.

## Bật nó

::::steps
:::step title="Mở phần thiết lập bảo mật"
Mở phần thiết lập của bạn và chọn **Bảo mật và quyền truy cập**. Dưới **Đăng nhập**, mở **Xác thực hai lớp**, và bên cạnh **Ứng dụng xác thực** chọn **Bật nó**. Trước tiên Monica yêu cầu bạn xác nhận đúng là bạn.

::screenshot{label="Phần Xác thực hai lớp của thiết lập bảo mật, với dòng Ứng dụng xác thực và nút Bật nó" src="1-settings.security.index.webp"}
:::

:::step title="Ghép ứng dụng của bạn"
Trong ứng dụng xác thực, thêm một tài khoản và hướng camera vào hình vuông mà Monica hiện ra. Nếu không có camera, hãy gõ khóa hiện dưới **Không có camera? Hãy gõ chuỗi này vào ứng dụng.**
:::

:::step title="Chứng minh nó hoạt động"
Gõ sáu chữ số mà ứng dụng hiện vào **Mã sáu chữ số**, rồi chọn **Bật nó**.
:::

:::step title="Lưu các mã phục hồi"
Monica hiện tám mã phục hồi. Hãy lưu chúng ngay: chúng chỉ được hiện một lần. @doc(security.recovery-codes) giải thích về chúng.
:::
::::

Tài khoản của bạn không thay đổi gì cho đến khi mã được chấp nhận, nên bạn không thể tự khóa mình ở ngoài tài khoản khi đang thiết lập. Nếu Monica nói **Mã đó không đúng**, hãy kiểm tra ứng dụng đang hiện mã hiện tại, rồi thử lại.

## Đăng nhập khi đã bật

Sau mật khẩu, một liên kết đăng nhập hoặc một dịch vụ bên ngoài, Monica hiện **Một bước nữa**. Gõ mã mà ứng dụng của bạn hiện vào **Mã sáu chữ số**, và chọn **Xác minh**.

Monica không hỏi mã sau một khóa truy cập, vì một khóa truy cập đã chứng minh cùng lúc rằng bạn đang giữ thiết bị và bạn mở khóa được nó.

Nếu bạn làm mất điện thoại, hãy gõ một trong các mã phục hồi vào cùng ô đó. Mỗi mã dùng được một lần.

## Dùng khóa bảo mật thay cho mã

Khóa bảo mật là thứ bạn chạm vào thay vì một mã bạn gõ: một khóa USB hoặc NFC nhỏ, hoặc đầu đọc vân tay hay khóa màn hình của máy tính hoặc điện thoại. Nó là bước thứ hai sau mật khẩu, giống hệt ứng dụng, và bạn có thể dùng cái này, cái kia, hoặc cả hai.

Trên **Bảo mật và quyền truy cập**, mở **Xác thực hai lớp**, và bên cạnh **Khóa bảo mật** chọn **Thêm một khóa bảo mật**, rồi làm theo những gì trình duyệt yêu cầu. Khóa đầu tiên bạn thêm sẽ bật xác thực hai lớp và cho bạn các mã phục hồi, giống như ứng dụng.

Khi bạn đăng nhập, **Một bước nữa** đưa ra **Dùng khóa bảo mật hoặc khóa truy cập**. Hãy chạm vào khóa, hoặc mở khóa thiết bị, khi trình duyệt yêu cầu.

Nếu bạn bỏ khóa cuối cùng và chưa ghép ứng dụng nào, xác thực hai lớp sẽ tắt và các mã phục hồi của bạn ngừng hoạt động.

Khóa bảo mật chỉ thêm một bước sau mật khẩu. Một khóa truy cập thì thay thế mật khẩu và tự đăng nhập cho bạn: @doc(security.passkeys) giải thích điều đó.

## Tắt nó

Trên **Bảo mật và quyền truy cập**, mở **Xác thực hai lớp**, chọn **Tắt nó**, rồi xác nhận.

:::warning
Tắt nó sẽ xóa việc ghép với ứng dụng và các mã phục hồi của bạn. Chỉ mật khẩu là đủ để đăng nhập trở lại, trừ khi bạn đã thêm một khóa bảo mật: Monica vẫn hỏi khóa đó, và các mã phục hồi của bạn vẫn dùng được. Muốn bật lại, bạn ghép lại ứng dụng từ đầu.
:::

Monica không gửi thư nào khi bạn bật hoặc tắt xác thực hai lớp.
