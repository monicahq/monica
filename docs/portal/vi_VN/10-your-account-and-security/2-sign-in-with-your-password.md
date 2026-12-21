---
id: signin.password
title: Đăng nhập bằng mật khẩu
description: Đăng nhập bằng địa chỉ thư và mật khẩu, chọn có ở lại trong phiên đăng nhập hay không, và hiểu Monica nói gì khi từ chối.
slug: dang-nhap-bang-mat-khau
section: tai-khoan-va-bao-mat
last_updated: 2026-12-20
---

# Đăng nhập bằng mật khẩu

Đăng nhập bằng địa chỉ thư và mật khẩu bạn đã chọn khi tạo tài khoản.

::::steps
:::step title="Mở màn hình đăng nhập"
Vào Monica của bạn, chẳng hạn monicahq.com. Màn hình **Chào bạn trở lại** sẽ mở ra.

::screenshot{label="Biểu mẫu đăng nhập, với Địa chỉ thư, Mật khẩu, Ghi nhớ tôi trong 30 ngày, Quên mật khẩu? và Tiếp Tục" src="1-auth.login.new.webp"}
:::

:::step title="Nhập thông tin của bạn"
Gõ **Địa chỉ thư** và **Mật khẩu** của bạn.
:::

:::step title="Chọn có ở lại trong phiên đăng nhập hay không"
**Ghi nhớ tôi trong … ngày** được đánh dấu sẵn. Ô này cho biết số ngày Monica của bạn giữ bạn ở trạng thái đã đăng nhập, là 400 trừ khi người vận hành chọn số khác. Hãy để nguyên dấu trên máy tính chỉ mình bạn dùng, và bỏ dấu trên máy dùng chung hoặc máy công cộng.
:::

:::step title="Tiếp tục"
Chọn **Tiếp Tục**. Nếu bạn đã bật xác thực hai lớp, tiếp theo Monica sẽ hỏi một mã, như @doc(security.two-factor) giải thích.
:::
::::

## Khi Monica từ chối

Monica nói **Những thông tin này không khớp với dữ liệu của chúng tôi.** Nó nói đúng câu này dù địa chỉ lạ, mật khẩu sai, hay tài khoản không dùng được. Việc này có chủ ý: một thông báo khác sẽ cho người lạ biết những địa chỉ nào có tài khoản.

Mỗi lần có người nhập sai mật khẩu của một tài khoản có thật, Monica gửi thư cho chủ tài khoản với chủ đề **Lần đăng nhập thất bại vào tài khoản Monica của bạn**. Nếu đó là bạn, bạn có thể bỏ qua. Nếu không, xem @doc(security.suspicious-activity).

Sau năm lần thất bại từ cùng một nơi với cùng một địa chỉ, Monica tạm ngừng nhận lần thử và nói **Quá nhiều lần thử đăng nhập. Hãy thử lại sau … giây.** Hãy chờ, rồi thử lại.

## Những cách vào khác

- @doc(signin.magic-link) nếu bạn không muốn gõ mật khẩu.
- @doc(signin.passkey) nếu bạn đã thêm một khóa.
- @doc(signin.forgot-password) nếu bạn không còn nhớ mật khẩu.
