---
id: templates.change
title: Thay đổi một mẫu
description: Thêm, di chuyển, đổi tên hoặc bỏ các trang, mục và trường trong một bản nháp, rồi công bố kết quả thành một bản mới.
slug: thay-doi-mot-mau
section: mau-va-tuy-chinh
last_updated: 2026-11-25
---

# Thay đổi một mẫu

Thêm, di chuyển, đổi tên hoặc bỏ các trang, mục và trường của một mẫu, rồi công bố kết quả thành một bản mới. Các liên hệ đang dùng mẫu giữ nguyên những gì họ hiển thị cho đến khi bạn chuyển họ, như @doc(templates.versions) giải thích.

Mở phần thiết lập của bạn, chọn **Mẫu**, rồi **Mở** trên mẫu, hoặc **Tiếp tục bản nháp** nếu đã có một bản nháp đang làm dở.

## Bắt đầu một bản nháp

Một bản đã công bố không thể thay đổi. Trình xây dựng báo **Bản này đã công bố, nên không đổi được**, và các nút điều khiển của nó không dùng được.

::screenshot{label="Trình xây dựng của Liên hệ cơ bản, đã công bố ở bản v1, với thông báo rằng nó không đổi được và nút Tạo bản mới" src="1-settings.templateBuilder.index.webp"}

Chọn **Tạo bản mới**. Monica báo **Đã bắt đầu một bản nháp.** và chép bản đã công bố vào đó. Bản đã công bố không đổi, và mọi liên hệ đang dùng nó vẫn hoạt động như trước. Một mẫu có tối đa một bản nháp: nếu đã có, **Tiếp tục bản nháp** sẽ mở nó.

Để bỏ một bản nháp, chọn **Xóa bản nháp**, rồi **Xóa nó**. Những gì đã công bố không đổi.

## Trang

Một trang là một tab trên trang của liên hệ.

- **Thêm một trang** và đặt cho nó một cái tên dài một hai từ, chẳng hạn `Công việc`.
- Trong **Trang này**, chọn **Đổi tên**, **Sắp lại thứ tự** để chuyển các tab sang trái và sang phải, hoặc **Bỏ**.

Một trang chỉ bỏ được khi nó không chứa mục nào, và một mẫu luôn giữ ít nhất một trang.

## Mục

- **Thêm một mục vào Chung**, với tên của tab bạn đang ở, thêm một mục. Chọn biểu tượng cho nó, đặt tên, rồi chọn **Thêm vào**.
- **Đổi tên** thay đổi tiêu đề của nó trên mẫu này.
- **Chuyển tới** đặt nó sang một trang khác.
- Kéo nó bằng tay cầm để đổi vị trí trên trang.
- **Bỏ** lấy nó ra khỏi mẫu này. Bản thân mục không bị đụng tới, và mọi mẫu khác đang chứa nó vẫn như cũ.

Một mục có thể được nhiều mẫu mang. Khi bạn thay đổi một trường trong một mục dùng chung hoặc đã công bố, Monica cho mục đó một bản mới, và các mẫu khác giữ nguyên như hiện có.

## Trường

- **Thêm một trường** mở một trang hỏi **Nó gọi là gì?** và **Và đó là loại gì?** Gõ một **Nhãn**, chọn một kiểu, rồi chọn **Thêm trường**. Một kiểu có các lựa chọn cũng hỏi các lựa chọn lấy từ danh sách giá trị nào, như @doc(customise.value-lists) giải thích.
- Chọn một trường để mở thiết lập của nó: **Nhãn**, **Văn bản trợ giúp** và **Chữ gợi ý**, cùng việc nó có **Bắt buộc**, **Nhạy cảm** hay **Được làm nổi** hay không. Chọn **Lưu trường**.
- Kéo một trường bằng tay cầm để di chuyển nó trong mục của nó.
- Để xóa một trường, mở nó và chọn **Xóa trường**, rồi xác nhận. Nó chỉ bị bỏ khỏi bản nháp. Bản đã công bố vẫn giữ nó.

Kiểu của một trường được cố định khi đã thêm. Để đổi, hãy bỏ trường đó và thêm trường bạn muốn.

### Trường bên trong một khối lặp

Một **Nhóm lặp** chứa các trường được hỏi lại cho mỗi mục nhập, như người và vai trò của từng người chăm sóc một thú cưng. Mở nhóm lặp và chọn **Thêm một trường bên trong**. Một nhóm lặp không thể nằm trong một nhóm lặp khác.

### Trường nhạy cảm và trường được làm nổi

- **Nhạy cảm** ẩn giá trị trên màn hình cho đến khi bạn hiện nó ra, và bỏ nó khỏi một liên kết chia sẻ trừ khi bạn bao gồm các trường nhạy cảm. Nó không phải là một ổ khóa: bất kỳ ai đã đăng nhập vào tài khoản của bạn đều hiện được nó ra.
- **Được làm nổi** hiển thị giá trị ở phần đầu trang của liên hệ, cùng với trong mục của nó.

Monica cũng dùng một số trường để phát hiện trùng lặp, chẳng hạn các trường email và điện thoại của **Liên hệ cơ bản**. Hiện nay thiết lập này không đổi được từ trình xây dựng.

## Công bố bản nháp

Chọn **Công bố bản này**. Monica báo bản đã được công bố, và từ đó nó không thể thay đổi.

:::note
Khi một mẫu có nhiều trang, mỗi trang phải chứa ít nhất một mục trước khi bạn công bố. Hãy bỏ một trang trống, hoặc thêm một mục vào nó, trước.
:::

Công bố không đổi liên hệ nào. Để chuyển các liên hệ sang bản mới, xem @doc(templates.apply-new-version). Để các liên hệ mới bắt đầu từ nó, hãy chọn nó làm mẫu mặc định trong @doc(vaults.settings, "phần thiết lập của kho").

## Một mẫu mô tả điều gì

Khi bạn tạo một mẫu, **Nó mô tả gì** cho biết nó dành cho các liên hệ hay cho một loại bản ghi bạn đã tạo, chẳng hạn **Động vật**. Lựa chọn này quyết định nơi mẫu được đưa ra: một mẫu cho liên hệ chỉ xuất hiện khi ai đó thêm một liên hệ, và một mẫu cho động vật chỉ khi ai đó thêm một con vật.

Lựa chọn này không thể đổi về sau, vì khi đó mọi bản ghi tạo bằng mẫu sẽ hiện những trường dành cho thứ khác. Nếu bạn chọn nhầm, hãy tạo một mẫu khác, và xóa mẫu này khi chưa có gì dùng nó.

## Đổi tên một mẫu hoặc xóa nó

Trên mẫu, chọn **Sửa** để đổi **Tên** và **Mô tả** của nó. Định danh của nó, tên ngắn trong địa chỉ, không bao giờ đổi, nên các liên kết cũ vẫn dùng được.

Để xóa một mẫu, chọn **Xóa mẫu** trên cùng màn hình, rồi xác nhận. Monica từ chối khi còn liên hệ nào dùng một trong các bản của nó, và báo **Mẫu vẫn đang vẽ ra các bản ghi và ở lại.** Hãy chuyển các liên hệ đó sang một mẫu khác trước, từng người một như @doc(contacts.change-template) giải thích, hoặc tất cả cùng lúc từ phần thống kê của danh sách, như @doc(templates.change-many) giải thích. Định danh của một mẫu đã xóa vẫn bị giữ, nên một liên kết cũ không bao giờ đến được thứ gì khác.

Mẫu cuối cùng của bạn dành cho liên hệ không thể xóa, vì một kho mới bắt đầu liên hệ của chính bạn từ nó. Màn hình nói điều đó thay cho nút. Khi bạn xóa một mẫu mà một kho dùng để bắt đầu các bản ghi mới, kho đó chuyển sang **Liên hệ cơ bản**, hoặc sang mẫu kế tiếp Monica cung cấp khi Liên hệ cơ bản đã mất, rồi đến một mẫu của chính bạn.

Các màn hình có nhắc đến việc tắt một mẫu thay vì xóa nó. Hiện chưa có nút điều khiển nào cho việc đó trên web.

## Các mẫu đi kèm

Những mẫu Monica cung cấp, như **Liên hệ cơ bản**, **Động vật cơ bản** và **Động vật**, được liệt kê dưới **Đi kèm Monica**. Chúng dùng được ngay, và danh sách gợi ý chép một mẫu trước khi bạn thay đổi nó. Hãy làm theo @doc(templates.build-your-own) để tạo một bản chép của riêng bạn.

## Các bước tiếp theo

- @doc(templates.apply-new-version, "Chuyển các liên hệ sang bản mới").
- @doc(templates.import-export, "Chia sẻ mẫu dưới dạng tệp").
