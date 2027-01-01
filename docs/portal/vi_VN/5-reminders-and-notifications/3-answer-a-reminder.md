---
id: reminders.answer
title: Trả lời lời nhắc
description: Cho Monica biết bạn đã nhớ hay đã quên khi đến ngày của một lời nhắc, và tìm những gì đã quá hạn hoặc sắp tới.
slug: tra-loi-loi-nhac
section: loi-nhac-va-thong-bao
last_updated: 2027-01-01
---

# Trả lời lời nhắc

Khi đến ngày của một lời nhắc, hãy cho Monica biết bạn có làm điều nó nói về hay không. Câu trả lời của bạn khép ngày đó lại, ngăn mọi thứ còn đang chờ gửi cho ngày ấy, và được giữ lại để bạn thấy theo thời gian mình giữ liên lạc với ai.

## Lời nhắc chờ ở đâu

Mỗi ngày mà một lời nhắc rơi vào đều chờ câu trả lời của bạn ở ba nơi:

- **Trên trang của liên hệ.** Bảng **Lời nhắc** của thẻ **Tổng quan** liệt kê các ngày của họ, dưới **Tất cả**, **Quá hạn**, **Hôm nay** và **Sắp tới**.
- **Trên trang lời nhắc của liên hệ.** Chọn **Tất cả lời nhắc về Chandler** ở cuối bảng đó. Trang này thêm một **Lịch sử** các ngày đã trả lời, và cho thấy bạn đã nhớ và đã quên bao nhiêu ngày trong 12 tháng qua.
- **Trong kho.** Trong thanh bên của kho, chọn **Lời nhắc**. **Sắp tới** liệt kê mọi ngày còn sắp đến trong kho, những ngày quá hạn đứng đầu. Dưới **Nhóm theo**, chọn **Khi nào nó được gửi** hoặc **Liên hệ**.

::screenshot{label="Màn hình Lời nhắc của kho ở thẻ Sắp tới, với một lời nhắc quá hạn về Chandler Bing hiển thị Tôi đã nhớ và Tôi đã quên, rồi đến các lời nhắc sắp tới" src="1-reminders.index.webp"}

**Lời nhắc** của kho còn có hai thẻ khác. **Đã gửi** liệt kê các lời nhắc đã được chuyển đi, và qua kênh nào. **Lịch sử** liệt kê các câu trả lời bạn đã đưa ra.

## Hỏi một trợ lý về những gì sắp tới

Một trợ lý được kết nối với Monica có thể trả lời cùng câu hỏi như trang tổng quan của kho chỉ trong một lần: “Hôm nay và trong tuần này tôi phải nhớ những gì trong kho Bạn bè của tôi?” Nó liệt kê những gì đã quá hạn, những gì rơi vào hôm nay và những gì đến trong bảy ngày tới, cho mọi liên hệ và nhóm của kho. Hãy hỏi một khoảng dài hơn, tối đa một năm, và nó nhìn xa hơn về phía trước.

Để chỉ hỏi về sinh nhật, hãy nói rõ: “Hôm nay là sinh nhật của ai, và sắp tới là của ai?” Khi đó trợ lý cũng tìm cả những sinh nhật mà chưa ai yêu cầu nhắc, và cho bạn biết mỗi người sẽ bao nhiêu tuổi khi biết năm sinh. Một sinh nhật được ghi trong trường đánh dấu là nhạy cảm vẫn được giấu khỏi trợ lý.

Đọc @doc(integrations.overview) để kết nối một trợ lý. Một đoạn mã có thể hỏi điều tương tự qua [API](/docs/api).

## Trả lời một ngày

Vào ngày đó, chọn một trong hai câu trả lời:

- **Tôi đã nhớ**, nếu bạn đã làm điều lời nhắc nói về. Bạn có thể chọn nó ngay từ chính ngày đó.
- **Tôi đã quên**, nếu ngày đó đã trôi qua. Bạn có thể chọn nó từ ngày hôm sau.

Monica báo **Đã ghi là đã nhớ.** hoặc **Đã ghi là đã quên.**, và chuyển ngày đó vào lịch sử.

Câu trả lời là cuối cùng. Một khi bạn trả lời một ngày, bạn không thể đổi câu trả lời, và mọi thứ còn đang chờ gửi cho ngày đó sẽ không được gửi. Bản thân lời nhắc vẫn tiếp tục: một sinh nhật hằng năm sẽ trở lại vào năm sau, với một ngày mới để trả lời.

Một ngày bạn để chưa trả lời vẫn nằm dưới **Quá hạn**. Nó không ngăn các ngày tiếp theo đến.

Một lời nhắc cũng có thể tạo một việc mỗi lần đến hạn, như @doc(tasks.overview) giải thích. Ngày và việc được khép lại riêng: trả lời ngày đó không hoàn thành việc, và hoàn thành việc không trả lời ngày đó.

## Khi một lời nhắc dừng lại

Một lời nhắc có thể tự dừng, và trang của nó sẽ cho biết lý do:

- **Không có gì được gửi khi bản ghi đã bị xóa.** Liên hệ mà nó nói về đã bị xóa.
- **Lời nhắc này không có ngày để theo.** Nó đọc một ngày từ một trường, và ngày đó đã bị xóa. Hãy ghi lại ngày trên liên hệ, với **Nhắc tôi về ngày này** được đánh dấu, để tạo một lời nhắc mới.
- **Lời nhắc này không có trường để đọc.** Trường mà nó đọc đã bị gỡ khỏi mẫu của liên hệ. Hãy đặt trường trở lại, và lời nhắc tự bắt đầu lại.
- **Không có gì được gửi khi việc đã đóng.** Mở lại việc đó thì những ngày còn sắp tới sẽ trở lại.

## Các bước tiếp theo

- Đọc @doc(reminders.how-they-work) để biết chính xác khi nào một lời nhắc đến với bạn.
- @doc(reminders.create, "Đặt một lời nhắc khác").
