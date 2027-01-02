---
id: reference.limits
title: Giới hạn và giá trị mặc định
description: Tra cứu mọi con số Monica dùng, chẳng hạn độ dài mật khẩu, thời hạn liên kết và dung lượng lưu trữ, và ai có thể đổi từng con số.
slug: gioi-han-va-mac-dinh
section: tra-cuu
last_updated: 2026-12-20
---

# Giới hạn và giá trị mặc định

Mọi con số Monica dùng. **Ai có thể đổi nó** cho biết nó giống nhau ở mọi nơi, hay do người vận hành Monica của bạn đặt, trên màn hình cấu hình của người quản trị hoặc trong cấu hình của bản chạy. Khi một màn hình hay một thư nêu một con số, con số đó là con số áp dụng cho bạn.

## Đăng nhập

| Gì | Mặc định | Ai có thể đổi nó |
| --- | --- | --- |
| Mật khẩu | Ít nhất 12 ký tự, gồm chữ hoa, chữ thường, một chữ số và một ký hiệu, và không là mật khẩu đã biết từ một vụ rò rỉ. Ít nhất 8 ký tự trên một bản chạy không chạy ở môi trường production | Cố định |
| Ghi nhớ tôi | 400 ngày | Người quản trị |
| Liên kết đăng nhập | Dùng một lần, trong 5 phút | Người quản trị, người cũng có thể tắt các liên kết |
| Liên kết để chọn mật khẩu mới | Có hiệu lực 60 phút, mỗi phút một liên kết mới | Cố định |
| Liên kết để xác nhận địa chỉ thư của bạn | Có hiệu lực 60 phút | Cố định |
| Số lần sai mật khẩu trước khi tạm dừng | 5 lần với cùng một địa chỉ từ cùng một nơi | Cố định |
| Yêu cầu một liên kết, một mật khẩu mới, một lời xác nhận hoặc một mã hai lớp | 6 lần một phút | Cố định |
| Mã phục hồi | 8 mã, mỗi mã 10 ký tự, mỗi mã dùng một lần | Cố định |
| Xác nhận đúng là bạn, trước một thay đổi nhạy cảm | Kéo dài 3 giờ | Cấu hình bản chạy |

## Gói miễn phí trên monicahq.com

| Gì | Mặc định | Ai có thể đổi nó |
| --- | --- | --- |
| Kho | 1 | Người quản trị |
| Liên hệ, trên mọi kho | 30, không tính các liên hệ chưa đầy đủ và liên hệ đại diện cho bạn | Người quản trị |
| Dung lượng lưu trữ | 100 MB | Người quản trị |
| Dung lượng lưu trữ với quyền truy cập đầy đủ | 10 GB | Người quản trị |

Một bản chạy do ai đó tự vận hành trên máy chủ của họ không có những giới hạn này.

## Tệp và ảnh

| Gì | Mặc định | Ai có thể đổi nó |
| --- | --- | --- |
| Một tệp | Tới 10 MB | Người quản trị |
| Ảnh của một người, hoặc ảnh của chính bạn | JPEG, PNG hoặc WebP, tới 5 MB | Cố định |
| Ảnh thêm vào một trường hình ảnh | Giữ nguyên như đã tải lên. Có thể thu nhỏ về một kích thước đặt trước và lưu thành WebP | Cấu hình bản chạy |
| Một tệp đã tách khỏi bản ghi của nó | Được giữ 30 ngày trước khi bị xóa | Người quản trị |

## Lời nhắc và thông báo

| Gì | Mặc định | Ai có thể đổi nó |
| --- | --- | --- |
| Các ngày được lên lịch trước | 90 ngày | Người quản trị |
| Kiểm tra những gì đến hạn | Mỗi 5 phút | Cố định |
| Số lần cố gửi một thông báo | 3 | Người quản trị |
| Số lần thất bại trước khi một kênh bị tắt | 5 lần liên tiếp | Người quản trị |
| Mã để chứng minh một số điện thoại | 6 chữ số, có hiệu lực 10 phút, 5 lần thử, 3 lần gửi | Cấu hình bản chạy |
| Thông báo được giữ trong ứng dụng | 12 tháng | Người quản trị |
| Khoảng cách của một lời nhắc lặp lại | Tới 99 tuần, tháng hoặc năm | Cố định |

## Chia sẻ

| Gì | Mặc định | Ai có thể đổi nó |
| --- | --- | --- |
| Khi một liên kết chia sẻ ngừng hoạt động | Sau 7 ngày, sau 30 ngày, sau 3 tháng, hoặc không bao giờ | Cố định |
| Lượt truy cập một liên kết chia sẻ | Được giữ vĩnh viễn | Cấu hình bản chạy |

## Tập lệnh, điện thoại và trợ lý

| Gì | Mặc định | Ai có thể đổi nó |
| --- | --- | --- |
| Yêu cầu API và đồng bộ điện thoại | 60 lần một phút cho mỗi người, dùng chung | Cố định |
| Yêu cầu của trợ lý AI | 60 lần một phút cho mỗi khóa API hoặc trợ lý đã kết nối trên monicahq.com, không giới hạn trên một bản chạy do người khác vận hành | Cấu hình bản chạy |
| Số mục mỗi trang trong API | 25, và tối đa 100 | Người quản trị |
| Khóa API | Không bao giờ hết hạn | Cố định |

## Ngôn ngữ

Monica có 33 ngôn ngữ. Xem @doc(account.preferences).
