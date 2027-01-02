---
id: troubleshoot.no-email
title: Tôi không nhận được email
description: Kiểm tra thư mục spam, địa chỉ của bạn và nhật ký Thư đã gửi để biết vì sao một email đăng nhập, mật khẩu hoặc lời nhắc không đến.
slug: toi-khong-nhan-duoc-email
section: khac-phuc-su-co
last_updated: 2026-12-20
---

# Tôi không nhận được email

Một email bạn chờ từ Monica không đến: một liên kết đăng nhập, một liên kết mật khẩu, một xác nhận, hoặc một lời nhắc.

## Kiểm tra phía bạn

1. **Chờ một phút.** Email có thể mất một lúc.
2. **Nhìn vào thư mục spam của bạn**, và vào mọi thư mục khác mà chương trình email của bạn xếp thư vào.
3. **Kiểm tra địa chỉ.** Mở cài đặt của bạn và chọn **Trang cá nhân**. Monica viết tới địa chỉ hiển thị ở đó, và chỉ địa chỉ đó.
4. **Xin lại.** Một liên kết mới thay thế liên kết cũ, nên hãy mở email mới nhất.

## Kiểm tra xem Monica đã gửi chưa

Nếu bạn đăng nhập được, mở cài đặt của bạn, chọn **Nhật ký**, và xem **Thư đã gửi**. @doc(account.logs) giải thích về nó.

- **Email được liệt kê là Đã chuyển.** Nhà cung cấp email của bạn đã nhận nó. Hãy nhìn lại vào spam, hoặc hỏi nhà cung cấp email của bạn.
- **Nó được liệt kê là Bị trả lại.** Không thể chuyển nó đi. Kiểm tra địa chỉ trong Trang cá nhân của bạn.
- **Nó được liệt kê là Đang trên đường.** Monica đã gửi nó. Một số phiên bản không bao giờ biết điều gì xảy ra tiếp theo, nên trạng thái này có thể giữ nguyên ngay cả với một email đã đến.
- **Nó hoàn toàn không được liệt kê.** Nó chưa bao giờ được gửi. Phần tiếp theo dành cho người quản trị Monica của bạn.

## Dành cho người quản trị

Khi không có email nào gửi đi, hãy kiểm tra những điều này, theo thứ tự:

1. **Một trình xử lý hàng đợi đang chạy, và phục vụ các hàng đợi `high` và `low`.** Mọi email Monica gửi đều chờ trên hàng đợi `high`, trừ tin nhắn thử của một kênh thông báo, được gửi ngay, và bản tóm tắt hằng ngày cùng email Giữ liên lạc, được gửi từ hàng đợi `low`. Không có trình xử lý nào chạy các hàng đợi đó, sẽ không có gì được gửi.
2. **Một dịch vụ thư đã được cấu hình.** Kiểm tra các thiết lập thư của phiên bản, trong môi trường hoặc trên màn hình cấu hình của người quản trị.
3. **Bộ gửi thư không ghi vào nhật ký.** Với bộ gửi thư `log`, email được ghi vào nhật ký ứng dụng thay vì được gửi đi. Điều đó hữu ích trên máy phát triển, và không bao giờ là điều bạn muốn khi đang dùng thật.

Một email lời nhắc cũng cần bộ lập lịch chạy mỗi phút, như @doc(troubleshoot.reminder-not-received) giải thích.

Trên monicahq.com, hãy liên hệ với chúng tôi nếu một email bạn chờ cứ liên tục không đến.
