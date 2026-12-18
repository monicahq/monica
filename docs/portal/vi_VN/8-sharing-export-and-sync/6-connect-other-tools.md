---
id: integrations.overview
title: Kết nối Monica với các công cụ khác
description: Chọn giữa đồng bộ điện thoại, API và một trợ lý AI để cho phần mềm khác truy cập các bản ghi của bạn.
slug: ket-noi-monica-voi-cac-cong-cu-khac
section: chia-se-xuat-va-dong-bo
last_updated: 2026-12-18
---

# Kết nối Monica với các công cụ khác

Monica có ba cách để phần mềm khác truy cập những gì bạn đã ghi. Chúng khác nhau ở người dùng và những gì chúng làm được. Các hướng dẫn được liên kết bên dưới chứa chi tiết; trang này giúp bạn chọn một cách.

## Điện thoại và máy tính của bạn: CardDAV và CalDAV

Dùng cách này để xem các liên hệ Monica trong các ứng dụng danh bạ và lịch bạn đã dùng.

- **Liên hệ** đồng bộ theo cả hai chiều. Mỗi kho hiện ra như một sổ địa chỉ. Một người bạn thêm trên điện thoại xuất hiện trong Monica, và một thay đổi trong Monica đến được điện thoại.
- **Lịch** chỉ để đọc. Mỗi kho cung cấp một lịch các ngày lặp lại, chẳng hạn sinh nhật, và một danh sách các lời nhắc đang chờ trả lời, cho các ứng dụng hỗ trợ danh sách công việc.

Thiết lập bằng [CardDAV và CalDAV](/docs/carddav).

## Các tập lệnh của riêng bạn: API

Dùng cách này khi bạn viết một chương trình đọc hoặc thay đổi các bản ghi của mình, chẳng hạn để nhập người từ một hệ thống khác. API trả lời bằng JSON, và một tập lệnh đăng nhập bằng một khóa API bạn tạo trong cài đặt. Một khóa chỉ truy cập được các trường đánh dấu nhạy cảm nếu bạn đánh dấu **Cho khóa này đọc giá trị của các trường được đánh dấu là nhạy cảm** khi tạo nó, như @doc(security.api-keys) chỉ rõ.

Đọc [tài liệu tham khảo API](/docs/api).

## Một trợ lý AI: MCP

Dùng cách này để cho một trợ lý như Claude hoặc ChatGPT tra cứu người, thêm họ, hoặc định hình các mẫu của bạn trong một cuộc trò chuyện. Trợ lý kết nối bằng một khóa API, hoặc bằng cách đăng nhập vào Monica thay cho bạn. Bạn có thể ngắt kết nối một trợ lý từ phần cài đặt bất cứ lúc nào.

Trên monicahq.com, Claude và ChatGPT đều có một plugin Monica chính thức: mở [plugin cho Claude](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) hoặc [plugin cho ChatGPT](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25), kết nối nó, rồi đăng nhập vào tài khoản Monica của bạn. Không cần khóa API. Các plugin chỉ kết nối tới monicahq.com. Trên một phiên bản do ai đó tự chạy trên máy chủ của mình, hãy thêm Monica vào trợ lý như một trình kết nối tùy chỉnh, như hướng dẫn MCP trình bày.

Làm theo [hướng dẫn MCP](/docs/mcp).

## Điểm chung của cả ba

- **Chúng hành động như bạn.** Mọi việc điện thoại, tập lệnh hay trợ lý làm đều được làm nhân danh bạn, với cùng các quy tắc như các màn hình bạn dùng.
- **Chúng chỉ truy cập tài khoản của bạn.** Một khóa hay một kết nối không bao giờ truy cập được bản ghi của ai khác.
- **Chúng có giới hạn yêu cầu.** API và CardDAV cùng nhau chấp nhận 60 yêu cầu mỗi phút cho mỗi người. Trên monicahq.com, một trợ lý có giới hạn riêng là 60 yêu cầu mỗi phút. Một phiên bản do ai đó tự chạy trên máy chủ của mình không đặt giới hạn nào cho trợ lý.

## Chọn cách nào

| Bạn muốn | Dùng |
| --- | --- |
| Xem liên hệ Monica trên điện thoại | CardDAV |
| Xem sinh nhật trong ứng dụng lịch | CalDAV |
| Nhập người từ một hệ thống khác một lần | API |
| Hỏi về các liên hệ của bạn bằng lời thường | MCP |
| Trao một liên hệ cho ai đó | Không cách nào trong số này: @doc(export.vcard, "xuất vCard") hoặc @doc(sharing.create-link, "chia sẻ một liên kết") |
