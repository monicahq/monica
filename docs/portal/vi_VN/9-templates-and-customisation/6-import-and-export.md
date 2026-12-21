---
id: templates.import-export
title: Chia sẻ mẫu dưới dạng tệp
description: Xuất một mẫu hoặc một mục thành tệp và nhập nó vào một tài khoản hoặc phiên bản khác.
slug: nhap-va-xuat
section: mau-va-tuy-chinh
last_updated: 2026-12-20
---

# Chia sẻ mẫu dưới dạng tệp

Xuất một mẫu hoặc một mục riêng lẻ thành tệp, và nhập nó vào một tài khoản khác, trên monicahq.com hoặc trên bất kỳ phiên bản nào khác. Dùng nó để chuyển một mẫu bạn đã xây sang tài khoản mới, để đưa nó cho một người, hoặc để giữ một bản chép của một cấu trúc đã tốn công bạn mới làm đúng.

## Một tệp chứa gì

Một tệp chỉ chứa cấu trúc: mọi trang, mục và trường, theo thứ tự bạn đã sắp, cùng các danh sách giá trị mà các trường chọn từ đó. Nó không bao giờ chứa liên hệ, ghi chú, lời nhắc, tệp hay ảnh. Một trường tên **Tên gọi thân mật** được xuất ra; còn những tên gọi thân mật bạn đã viết trong đó thì không.

:::note
Nhãn thì có đi theo. Nếu bạn đặt tên một trường theo một người nào đó, hãy đổi tên nó trước khi tệp rời đi.
:::

## Xuất một mẫu

Chỉ một mẫu có bản đã công bố mới xuất được.

::::steps
:::step title="Mở màn hình chia sẻ"
Mở mẫu trong phần thiết lập của bạn, mở menu của **Tạo bản mới**, và chọn **Chia sẻ lên chợ**, mục này ghi **Xuất mẫu** khi chợ chưa mở trên tài khoản của bạn. Màn hình **Chia sẻ Bạn bè**, với tên mẫu của bạn, đưa ra hai cách chia sẻ.
:::

:::step title="Mở tệp"
Trong **Xuất một tệp**, chọn **Xem bên trong có gì** để đọc tệp trước, hoặc **Xuất mẫu** để đi thẳng đến nó.

::screenshot{label="Màn hình Chia sẻ của Liên hệ cơ bản, với Xuất một tệp, Công bố lên chợ và Điều không bao giờ rời đi, dù theo cách nào" src="1-settings.templateShare.index.webp"}
:::

:::step title="Giữ nó"
Chọn **Tải tệp về** để lưu nó, hoặc **Chép vào bộ nhớ tạm**.
:::
::::

Tệp là một tệp JSON đặt tên theo mẫu và bản của nó, chẳng hạn `ban-be-v1.json`.

## Xuất một mục

Một mục đã công bố có thể đi riêng, để thêm vào một mẫu mà người khác đã có. Trên mục trong trình xây dựng, chọn **Chia sẻ mục này**, rồi xuất nó theo cách tương tự.

## Nhập một mẫu

::::steps
:::step title="Mở màn hình nhập"
Trong **Mẫu**, chọn **Nhập một tệp**.
:::

:::step title="Dán tệp"
Mở tệp `.json` trong một trình soạn thảo văn bản, chép toàn bộ nội dung, và dán vào **Tệp**, gồm cả cặp ngoặc nhọn ngoài cùng.

::screenshot{label="Màn hình Nhập một mẫu, với ô để dán tệp và nút Kiểm tra tệp này" src="2-settings.templateImport.new.webp"}
:::

:::step title="Kiểm tra nó"
Chọn **Kiểm tra tệp này**. Monica đọc tệp mà không nhập gì, và báo **Tệp này nhập được**, kèm tên nó sẽ có, cấu trúc của nó và các danh sách giá trị nó mang theo, hoặc **Tệp này không nhập được**, kèm lý do.
:::

:::step title="Nhập nó"
Chọn **Nhập vào dưới dạng bản nháp**.
:::
::::

Monica báo **Đã nhập mẫu.** Nó đến dưới dạng một bản nháp, và không có gì được đưa ra cho liên hệ cho đến khi bạn công bố nó, như @doc(templates.change) hướng dẫn. Nhập không bao giờ đụng tới một liên hệ bạn đã có.

## Khi tệp gặp những gì bạn đã có

- **Tên** được giữ nguyên, kể cả khi bạn đã có một mẫu trùng tên. Định danh được thêm một số nếu nó đã bị dùng, chẳng hạn `ban-be-2`.
- **Một danh sách giá trị** mà bạn đã có, dưới cùng khóa, được dùng lại thay vì tạo hai lần.
- **Một loại hồ sơ** mà bạn đã có được dùng lại. Loại còn thiếu sẽ được tạo.
- **Các mục** luôn được tạo mới.

## Nhập một mục

Một mục được nhập vào trang của một bản nháp. Mở bản nháp trong trình xây dựng, đến trang mà nó thuộc về, và chọn **Nhập một mục**. Phần còn lại hoạt động như với một mẫu: dán, kiểm tra, rồi **Đặt nó lên trang này**. Nó nằm ở cuối trang.

## Các bước tiếp theo

- Đọc @doc(marketplace.overview) về việc chia sẻ với mọi người.
