---
id: hosting.introduction
title: Tự chạy phiên bản riêng
description: Tìm hiểu một phiên bản Monica gồm những gì, điều gì thay đổi khi bạn tự chạy, và nên đọc trang nào cho từng việc.
slug: tu-chay-phien-ban-rieng
section: tu-chay-phien-ban-rieng
last_updated: 2026-12-06
---

# Tự chạy phiên bản riêng

Monica là mã nguồn mở, và bạn có thể chạy một bản sao của nó trên máy chủ của riêng mình. Bản sao đó được gọi là một phiên bản riêng. Các trang này dành cho người chạy một phiên bản như vậy.

*Dành cho người vận hành một phiên bản tự lưu trữ.*

## Cùng một sản phẩm, không có giới hạn

Phiên bản bạn chạy là cùng một Monica với monicahq.com. Không có tính năng nào bị giữ lại cho bản lưu trữ trên mạng, và toàn bộ hướng dẫn này áp dụng cho những người dùng phiên bản của bạn.

Điều thay đổi là các giới hạn. Khi một phiên bản được khai báo là tự lưu trữ, một tài khoản trên đó không bị giới hạn về số kho, liên hệ hay dung lượng lưu trữ, không có gì được rao bán, và các trợ lý AI không bị làm chậm. @doc(reference.limits) liệt kê mọi con số và cho biết những con số nào bạn có thể thay đổi.

:::note
Một phiên bản chưa phải là tự lưu trữ cho đến khi bạn khai báo, bằng cách đặt `MONICA_SELF_HOSTED` thành `true`. Nếu không, các giới hạn của gói miễn phí trên monicahq.com áp dụng cho mọi tài khoản. Xem @doc(hosting.configuration).
:::

## Hai vai trò

Các trang này nói với hai người, thường là cùng một người.

- **Người vận hành** chạy máy chủ: cài đặt Monica, đặt môi trường cho nó, giữ cho nó chạy và được sao lưu.
- **Người quản trị** có một tài khoản trên phiên bản và giữ quyền quản trị. Họ làm việc trong Khu quản trị, ngay trong Monica, và không bao giờ cần dùng dòng lệnh.

Mỗi trang cho biết ngay dưới đoạn đầu tiên rằng nó được viết cho ai trong hai người.

## Một phiên bản gồm những gì

- **Ứng dụng web.** Chính Monica, viết bằng PHP, phản hồi trong trình duyệt, cho API và cho các điện thoại đồng bộ với nó.
- **Một cơ sở dữ liệu.** SQLite, MySQL, MariaDB hoặc PostgreSQL. Nó chứa mọi thứ mà mọi người ghi lại.
- **Một tiến trình xử lý hàng đợi.** Một tiến trình làm việc ở chế độ nền, chẳng hạn gửi một email, để không ai phải chờ nó trên màn hình.
- **Một bộ lập lịch.** Một tiến trình bắt đầu công việc vào những thời điểm đã định. Nó gửi các thông báo đến hạn mỗi năm phút, và dọn dẹp mỗi đêm.
- **Email gửi đi.** Monica gửi email chứa liên kết đăng nhập, thông báo bảo mật và lời nhắc. Cho đến khi bạn cấu hình một dịch vụ thư, nó ghi mọi email vào nhật ký và không gửi gì cả.
- **Lưu trữ tệp.** Các tệp và ảnh mọi người đính kèm, mặc định nằm trên đĩa của máy chủ, hoặc trong một bucket tương thích với S3.
- **Một công cụ tìm kiếm.** Không bắt buộc. Nếu không có, Monica tìm trong cơ sở dữ liệu của chính nó.

## Giấy phép

Monica được phát hành theo Giấy phép Công cộng GNU Affero, phiên bản 3 trở lên (`AGPL-3.0-or-later`). Bạn được chạy, nghiên cứu và thay đổi nó. Nếu bạn cho người khác dùng một phiên bản đã thay đổi, giấy phép yêu cầu bạn cung cấp cho họ mã nguồn của những thay đổi đó. Toàn văn nằm trong tệp `LICENSE.md` của kho mã.

## Thiết lập phiên bản của bạn

1. @doc(hosting.configuration). Mọi thiết lập bạn đưa cho Monica qua môi trường của nó.
2. @doc(hosting.install). Cài đặt một phiên bản bằng Docker Compose hoặc từ mã nguồn.

## Quản trị phiên bản của bạn

3. @doc(admin.first-administrator). Không ai là người quản trị cho đến khi bạn chỉ định một người.
4. @doc(admin.overview). Một người quản trị làm được gì, và không bao giờ làm được gì.
5. @doc(admin.configuration). Thay đổi một thiết lập mà không cần động đến máy chủ.
6. @doc(admin.accounts). Dung lượng lưu trữ, quyền truy cập, vô hiệu hóa và xóa.
7. @doc(admin.moderation). Xem xét những gì mọi người gửi lên chợ.
8. @doc(admin.flags). Quyết định ai thấy một tính năng vẫn đang được xây dựng.
9. @doc(admin.other-areas). Yêu cầu hỗ trợ, báo cáo của tác nhân, phản hồi về nhật ký thay đổi và thanh toán.

:::note
Phần này vẫn đang được viết. Nó chưa bao gồm email, lưu trữ tệp, các tùy chọn đăng nhập, tìm kiếm, sao lưu, nâng cấp và giám sát.
:::
