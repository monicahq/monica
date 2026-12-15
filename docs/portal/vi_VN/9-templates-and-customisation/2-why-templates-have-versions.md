---
id: templates.versions
title: Vì sao mẫu có các bản
description: Tìm hiểu vì sao công bố một bản mẫu mới không làm đổi các liên hệ của bạn, và chúng bắt kịp khi bạn muốn như thế nào.
slug: vi-sao-mau-co-cac-ban
section: mau-va-tuy-chinh
last_updated: 2026-09-29
---

# Vì sao mẫu có các bản

Vì sao đổi một mẫu không làm đổi các liên hệ của bạn, và chúng bắt kịp khi bạn muốn như thế nào.

## Mẫu được công bố theo từng bản

Mẫu là hình dạng của trang một liên hệ: các tab, các mục trên mỗi tab và các trường trong mỗi mục. @doc(concepts.model) giải thích ý tưởng này.

Bạn không bao giờ sửa trực tiếp một mẫu. Bạn làm việc trên một **bản nháp**, không liên hệ nào dùng nó, và khi sẵn sàng thì bạn **công bố** nó. Công bố sẽ đóng băng bản đó đúng như hiện có. Lần thay đổi kế tiếp mở một bản nháp mới bên cạnh, và nó trở thành bản kế tiếp khi bạn công bố.

Một mẫu có tối đa một bản nháp tại một thời điểm. **Lịch sử các bản** của nó liệt kê mọi bản, ngày công bố, nội dung của bản và điều đã thay đổi so với bản trước.

## Liên hệ giữ nguyên bản của mình

Mỗi liên hệ trỏ tới một bản của một mẫu. Khi bạn công bố bản 2, các liên hệ đang ở bản 1 vẫn ở bản 1. Trang của họ trông đúng như trước, và không có gì bạn đã viết bị dời đi.

Một liên hệ mới bắt đầu từ bản mà kho của nó chọn làm mặc định, và bản đó giữ nguyên sau khi bạn công bố một bản mới hơn. Để các liên hệ mới bắt đầu từ bản 2, hãy chọn nó trong phần thiết lập của kho, như @doc(vaults.settings) hướng dẫn. Những liên hệ đã viết chỉ bắt kịp khi bạn chuyển họ, từng người một, bằng **Áp dụng bản 2** trên trang của họ. @doc(templates.apply-new-version) chỉ cách làm.

Giả sử bạn công bố bản 2 của mẫu bạn bè, với một mục mới là **Chúng tôi đã gặp nhau như thế nào**. Rachel, được ghi từ năm ngoái, vẫn hiện bản 1 cho đến khi bạn áp dụng bản 2 cho cô ấy. Khi bạn chọn bản 2 trong phần thiết lập của kho, những người bạn thêm từ lúc đó sẽ bắt đầu từ bản này.

## Vì sao lại hoạt động như vậy

Chúng tôi nghĩ rằng không có gì nên thay đổi ngay dưới chân bạn. Một mẫu được nhiều liên hệ dùng chung, và nếu không có các bản thì một thay đổi sẽ sắp xếp lại tất cả trang của họ cùng lúc, có thể làm ẩn đi điều bạn từng dựa vào. Các bản khiến mỗi thay đổi đều có chủ ý, và cho bạn xem tác dụng của nó trên một người trước khi chuyển những người khác.

## Không có gì bạn đã viết bị mất

Chuyển một liên hệ sang bản khác không bao giờ xóa một câu trả lời nào:

- **Trước khi chuyển**, Monica chụp lại một bản lưu của liên hệ, để **Lịch sử các bản** của liên hệ cho thấy những bản nó đã dùng và đưa nó trở lại một bản trước.
- **Câu trả lời cho một trường mà bản mới không còn có** được để sang một bên, không bị xóa. Nó chờ dưới **Câu trả lời cho những câu hỏi không còn được hỏi**, và tự quay lại nếu trường đó xuất hiện trở lại. @doc(contacts.edit) chỉ nơi tìm những câu trả lời này.

## Các bước tiếp theo

- @doc(templates.build-your-own, "Xây dựng mẫu liên hệ của riêng bạn").
- @doc(templates.apply-new-version, "Chuyển một liên hệ sang bản mới").
