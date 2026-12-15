---
id: export.markdown
title: Xuất một liên hệ thành Markdown
description: Tải xuống hoặc chép mọi thứ bạn đã ghi về một liên hệ thành một tài liệu văn bản, để giữ lại hoặc đưa cho một trợ lý AI.
slug: xuat-mot-lien-he-thanh-markdown
section: chia-se-xuat-va-dong-bo
last_updated: 2026-11-20
---

# Xuất một liên hệ thành Markdown

Markdown là văn bản thuần với vài ký hiệu cho tiêu đề và danh sách, nên đọc được ngay như vậy và mọi trợ lý AI đều hiểu. Hãy xuất một liên hệ theo cách này khi bạn muốn hỏi một trợ lý về ai đó, chẳng hạn nên tặng Jim gì nhân sinh nhật, hoặc để giữ một bản sao dễ đọc về mọi điều bạn đã viết về họ.

## Tải xuống hoặc chép một liên hệ

::::steps
:::step title="Mở liên hệ"
Mở trang của người bạn muốn xuất, chẳng hạn Pam Beesly.
:::

:::step title="Tải tệp xuống"
Mở menu bên cạnh **Sửa liên hệ** và chọn **Xuất dưới dạng Markdown**. Trình duyệt tải xuống một tệp đặt theo tên liên hệ, chẳng hạn `pam-beesly.md`.

::screenshot{label="Phần đầu trang của Phoebe Buffay, với nút Sửa liên hệ và nút menu bên cạnh" src="1-contacts.show.webp"}
:::

:::step title="Hoặc chép văn bản"
Thay vào đó, chọn **Sao chép dưới dạng Markdown**. Cùng văn bản đó được đặt vào bảng nhớ tạm, sẵn sàng dán vào cuộc trò chuyện với một trợ lý. Trang báo **Đã chép** khi nó đã ở đó.
:::
::::

## Tài liệu chứa gì

Tài liệu chứa mọi thứ trang liên hệ cho thấy, theo cùng thứ tự:

- tên, biệt danh và các cách khác để viết tên;
- mọi trường có giá trị, dưới trang và mục mà nó thuộc về;
- các quan hệ, theo nhóm;
- các hoạt động, mới nhất trước, kèm những ai khác có mặt;
- các nhóm, các lời nhắc đang hoạt động và các lượt mượn.

Phần nào không có gì thì được bỏ qua. Các tiêu đề được viết bằng ngôn ngữ của bạn, và những gì bạn viết được giữ nguyên như bạn đã viết. Tài liệu được tạo khi bạn yêu cầu và không bao giờ được lưu.

:::warning
Tài liệu bao gồm các trường bạn đã đánh dấu là nhạy cảm. Ai hoặc cái gì bạn đưa nó cho đều đọc được chúng, kể cả công ty đứng sau một trợ lý. Hãy xóa những gì bạn không muốn chia sẻ trước khi dán.
:::

## Từ một chương trình hoặc một trợ lý

Cùng tài liệu đó có sẵn qua API và máy chủ MCP, nên một trợ lý bạn đã kết nối có thể đọc cả một liên hệ trong một bước. Qua API và MCP, các giá trị nhạy cảm chỉ được đưa vào khi khóa có phạm vi trường nhạy cảm. Xem [tài liệu tham khảo API](/docs/api) và [máy chủ MCP](/docs/mcp).

Mọi lần xuất, dù được tải xuống, được chép hay được lấy về, đều được ghi vào nhật ký tài khoản của bạn.

## Các bước tiếp theo

- @doc(export.vcard, "Xuất liên hệ thành vCard") để đưa nó vào một sổ địa chỉ thay vì vậy.
- @doc(integrations.overview, "Kết nối Monica với các công cụ khác") để cho một trợ lý đọc trực tiếp các kho của bạn.
