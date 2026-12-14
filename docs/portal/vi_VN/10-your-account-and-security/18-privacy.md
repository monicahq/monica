---
id: concepts.privacy
title: Monica lưu giữ gì và ai xem được
description: Xem Monica lưu gì về bạn và các liên hệ của bạn, người quản trị xem được và không xem được gì, và điều gì rời khỏi tài khoản của bạn.
slug: quyen-rieng-tu
section: tai-khoan-va-bao-mat
last_updated: 2026-11-27
---

# Monica lưu giữ gì và ai xem được

Điều gì được lưu về bạn và những người bạn ghi lại, và ai truy cập được nó.

## Tài khoản của bạn chỉ thuộc về bạn

Một tài khoản chứa một người. Không ai khác đăng nhập vào nó, và không ai tham gia các kho của bạn. Những người bạn viết về không bao giờ được báo, và không có quyền truy cập vào những gì bạn đã viết. @doc(concepts.model) giải thích ý tưởng này.

## Người quản trị Monica của bạn thấy gì

Mỗi bản chạy của Monica, kể cả monicahq.com, có những người quản trị trông nom nó: các tài khoản, dung lượng lưu trữ và các thiết lập của nó. Màn hình của họ cho thấy một tài khoản là gì, không bao giờ cho thấy bên trong các kho của nó có gì:

- **Họ thấy:** tên và địa chỉ thư của bạn, thời điểm tài khoản được tạo và đăng nhập lần cuối, cách bạn đăng nhập và xác thực hai lớp có bật hay không, bạn có bao nhiêu kho và liên hệ, và bạn dùng bao nhiêu dung lượng lưu trữ.
- **Họ không bao giờ thấy qua màn hình của họ:** các liên hệ của bạn, những gì bạn viết về họ, các lời nhắc hay các tệp của bạn.

Một trợ lý được kết nối với tài khoản của bạn cũng có thể gửi cho những người quản trị một báo cáo về một công cụ không hoạt động. Nó được yêu cầu bỏ các chi tiết về kho của bạn ra, nhưng nó viết gì là tùy trợ lý. Xem @doc(security.assistants).

Những gì một người quản trị làm với một tài khoản, chẳng hạn tắt nó, được ghi lại dưới tên của họ. Một người quản trị cũng có thể xóa một tài khoản và mọi thứ trong đó, thường vì chủ tài khoản đã nhờ bộ phận hỗ trợ làm vậy. Bản ghi về việc đó chỉ giữ số tài khoản và không giữ gì khác về bạn.

## Điều gì rời khỏi tài khoản của bạn, và chỉ khi bạn chọn

- **Một liên kết chia sẻ** cho người giữ nó xem một liên hệ, với những gì bạn đã chọn. @doc(sharing.what-a-link-shows) liệt kê chính xác là những gì.
- **Một tệp vCard** chứa một liên hệ, kể cả các trường được đánh dấu là nhạy cảm. Xem @doc(export.vcard).
- **Một khóa API hoặc một trợ lý đã kết nối** hành động thay bạn, với quyền truy cập của bạn. Xem @doc(integrations.overview).

## Các trường được đánh dấu là nhạy cảm

Một trường được đánh dấu là nhạy cảm trong một mẫu bị ẩn trên màn hình cho đến khi bạn hiện nó. Nó bị bỏ khỏi các liên kết chia sẻ trừ khi bạn đưa nó vào, bị bỏ khỏi sổ địa chỉ trên điện thoại của bạn trừ khi khóa cho phép, và bị bỏ khỏi các cột của danh sách mọi người. Nó không phải một ổ khóa: bất kỳ ai đăng nhập vào tài khoản của bạn đều có thể hiện nó.

## Cách giữ các bí mật

- **Mật khẩu của bạn** được lưu ở dạng đã xáo trộn, nên không thể đọc lại, kể cả bởi một người quản trị.
- **Việc ghép xác thực hai lớp và các mã phục hồi của bạn** được lưu ở dạng mã hóa.
- **Liên kết đăng nhập, liên kết chia sẻ và khóa API** được lưu ở dạng đã xáo trộn. Đó là lý do Monica chỉ hiện mỗi khóa và mỗi liên kết chia sẻ một lần.

## Monica ghi lại gì về bạn

@doc(account.logs, "Nhật ký") của bạn giữ mọi hành động trên tài khoản của bạn, kèm thời điểm và địa chỉ internet, và một bản sao của mọi thư đã gửi cho bạn, không có các liên kết của nó. Bạn có thể đọc chúng bất cứ lúc nào. Chúng bị xóa cùng tài khoản của bạn.

## Ai chịu trách nhiệm

Trên monicahq.com, chúng tôi vận hành dịch vụ, và [điều khoản](https://monicahq.com/terms) cùng [chính sách quyền riêng tư](https://monicahq.com/privacy) của chúng tôi được áp dụng. Trên một bản chạy do ai đó tự vận hành trên máy chủ của họ, họ giữ dữ liệu của bạn và quyết định cách nó được lưu giữ và sao lưu.
