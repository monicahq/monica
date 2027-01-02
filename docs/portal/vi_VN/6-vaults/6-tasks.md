---
id: tasks.overview
title: Theo dõi những việc cần làm
description: Giữ việc cần làm bên cạnh những người và những thứ chúng liên quan, qua một trợ lý hoặc API, và để lời nhắc tạo việc cho bạn.
slug: theo-doi-viec-can-lam
section: kho
last_updated: 2027-01-01
---

# Theo dõi những việc cần làm

Một việc là một điều bạn định làm: đặt bàn cho sinh nhật của Monica, gửi trả Ross cuốn sách của anh ấy, gọi bác sĩ thú y để hỏi về Marcel. Nó nằm trong một kho, bên cạnh những người và những thứ nó liên quan.

:::note
Việc cần làm chưa có màn hình riêng. Bạn tạo và hoàn thành chúng qua một trợ lý được kết nối với Monica, hoặc qua [API](/docs/api). Trang **Kho** đếm những việc còn phải làm trong mỗi kho, và lời nhắc về một việc xuất hiện cùng các lời nhắc khác của bạn.
:::

## Một việc chứa những gì

- **Một tiêu đề**, và một mô tả dài hơn nếu bạn muốn.
- **Một ngày** cần làm xong trước, hoặc không có. Nó không có giờ trong ngày.
- **Nó liên quan đến gì**: người, hồ sơ, nhóm, hoạt động, tài sản, ghi chú hoặc danh sách trong cùng kho. Một việc có thể liên quan đến nhiều thứ trong số đó.
- **Ai làm.** Đó là bạn, trừ khi bạn yêu cầu một việc không giao cho ai.
- **Những việc khác.** Một việc có thể cần làm trước một việc khác, hoặc đơn giản là có liên quan đến nó. Monica cho bạn biết khi một việc đang chờ việc khác, và vẫn để bạn hoàn thành nó.

## Nhờ một trợ lý

Khi đã kết nối một trợ lý, như @doc(integrations.overview) hướng dẫn, hãy nói với nó điều bạn muốn bằng lời lẽ bình thường:

- “Thêm một việc: đặt bàn cho sinh nhật của Monica trước thứ Sáu, việc này về Monica.”
- “Tuần này tôi phải làm gì trong kho Bạn bè của tôi?”
- “Tôi đã đặt bàn rồi. Đánh dấu là đã xong nhé.”

## Hoàn thành, hủy hoặc xóa

**Hoàn thành** một việc khi nó đã xong. **Hủy** nó khi bạn đã bỏ nhưng vẫn muốn lưu lại dấu vết. Cả hai đều có thể mở lại.

:::warning
Một việc đã xóa không vào thùng rác. Nó mất hẳn, cùng với các lời nhắc của nó. Những gì nó liên quan vẫn còn.
:::

## Được nhắc về một việc

Một việc có thể có bao nhiêu lời nhắc tùy bạn, mỗi lời nhắc vào một ngày riêng. Chúng đến với bạn qua các kênh bạn thường dùng, như @doc(reminders.how-they-work) giải thích. Hoàn thành hoặc hủy việc sẽ làm các lời nhắc im lặng. Mở lại việc thì những ngày còn sắp tới sẽ trở lại.

## Để lời nhắc tạo việc

Có những lời nhắc yêu cầu bạn làm điều gì đó mỗi lần đến hạn. Giả sử tiền thuê nhà của Chandler phải trả vào ngày đầu mỗi tháng: nhờ trợ lý cho lời nhắc tạo một việc, và mỗi tháng bạn sẽ thấy một việc mới, mang tên của lời nhắc, đến hạn đúng ngày đó và liên quan đến Chandler.

Chỉ những ngày sắp tới mới tạo việc, và không bao giờ có hai việc cho cùng một ngày. Thay đổi hoặc xóa lời nhắc vẫn giữ nguyên các việc đã được tạo.

Ngày của lời nhắc và việc của nó được khép lại riêng. Hoàn thành việc không trả lời ngày đó, và @doc(reminders.answer, "trả lời ngày đó") không hoàn thành việc.

Một lời nhắc đọc một trường được đánh dấu là nhạy cảm sẽ tạo ra những việc tiết lộ nhiều như chính trường đó. Một trợ lý không bao giờ thấy chúng, và một đoạn mã chỉ thấy chúng khi có khóa API được phép đọc trường nhạy cảm.

## Việc cần làm trong bản xuất

Khi bạn xuất tài khoản, các việc đi cùng: trạng thái, lịch sử, những gì chúng liên quan, thứ tự và lời nhắc của chúng. Nhập tệp sẽ đưa chúng trở lại, với vài ngoại lệ mà phần nhập liệt kê cho bạn:

- Các liên kết đến tài sản, ghi chú và danh sách bị bỏ ra, vì bản xuất chưa mang theo những thứ đó.
- Người khác được giao một việc bị bỏ ra. Những gì được giao cho bạn vẫn là của bạn.
- Lời nhắc đặt cho một ngày duy nhất đã trôi qua bị bỏ ra.

## Các bước tiếp theo

- @doc(integrations.overview, "Kết nối một trợ lý hoặc một đoạn mã").
- @doc(reminders.create) về một người.
