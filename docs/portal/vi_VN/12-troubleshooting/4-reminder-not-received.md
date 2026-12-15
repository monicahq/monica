---
id: troubleshoot.reminder-not-received
title: Một lời nhắc không đến
description: Làm lần lượt các bước kiểm tra, từ ngày và múi giờ của lời nhắc đến các kênh của bạn, để tìm vì sao nó không đến.
slug: mot-loi-nhac-khong-den
section: khac-phuc-su-co
last_updated: 2026-09-29
---

# Một lời nhắc không đến

Hãy làm lần lượt các bước kiểm tra này. Mỗi bước nói rõ nơi cần nhìn. @doc(reminders.how-they-work) giải thích toàn bộ con đường từ một lời nhắc đến hộp thư của bạn.

## 1. Lời nhắc có ở đó không, và có đang hoạt động không?

Mở trang của liên hệ, rồi **Tất cả lời nhắc về …** ở cuối bảng **Lời nhắc**. Mở lời nhắc.

- **Trang của nó cho biết nó đã dừng**, ví dụ **Không có gì được gửi khi bản ghi đã bị xóa** hoặc **Lời nhắc này không có ngày để theo**. Liên hệ của nó đã bị xóa, hoặc ngày mà nó đọc đã bị xóa hay bị gỡ khỏi mẫu. @doc(reminders.answer) liệt kê từng trường hợp và việc cần làm.
- **Ngày chưa được liệt kê.** Monica lên kế hoạch các ngày của những tháng sắp tới mỗi đêm. Một lời nhắc bạn vừa thêm cho một ngày còn xa có thể chưa hiện ngày của nó.

## 2. Ngày đó đã được trả lời chưa?

Khi một ngày được đánh dấu **Tôi đã nhớ** hoặc **Tôi đã quên**, không còn gì được gửi cho ngày đó nữa. Hãy nhìn vào **Lịch sử** của lời nhắc.

## 3. Có đúng ngày và giờ không?

Một lời nhắc đến vào ngày của nó, vào giờ địa phương của nó, theo múi giờ riêng của nó, và không bao giờ sớm hơn. Một lời nhắc đặt lúc 9:00 ở New York đến lúc 15:00 ở Paris. Mở lời nhắc bằng **Sửa** để xem **Múi giờ** của nó, như @doc(reminders.create) giải thích.

## 4. Có kênh nào đang bật và hoạt động không?

Mở cài đặt của bạn và chọn **Thông báo**.

- **Mọi kênh đều tắt.** Monica ghi lại lời nhắc nhưng không gửi gì. Hãy bật một kênh.
- **Một kênh báo đã bị tắt.** Không có gì đi qua nó nhiều lần liên tiếp, nên Monica ngừng dùng nó và gửi email cho bạn. Hãy sửa nguyên nhân và bật lại. Xem @doc(notifications.channels).
- **Chọn Gửi thử** trên một kênh. Nếu tin thử đến, kênh đó hoạt động.

## 5. Nó đã được gửi đi chưa?

Trong cài đặt của bạn, chọn **Nhật ký**, rồi **Thư đã gửi**. Một email lời nhắc được liệt kê dưới nội dung lời nhắc. Nếu nó ở đó, vấn đề nằm giữa Monica và hộp thư của bạn: xem @doc(troubleshoot.no-email).

Bạn cũng có thể tự gửi cho mình một bản sao ngay bây giờ: trong **Lời nhắc** của kho, chọn **Thêm** trên lời nhắc, rồi **Gửi cho tôi một thử nghiệm**.

## 6. Giờ yên tĩnh và bản tóm tắt hằng ngày

Nếu bạn đặt giờ yên tĩnh hoặc bản tóm tắt hằng ngày qua API, một lời nhắc có thể chờ đến khi giờ yên tĩnh kết thúc, hoặc đến bên trong bản tóm tắt vào giờ bạn đã chọn.

## Dành cho người quản trị

Lời nhắc cần hai thứ chạy mọi lúc:

- **Bộ lập lịch**, mỗi phút. Nó lên kế hoạch các ngày mỗi đêm, và gửi những gì đến hạn mỗi năm phút.
- **Một trình xử lý hàng đợi** phục vụ các hàng đợi `high` và `low`.

Nếu bộ lập lịch không chạy, không có lời nhắc nào được gửi, và các tin nhắn thử vẫn hoạt động, khiến việc này dễ bị bỏ sót.
