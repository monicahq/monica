---
id: customise.possession-conditions
title: Cho biết tình trạng của đồ đạc
description: Đặt các tình trạng mà một tài sản có thể ở, từ tốt nhất đến tệ nhất, mỗi tình trạng có một màu.
slug: cho-biet-tinh-trang-cua-do-dac
section: mau-va-tuy-chinh
last_updated: 2026-12-20
---

# Cho biết tình trạng của đồ đạc

Tình trạng tài sản cho biết một món đang ở trạng thái nào: **Mới**, **Đã qua sử dụng**, **Hỏng**. Một @doc(customise.possession-types, "loại") cho biết một món là gì, một @doc(customise.locations, "vị trí") cho biết nó ở đâu, một @doc(customise.possession-tags, "từ khóa") cho biết điều bạn muốn nhớ về nó, còn tình trạng cho biết nó đã giữ được ra sao. Tình trạng thuộc về tài khoản của bạn, nên mọi kho dùng chung một danh sách.

Mở phần thiết lập của bạn, và dưới **Tài sản** chọn **Tình trạng tài sản**.

Tài khoản của bạn bắt đầu với sáu tình trạng, từ tốt nhất đến tệ nhất: **Mới**, **Như mới**, **Đã qua sử dụng**, **Cũ mòn**, **Bị hư hại** và **Hỏng**. Chúng được viết bằng ngôn ngữ bạn dùng khi tạo tài khoản, và bạn có thể đổi, dời hoặc xóa bất kỳ tình trạng nào.

Một tài sản chưa có tình trạng riêng. Danh sách được đưa ra khi bạn ghi tình trạng trước và sau một @doc(customise.possession-maintenance, "việc bảo trì"), và tình trạng một @doc(customise.possession-loans, "khoản cho mượn") rời đi và quay về.

## Thêm một tình trạng

::::steps
:::step title="Đặt tên"
Dưới **Thêm tình trạng**, gõ `Hoàn hảo` vào **Tên**. Một tình trạng dài tối đa 50 ký tự.

::screenshot{label="Màn hình Tình trạng tài sản, với biểu mẫu Thêm tình trạng phía trên danh sách các tình trạng từ Mới đến Hỏng" src="1-settings.possessionConditions.index.webp"}
:::

:::step title="Chọn biểu tượng và màu"
Chọn **Biểu tượng** để chọn một hình, hoặc **Không biểu tượng** nếu không muốn dùng. Chọn **Màu** để chọn một trong tám màu. Bản xem trước bên dưới cho thấy tình trạng sẽ trông thế nào.
:::

:::step title="Thêm"
Chọn **Thêm tình trạng**, hoặc nhấn Enter. Tình trạng được thêm vào cuối danh sách dưới **Các tình trạng của bạn**.
:::
::::

Hai tình trạng không được trùng tên, kể cả khi viết hoa khác nhau: khi **Đã qua sử dụng** có trong danh sách, `đã qua sử dụng` bị từ chối.

## Sắp xếp thứ tự

Danh sách đọc từ tốt nhất đến tệ nhất, và thứ tự do bạn quyết định. Kéo một tình trạng bằng tay cầm của nó sang chỗ khác, hoặc dùng các nút **Chuyển lên** và **Chuyển xuống** của nó, cũng dùng được bằng bàn phím. Sau khi di chuyển, tiêu điểm vẫn ở tình trạng bạn vừa chuyển.

## Đổi hoặc xóa một tình trạng

Chọn **Sửa** trên một tình trạng để đổi tên, biểu tượng hoặc màu của nó, rồi **Lưu thay đổi**. **Hủy**, hoặc phím Escape, giữ nó như cũ. Tình trạng giữ nguyên vị trí của nó trong danh sách.

Chọn **Xóa** trên một tình trạng, rồi xác nhận. Việc xóa không thể hoàn tác, và các tình trạng phía sau nó dịch lên để lấp chỗ trống. Nếu bạn xóa cả sáu, chúng sẽ không được thêm lại.

## Từ API hoặc một trợ lý

Mọi việc trên màn hình này cũng làm được qua [tài liệu tham khảo API](/docs/api) và bằng một trợ lý được kết nối như [hướng dẫn MCP](/docs/mcp) giải thích.
