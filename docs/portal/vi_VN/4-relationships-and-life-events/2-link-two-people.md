---
id: relationships.add
title: Liên kết hai người
description: Ghi lại hai người có liên quan với nhau thế nào để trang của mỗi người hiển thị người kia, kể cả khi bạn chưa biết tên người còn lại.
slug: lien-ket-hai-nguoi
section: quan-he-va-hoat-dong
last_updated: 2026-12-20
---

# Liên kết hai người

Ghi lại hai người có liên quan với nhau thế nào, để trang của mỗi người hiển thị người kia.

Giả sử bạn muốn ghi rằng Ross là cha mẹ của Emma. Bạn thêm quan hệ một lần, từ trang của một trong hai người, và Monica hiển thị nó ở cả hai trang: Ross xuất hiện là **cha mẹ** của Emma, còn Emma là **con** của Ross.

## Trước khi bắt đầu

Bạn cần có ít nhất một trong hai người trong Monica. Người kia có thể đã có sẵn, hoặc bạn có thể ghi họ ngay từ biểu mẫu quan hệ. @doc(contacts.add) giải thích cách thêm một người.

## Thêm một quan hệ

::::steps
:::step title="Mở biểu mẫu"
Trên trang của Ross, chọn thẻ **Quan hệ**, rồi **Thêm quan hệ**. Trên thẻ **Tổng quan**, **Thêm** trong **Gia đình gần** mở cùng biểu mẫu này.
:::

:::step title="Chọn loại"
Trong **Loại quan hệ**, chọn **Cha mẹ ↔ Con**. Các loại được nhóm theo kiểu, chẳng hạn gia đình, tình cảm và bạn bè.
:::

:::step title="Kiểm tra ai giữ vai trò nào"
Biểu mẫu đặt Ross vào vai trò thứ nhất, **Cha mẹ**, và hỏi ai giữ vai trò thứ hai, **Con**. Nếu ngược lại, hãy chọn **Đổi chỗ hai vai trò**. Những loại đọc giống nhau từ cả hai phía, chẳng hạn **Anh chị em** hoặc **Bạn**, thì không có gì để đổi.

::screenshot{label="Biểu mẫu Thêm quan hệ cho Ross Geller, với Cha mẹ ↔ Con được chọn, Ross là cha mẹ, Đổi chỗ hai vai trò, và ba cách để cho biết người con là ai" src="1-contacts.relationships.new.webp"}
:::

:::step title="Cho biết người kia là ai"
Chọn một trong ba tùy chọn bên dưới, rồi điền những gì nó yêu cầu.
:::

:::step title="Thêm quan hệ"
Đọc câu Monica hiển thị dưới biểu mẫu, chẳng hạn **Ross Geller là cha mẹ của Emma Geller Green.** Sau đó chọn **Thêm quan hệ**.
:::
::::

Monica báo **Quan hệ đã được ghi lại.** và hiển thị nó trên thẻ **Quan hệ**. Bạn không cần thêm lại từ phía Emma: một quan hệ được đọc từ cả hai trang cùng lúc.

## Ba cách để gọi tên người kia

- **Chọn người đã được ghi lại.** Tìm trong kho theo tên rồi chọn người đó. Dùng cách này bất cứ khi nào người kia đã có trong Monica.
- **Tôi biết tên của họ.** Gõ tên, và họ nếu bạn biết. Monica sẽ ghi người đó giúp bạn.
- **Tôi không biết tên của họ.** Monica chỉ ghi vai trò và không ghi gì thêm, chẳng hạn “một cha mẹ không tên”. Dùng cách này khi bạn biết có một người nhưng không biết đó là ai, chẳng hạn bà của Chandler.

Với hai tùy chọn sau, biểu mẫu còn đưa ra **Tạo liên hệ cho người này**:

- Nếu đánh dấu, người mới sẽ vào danh sách người của bạn như bao người khác.
- Nếu để tắt, người mới trở thành một liên hệ chưa đầy đủ. Họ có trang riêng, nhưng không nằm trong danh sách người của bạn, và không được tính vào giới hạn của gói miễn phí trên monicahq.com. @doc(contacts.add) giải thích về liên hệ chưa đầy đủ.

## Quan hệ gia đình và cây gia phả

Cha mẹ, con cái và bạn đời cũng xuất hiện bên ngoài thẻ **Quan hệ**. Thẻ **Tổng quan** hiển thị **Gia đình gần**, gồm cha mẹ, con cái và bạn đời hiện tại, còn thẻ **Quan hệ** vẽ một **Cây gia phả** gồm cha mẹ, bạn đời và con cái. Bạn bè, đồng nghiệp và các quan hệ khác chỉ xuất hiện trong danh sách.

## Nếu biểu mẫu từ chối

- **Không có loại quan hệ nào để chọn.** Tài khoản của bạn chưa có loại quan hệ nào. Hãy thêm một loại trong phần cài đặt tài khoản trước.
- **Cả hai người phải ở trong cùng một kho.** Một quan hệ liên kết hai người của cùng một kho. Monica không thể liên kết người giữa các kho.
- **Không ai có thể có quan hệ với chính mình.** Bạn đã chọn chính người có trang bạn đang mở.
- **Hai người này đã được liên kết theo quan hệ này.** Hai người đã có một quan hệ hiện tại thuộc loại này, có thể được thêm từ trang của người kia. Hãy mở nó trên thẻ **Quan hệ** để thay đổi. Một quan hệ đã kết thúc không được tính, nên bạn có thể liên kết lại hai người sau một thời gian xa nhau.

## Từ API hoặc một trợ lý

Mọi việc trên màn hình này cũng có thể làm qua [tài liệu tham khảo API](/docs/api) và qua một trợ lý được kết nối như [hướng dẫn MCP](/docs/mcp) giải thích. Hãy nhờ nó thêm vợ của Kevin, hoặc một đứa con chưa biết tên, và nó sẽ ghi họ là liên hệ chưa đầy đủ trừ khi bạn yêu cầu tạo bản ghi riêng.

## Các bước tiếp theo

- @doc(relationships.edit, "Ghi lại khi một quan hệ kết thúc"), hoặc đổi loại của nó.
- @doc(life-events.record, "Ghi lại điều đã xảy ra") với cả hai người.
