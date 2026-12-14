---
id: import.monica-classic
title: Chuyển từ Monica Classic
description: Xuất dữ liệu từ Monica Classic thành tệp JSON, đọc nó trong Monica, chọn kho để nhận dữ liệu và kiểm tra những gì đã chuyển sang.
slug: chuyen-tu-monica-classic
section: bat-dau-tai-day
last_updated: 2026-12-11
---

# Chuyển từ Monica Classic

Đưa những người bạn đã ghi trong Monica Classic, phiên bản trước của Monica, sang bản này.

Monica Classic còn được gọi là Monica 4, và đó là tên mà các màn hình nhập dùng. Việc chuyển gồm hai bước: bạn xuất dữ liệu từ Monica Classic thành một tệp, rồi nhập tệp đó vào đây. Không có gì được ghi vào Monica cho đến khi bạn đã thấy tệp chứa gì và chọn nơi nó đi tới, nên bạn có thể đọc tệp trước và quyết định sau.

## Trước khi bắt đầu

- **Một tài khoản Monica.** Nếu bạn chưa có, hãy làm theo @doc(start.create-account) trước.
- **Quyền vào tài khoản Monica Classic của bạn.** Bạn cần đăng nhập vào đó thêm một lần nữa, để yêu cầu xuất dữ liệu.
- **Một kho cho dữ liệu, hoặc chỗ cho một kho mới.** Việc nhập ghi mọi thứ vào một @doc(concepts.model, "kho") duy nhất, hoặc là kho bạn đã có, hoặc là kho mới do nó tạo. Gói miễn phí giới hạn số liên hệ và số kho của một tài khoản, như @doc(reference.limits) liệt kê. Nếu tệp có nhiều liên hệ hơn gói cho phép, hoặc một kho mới sẽ vượt giới hạn, Monica từ chối bắt đầu và cho biết giới hạn nào đang cản đường.

## Xuất dữ liệu từ Monica Classic

Monica Classic có hai kiểu xuất. Hãy chọn **Xuất ra JSON**. Bản xuất SQL dành cho những người tự chạy Monica Classic trên máy chủ của mình, và Monica không đọc được nó.

::::steps
:::step title="Mở màn hình xuất"
Đăng nhập vào Monica Classic, mở **Cài đặt**, rồi chọn **Xuất dữ liệu**.
:::

:::step title="Yêu cầu bản xuất JSON"
Dưới **Xuất ra JSON**, chọn **Xuất ra JSON**. Monica Classic báo **Yêu cầu xuất của bạn đã được gửi**, và bản xuất hiện dưới **Các lần xuất gần đây** với trạng thái **Đã gửi**.

::screenshot{label="Màn hình Xuất dữ liệu của Monica Classic, với các nút Xuất ra SQL và Xuất ra JSON, và một bản xuất JSON được liệt kê là Đã gửi dưới Các lần xuất gần đây" src="1-classic.settings.export.webp"}
:::

:::step title="Chờ thư"
Chuẩn bị tệp mất vài phút. Monica Classic gửi thư cho bạn khi tệp sẵn sàng.

::screenshot{label="Thư từ Monica Classic báo bản xuất dữ liệu đã sẵn sàng để tải xuống, với nút Tải xuống bản xuất" src="2-classic.email--export-ready.webp"}
:::

:::step title="Tải tệp xuống"
Chọn **Tải xuống bản xuất** trong thư, hoặc **Tải xuống** bên cạnh bản xuất trên màn hình **Xuất dữ liệu**. Bạn nhận được một tệp có đuôi `.json`. Hãy giữ nó ở nơi bạn sẽ tìm lại được.
:::
::::

:::warning
Tệp này không được mã hóa. Nó chứa mọi thứ trong tài khoản Monica Classic của bạn, nên bất kỳ ai có được nó đều đọc được tất cả. Hãy xóa nó khi việc nhập đã xong.
:::

## Đọc tệp trong Monica

Monica đọc toàn bộ tệp trước và cho bạn biết nó chứa gì. Bước này không ghi gì cả.

::::steps
:::step title="Mở Nhập khẩu"
Trong Monica, mở phần cài đặt của bạn và chọn **Nhập khẩu**.
:::

:::step title="Chọn tệp"
Chọn tệp `.json` bạn đã tải trong **Tệp cần nhập**, rồi chọn **Đọc tệp này**. Monica hỏi mật khẩu hoặc khóa truy cập của bạn trước, vì tệp chứa cả một tài khoản. Tệp có thể nặng tới 512 MB.
:::

:::step title="Kiểm tra tệp chứa gì"
Màn hình **Nhập từ Monica 4** mở ra. Dưới **Tệp chứa gì**, Monica đếm từng loại thứ trong tệp: liên hệ, lời nhắc, ghi chú, hoạt động, quan hệ và nhiều thứ khác. Chỗ nào có thứ sẽ không được chuyển sang, số đếm nói rõ ngay bên cạnh.

::screenshot{label="Màn hình Nhập từ Monica 4, báo tệp đã được đọc, với Tệp chứa gì liệt kê số lượng liên hệ, lời nhắc, cuộc gọi, hoạt động, địa chỉ, ghi chú và các loại khác" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Nếu Monica không đọc được tệp, nó nói rõ lý do, và không có gì được ghi. Lý do thường gặp nhất là tệp không phải bản xuất JSON của Monica Classic, chẳng hạn bản xuất SQL. Hãy xuất lại dưới dạng JSON và tải tệp mới lên.

## Vì sao một số thứ sẽ không được chuyển sang

Dưới **Vì sao một số thứ sẽ không được chuyển sang**, Monica nêu lý do và số lượng thứ mà mỗi lý do bao gồm. Hai lý do bạn sẽ gặp nhiều nhất là:

- **Cùng một quan hệ, nhìn từ phía bên kia, chỉ được chuyển sang một lần.** Monica Classic ghi mỗi quan hệ hai lần, một lần từ mỗi người. Ross là cha mẹ của Emma, và Emma là con của Ross: Monica ghi điều đó một lần, và nó hiện trên cả hai trang.
- **Không có gì thuộc loại này được lưu trong kho.** Một số thứ thuộc về tài khoản Monica Classic chứ không thuộc về những người trong đó, chẳng hạn các người dùng khác của nó, lịch sử thay đổi và các quy tắc nhắc. Monica không có chỗ cho chúng trong một kho.

Hãy đọc danh sách này trước khi bắt đầu. Nếu có thứ bạn quan tâm nằm trong đó, bạn vẫn có thể giữ tệp và quyết định sau.

## Chọn nơi dữ liệu đi tới

::::steps
:::step title="Chọn một kho"
Dưới **Nơi tệp sẽ vào**, trong **Kho**, giữ **Một kho mới** để đưa mọi thứ vào một kho riêng, và đặt tên cho nó trong **Tên của kho mới**. Hoặc chọn một kho bạn đã có để thêm những người này vào đó.

::screenshot{label="Bảng Nơi tệp sẽ vào, với Một kho mới được chọn, tên Monica 4 cho kho mới, Không ai trong số này là tôi được chọn dưới Liên hệ nào trong số này là bạn, dung lượng lưu trữ còn lại và nút Bắt đầu nhập" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Cho biết liên hệ nào là bạn"
Trong **Liên hệ nào trong số này là bạn**, chọn liên hệ đại diện cho bạn trong Monica Classic, nếu có. Liên hệ đó nhập vào kho cùng bạn, và những gì bạn đã ghi về chính mình không bị ghi đè. Nếu không, chọn **Không ai trong số này là tôi**.
:::

:::step title="Bắt đầu nhập"
Chọn **Bắt đầu nhập**. Monica hiện tiến độ và ghi tệp vào kho. Bạn có thể rời màn hình: Monica gửi thư cho bạn khi xong.
:::
::::

Khi gói của bạn cho phép thêm một kho, lần đầu nên chọn kho mới cho an toàn hơn. Mọi thứ từ Monica Classic ở cùng nhau, và nếu kết quả không như ý, bạn có thể xóa kho đó mà không đụng tới thứ gì khác, như @doc(vaults.delete) giải thích.

Nếu bạn không muốn tiếp tục, chọn **Bỏ lần nhập này** ở cuối màn hình. Tệp đã tải lên bị xóa, và không có gì được ghi vào bất kỳ kho nào. Một tệp bạn không bắt đầu cũng không bỏ sẽ bị bỏ sau bảy ngày.

:::note
Nếu bạn nhập cùng một tệp hai lần, Monica cảnh báo rằng nó đã được nhập trước đó. Nhập lại sẽ thêm bản sao thứ hai của mọi thứ trong tệp.
:::

## Kiểm tra những gì đã chuyển sang

Khi việc nhập xong, màn hình báo **Lần nhập đã xong.** và hiện **Những gì đã chuyển sang**, theo từng loại, với số đã chuyển sang và số bị bỏ qua.

::screenshot{label="Màn hình Nhập từ Monica 4 đã hoàn tất, với bảng Những gì đã chuyển sang liệt kê cho từng loại bao nhiêu đã chuyển sang và bao nhiêu bị bỏ qua" src="5-settings.accountImports.show--finished.webp"}

Dưới **Bị bỏ qua, và lý do**, Monica liệt kê những thứ không được chuyển sang, mỗi thứ kèm lý do. Chẳng hạn, một lời nhắc cho một ngày duy nhất đã qua thì bị bỏ qua, ảnh và tài liệu cũng vậy khi phiên bản Monica này không lưu tệp.

Chọn **Mở kho** để xem những người của bạn. Bạn có thể tìm lại lần nhập này bất cứ lúc nào dưới **Các lần nhập trước**, trên màn hình **Nhập khẩu**.

Nếu bạn dừng một lần nhập khi nó đang chạy, bằng **Dừng lần nhập**, Monica xóa mọi thứ nó đã ghi cho tới lúc đó, và tài khoản của bạn trở lại như trước khi nó bắt đầu.

## Làm gì tiếp theo

- Xem qua những người của bạn trong kho, như @doc(contacts.list) chỉ dẫn.
- Nếu cùng một người đã có sẵn trong Monica, @doc(duplicates.review) tìm họ giúp bạn.
- Đọc @doc(concepts.model) để xem những người bạn đã đưa sang được tổ chức ra sao.
