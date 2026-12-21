---
id: export.vcard
title: Xuất một liên hệ thành vCard
description: Tải một liên hệ xuống thành tệp .vcf mà mọi sổ địa chỉ đều nhập được, để trao nó một lần.
slug: xuat-mot-lien-he-thanh-vcard
section: chia-se-xuat-va-dong-bo
last_updated: 2026-12-20
---

# Xuất một liên hệ thành vCard

vCard là một tệp nhỏ, có đuôi `.vcf`, mà mọi sổ địa chỉ đều đọc được: ứng dụng danh bạ trên điện thoại, một chương trình email, hoặc một bản Monica khác. Hãy xuất khi bạn muốn trao một liên hệ một lần, hoặc giữ một bản sao của ai đó trước khi xóa họ.

## Xuất một liên hệ

::::steps
:::step title="Mở liên hệ"
Mở trang của người bạn muốn xuất, chẳng hạn Joey Tribbiani.
:::

:::step title="Xuất"
Mở menu bên cạnh **Sửa liên hệ** và chọn **Xuất dưới dạng vCard**. Trình duyệt tải xuống một tệp đặt theo tên liên hệ, chẳng hạn `joey-tribbiani.vcf`.

::screenshot{label="Phần đầu trang của Joey Tribbiani, với nút Sửa liên hệ và nút menu bên cạnh" src="1-contacts.show.webp"}
:::

:::step title="Mở ở nơi khác"
Mở tệp trên thiết bị hoặc trong chương trình sẽ nhận liên hệ. Hầu hết sổ địa chỉ nhập nó ngay.
:::
::::

## Tệp chứa gì

Tệp chứa những gì một sổ địa chỉ hiểu được: tên, biệt danh, sinh nhật và các ngày hằng năm khác, các địa chỉ email, các số điện thoại, các địa chỉ bưu điện, trang web, các danh mục và ảnh. Mọi thứ khác bạn đã viết trong Monica, chẳng hạn ghi chú, quan hệ và hoạt động, vẫn ở lại trong Monica.

:::warning
Tệp bao gồm các trường bạn đã đánh dấu là nhạy cảm. Ai nhận được nó đều đọc được chúng. Để chỉ chia sẻ một số chi tiết, hãy dùng @doc(sharing.create-link, "một liên kết chia sẻ") thay thế.
:::

## Nhiều hơn một liên hệ

- **Một nhóm.** Trên trang của một nhóm, mở menu bên cạnh **Thêm một người** và chọn **Xuất dưới dạng vCard**. Tệp chứa thẻ của chính nhóm, rồi một thẻ cho mỗi người trong đó.
- **Cả một kho hoặc cả tài khoản của bạn.** **Xuất** trong thiết lập của bạn, hoặc **Xuất kho này** trong thiết lập của kho, chuẩn bị một bản xuất Monica, một tệp `.json` chứ không phải vCard, mà bạn có thể tải về trong bảy ngày.

Để đưa một tệp liên hệ vào, làm theo @doc(import.vcard). Để đưa liên hệ vào từ điện thoại, hoặc luôn giữ điện thoại và một kho khớp nhau, hãy thiết lập [CardDAV và CalDAV](/docs/carddav). Nó chạy theo cả hai chiều.

## Các bước tiếp theo

- @doc(integrations.overview, "Kết nối Monica với các công cụ khác") để đồng bộ liên tục.
