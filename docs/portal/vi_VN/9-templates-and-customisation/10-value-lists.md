---
id: customise.value-lists
title: Thay đổi các lựa chọn mà một danh sách đưa ra
description: Thêm, đổi tên hoặc cho nghỉ các lựa chọn mà một trường đưa ra, chẳng hạn nhóm liên hệ và nhãn điện thoại.
slug: danh-sach-gia-tri
section: mau-va-tuy-chinh
last_updated: 2026-12-14
---

# Thay đổi các lựa chọn mà một danh sách đưa ra

Một danh sách giá trị chứa các lựa chọn mà một trường đưa ra. **Danh mục** của một liên hệ chọn từ **Nhóm liên hệ**, nhãn của một số điện thoại chọn từ **Nhãn điện thoại**, và cứ thế. Hãy đổi tên các giá trị thành những từ bạn thực sự dùng, thêm giá trị của riêng bạn, và đặt chúng theo thứ tự bạn muốn thấy.

Mở phần thiết lập của bạn, và dưới **Liên hệ và loại** hãy chọn **Danh sách giá trị**.

::screenshot{label="Màn hình Danh sách giá trị, với các danh sách đi kèm như Giới tính, Nhóm liên hệ và Nhãn điện thoại, mỗi danh sách có các giá trị của nó" src="1-settings.valueLists.index.webp"}

## Thêm một giá trị

Giả sử bạn muốn có một danh mục cho những người bạn quen ở Central Perk. Trong **Nhóm liên hệ**, chọn **Thêm một giá trị**, gõ `Khách quen của Central Perk` vào **Tên giá trị**, và chọn **Thêm**. Monica báo **Đã thêm giá trị.**, ở cuối danh sách. Kéo nó đến nơi bạn muốn: các giá trị được đưa ra theo thứ tự bạn đặt.

## Đổi tên một giá trị

Chọn **Sửa** trên giá trị, và gõ tên mới. Mọi thứ đưa ra nó, và mọi liên hệ đã có nó, hiển thị tên mới ngay lập tức.

## Chọn các quốc gia yêu thích của bạn

Quốc gia của một địa chỉ được chọn từ danh sách mọi quốc gia trên thế giới, mỗi nước được gọi tên bằng ngôn ngữ của bạn. Danh sách **Quốc gia** của bạn quyết định những nước nào đứng đầu: đó là các nước yêu thích, nên những quốc gia bạn dùng nhiều nhất luôn cách bạn một lần gõ phím. Gõ vào ô sẽ thu hẹp danh sách, nên `jap` tìm ra Nhật Bản dù nó có phải là nước yêu thích hay không.

Để thêm một nước yêu thích, chọn **Thêm một giá trị** trong **Quốc gia**, chọn quốc gia trong **Quốc gia**, và chọn **Thêm**. Nó được gọi tên theo ngôn ngữ của người đọc, nên Monica hiện Lithuania cho bạn và Lituanie cho người đọc bằng tiếng Pháp. Một quốc gia đã có trong danh sách không thể thêm hai lần.

Monica cũng dùng quốc gia để trình bày địa chỉ theo cách nước đó viết: mã bưu chính trước thành phố ở Pháp, còn ở Hoa Kỳ thì thành phố, bang và mã ZIP trên cùng một dòng.

Với một nơi không phải là quốc gia, chẳng hạn một vùng bạn muốn coi như một nước, hãy gõ tên của nó vào **Quốc gia** và chọn **Thêm** theo sau là tên đó, ở cuối danh sách. Nó được hiển thị đúng như bạn viết, và một địa chỉ ở đó giữ các phần theo thứ tự bạn đã gõ. Quốc gia của một địa chỉ cũng hoạt động theo cách ấy: một cái tên không khớp với quốc gia nào vẫn có thể được ghi lại, như đã viết.

:::note
Một địa chỉ được lưu từ trước khi bạn có thể chọn từ mọi quốc gia giữ nguyên quốc gia mà nó đang có, hiển thị như đã được viết, cho đến khi bạn chọn một nước khác.
:::

## Chọn các loại tiền bạn dùng để tính

Mỗi khoản tiền bạn ghi trên một @doc(customise.possessions, "tài sản"), từ giá trị khai báo đến một khoản đặt cọc cho vay, đều được tính bằng một loại tiền. Danh sách **Tiền tệ** của bạn quyết định những loại nào được đưa ra cho bạn, theo thứ tự của nó, nên các loại tiền bạn dùng hằng ngày ở trên cùng còn những loại bạn không bao giờ dùng thì tránh sang một bên.

Giả sử Ross mua một chiếc mặt nạ bằng rupiah trong một chuyến khai quật ở Indonesia. Trong **Tiền tệ**, chọn **Thêm một giá trị**, bắt đầu gõ `rupiah` vào **Tiền tệ**, chọn **Rupiah Indonesia**, và chọn **Thêm**. Từ đó mọi khoản tiền của một tài sản đều có thể được tính bằng nó. Bất kỳ loại tiền nào đang được dùng hiện nay đều thêm được, và mỗi loại chỉ một lần.

Một loại tiền được chọn chứ không gõ, vì Monica phải biết một giá trị đại diện cho loại tiền nào: nó gọi tên loại tiền đó bằng ngôn ngữ của người đọc và viết số tiền theo cách loại tiền đó được viết. Một giá trị bạn đã gõ thành một cái tên từ trước khi có thể chọn tiền tệ sẽ báo điều đó khi bạn sửa, và hỏi nó đại diện cho loại tiền nào. Cho đến khi bạn chọn một loại, tài sản không thể được tính bằng nó.

Chọn **Thôi đưa ra** trên một loại tiền sẽ giữ nó ngoài các khoản tiền mới. Mọi khoản đã tính bằng nó vẫn giữ nó, và sửa bản ghi đó vẫn đưa nó ra.

:::note
Số tiền không bao giờ được quy đổi. Một kho có cả euro và đô la hiển thị một tổng cho mỗi loại.
:::

## Cho một giá trị nghỉ

Những gì bạn làm được tùy thuộc vào việc có gì đang dùng giá trị đó hay không. Mỗi giá trị cho biết **chưa dùng**, **đã dùng một lần**, hoặc số lần nó được dùng.

- **Một giá trị không có gì dùng** có thể xóa. Chọn **Xóa**, rồi **Xóa giá trị**.
- **Một giá trị đang được dùng** không thể xóa, để không câu trả lời nào đã viết bị mất. Hãy chọn **Thôi đưa ra**. Nó thôi được đưa ra trong các câu trả lời mới, và mọi liên hệ đã có nó vẫn giữ nó. **Đưa ra lại** mang nó trở về chỗ cũ.

## Danh sách của riêng bạn

Chọn **Thêm một danh sách** để tạo một danh sách của riêng bạn, chẳng hạn cách bạn quen một người. Một trường trong một mẫu khi đó có thể chọn các lựa chọn của nó từ danh sách này, như @doc(templates.change) hướng dẫn.

Một danh sách bạn tạo có thể được đổi tên hoặc xóa, và xóa nó sẽ xóa các giá trị của nó. Trước khi xóa một danh sách, hãy kiểm tra rằng không trường nào trong các mẫu của bạn chọn từ nó: Monica không kiểm tra điều này giúp bạn. Các danh sách đi kèm tài khoản của bạn không thể xóa, vì chính Monica đọc từ chúng.

## Các bước tiếp theo

- @doc(templates.change, "Thêm một trường") chọn từ danh sách của bạn.
