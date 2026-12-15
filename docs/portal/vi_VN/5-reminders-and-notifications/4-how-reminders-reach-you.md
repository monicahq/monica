---
id: reminders.how-they-work
title: Lời nhắc đến với bạn thế nào
description: Tìm hiểu khi nào một lời nhắc được gửi, vì sao nó giữ múi giờ riêng, và điều gì có thể giữ nó lại.
slug: loi-nhac-den-voi-ban-the-nao
section: loi-nhac-va-thong-bao
last_updated: 2026-09-29
---

# Lời nhắc đến với bạn thế nào

Chính xác khi nào bạn được báo, qua kênh nào, và điều gì có thể giữ một lời nhắc lại.

## Một lời nhắc và các ngày của nó

Một lời nhắc là một quy tắc: “Sinh nhật của Chandler, mỗi năm vào ngày 8 tháng 4, lúc 9:00 giờ New York”. Mỗi ngày mà quy tắc rơi vào là một ngày riêng, và bạn trả lời từng ngày một. Một lời nhắc lặp lại có nhiều ngày, còn một lời nhắc chỉ xảy ra một lần có một ngày duy nhất.

Monica không giữ mọi ngày trong tương lai cùng lúc. Mỗi đêm, nó lên kế hoạch cho các ngày rơi vào những tháng sắp tới, mặc định là 90 ngày, và thêm dần khi thời gian trôi. Vì vậy **Lời nhắc** của kho hiển thị vài tháng tới chứ không phải mười năm tới.

Khi bạn đổi lịch của một lời nhắc, Monica hủy các ngày đã lên kế hoạch và lên kế hoạch các ngày mới theo quy tắc mới. Các ngày bạn đã trả lời vẫn như cũ.

## Vào ngày đó

Một ngày đến hạn vào giờ địa phương của nó, theo múi giờ riêng của lời nhắc. Cứ vài phút, Monica gửi bất cứ thứ gì đã đến hạn, một lần trên mỗi kênh bạn đã bật. Vì vậy một lời nhắc lúc 9:00 đến vào 9:00, hoặc muộn hơn vài phút.

Không có gì được gửi trước ngày đó. Monica không bao giờ báo bạn trước một sinh nhật một tuần: nếu bạn muốn có thời gian mua quà, hãy thêm một lời nhắc thứ hai sớm hơn một tuần.

## Vì sao một lời nhắc giữ múi giờ riêng

Mỗi lời nhắc được đặt theo múi giờ bạn chọn khi thêm nó, và giữ nguyên. Nếu bạn chuyển từ New York sang London, lời nhắc sinh nhật của Chandler vẫn đến vào 9:00 giờ New York, tức 14:00 ở London. Monica làm vậy để một ngày gắn với một nơi không bao giờ bị lệch vì bạn đi xa hay đổi một thiết lập. Hãy sửa lời nhắc để đặt múi giờ khác cho nó.

## Khi một kênh gặp sự cố

Nếu một kênh không nhận một thông báo, Monica thử lại, mặc định tổng cộng tối đa ba lần. Nếu nhiều lần liên tiếp không có gì đến được qua kênh đó, mặc định là năm lần, Monica tắt kênh và gửi email cho bạn với tiêu đề **Đã tắt Telegram**, hoặc tên của bất kỳ kênh nào đã gặp sự cố, và cho biết phản hồi nhận được là gì. Không có gì bị mất: hãy chỉnh lại các thiết lập, bật kênh trở lại, và nó lại chuyển thông báo. @doc(notifications.channels) cho biết nó ở đâu.

Các con số trên trang này là mặc định. Người vận hành Monica mà bạn dùng có thể thay đổi chúng.

## Giờ yên lặng và bản tóm tắt hằng ngày

Monica có thể giữ thông báo trong giờ yên lặng, chẳng hạn ban đêm, và gửi chúng khi các giờ đó kết thúc. Nó cũng có thể gộp các thông báo của một ngày thành một bản tóm tắt, gửi vào giờ bạn chọn, thay vì mỗi thông báo một tin nhắn.

Hiện cả hai được thiết lập qua [API](/docs/api). Chưa có màn hình nào trong ứng dụng để thay đổi chúng.

## Điều gì chặn một lời nhắc

- **Bạn trả lời ngày đó.** Mọi thứ còn đang chờ gửi cho ngày ấy bị bỏ. @doc(reminders.answer) giải thích về các câu trả lời.
- **Bạn xóa lời nhắc.** Sẽ không có gì được gửi thêm.
- **Liên hệ bị xóa.** Các lời nhắc của họ dừng cùng họ.
- **Ngày mà nó đọc biến mất.** Một lời nhắc sinh nhật dừng khi ngày sinh bị xóa, và có thể tạo một lời nhắc mới khi bạn ghi lại ngày đó. Nó cũng dừng khi trường rời khỏi mẫu của liên hệ, và tự bắt đầu lại khi trường trở về.
- **Không kênh nào được bật.** Monica vẫn tiếp tục ghi các lời nhắc của bạn, và bạn chỉ thấy chúng khi mở ứng dụng.

## Các bước tiếp theo

- @doc(notifications.channels, "Chọn cách nhận thông báo").
- @doc(reminders.create, "Đặt lời nhắc").
