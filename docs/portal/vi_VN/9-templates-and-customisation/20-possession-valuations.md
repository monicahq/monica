---
id: customise.possession-valuations
title: Ghi lại một tài sản đáng giá bao nhiêu
description: Ghi lại các ước tính xem một tài sản đáng giá bao nhiêu, mỗi ước tính theo ngày của nó, và xem giá trị đã thay đổi ra sao qua các năm.
slug: ghi-lai-mot-tai-san-dang-gia-bao-nhieu
section: mau-va-tuy-chinh
last_updated: 2026-11-20
---

# Ghi lại một tài sản đáng giá bao nhiêu

Định giá cho biết một trong các @doc(customise.possessions, "tài sản") của bạn đáng giá bao nhiêu vào một ngày nhất định, và con số đó đến từ đâu: ước tính của chính bạn, một lần thẩm định, một khai báo bảo hiểm, một kết quả đấu giá, một tin rao tương tự hoặc một lời trả giá bạn nhận được. Định giá mới nhất theo ngày là giá trị hiện tại của tài sản.

Monica Geller ước tính chiếc nhẫn của bà mình là $1,500 vào năm 2019, dựa trên các tin rao nhẫn tương tự. Vào tháng 3 năm 2026, một thợ kim hoàn thẩm định nó ở mức $2,100. Cô ghi cả hai, và lần thẩm định trở thành giá trị hiện tại của chiếc nhẫn.

Mở một tài sản và chọn **Định giá** trong danh sách các mục của nó. Con số bên cạnh cho biết có bao nhiêu định giá.

## Vì sao các định giá không bao giờ được sửa

Mỗi định giá được giữ đúng như bạn đã ghi, nên danh sách cho thấy giá trị đã thay đổi ra sao qua các năm. Để sửa một con số, hãy ghi một định giá mới thay vì đổi bản cũ. Một định giá có ngày trước định giá hiện tại sẽ đi vào lịch sử, và giá trị hiện tại vẫn ở nguyên chỗ.

Hãy dùng một định giá mỗi khi ai đó đưa ra một con số cho tài sản. **Giá trị khai báo** bạn nhập khi thêm tài sản là số tiền để thay thế nó; khi tài sản đã có một định giá, định giá đó thay chỗ nó ở mọi nơi hiện giá trị hiện tại.

## Đọc xem nó đáng giá bao nhiêu

Phần đầu của mục đọc lại giá trị:

- **Giá trị hiện tại**: số tiền của định giá mới nhất, kèm loại và ngày của nó.
- **Thay đổi so với lần trước**: tăng hay giảm bao nhiêu so với định giá trước đó.
- **Được bảo hiểm**: số tiền mà @doc(customise.possession-insurance, "bản ghi bảo hiểm") đang hiệu lực của nó bao. Khi số đó thấp hơn giá trị hiện tại, nó cho biết thấp hơn bao nhiêu.

Hai số tiền chỉ được so sánh khi cùng loại tiền. Không có gì được quy đổi.

**Tổng quan** của tài sản hiện cùng giá trị hiện tại đó, nó đến từ đâu và đã thay đổi thế nào, kèm liên kết để ghi một giá trị mới. Mục **Bảo hiểm** cũng so sánh giá trị được bảo hiểm với nó.

## Ghi một định giá

::::steps
:::step title="Mở biểu mẫu"
Trong **Định giá**, chọn **Ghi một định giá**. Bạn cũng có thể chọn **Ghi một định giá** trong menu bên cạnh **Sửa**, ở đầu trang tài sản.

::screenshot{label="Trang Định giá của Nhẫn đính hôn, với nút Ghi một định giá và lịch sử ba định giá của nó" src="1-possessions.valuations.index.webp"}
:::

:::step title="Cho biết con số đến từ đâu"
Chọn một **Loại**, **Ngày** mà con số áp dụng, và một **Độ tin cậy** nếu bạn biết nó chắc đến đâu: chắc chắn, có khả năng hoặc không chắc.
:::

:::step title="Nhập số tiền"
Điền **Số tiền** và **Tiền tệ** của nó. Một dòng bên dưới cho biết định giá làm thay đổi gì: nó có trở thành giá trị hiện tại không, và làm giá trị thay đổi bao nhiêu.
:::

:::step title="Lưu"
Thêm ai đã đưa ra con số, bằng cách nào, một số tham chiếu, một liên kết để kiểm tra, một ghi chú, hoặc một chứng nhận hay tin rao nếu muốn, rồi chọn **Thêm định giá**.
:::
::::

Loại, ngày, số tiền và loại tiền của nó là bắt buộc.

## Đọc lịch sử

Các định giá được liệt kê mới nhất trước, và định giá cho ra giá trị hiện tại được đánh dấu **Giá trị hiện tại**. Mỗi định giá cho biết loại, ngày, người đưa ra, số tiền và thay đổi thế nào so với định giá trước, rồi độ tin cậy, phương pháp, số tham chiếu, liên kết nguồn, ghi chú và các tài liệu đính kèm.

## Xóa một định giá

Chỉ xóa một định giá khi nó được ghi nhầm, chẳng hạn nhập hai lần. Chọn **Xóa**, và cảnh báo cho biết giá trị hiện tại sẽ thành gì khi nó mất đi.

:::warning
Việc xóa một định giá không thể hoàn tác, và các tài liệu đính kèm của nó mất theo.
:::

Chọn **Xóa** lần nữa để xác nhận, hoặc **Giữ lại** để để nó như cũ. Xóa một tài sản sẽ xóa các định giá của nó theo.

## Từ API hoặc một trợ lý

Định giá cũng có thể được liệt kê, ghi và xóa qua [tài liệu tham khảo API](/docs/api) và bằng một trợ lý được kết nối như [hướng dẫn MCP](/docs/mcp) giải thích.
