---
id: troubleshoot.limit-reached
title: Tôi chạm giới hạn
description: Tìm giới hạn mà Monica nêu khi từ chối thêm một kho, một liên hệ hoặc một tệp, và xem bạn có thể làm gì.
slug: toi-cham-gioi-han
section: khac-phuc-su-co
last_updated: 2026-09-29
---

# Tôi chạm giới hạn

Monica từ chối thêm một thứ gì đó, và nêu một giới hạn. Phần lớn giới hạn thuộc về gói miễn phí trên monicahq.com. Một phiên bản do ai đó tự chạy trên máy chủ của mình không có giới hạn nào trong số đó, trừ kích thước của một tệp và nhịp độ của các yêu cầu. @doc(reference.limits) liệt kê mọi con số.

Không có gì đã có trong tài khoản của bạn bị xóa khi bạn chạm một giới hạn. Monica chỉ từ chối việc thêm tiếp theo.

## Gói miễn phí giữ 1 kho

Bạn đã thử tạo kho thứ hai. Gói miễn phí trên monicahq.com giữ một kho. Hãy lấy quyền truy cập đầy đủ từ **Thanh toán** trong cài đặt của bạn, hoặc giữ mọi người trong kho bạn đang có. @doc(vaults.introduction) giải thích khi nào kho thứ hai có ích.

## Gói miễn phí giữ 30 liên hệ trên tất cả các kho

Bạn đã thử thêm một liên hệ vượt quá gói miễn phí. Các liên hệ một phần và liên hệ đại diện cho bạn không được tính. Bạn có thể:

- lấy quyền truy cập đầy đủ từ **Thanh toán** trong cài đặt của bạn;
- thêm ai đó như một @doc(contacts.add, "liên hệ một phần") thay thế, khi bạn chỉ cần một cái tên;
- hợp nhất những người được ghi hai lần, như @doc(duplicates.merge) chỉ rõ.

## This file would take the account past the storage it is allowed.

Ảnh và tệp được tính vào dung lượng lưu trữ của tài khoản bạn: 100 MB với gói miễn phí, và nhiều hơn với quyền truy cập đầy đủ. Hãy xóa các ảnh hoặc tệp bạn không còn cần, hoặc lấy quyền truy cập đầy đủ.

## Một tệp quá lớn

Một tệp đơn lẻ có thể lớn tới 10 MB theo mặc định, và ảnh của một người tới 5 MB. Hãy làm tệp nhỏ lại trước khi tải lên.

## Quá Nhiều Yêu Cầu

Một tập lệnh, một điện thoại hoặc một trợ lý đã gửi hơn 60 yêu cầu trong một phút thay cho bạn. API và đồng bộ điện thoại dùng chung hạn mức này. Hãy chờ một phút, rồi làm chậm tập lệnh lại. [Tài liệu tham khảo API](/docs/api) giải thích cách điều chỉnh nhịp độ các yêu cầu.

## Khi các con số khác đi

Người quản trị Monica của bạn có thể đặt các giới hạn khác. Khi họ làm vậy, thông báo bạn thấy nêu con số áp dụng cho bạn.
