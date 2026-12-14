---
id: contacts.edit
title: Thay đổi những gì bạn biết về một người
description: Sửa từng mục một trên trang của liên hệ, thêm số điện thoại thứ hai hoặc sửa một cái tên, và tìm hiểu các thẻ được sắp xếp ra sao.
slug: thay-doi-nhung-gi-ban-biet
section: moi-nguoi
last_updated: 2026-11-25
---

# Thay đổi những gì bạn biết về một người

Điền một mục trên trang của liên hệ, thêm số điện thoại thứ hai, hoặc sửa một cái tên.

Giả sử Chandler Bing có số điện thoại công việc mới, và bạn muốn giữ nó cạnh số di động của anh ấy. Bạn mở trang của anh ấy, sửa một mục, rồi lưu.

## Trang của một liên hệ được sắp xếp thế nào

Trang của một liên hệ được chia thành các thẻ, hiện dưới tên của họ:

- **Tổng quan** luôn đứng đầu. Nó hiện dòng thời gian, gia đình gần và lời nhắc của họ.
- Các thẻ ở giữa đến từ mẫu của liên hệ. Với **Liên hệ cơ bản**, mẫu mà Monica khởi đầu cho bạn, đó là **Chung**, **Cách liên lạc** và **Thông tin**.
- **Quan hệ** luôn đứng cuối. Nó liệt kê liên hệ được liên kết với những người khác ra sao.

Mỗi thẻ của mẫu chứa các mục, như **Thông tin liên hệ** hay **Địa chỉ**, và mỗi mục chứa các trường. Con số cạnh một thẻ đếm các mục đã ghi trên đó. @doc(concepts.model) giải thích về mẫu, và vì sao hai liên hệ có thể hiện các thẻ khác nhau.

## Sửa một mục

Bạn sửa từng mục một. Lưu chỉ ghi mục đó, nên phần còn lại của trang giữ nguyên như cũ.

::::steps
:::step title="Mở thẻ"
Trên trang của Chandler, chọn **Cách liên lạc**.
:::

:::step title="Sửa mục"
Trong **Thông tin liên hệ**, chọn **Sửa**. Mục chuyển sang chế độ sửa và hiện **Đang sửa** ở góc.
:::

:::step title="Thêm số điện thoại thứ hai"
Dưới **Điện thoại**, chọn **Thêm cái nữa**. Chọn **Công việc** trong danh sách cạnh dòng mới, rồi gõ số.

::screenshot{label="Mục Thông tin liên hệ của Chandler Bing ở chế độ sửa, với địa chỉ thư, số di động, một nút Thêm cái nữa dưới mỗi loại, và Lưu mục này" src="1-contacts.sections.edit.webp"}
:::

:::step title="Lưu mục"
Chọn **Lưu mục này**.
:::
::::

Monica báo **Đã lưu.**, và **Thông tin liên hệ** giờ liệt kê cả hai số. Để rời chế độ sửa mà không lưu, chọn **Hủy**.

## Danh sách giá trị

Một số trường chứa nhiều giá trị, như **Thư** và **Điện thoại**. Mỗi giá trị có một dòng riêng, và phần lớn có nhãn cho biết nó dùng để làm gì, như **Nhà**, **Công việc** hoặc **Di động**.

- Chọn **Thêm cái nữa** để thêm một dòng trống.
- Chọn **Bỏ** trên một dòng để lấy nó ra. Monica báo **Cái này mất đi khi bạn lưu mục.**, và **Giữ lại** đưa dòng đó trở lại nếu bạn đổi ý.

Một trường có thể đặt giới hạn riêng, chẳng hạn số dòng ít nhất hoặc nhiều nhất. Khi bạn vượt qua một giới hạn, Monica nói vậy và không lưu gì.

## Khi một mục không chịu lưu

Monica giữ những gì bạn đã gõ và nêu tên trường cần chú ý:

- **… phải được điền.** Mẫu đánh dấu trường này là bắt buộc. Hãy điền nó, hoặc chọn **Hủy**.
- **Một bản ghi khác trong kho này đã có … này.** Trường phải là duy nhất trong kho, và một liên hệ khác đã có giá trị này. Hãy kiểm tra xem bạn có đang sửa đúng người không, hoặc tìm một bản trùng lặp.

## Đổi tên

Tên không thuộc mục nào, vì mọi liên hệ đều có một cái tên dù mẫu là gì.

::::steps
:::step title="Mở Sửa liên hệ"
Trên trang của liên hệ, chọn **Sửa liên hệ**.
:::

:::step title="Sửa tên"
Dưới **Đổi tên**, sửa bất kỳ phần nào của nó: **Tên**, **Họ**, **Tên gọi thân mật** và các phần còn lại. **Đọc thành** quyết định tên riêng hay họ đứng trước.

::screenshot{label="Bảng Đổi tên của Sửa liên hệ cho Chandler Bing, với tên, họ và tên gọi thân mật đã điền" src="2-contacts.edit.webp"}
:::

:::step title="Lưu tên"
Chọn **Lưu tên**.
:::
::::

Monica báo **Đã lưu.**, rồi **Giờ họ tên là Chandler Bing**, với tên mới.

Địa chỉ trang của một liên hệ được tạo từ tên của họ, nên nó đổi theo tên. Một dấu trang tới địa chỉ cũ sẽ không còn dùng được. Hãy mở liên hệ từ **Người** và đặt dấu trang cho địa chỉ mới.

## Câu trả lời cho những câu hỏi không còn được hỏi

Một mẫu có thể thay đổi. Nếu một trường biến mất khỏi bản của mẫu mà liên hệ đang dùng, những gì bạn đã viết trong đó không bị xóa. Monica ẩn nó và giữ lại.

Để xem các câu trả lời này, mở menu cạnh **Sửa liên hệ**, chọn **Lịch sử các bản**, rồi **Câu trả lời bị bỏ không**. Màn hình **Câu trả lời cho những câu hỏi không còn được hỏi** liệt kê từng câu trả lời bị ẩn và thời điểm nó thôi được dùng. Đặt trường trở lại mẫu, và các câu trả lời tự quay lại trang của liên hệ. Chuyển ai đó sang mẫu khác cũng cất các câu trả lời sang một bên theo cách tương tự, như @doc(contacts.change-template) giải thích.

## Khi bản mới của mẫu đã sẵn sàng

Khi mẫu mà liên hệ dùng có bản mới hơn, trang của họ hiện **Bản 2 của mẫu Liên hệ cơ bản đã xong**, kèm số bản và tên mẫu của chính bạn. Không có gì trên trang thay đổi cho đến khi bạn chọn **Áp dụng bản 2**. Áp dụng nó đổi các mục và trường mà liên hệ hiện, và mọi thứ đã ghi vẫn còn.

## Biến ai đó thành liên hệ chưa đầy đủ

Liên hệ chưa đầy đủ dành cho người bạn chỉ cần biết qua một người khác, như người bạn đời của đồng nghiệp hay đứa con của một người bạn. Để biến một liên hệ đầy đủ thành chưa đầy đủ:

1. Mở trang của họ và chọn **Sửa liên hệ**.
2. Phía trên **Xóa liên hệ**, chọn **Biến thành liên hệ chưa đầy đủ**.
3. Đọc những gì thay đổi, rồi chọn **Biến thành liên hệ chưa đầy đủ** lần nữa.

Khi đó người này:

- rời các danh sách **Mọi người** và **Mục ưa thích**, và xuất hiện dưới **Liên hệ chưa đầy đủ**;
- không còn được tính vào gói miễn phí trên monicahq.com;
- rời các sổ địa chỉ và lịch sinh nhật mà điện thoại của bạn đồng bộ, cho đến khi họ lại là liên hệ đầy đủ;
- giữ mọi thứ đã viết về họ, gồm quan hệ, hoạt động và lời nhắc, và vẫn được tìm thấy bằng tìm kiếm.

Khi không ai được liên kết với họ, phần xác nhận cho biết bạn sẽ chỉ tìm thấy họ dưới **Liên hệ chưa đầy đủ** hoặc qua tìm kiếm.

Liên hệ đại diện cho bạn luôn là liên hệ đầy đủ, nên nút không dùng được với nó. Để biến ai đó trở lại thành liên hệ đầy đủ, hãy dùng dải ở phía trên trang của họ. @doc(contacts.add) giải thích về liên hệ chưa đầy đủ.

## Các bước tiếp theo

- @doc(contacts.photo, "Thêm một bức ảnh") cho liên hệ.
- @doc(contacts.list, "Tìm người trong một kho") khi danh sách của bạn dài ra.
