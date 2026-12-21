---
id: customise.possession-types
title: Mô tả những thứ bạn sở hữu
description: Thiết lập các loại đồ bạn sở hữu và những chi tiết mỗi loại mang, dùng chung cho mọi kho của tài khoản.
slug: loai-tai-san
section: mau-va-tuy-chinh
last_updated: 2026-12-20
---

# Mô tả những thứ bạn sở hữu

Một loại tài sản là một kiểu đồ bạn sở hữu, chẳng hạn **Sách**, **Ô tô** hay **Nhạc cụ**. Nó cho biết một món đồ thuộc loại đó mang những chi tiết nào: một tác giả, một biển số, một cách lên dây. Các loại thuộc về tài khoản của bạn, nên mọi kho đều thấy những loại giống nhau.

Mở phần thiết lập của bạn, và dưới **Tài sản** hãy chọn **Loại tài sản**.

## Các loại bạn có sẵn lúc đầu

Tài khoản của bạn đi kèm 25 loại đã viết sẵn, mỗi loại có những trường phù hợp và một biểu tượng đúng kiểu: **Sách**, **Truyện tranh**, **Đĩa vinyl**, **Tiền xu**, **Rượu vang**, **Ô tô**, **Xe đạp**, **Đồ gia dụng**, **Điện tử và máy tính**, **Nội thất**, **Trang sức**, **Nhạc cụ**, **Nhà ở** và nhiều loại khác. **Khác** không có trường nào, dành cho bất cứ thứ gì không hợp chỗ nào khác.

Chúng được viết bằng ngôn ngữ bạn chọn khi đăng ký. Chúng là của bạn như mọi loại bạn tạo: đổi tên, đổi các trường của chúng, hoặc xóa những loại bạn không cần. Một loại bạn đã xóa không quay lại.

Một loại mô tả một kiểu đồ. Nơi đồ được cất là danh sách riêng về @doc(customise.locations, "vị trí"), còn bản thân những món đồ là các @doc(customise.possessions, "tài sản") của bạn.

## Thêm một loại

::::steps
:::step title="Tạo nó"
Chọn **Loại mới**. Một loại tên **Loại chưa đặt tên** mở ra.
:::

:::step title="Đặt tên cho nó"
Trong **Tên**, gõ `Thiết bị văn phòng`, rồi rời khỏi trường. Chọn một màu dưới **Màu** và một biểu tượng dưới **Biểu tượng**. Một loại không có biểu tượng hiện một trang trắng.
:::

:::step title="Thêm các trường của nó"
Chọn **Thêm một trường**. Một trường văn bản xuất hiện; đặt tên nó là `Số sê-ri`. Chọn **Thêm một trường** lần nữa cho `Tình trạng`, đặt **Loại** của nó là **Chọn từ danh sách**, và thêm các lựa chọn `Mới`, `Đã dùng` và `Hỏng`.

::screenshot{label="Loại tài sản Điện tử và máy tính, hiển thị tên, màu và biểu tượng của nó, cùng các nhóm trường với các trường và loại của chúng" src="1-settings.possessionTypes.edit.webp"}
:::
::::

Mọi thay đổi được lưu ngay khi bạn rời khỏi một trường. Không có nút nào để bấm.

## Gộp các trường

Khi một loại có nhiều trường, hãy gom chúng dưới một cái tên. Chọn **Thêm một nhóm**, đặt tên `Mua sắm`, rồi dùng nút dấu cộng trên nhóm để thêm `Giá` và `Cửa hàng` vào trong.

Di chuyển một nhóm hoặc một trường bằng các nút lên và xuống của nó. Một trường di chuyển giữa các trường của nhóm mình, hoặc giữa các trường đứng riêng.

Bỏ một nhóm giữ lại các trường của nó. Chúng trở thành các trường đứng riêng, sau những trường đã có.

## Các kiểu trường

| Kiểu | Chứa |
| --- | --- |
| Văn bản | Vài từ, chẳng hạn một số sê-ri |
| Số | Một số lượng, chẳng hạn một công suất |
| Năm | Một năm, chẳng hạn năm sản xuất |
| Ngày | Một ngày, chẳng hạn ngày hết hạn bảo hành |
| Có hoặc không | Một trong hai câu trả lời |
| Chọn từ danh sách | Một trong các lựa chọn bạn đã viết |
| Đánh giá từ một đến năm | Một điểm số |

## Chia sẻ hoặc sao lưu một loại

Chọn **Xuất dưới dạng JSON** trên một loại để xem tệp của nó. Chép hoặc tải nó về. Tệp chứa tên, màu, biểu tượng, các nhóm và các trường, và không chứa gì bạn đã viết về một món đồ bạn sở hữu.

Để đưa một tệp vào, chọn **Nhập khẩu JSON** trên danh sách các loại, dán tệp và chọn **Kiểm tra tệp này**. Monica liệt kê mọi vấn đề nó tìm thấy trước khi tạo bất cứ thứ gì. Một tệp nhập được sẽ đến dưới dạng một loại mới, và các loại bạn đã có giữ nguyên.

## Xóa một loại

Ở cuối một loại, chọn **Xóa loại này**. Các nhóm và trường của nó đi theo, và mọi tài sản thuộc loại đó cũng vậy, cùng các chi tiết nó chứa. Việc này không thể hoàn tác.
