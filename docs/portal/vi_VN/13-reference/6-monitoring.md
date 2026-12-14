---
id: hosting.monitoring
title: Giám sát bản chạy của bạn bằng Sentry
description: Kết nối Monica của riêng bạn với Sentry để xem các lỗi của nó, đếm những gì nó làm và tìm xem một trang chậm tốn thời gian ở đâu.
slug: giam-sat
section: tra-cuu
last_updated: 2026-12-04
---

# Giám sát bản chạy của bạn bằng Sentry

Trang này dành cho người tự vận hành Monica. Nếu bạn dùng Monica trên monicahq.com, ở đây bạn không có gì phải thiết lập.

[Sentry](https://sentry.io) là một dịch vụ giám sát. Khi Monica của bạn biết địa chỉ của một dự án Sentry, nó gửi ba loại thông tin tới đó:

- **Lỗi**, mỗi lỗi kèm điều đã dẫn tới nó, để bạn biết về một vấn đề trước khi những người dùng bản chạy của bạn báo cho bạn.
- **Số đo**, các con số đếm những gì bản chạy làm: tuần này có bao nhiêu người đăng nhập, bao nhiêu thư đã rời đi, một trợ lý gọi một công cụ bao nhiêu lần.
- **Hồ sơ hiệu năng**, cho thấy một trang chậm hoặc một tác vụ nền chậm tốn thời gian ở đâu, từng hàm một.

Bạn không cần gì trong số này để chạy Monica. Hãy dùng nó khi bạn muốn biết bản chạy của mình khỏe mà không phải đọc nhật ký của nó, hoặc khi có gì đó chậm và bạn muốn biết vì sao.

## Kết nối bản chạy của bạn

Tạo một dự án trong Sentry, loại Laravel, và chép địa chỉ Sentry cấp cho nó (nó bắt đầu bằng `https://` và kết thúc bằng một con số). Rồi đặt nó trong cấu hình của bản chạy:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

Từ đó, các lỗi và số đo đến được Sentry. Để trống địa chỉ thì không có gì rời khỏi bản chạy của bạn cả.

## Các thiết lập

| Thiết lập | Nó làm gì | Mặc định |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | Địa chỉ của dự án Sentry của bạn. Không có gì được gửi khi nó còn trống. | Trống |
| `SENTRY_ENABLE_METRICS` | Gửi các số đo bên dưới. Đặt nó thành `false` để giữ các lỗi và dừng các số đếm. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | Tỷ lệ các yêu cầu và tác vụ Sentry theo dõi từ đầu đến cuối, từ `0` đến `1`. | Tắt |
| `SENTRY_PROFILES_SAMPLE_RATE` | Tỷ lệ các yêu cầu và tác vụ được theo dõi đó mà cũng được lập hồ sơ hiệu năng, từ `0` đến `1`. | Tắt |

`0.1` nghĩa là một trên mười. `1` nghĩa là tất cả, điều này phù hợp khi bạn đang thử và tốn kém trên một bản chạy bận rộn.

## Những gì được đo

Mỗi số đo là một số đếm. Sentry cho thấy nó đã xảy ra bao nhiêu lần trong khoảng bạn chọn, và cho phép bạn tách số đếm theo các thuộc tính của nó.

| Số đo | Đếm khi | Thuộc tính |
| --- | --- | --- |
| `account.created` | Có người tạo một tài khoản | `method`: `password`, `passkey` hoặc `provider` |
| `account.deleted` | Một tài khoản bị xóa | `requested_by`: `owner` hoặc `administrator` |
| `sign_in` | Một người đăng nhập, hoặc bị từ chối | `method`: `password`, `email_link`, `passkey` hoặc `provider`. `outcome`: `accepted` hoặc `refused` |
| `email.sent` | Một thư rời đi | `type`: loại thư, chẳng hạn `login_failed` hoặc `new_login`, hoặc `other` cho một thư mà Monica không giữ trong nhật ký của tài khoản |
| `mcp.tool_called` | Một trợ lý kết nối qua MCP gọi một công cụ | `tool`: tên của công cụ, hoặc `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` hoặc `error` |
| `data.transferred` | Một lần xuất tài khoản, nhập tài khoản hoặc xuất vCard hoàn tất | `kind`: `account_export`, `account_import` hoặc `vcard_export`. `outcome`: `succeeded`, `failed` hoặc `refused` |

Một vài chi tiết giúp các số đếm dễ đọc hơn:

- Một lần đăng nhập có xác thực hai lớp được đếm một lần, khi bước thứ hai kết thúc.
- Một ứng dụng hay một trợ lý dùng khóa hoặc kết nối của nó không phải là một lần đăng nhập, nên không được đếm.
- Xuất một nhóm thành các vCard đếm một cho mỗi thẻ trong tệp.
- Việc gì đã bị hoàn tác trước khi xong, vì một lỗi, thì không được đếm là đã làm.

Các yêu cầu, truy vấn cơ sở dữ liệu và tác vụ không được đo ở đây: thời lượng của chúng đã đến Sentry khi bạn đặt một tỷ lệ theo dõi.

## Tìm xem một trang chậm tốn thời gian ở đâu

Lập hồ sơ hiệu năng cần hai điều.

Thứ nhất, việc theo dõi phải bật, vì Monica chỉ lập hồ sơ cho một yêu cầu hay một tác vụ mà Sentry đang theo dõi. Hãy đặt cả hai tỷ lệ:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Với các giá trị này, Sentry theo dõi một yêu cầu trên mười, và lập hồ sơ cho mọi yêu cầu nó theo dõi. Một tỷ lệ lập hồ sơ mà không có tỷ lệ theo dõi thì không lập hồ sơ gì cả.

Thứ hai, PHP cần tiện ích mở rộng Excimer, ghi lại mã đang làm gì khi chạy. Image Docker của Monica đã có sẵn nó. Nếu bạn cài Monica trên máy chủ của riêng mình, hãy cài nó bằng `pecl install excimer` và bật nó, rồi khởi động lại PHP. Không có nó, mọi trang vẫn hoạt động, và Sentry chỉ không nhận được hồ sơ nào.

Trong Sentry, mở một yêu cầu chậm dưới **Dấu vết**. Hồ sơ của nó được đính kèm, và cho thấy hàm nào tốn thời gian.

:::note
Việc kiểm tra tình trạng tại `/up` không bao giờ được theo dõi hay lập hồ sơ, nên một dịch vụ giám sát kiểm tra nó mỗi phút không làm đầy dự án Sentry của bạn.
:::

## Những gì rời khỏi bản chạy của bạn

Monica không bao giờ gửi nội dung của một sổ địa chỉ tới Sentry. Một số đo chỉ mang các giá trị được liệt kê ở trên, tất cả được chọn từ một danh sách cố định: không bao giờ là một tài khoản, một người, một kho, một địa chỉ thư, hay bất cứ gì ai đó đã viết. Monica cũng giữ việc thu thập thông tin cá nhân của Sentry ở trạng thái tắt, chẳng hạn địa chỉ của những người gửi yêu cầu.

Một báo cáo lỗi có bao gồm vị trí trong mã nơi nó xảy ra, và một hồ sơ hiệu năng có tên các hàm đã chạy.

## Các bước tiếp theo

- Kiểm tra các con số Monica dùng trong @doc(reference.limits).
- Xem bản chạy của bạn gửi những thư nào trong @doc(reference.emails).
