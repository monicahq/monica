---
id: templates.change-many
title: Xem các bản ghi của bạn dùng mẫu ra sao, và đổi nhiều bản ghi cùng lúc
description: Đếm người, động vật hay các bản ghi khác của một kho theo mẫu và phiên bản, xem trường nào được điền, và chuyển nhiều bản ghi sang một mẫu khác trong một lần.
slug: thong-ke-va-doi-mau-hang-loat
section: mau-va-tuy-chinh
last_updated: 2026-11-25
---

# Xem các bản ghi của bạn dùng mẫu ra sao, và đổi nhiều bản ghi cùng lúc

Mỗi người, động vật hay bản ghi khác trong một kho đều theo một mẫu, và theo một phiên bản chính xác của nó. Theo thời gian, một kho có các bản ghi trải trên nhiều mẫu và nhiều phiên bản. Trang **Thống kê** cho bạn thấy sự phân bố đó trong nháy mắt, cho biết mọi người thực sự điền những trường nào, và cho phép bạn chuyển nhiều bản ghi sang một mẫu khác trong một quyết định.

Nếu bạn chưa gặp mẫu, @doc(templates.introduction) giải thích chúng là gì, và @doc(templates.versions) giải thích vì sao một bản ghi ở lại phiên bản nó được tạo ra.

## Mở thống kê

Mọi danh sách bản ghi đều có một nút **Thống kê** cạnh nút thêm của nó: **Thêm một người** trên danh sách người, **Thêm Động vật** trên danh sách động vật, và tương tự cho mọi loại bản ghi bạn đã tạo. Trên màn hình hẹp, nút chuyển vào menu ở đầu danh sách.

Trang đếm mọi bản ghi thuộc loại đó trong kho bạn đang ở. Một tìm kiếm, một bộ lọc hay một trang bạn đã chọn trên danh sách không làm đổi các con số. Dòng dưới tiêu đề, chẳng hạn **Kho Gia đình · Động vật chưa lưu trữ**, nhắc bạn cái gì đang được đếm.

## Trang cho thấy gì

### Tổng quan

Các con số ở đầu:

- **Số bản ghi**, chẳng hạn **Động vật 18**. Các bản ghi đã lưu trữ không nằm trong đó.
- **Mẫu đang dùng**: có bao nhiêu mẫu mà ít nhất một bản ghi trong số đó theo.
- **Ở phiên bản cũ**: có bao nhiêu bản ghi theo một phiên bản của mẫu khác với phiên bản mẫu đang công bố hiện nay. Con số này bị ẩn khi bằng không.
- **Đã lưu trữ**, chẳng hạn **Động vật đã lưu trữ 2**. Các bản ghi đã lưu trữ được đếm ở đây và không nơi nào khác.

Với người, một con số **Liên hệ chưa đầy đủ** cũng xuất hiện. Liên hệ chưa đầy đủ được tính vào tổng, hiện riêng, và bị loại khỏi mức hoàn thành của trường, vì chúng chưa được điền đủ.

### Mẫu

Mỗi mẫu của loại đó một hàng:

- tên của mẫu, được đánh dấu **Mặc định** khi các bản ghi mới của loại đó bắt đầu từ nó trong kho này, và **Không hoạt động** khi nó bị tắt nhưng vẫn còn một số bản ghi theo;
- có bao nhiêu bản ghi theo nó, và tỷ lệ của chúng trên tổng, chẳng hạn **14 Động vật · 78%**;
- các phiên bản mà những bản ghi đó đang ở, chẳng hạn **v3 · 11 bản ghi** và **v2 · 3 bản ghi**.

Chọn một phiên bản để mở danh sách được lọc theo mẫu đó và phiên bản đó. Chọn **Xem 14 Động vật** để mở danh sách được lọc chỉ theo mẫu. Danh sách hiện các bộ lọc ở đầu, chẳng hạn **Mẫu: Vật nuôi** và **Phiên bản: v2**. Gỡ một bộ lọc bằng cách chọn nó, hoặc chọn **Xóa bộ lọc**.

Một mẫu không ai theo vẫn có hàng của nó, với **0**, để bạn thấy nó đang sẵn sàng.

### Mức hoàn thành của trường

Chọn một mẫu, và tùy ý một trong các phiên bản của nó. Monica liệt kê mọi trường của mẫu đó, nhóm theo mục, kèm có bao nhiêu bản ghi đã điền nó, chẳng hạn **Số vi mạch: 5 trên 11 · 45%**.

- Số thứ hai đếm các bản ghi được đưa ra trường đó. Một trường được thêm ở phiên bản 3 chỉ được đưa ra cho các bản ghi ở phiên bản 3, và Monica ghi **Có từ v3** bên dưới nó.
- Một bản ghi được đếm một lần cho mỗi trường, kể cả khi nó chứa nhiều giá trị trong đó.
- Một giá trị bị để riêng do một lần đổi mẫu trước đó thì không được tính.
- Chọn **Mức hoàn thành thấp nhất trước** để thấy các trường bị bỏ quên ở trên cùng, hoặc **Thứ tự trong biểu mẫu** để đọc chúng như biểu mẫu hiện.

Khi không ai theo mẫu bạn đã chọn, Monica ghi **Chưa có bản ghi nào dùng mẫu này.**

## Chuyển nhiều bản ghi sang một mẫu khác

Việc đổi mẫu của một người được giải thích trong @doc(contacts.change-template). Khi nhiều bản ghi cần cùng một thay đổi, hãy làm từ phần thống kê.

::::steps
:::step title="Chọn mẫu cần rời đi"
Trên hàng **Mẫu** của mẫu mà các bản ghi của bạn sẽ rời đi, chẳng hạn **Ngựa**, mở menu và chọn **Đổi mẫu…**. Menu chỉ đưa ra mục này khi hàng có bản ghi và có một mẫu khác nhận được chúng.
:::

:::step title="Kiểm tra bản ghi nào sẽ chuyển"
Monica hiện lô đó, chẳng hạn **Ngựa · 4 Động vật · Kho Gia đình**. Nó lấy mọi bản ghi của mẫu đó trong kho này chưa được lưu trữ. Để chỉ lấy các bản ghi ở một phiên bản, chọn phiên bản đó phía trên số đếm. Chọn **Xem 4 Động vật này** để xem chúng trong danh sách.
:::

:::step title="Chọn nơi chúng đến"
Dưới **Chuyển tới**, chọn mẫu mà các bản ghi sẽ theo. Mọi mẫu khác đang bật và có một phiên bản đã công bố đều được đưa ra. Các bản ghi sang phiên bản mà nó đang công bố hiện nay. Rồi chọn **Xem trước thay đổi**.
:::

:::step title="Đọc bản xem trước"
Monica tính xem việc chuyển sẽ làm gì, mà chưa đổi gì cả, như mô tả bên dưới. Chọn **Quay lại** để đổi lựa chọn của bạn.
:::

:::step title="Xác nhận"
Chọn **Chuyển 4 Động vật**. Con số là số bản ghi mà bản xem trước cho biết có thể chuyển.
:::
::::

Monica sau đó hiện kết quả. Một lô lớn cần một lúc: trang cho biết tiến độ đến đâu và tự cập nhật. Bạn có thể rời đi và quay lại.

### Cập nhật các bản ghi lên phiên bản mới nhất của mẫu

Khi một số bản ghi của một mẫu ở phiên bản cũ hơn, hàng của nó đưa ra **Cập nhật lên v3…**, nêu phiên bản mà mẫu đang công bố hiện nay. Đó là cùng ba bước, với đích đã được đặt sẵn và chỉ lấy các bản ghi ở phiên bản cũ hơn. Ngay cả một kho chỉ có một mẫu cũng dùng được.

### Bản xem trước cho bạn biết gì

Bản xem trước nêu tên việc chuyển, chẳng hạn **Ngựa → Vật nuôi v3**, cho biết có bao nhiêu bản ghi có thể chuyển, và đếm:

- **Bản ghi sẵn sàng chuyển**;
- **Bản ghi không có giá trị trường nào được để riêng hay khôi phục**: trang của chúng chỉ đổi hình dạng;
- **Bản ghi có giá trị trường được để riêng**: một số giá trị của chúng không có trường khớp trên mẫu mới;
- **Bản ghi có giá trị trường được khôi phục**: các giá trị bị để riêng bởi một lần đổi trước đó quay lại, vì mẫu mới lại có một trường cho chúng;
- **Đã tạm dừng lời nhắc** và **Đã tiếp tục lời nhắc**.

Chọn **Chi tiết theo trường** để xem từng trường bị đụng đến và có bao nhiêu bản ghi liên quan, chẳng hạn **Tên chuồng ngựa · 2 Động vật**.

**Để riêng** nghĩa là Monica giữ giá trị nhưng không còn hiện nó, vì trang không còn hỏi đến nó. Không có gì bị xóa. Một giá trị bị để riêng tự quay lại ngay khi bản ghi theo một mẫu có trường khớp trở lại. Với một người, bạn có thể đọc các giá trị này dưới **Câu trả lời bị bỏ không**, như @doc(contacts.change-template) giải thích.

Nếu một lần đổi mẫu khác đang chuyển một số bản ghi, bản xem trước liệt kê chúng và cho biết còn bao nhiêu trong lô này. Những bản ghi đó bị bỏ ra.

### Điều gì xảy ra trong lúc chuyển

Mỗi bản ghi được chuyển đúng như một liên hệ đơn lẻ: Monica trước hết giữ trạng thái hiện tại của nó trong lịch sử phiên bản, rồi chuyển mọi giá trị sang trường khớp, để riêng những gì không có chỗ, và tạm dừng các lời nhắc trên những gì nó để riêng. Bạn có thể hoàn nguyên bất kỳ bản ghi nào từ lịch sử phiên bản của nó.

Một bản ghi đã thay đổi sau bản xem trước, chẳng hạn vì ai đó chuyển nó bằng tay, sẽ bị bỏ qua thay vì bị chuyển sang một thứ không ai xem trước. Một bản ghi bị lưu trữ hoặc xóa trong lúc đó cũng vậy. Các bản ghi còn lại vẫn được chuyển.

### Kết quả

Kết quả cho biết có bao nhiêu bản ghi đã chuyển, bị bỏ qua hoặc thất bại, chẳng hạn **Đã chuyển 3 Động vật · Đã bỏ qua 1**, và nêu lý do cho từng bản ghi không được chuyển, chẳng hạn **Mẫu của Động vật này đã thay đổi sau khi xem trước.** Thống kê chỉ đếm các bản ghi thực sự đã chuyển.

Chọn **Xem Động vật bị ảnh hưởng** để mở danh sách chỉ hiện các bản ghi mà thay đổi này đã chuyển, hoặc **Quay lại thống kê**. Bộ lọc xuất hiện phía trên danh sách, và bạn có thể gỡ nó như bất kỳ bộ lọc nào khác.

## Những gì bạn không làm được

- Chuyển bản ghi từ kho này sang kho khác, hoặc biến một người thành một con vật. Đổi mẫu giữ bản ghi ở nguyên chỗ và đúng loại của nó.
- Chọn từng bản ghi một. Một lô là một mẫu, hoặc một phiên bản của nó, trong một kho. Một loại bản ghi có thể chứa hàng nghìn bản ghi, và việc chọn trong số đó là việc của danh sách đã lọc.
- Chuyển bản ghi sang một phiên bản cũ hơn của mẫu khác. Một lô luôn đi đến phiên bản mà mẫu đang công bố hiện nay.
