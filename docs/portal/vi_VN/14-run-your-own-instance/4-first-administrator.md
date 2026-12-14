---
id: admin.first-administrator
title: Tự chỉ định mình là người quản trị
description: Chỉ định người quản trị đầu tiên của phiên bản bằng dòng lệnh, rồi cấp và thu hồi quyền quản trị từ khu quản trị.
slug: tu-chi-dinh-minh-la-nguoi-quan-tri
section: tu-chay-phien-ban-rieng
last_updated: 2026-12-05
---

# Tự chỉ định mình là người quản trị

Một phiên bản mới chưa có người quản trị. Trang này chỉ cách chỉ định người đầu tiên bằng dòng lệnh, và cách trao cùng quyền đó cho người khác, hoặc lấy lại sau này.

*Dành cho người vận hành một phiên bản tự lưu trữ.*

## Vì sao bạn cần một lệnh

Không ai trở thành người quản trị bằng cách đăng ký, kể cả người đầu tiên tạo tài khoản. Cho đến khi bạn chạy lệnh dưới đây, @doc(admin.overview, "khu quản trị") trả lời “không tìm thấy” với tất cả mọi người.

Lệnh chỉ hoạt động trên một tài khoản đã tồn tại, nên bạn tạo tài khoản của mình trước, theo cách giống như bất kỳ ai khác.

:::note
Ngoại lệ duy nhất là tài khoản ví dụ. Nạp dữ liệu mẫu vào cơ sở dữ liệu trên một phiên bản không ở môi trường production sẽ tạo ra Monica Geller, và biến cô ấy thành người quản trị.
:::

## Chỉ định người quản trị đầu tiên

::::steps
:::step title="Tạo tài khoản của bạn"
Mở phiên bản của bạn trong trình duyệt và đăng ký. @doc(start.create-account) hướng dẫn bạn từng bước.
:::

:::step title="Chạy lệnh"
Trên máy chủ, từ thư mục Monica được cài đặt, hãy chạy lệnh với địa chỉ bạn đã dùng để đăng ký:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

`--email` là tùy chọn duy nhất. Chữ hoa trong địa chỉ không quan trọng.
:::

:::step title="Mở khu quản trị"
Tải lại Monica trong trình duyệt của bạn. Một nút **Khu quản trị** giờ nằm trên thanh trên cùng, cạnh **Thiết lập tài khoản**. Hãy chọn nó.
:::
::::

Khi thành công, lệnh trả lời bằng tên của bạn:

```
Monica Geller now administers this instance.
```

Nó từ chối trong hai trường hợp, và không thay đổi gì trong cả hai:

| Lệnh trả lời | Ý nghĩa |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Không tài khoản nào có địa chỉ đó. Hãy kiểm tra chính tả, hoặc đăng ký trước. |
| `Monica Geller already administers this instance.` | Người đó đã là người quản trị rồi. |

## Cấp quyền quản trị cho người khác

Khi đã vào được, bạn không cần dòng lệnh nữa. Người đó phải đã có tài khoản trên phiên bản của bạn, vì không ai được mời vào khu quản trị từ bên ngoài.

::::steps
:::step title="Mở danh sách người quản trị"
Trong khu quản trị, chọn **Người quản trị**.
:::

:::step title="Bắt đầu việc cấp quyền"
Dưới **Thêm một người quản trị**, chọn **Cấp quyền quản trị**.
:::

:::step title="Nêu tên người đó"
Gõ địa chỉ tài khoản của họ vào **Địa chỉ của họ**, rồi chọn **Cấp quyền**.
:::
::::

Họ thấy nút **Khu quản trị** từ trang kế tiếp trở đi. Danh sách cho biết ai đã cấp quyền và khi nào. Với người quản trị đầu tiên, nó ghi “chỉ định từ bảng điều khiển”.

Trước khi cấp, hãy biết bạn đang trao gì. Một người quản trị có thể tra cứu mọi tài khoản, vô hiệu hóa hoặc xóa nó, và thay đổi cách cả phiên bản vận hành. Họ không xem được những gì nằm bên trong một kho. @doc(admin.overview) mô tả các giới hạn.

Nếu địa chỉ không thuộc về ai, biểu mẫu trả lời “Không ai trên bản chạy này dùng địa chỉ đó.”

## Thu hồi quyền quản trị

:::warning
Việc thu hồi có hiệu lực ngay lập tức. Người đó mất mọi màn hình của khu quản trị, kể cả màn hình họ đang mở.
:::

Trên màn hình **Người quản trị**, chọn **Thu hồi** cạnh người đó, rồi **Thu hồi nó**. Tài khoản của họ và mọi thứ trong đó vẫn như cũ. Bạn có thể cấp lại quyền sau này.

Hai quy tắc giữ cho một phiên bản không mất người quản trị cuối cùng:

- Bạn không thể thu hồi quyền của chính mình. Hàng của bạn ghi **Đây là bạn** và không có nút. Một người quản trị khác phải làm việc đó.
- Khi danh sách chỉ có một người quản trị, không ai hiện nút **Thu hồi**, và màn hình nói: “Bản chạy này chỉ có một người quản trị, nên không thu quyền của ai được. Hãy cấp quyền cho người thứ hai trước.”

Nếu bạn từng mất quyền truy cập vào tài khoản người quản trị duy nhất, hãy chạy lại lệnh cho một tài khoản khác.

## Khi một người quản trị bị vô hiệu hóa

Một người quản trị có tài khoản bị vô hiệu hóa (xem @doc(admin.accounts)) không đăng nhập được, nên không vào được khu quản trị. Họ vẫn nằm trong danh sách **Người quản trị**, được đánh dấu **Không đăng nhập được**. Quyền của họ được giữ, không bị thu hồi: nó hoạt động lại ngay khi tài khoản của họ được bật lại.

Bạn cũng không thể vô hiệu hóa tài khoản của chính mình, vì cùng lý do.

Tiếp theo, hãy đọc @doc(admin.overview) để xem từng khu vực làm gì, rồi xem lại @doc(admin.configuration, "các thiết lập của phiên bản").
