---
id: security.suspicious-activity
title: Một thư báo có người đã đăng nhập
description: Tìm chủ đề của một thư bảo mật từ Monica, hiểu nó nghĩa là gì, và xem nên làm gì nếu lần đăng nhập đó không phải bạn.
slug: khi-co-dieu-gi-do-bat-thuong
section: tai-khoan-va-bao-mat
last_updated: 2026-10-29
---

# Một thư báo có người đã đăng nhập

Monica gửi thư cho bạn khi có điều gì xảy ra với lối vào tài khoản của bạn. Phần lớn là do chính bạn. Trang này giúp bạn phân biệt, và nói nên làm gì khi không phải bạn. Hãy tìm chủ đề của thư bạn nhận được bên dưới.

## Lần đăng nhập thất bại vào tài khoản Monica của bạn

Có người đã gõ địa chỉ của bạn và một mật khẩu sai. Nếu là bạn, hãy bỏ qua. Nếu không, có người biết địa chỉ của bạn và đang đoán mật khẩu: @doc(security.password, "đổi mật khẩu") sang một mật khẩu bạn không dùng ở đâu khác, và @doc(security.two-factor, "bật xác thực hai lớp").

## Bạn đã đăng nhập vào Monica mà không cần mật khẩu

Có người đã dùng một liên kết đăng nhập gửi tới địa chỉ của bạn. Nếu không phải bạn, người đó có thể đang truy cập được hộp thư của bạn. Hãy bảo vệ tài khoản thư của bạn trước, rồi đổi mật khẩu Monica.

## Bạn đã đăng nhập vào Monica bằng khóa truy cập

Một khóa truy cập đã đăng nhập. Nếu không phải bạn, hãy xóa các khóa truy cập bạn không nhận ra, như @doc(security.passkeys) hướng dẫn, và đổi mật khẩu.

## Bạn đã đăng nhập vào Monica bằng Google

Tên dịch vụ thay đổi: GitHub, Google, Apple, Microsoft, Facebook, hoặc một dịch vụ khác mà Monica của bạn cung cấp. Nếu không phải bạn, hãy bảo vệ tài khoản của bạn trên dịch vụ đó, rồi ngắt kết nối nó khỏi Monica, như @doc(signin.provider) hướng dẫn.

## Một lần đăng nhập từ chỗ mới vào tài khoản Monica của bạn

Tài khoản của bạn đã được đăng nhập từ một địa chỉ internet mà Monica chưa thấy ở lần đăng nhập trước của bạn. Monica chỉ so sánh địa chỉ đó với địa chỉ trước: nó không biết gì về thiết bị hay quốc gia. Đi du lịch, dùng VPN, đổi điện thoại mới, hay thậm chí nhà cung cấp internet đổi địa chỉ của bạn đều có thể gây ra điều này, nên thường là không có gì. Nếu bạn không nhận ra thời điểm đó, hãy đổi mật khẩu.

## Một khóa truy cập đã được thêm vào, hoặc xóa khỏi, tài khoản Monica của bạn

Nếu bạn không làm, có thể người khác đã vào được tài khoản của bạn. Hãy đổi mật khẩu ngay bây giờ, và xóa mọi khóa truy cập bạn không nhận ra.

## Đã đặt, đã đổi hoặc đã bỏ một mật khẩu

Các chủ đề là **Đã đặt mật khẩu trên tài khoản Monica của bạn**, **Mật khẩu Monica của bạn đã được đổi** và **Mật khẩu Monica của bạn đã bị bỏ**. Nếu bạn không làm, hãy @doc(signin.forgot-password, "xin một liên kết để chọn mật khẩu mới") ngay lập tức, và kiểm tra các khóa truy cập và dịch vụ đã kết nối của bạn.

## Google đã được ngắt khỏi tài khoản Monica của bạn

Một dịch vụ không còn đăng nhập cho bạn. Không có gì khác thay đổi. Nếu bạn không làm, hãy kết nối lại nó từ phần thiết lập bảo mật của bạn.

## Bảo vệ tài khoản của bạn

Nếu bạn nghĩ có người khác đã vào được tài khoản của bạn:

1. @doc(security.password, "Đổi mật khẩu") sang một mật khẩu bạn không dùng ở đâu khác.
2. Trong **Bảo mật và quyền truy cập**, mở **Thiết bị** dưới **Nơi bạn đang đăng nhập**, và xóa mọi thiết bị bạn không nhận ra. Nó sẽ bị yêu cầu đăng nhập lại ở yêu cầu kế tiếp. Để kết thúc mọi phiên trừ phiên bạn đang dùng, chọn **Đăng xuất ở mọi nơi khác** và gõ mật khẩu của bạn.
3. Xóa mọi khóa truy cập, khóa API hoặc trợ lý đã kết nối mà bạn không nhận ra, ở cùng nơi đó.
4. @doc(security.two-factor, "Bật xác thực hai lớp").
5. Đọc @doc(account.logs, "nhật ký hoạt động của bạn") để xem những gì đã được làm.
