---
id: reference.field-types
title: Các loại trường
description: Xem mọi loại trường mà một mẫu có thể chứa, từ văn bản ngắn đến thư và số điện thoại, và mỗi loại lưu gì.
slug: cac-loai-truong
section: tra-cuu
last_updated: 2026-12-05
---

# Các loại trường

Mọi loại trường bạn có thể thêm vào một mẫu, theo tên mà trình dựng hiện ra. @doc(templates.change) giải thích cách thêm một trường.

## Các trường chứa một câu trả lời

| Loại | Nó chứa gì | Ghi chú |
| --- | --- | --- |
| **Văn bản ngắn** | Một dòng văn bản, dài tới độ dài bạn đặt | |
| **Văn bản dài** | Nhiều dòng, cho bất cứ gì cần một đoạn văn | |
| **Số** | Một số, với giá trị nhỏ nhất, lớn nhất và số chữ số thập phân riêng | |
| **Khoảng thời gian** | Một khoảng thời gian, gõ bằng phút và hiện bằng tuần, ngày, giờ và phút | Từ một phút đến một năm. Điều gì lặp lại, chẳng hạn một lần thăm mỗi ba tháng, là một lời nhắc |
| **Có hoặc không** | Một ô đánh dấu | |
| **URL** | Một địa chỉ web | Được kiểm tra trước khi lưu |
| **Thư** | Một địa chỉ thư, và nó dùng để làm gì, chẳng hạn **Nhà** hoặc **Công việc** | Được kiểm tra trước khi lưu. Có thể nhận diện một người, để phát hiện bản trùng |
| **Điện thoại** | Một số điện thoại, lưu đúng như được viết, và nó dùng để làm gì | Có thể nhận diện một người, để phát hiện bản trùng |
| **Địa chỉ** | Đường, thành phố, mã bưu chính và quốc gia trong một khối, và nó dùng để làm gì | |
| **Danh sách chọn** | Một lựa chọn từ một danh sách giá trị, trong một menu đóng | Cần một danh sách giá trị |
| **Nút chọn** | Một lựa chọn từ một danh sách giá trị, tất cả hiện cùng lúc | Cần một danh sách giá trị. Tốt nhất khi dưới năm lựa chọn |
| **Chọn nhiều** | Nhiều lựa chọn từ cùng một danh sách giá trị | Cần một danh sách giá trị |
| **Ngày** | Một ngày chính xác | Có thể tạo ra một lời nhắc |
| **Ngày lặp lại** | Một ngày quay lại mỗi năm, chẳng hạn ngày sinh | Năm có thể không biết. Có thể tạo ra một lời nhắc |
| **Quan hệ bản ghi** | Một con trỏ tới bản ghi khác, chẳng hạn người chăm sóc thú cưng | Bạn chọn loại bản ghi nào nó được trỏ tới |
| **Tệp** | Mọi tệp tải lên, giới hạn ở các loại tệp bạn chấp nhận | Tính vào dung lượng lưu trữ |
| **Hình ảnh** | Một tệp tải lên được hiện thành hình ảnh trên bản ghi. Nó được giữ nguyên như đã tải lên, trừ khi người vận hành Monica của bạn đã đặt một kích thước: một ảnh JPEG, PNG hoặc WebP lớn hơn kích thước đó khi ấy được thu nhỏ về đó và lưu thành WebP, không còn dữ liệu EXIF | Tính vào dung lượng lưu trữ |
| **Ảnh đại diện** | Một ảnh duy nhất hiện ở đầu bản ghi | Tính vào dung lượng lưu trữ |

## Các trường để nhóm hoặc bố cục

| Loại | Nó làm gì |
| --- | --- |
| **Nhóm lặp** | Một nhóm trường được điền đi điền lại, chẳng hạn nhiều thư hoặc nhiều người chăm sóc. Một nhóm lặp không thể nằm trong một nhóm lặp khác |
| **Tiêu đề** | Một tiêu đề bên trong một mục |
| **Đường phân cách** | Một đường kẻ giữa hai nhóm trường |
| **Văn bản trợ giúp** | Một ghi chú cho người điền vào mục |

## Những tùy chọn mà trường nào cũng có

- **Bắt buộc**: mục không lưu được nếu thiếu nó.
- **Nhạy cảm**: bị ẩn trên màn hình cho đến khi hiện ra, và bị bỏ khỏi các liên kết chia sẻ trừ khi được đưa vào. Xem @doc(concepts.privacy).
- **Được làm nổi**: hiện ở phần đầu của bản ghi, cũng như trong mục của nó.
- **Văn bản trợ giúp** và **Chữ gợi ý**: hướng dẫn hiện cho người điền nó.

Loại của một trường được cố định khi đã thêm. Để đổi nó, hãy xóa trường và thêm một trường khác.

## Chưa có

Trình dựng cũng liệt kê các loại được đánh dấu **Muộn hơn**, hiện chưa chọn được: **Thẻ tự do**, **Quan hệ có nêu rõ vai**, **Tiền**, **Tên đầy đủ**, **Điểm đánh giá**, **Văn bản có định dạng**, **Màu**, **Vị trí địa lý** và **Giá trị tính ra**.
