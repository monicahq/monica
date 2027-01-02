---
id: import.vcard
title: Nhập một tệp vCard
description: Đưa các liên hệ của một tệp .vcf vào một kho, xem trước tệp chứa gì, và chọn điều xảy ra với những người kho đã có.
slug: nhap-mot-tep-vcard
section: chia-se-xuat-va-dong-bo
last_updated: 2026-12-20
---

# Nhập một tệp vCard

Tệp vCard, có đuôi `.vcf`, là thứ mà điện thoại, nhà cung cấp email hoặc một ứng dụng danh bạ khác xuất ra. Nó chứa một liên hệ hoặc nhiều liên hệ. Monica đọc nó, cho thấy nó chứa gì, và thêm các liên hệ vào một kho sau khi bạn xác nhận.

Bạn có thể bắt đầu việc nhập ở hai nơi:

- **Từ trang Người của một kho.** Các liên hệ vào kho đó, và không có gì hỏi bạn nơi đến.
- **Từ màn hình Nhập khẩu trong cài đặt của bạn.** Bạn chọn kho, hoặc đặt tên cho một kho mới, sau khi tệp được đọc.

## Trước khi bắt đầu

- **Một cách để xác nhận đó là bạn.** Khi bạn chọn **Đọc tệp này**, Monica yêu cầu bạn xác nhận đó là bạn, bằng mật khẩu, khóa truy cập hoặc một liên kết gửi tới địa chỉ email của bạn.
- **Một kho cho các liên hệ, hoặc chỗ cho một kho mới.** Gói miễn phí giới hạn số liên hệ và kho mà một tài khoản có, như @doc(reference.limits) liệt kê. Nếu tệp vượt một giới hạn, Monica từ chối bắt đầu và nói rõ giới hạn nào.

## Nhập tệp vào một kho

::::steps
:::step title="Mở việc nhập từ kho"
Mở kho, rồi **Người**. Trong menu bên cạnh **Thêm một người**, chọn **Nhập một tệp vCard**. Màn hình nêu tên kho mà các liên hệ sẽ vào.
:::

:::step title="Chọn tệp"
Chọn tệp `.vcf` của bạn và bấm **Đọc tệp này**. Chưa có gì được ghi. Monica liệt kê tệp chứa bao nhiêu liên hệ và chúng mang bao nhiêu email, số điện thoại, địa chỉ và ảnh.
:::

:::step title="Bắt đầu việc nhập"
Kho được hiển thị, và không đổi được. Bấm **Bắt đầu nhập**. Khi xong, bạn nhận một email và màn hình cho thấy bao nhiêu liên hệ đã được đưa vào và những thẻ nào bị bỏ qua.
:::
::::

Cách này chỉ nhận tệp vCard. Một bản xuất của Monica gửi từ một kho sẽ bị từ chối sau khi đọc, và lý do hướng bạn tới màn hình Nhập khẩu trong cài đặt.

## Nhập tệp từ cài đặt

::::steps
:::step title="Mở màn hình nhập"
Mở **Cài đặt**, rồi **Nhập khẩu**. Màn hình liệt kê từng loại tệp nó nhận: một bản xuất của Monica 4 và một bản xuất của Monica, cả hai có đuôi `.json`, và một tệp vCard, có đuôi `.vcf`.
:::

:::step title="Chọn tệp"
Chọn tệp `.vcf` của bạn và bấm **Đọc tệp này**. Chưa có gì được ghi, và Monica liệt kê tệp chứa gì.
:::

:::step title="Chọn kho"
Chọn một kho có sẵn, hoặc đặt tên cho một kho mới. Một tệp vCard không bao giờ hỏi liên hệ nào là bạn, vì nó không nêu tên ai.
:::

:::step title="Bắt đầu việc nhập"
Bấm **Bắt đầu nhập**. Khi xong, bạn nhận một email và màn hình cho thấy bao nhiêu liên hệ đã được đưa vào và những thẻ nào bị bỏ qua.
:::
::::

## Khi kho đã có những người đó

Mỗi liên hệ được nhập nhớ mã định danh của thẻ mà nó đến từ đó. Khi kho đã có các liên hệ được tạo từ các thẻ của tệp này, Monica cho biết bao nhiêu liên hệ và hỏi một lần cho tất cả:

- **Bỏ qua họ.** Đây là lựa chọn đã được chọn sẵn.
- **Thêm lại họ dưới dạng liên hệ mới.** Khi đó mỗi cặp xuất hiện trên màn hình Bản trùng, nơi bạn có thể hợp nhất chúng.

Việc nhập chỉ thêm liên hệ. Nó không bao giờ thay đổi, hợp nhất vào hay thay thế một liên hệ mà kho đã có.

## Những gì được đưa vào

Mọi tên, địa chỉ email, số điện thoại, địa chỉ bưu điện, sinh nhật và ảnh nhúng đều được đưa vào. Những gì mẫu liên hệ không có trường cho vẫn ở lại trên thẻ của liên hệ, và báo cáo có đếm chúng. Một ảnh được cho dưới dạng địa chỉ web không được tải xuống, và báo cáo đếm nó là không được đưa vào.

Một số thẻ bị bỏ qua, và báo cáo liệt kê từng thẻ kèm vị trí của nó trong tệp và tên nó mang:

- một thẻ bị hỏng hoặc bị cắt cụt;
- một thẻ không có tên, tổ chức, biệt danh, địa chỉ email hay số điện thoại;
- một thẻ nhóm, liệt kê các thẻ khác làm thành viên.

Mọi thẻ của tệp hoặc được nhập hoặc được liệt kê, nên không có thẻ nào biến mất trong im lặng.

## Hoàn tác một lần nhập

Trong lúc việc nhập đang ghi, bấm **Dừng lần nhập**, rồi **Dừng và hoàn tác**, để xóa mọi thứ nó đã ghi. Tài khoản của bạn được giữ như trước khi nó bắt đầu.

## Các bước tiếp theo

- @doc(export.vcard) để đưa một liên hệ ra thành tệp.
- @doc(import.monica-classic) để chuyển từ Monica Classic.
