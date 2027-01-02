---
id: hosting.configuration
title: Tham chiếu cấu hình
description: Tra cứu mọi thiết lập mà một phiên bản đọc từ môi trường của nó, cùng giá trị mặc định, tác dụng, và việc khu quản trị có đổi được nó hay không.
slug: tham-chieu-cau-hinh
section: tu-chay-phien-ban-rieng
last_updated: 2026-12-20
---

# Tham chiếu cấu hình

Mọi thiết lập Monica đọc từ môi trường của nó: tác dụng, giá trị mặc định, và việc người quản trị có đổi được nó từ khu quản trị hay không. Những thiết lập mà phiên bản không thể khởi động nếu thiếu được xếp lên đầu.

*Dành cho người vận hành một phiên bản tự lưu trữ.*

## Thiết lập đến với Monica bằng cách nào

Monica đọc các thiết lập của nó từ biến môi trường. Trên máy chủ, bạn viết chúng trong một tệp tên `.env` ở thư mục gốc của bản cài đặt, bắt đầu từ một bản sao của `.env.example`. Trong container, bạn truyền chúng cho container.

Monica biên dịch cấu hình của nó khi được thiết lập cho môi trường production. Sau khi đổi một giá trị trên máy chủ, hãy chạy lại `php artisan monica:setup --build`, rồi khởi động lại các tiến trình xử lý hàng đợi, vì chúng chỉ đọc thiết lập một lần khi bắt đầu.

### Khu quản trị được ưu tiên

Một số thiết lập cũng có thể đổi từ khu quản trị, trên màn hình **Cài đặt bản chạy**. Cột **Khu quản trị** của mỗi bảng cho biết thiết lập nào. Với những thiết lập đó:

- Giá trị được lưu từ khu quản trị được ưu tiên hơn giá trị trong môi trường.
- Hoàn lại thiết lập trong khu quản trị sẽ xóa giá trị đã lưu, và giá trị trong môi trường lại được áp dụng.
- Một thay đổi đến ứng dụng web ngay lập tức, và đến một tiến trình xử lý hàng đợi trong vòng một phút.

@doc(admin.configuration) giải thích màn hình này.

## Những thiết lập mà mọi phiên bản đều cần

| Thiết lập | Mặc định | Tác dụng |
| --- | --- | --- |
| `APP_KEY` | Không có. **Bắt buộc** | Khóa mã hóa của phiên bản. Xem bên dưới. |
| `APP_URL` | `http://localhost`. **Bắt buộc** | Địa chỉ công khai của phiên bản, chẳng hạn `https://monica.example.com`. Monica tạo các liên kết của nó từ địa chỉ này, và khóa truy cập gắn với máy chủ của địa chỉ đó. |
| `APP_ENV` | `production` | `production` cho một phiên bản có người dùng. Ngoài `local` và `testing`, Monica viết mọi liên kết bằng `https`, nên phiên bản phải được phục vụ qua HTTPS. |
| `MONICA_SELF_HOSTED` | `false`. **Bắt buộc** | Đặt thành `true`. Khi đó các tài khoản không bị giới hạn về số kho, liên hệ hay dung lượng lưu trữ, không có gì được rao bán, và các trợ lý AI không bị giới hạn tốc độ. Nó được hiển thị trong khu quản trị và không thể đổi ở đó. |
| `DB_CONNECTION` | `sqlite` | Cơ sở dữ liệu nào chứa dữ liệu: `sqlite`, `mysql`, `mariadb` hoặc `pgsql`. Xem Cơ sở dữ liệu bên dưới. |
| `APP_TRUSTED_PROXIES` | Không có | **Bắt buộc khi đứng sau một reverse proxy.** Các địa chỉ hoặc dải địa chỉ của những proxy đứng trước phiên bản, cách nhau bằng dấu phẩy, hoặc `*` để tin bất kỳ proxy nào kết nối tới. Nếu thiếu, Monica coi proxy là khách truy cập và bỏ qua những gì proxy nói về yêu cầu. |

### Khóa mã hóa

`APP_KEY` mã hóa những gì Monica lưu ở dạng mã hóa trong cơ sở dữ liệu, bắt đầu từ mọi thiết lập được lưu từ khu quản trị, và ký các liên kết nó gửi qua thư.

Hãy tạo một khóa bằng một trong hai lệnh, và giữ nguyên tiền tố `base64:`:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Hãy đưa cùng một khóa cho mọi tiến trình của phiên bản: ứng dụng web, tiến trình xử lý hàng đợi và bộ lập lịch.

:::warning
Hãy giữ một bản sao của `APP_KEY` bên ngoài máy chủ. Nếu bạn làm mất nó, hoặc thay nó mà không giữ khóa cũ như mô tả bên dưới, các thiết lập được lưu từ khu quản trị và mọi thứ khác Monica đã mã hóa sẽ không thể đọc được nữa, và không bản sao lưu cơ sở dữ liệu nào lấy lại được chúng.
:::

Để đổi khóa, hãy đặt khóa mới vào `APP_KEY` và khóa cũ vào `APP_PREVIOUS_KEYS`. Monica mã hóa bằng khóa mới và vẫn đọc được những gì khóa cũ đã mã hóa. `APP_PREVIOUS_KEYS` nhận nhiều khóa, cách nhau bằng dấu phẩy.

Khóa truy cập dựa vào `PASSKEYS_USER_HANDLE_SECRET`, giá trị này lấy theo `APP_KEY` nếu bạn không đặt. Trước khi đổi `APP_KEY`, hãy đặt `PASSKEYS_USER_HANDLE_SECRET` thành khóa cũ, để các khóa truy cập mà mọi người đã đăng ký giữ nguyên bí mật lúc chúng được tạo.

## Ứng dụng

| Thiết lập | Mặc định | Tác dụng | Khu quản trị |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | Tên hiển thị trong tiêu đề trang và email. | Không |
| `APP_DEBUG` | `false` | Hiển thị chi tiết của lỗi trên màn hình. Hãy để `false` trên phiên bản có người dùng, vì chi tiết đó chứa một phần cấu hình của bạn. | Không |
| `APP_LOCALE` | `en` | Ngôn ngữ được dùng khi không có gì cho biết người đọc muốn ngôn ngữ nào. | Không |
| `APP_FALLBACK_LOCALE` | `en` | Ngôn ngữ được dùng cho một câu chưa có bản dịch. | Không |
| `APP_TRUSTED_HOSTS` | Không có | Các biểu thức chính quy, cách nhau bằng dấu phẩy, nêu tên những máy chủ mà phiên bản trả lời ngoài máy chủ của `APP_URL` và các tên miền con của nó. Khi đã đặt, một yêu cầu tới máy chủ khác sẽ bị từ chối. | Không |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Đặt thành `true` khi phiên bản được phục vụ qua Cloudflare. Các dải địa chỉ của Cloudflare khi đó được tin cậy cùng với `APP_TRUSTED_PROXIES`. Hãy chạy `php artisan cloudflare:reload` sau khi đổi một trong hai. | Không |
| `APP_PREVIOUS_KEYS` | Không có | Các giá trị trước đây của `APP_KEY`, cách nhau bằng dấu phẩy. | Không |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | Nơi lưu trạng thái của `php artisan down`. | Không |
| `MONICA_INSTANCE` | Máy chủ của `APP_URL` | Tên mà phiên bản báo cáo tại `/api/status`. | Không |
| `MONICA_VERSION` | Bản phát hành đã cài | Số phiên bản mà bản chạy báo cáo tại `/api/status`. Hãy để trống. | Không |
| `MONICA_COMMIT` | Commit đã cài | Commit mà `monica:setup` so sánh để quyết định có cần nạp lại dữ liệu tham chiếu hay không. Hãy để trống. | Không |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Nơi đặt điều khoản sử dụng của phiên bản bạn. | Không |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Nơi đặt chính sách quyền riêng tư của phiên bản bạn. | Không |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | Trang công khai mà phần đầu trang của hướng dẫn này liên kết tới. | Không |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Các công cụ tìm kiếm có được liệt kê những trang ai cũng đọc được hay không: hướng dẫn này, tài liệu dành cho nhà phát triển và chợ. Mọi trang khác đều bị loại ra dù thiết lập này là gì. | Không |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Không có | Số ngày giữ các lượt truy cập một liên kết chia sẻ. Để trống thì giữ mọi lượt truy cập. | Không |
| `MONICA_SUPPORT_ENABLED` | `false` | Mọi người có được viết cho người quản trị từ bên trong Monica hay không. | Không |
| `MONICA_CHANGELOG_ENABLED` | `false` | Phiên bản có hiển thị Có gì mới, cùng các bình chọn và bình luận hay không. | Có |

## Cơ sở dữ liệu

| Thiết lập | Mặc định | Tác dụng |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` hoặc `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` cho SQLite, nếu không thì `laravel` | Đường dẫn của tệp SQLite, hoặc tên của cơ sở dữ liệu. |
| `DB_HOST` | `127.0.0.1` | Máy chủ của cơ sở dữ liệu. |
| `DB_PORT` | `3306`, hoặc `5432` cho PostgreSQL | Cổng của máy chủ cơ sở dữ liệu. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, để trống | Tài khoản Monica dùng để kết nối. |
| `DB_URL` | Không có | Toàn bộ kết nối gói trong một địa chỉ, thay cho các thiết lập ở trên. |
| `DB_SOCKET` | Không có | Một Unix socket, cho MySQL và MariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` và `utf8mb4_unicode_ci` cho MySQL và MariaDB, `utf8` cho PostgreSQL | Bộ ký tự và quy tắc đối chiếu của kết nối. |
| `MYSQL_ATTR_SSL_CA` | Không có | Tệp của tổ chức cấp chứng chỉ, để kết nối tới MySQL hoặc MariaDB qua TLS. |
| `DB_SSLMODE` | `prefer` | Cách PostgreSQL dùng TLS. |
| `DB_FOREIGN_KEYS` | `true` | SQLite có bắt buộc khóa ngoại hay không. Hãy để bật. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Truy vấn đằng sau một danh sách thông minh được chạy tối đa bao lâu trên MySQL, MariaDB hoặc PostgreSQL trước khi bị bỏ. SQLite không có giới hạn này. |

Không thiết lập nào trong số này đổi được từ khu quản trị.

## Phiên và bộ nhớ đệm

| Thiết lập | Mặc định | Tác dụng |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Nơi lưu các phiên: `database`, `file`, `redis` hoặc `memcached`. |
| `SESSION_LIFETIME` | `120` | Một phiên kéo dài bao nhiêu phút khi không có hoạt động. |
| `SESSION_ENCRYPT` | `false` | Nội dung của một phiên có được mã hóa ở nơi lưu hay không. |
| `SESSION_DOMAIN` | Không có | Chỉ cần để chia sẻ cookie phiên với các tên miền con. |
| `SESSION_SECURE_COOKIE` | Không có | Đặt thành `true` để chỉ gửi cookie phiên qua HTTPS. |
| `SESSION_COOKIE` | Tên của ứng dụng theo sau là `-session` | Tên của cookie phiên. |
| `CACHE_STORE` | `database` | Nơi lưu bộ nhớ đệm: `database`, `file`, `redis`, `memcached` hoặc `dynamodb`. |
| `CACHE_PREFIX` | Tạo từ `APP_NAME` | Chỉ cần khi nhiều ứng dụng dùng chung một bộ nhớ đệm. |
| `PENNANT_STORE` | `database` | Nơi lưu trạng thái của các cờ tính năng. Hãy để nguyên. |
| `REDIS_CLIENT` | `phpredis` | Tiện ích mở rộng PHP mà Monica dùng để kết nối Redis. Hãy để nguyên. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | Máy chủ Redis, khi bộ nhớ đệm, các phiên hoặc hàng đợi dùng Redis. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Không có | Tài khoản Monica dùng để kết nối tới Redis. |
| `REDIS_URL` | Không có | Toàn bộ kết nối Redis gói trong một địa chỉ. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Không có | Cách bộ nhớ đệm Redis lưu các giá trị của nó: `php`, `igbinary`, `msgpack` hoặc `json`, rồi `lzf`, `zstd` hoặc `lz4`. Phần mở rộng PHP Redis phải được biên dịch với tùy chọn bạn chọn. Hãy chạy `php artisan cache:clear` sau khi đổi một trong hai. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | Máy chủ Memcached, khi bộ nhớ đệm hoặc các phiên dùng nó. |

Không thiết lập nào trong số này đổi được từ khu quản trị.

## Công việc chạy nền

| Thiết lập | Mặc định | Tác dụng |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Nơi công việc chạy nền chờ: `database`, `redis`, `sqs` hoặc `sync`. Với `sync`, không có gì phải chờ: công việc được làm ngay trong yêu cầu đã đòi nó, và không cần tiến trình xử lý hàng đợi. `.env.example` và image container đã phát hành đều đặt `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Tên của hàng đợi đứng sau mỗi trong ba mức ưu tiên mà Monica gửi công việc tới. Hãy đổi tên khi hàng đợi của nó đang trống, rồi khởi động lại các tiến trình xử lý. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Nơi ghi lại công việc đã thất bại. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | Cơ sở dữ liệu chính, `jobs`, `default`, `90` | Hàng đợi `database`: kết nối, bảng, hàng đợi mặc định, và số giây trôi qua trước khi công việc chưa xong được thử lại. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | Tương tự cho hàng đợi `redis`. |

Không thiết lập nào trong số này đổi được từ khu quản trị.

## Thư

| Thiết lập | Mặc định | Tác dụng | Khu quản trị |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | Thứ chuyển email đi: `smtp`, `resend`, `sendmail` hoặc `ses`. `log` không gửi gì và ghi mỗi email vào nhật ký. | Có |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | Máy chủ SMTP. | Có |
| `MAIL_SCHEME` | Không có | Lược đồ của kết nối SMTP, chẳng hạn `smtps`. | Có |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Không có | Tài khoản của máy chủ SMTP, do nhà cung cấp thư của bạn cấp. | Có |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, giá trị của `APP_NAME` | Địa chỉ và tên mà email được gửi từ đó. | Có |
| `RESEND_API_KEY` | Không có | Khóa của tài khoản Resend của bạn, lấy từ bảng điều khiển của nó, khi `MAIL_MAILER` là `resend`. | Có |
| `RESEND_WEBHOOK_SECRET` | Không có | Khóa bí mật dùng để ký webhook của Resend, lấy từ bảng điều khiển của nó. Nếu thiếu, các báo cáo gửi thư mà Resend gửi tới sẽ bị bỏ qua. | Có |
| `MAIL_URL` | Không có | Toàn bộ kết nối SMTP gói trong một địa chỉ. | Không |
| `MAIL_EHLO_DOMAIN` | Máy chủ của `APP_URL` | Tên mà Monica tự giới thiệu với máy chủ SMTP. | Không |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | Lệnh của trình gửi thư `sendmail`. | Không |
| `MAIL_LOG_CHANNEL` | Không có | Kênh nhật ký mà trình gửi thư `log` ghi vào. | Không |

Trình gửi thư `ses` dùng các thiết lập `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` và `AWS_DEFAULT_REGION` được liệt kê trong mục Các tệp.

## Các tệp

| Thiết lập | Mặc định | Tác dụng | Khu quản trị |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Nơi lưu các tệp đã tải lên: `local` cho thư mục `storage/app/private` của bản cài đặt, `s3` cho một bucket. | Không |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Không có | Thông tin xác thực của bucket, do nhà cung cấp lưu trữ của bạn cấp. | Không |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Không có | Bucket và vùng của nó. | Không |
| `AWS_ENDPOINT` | Không có | Địa chỉ của một dịch vụ lưu trữ tương thích với S3 mà không phải của Amazon. | Không |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Đặt thành `true` cho các dịch vụ như MinIO. | Không |
| `AWS_URL` | Không có | Địa chỉ công khai của bucket, khi nó khác với endpoint. | Không |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | Dung lượng lớn nhất của một lần tải lên. Hãy giữ nó dưới `upload_max_filesize` và `post_max_size` trong cấu hình PHP. | Có |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Không có | Cạnh dài nhất, tính bằng pixel, mà một ảnh JPEG, PNG hoặc WebP thêm vào một trường hình ảnh được giữ. Ảnh lớn hơn bị thu nhỏ và lưu thành WebP, không kèm dữ liệu EXIF, và bản gốc không được giữ. Để trống thì giữ mọi ảnh như đã tải lên. | Không |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Một tệp không còn gì trỏ tới được giữ bao nhiêu ngày trước khi bị gỡ. Hãy giữ ở mức từ 30 trở lên, là số ngày một bản ghi đã xóa nằm trong thùng rác. | Có |

## Đăng nhập

| Thiết lập | Mặc định | Tác dụng | Khu quản trị |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Có ai được tạo tài khoản hay không. Những người đã có tài khoản không bị ảnh hưởng. | Có |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Khách truy cập có được để lại một địa chỉ email để chờ tài khoản khi đăng ký đang đóng hay không. Người quản trị cho họ vào từ **Danh sách chờ** của khu quản trị. | Có |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Có ai được đăng nhập bằng một liên kết gửi qua thư cho họ hay không. | Có |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Một liên kết đăng nhập dùng được trong bao lâu. | Có |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Người đã chọn “ghi nhớ tôi” vẫn đăng nhập trong bao lâu. | Có |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Một lần xác nhận danh tính kéo dài bao nhiêu giây trước khi một thay đổi nhạy cảm hỏi lại. | Không |
| `TURNSTILE_ENABLED` | `false` | Cloudflare Turnstile có ngăn robot khỏi các biểu mẫu công khai hay không. | Không |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Không có | Các khóa của widget Turnstile của bạn, lấy từ bảng điều khiển Cloudflare. | Không |
| `PASSKEYS_USER_HANDLE_SECRET` | Giá trị của `APP_KEY` | Một bí mật mà khóa truy cập dựa vào. Xem khóa mã hóa ở trên trước khi bạn đổi `APP_KEY`. | Không |

### Đăng nhập bằng nhà cung cấp bên ngoài

Một nhà cung cấp chỉ được đưa ra khi mọi thiết lập của nó đều đã điền. Hãy tạo mã định danh ứng dụng khách và khóa bí mật trong bảng điều khiển của chính nhà cung cấp, và đăng ký `/sso/{name}/callback` ở đó làm địa chỉ quay về, đặt dưới địa chỉ của phiên bản bạn. Mọi thiết lập này đều đổi được từ khu quản trị.

| Nhà cung cấp | `{name}` | Thiết lập |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, và `ENTRA_TENANT` (mặc định `common`, chấp nhận mọi tài khoản Microsoft) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, và `OKTA_AUTH_SERVER` cho một máy chủ ủy quyền tùy chỉnh |
| Bất kỳ nhà cung cấp OpenID Connect nào khác | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (tên trên nút), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, hoặc `APPLE_CLIENT_SECRET` thay cho khóa |

Apple cần gói `socialiteproviders/apple`, mà image container đã phát hành không kèm theo. Nếu thiếu nó, Apple không được đưa ra.

Mỗi nhà cung cấp còn đọc một địa chỉ quay về mà bạn hiếm khi cần đặt, và khu quản trị không đổi được: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Lời nhắc và thông báo

| Thiết lập | Mặc định | Tác dụng | Khu quản trị |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Ngày của các lời nhắc được chuẩn bị trước bao xa. | Có |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Một thông báo bị từ chối được thử bao nhiêu lần. | Có |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Bao nhiêu lần thất bại thì một kênh bị tắt. | Có |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Một thông báo được giữ trong bao lâu. | Có |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Mã chứng minh một số điện thoại dùng được trong bao lâu. | Không |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Một mã cho phép thử bao nhiêu lần. | Không |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Một mã được gửi bao nhiêu lần. | Không |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Người dùng phải chờ bao lâu trước khi xin lại mã. | Không |
| `TELEGRAM_BOT_TOKEN` | Không có | Token của bot Telegram của phiên bản bạn, lấy từ BotFather. | Có |
| `TELEGRAM_BOT_URL` | Không có | Địa chỉ công khai của bot, chẳng hạn `https://t.me/YourBot`. | Có |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Không có | Khóa bí mật chứng minh một lệnh gọi thật sự đến từ Telegram. Hãy tạo nó bằng `openssl rand -hex 32`. | Có |
| `VONAGE_KEY`, `VONAGE_SECRET` | Không có | Thông tin xác thực của tài khoản Vonage của bạn, cho tin nhắn văn bản. Người chạy phiên bản trả tiền cho những gì được gửi. | Có |
| `VONAGE_SMS_FROM` | Không có | Người gửi mà người nhận nhìn thấy. Một số quốc gia từ chối mọi thứ không phải là một số điện thoại thật. | Có |

Telegram cần gói `laravel-notification-channels/telegram` và tin nhắn văn bản cần `laravel/vonage-notification-channel`. Image container đã phát hành không kèm gói nào trong hai gói này. Nếu thiếu gói của nó, một kênh vẫn được liệt kê và cho biết nó không khả dụng.

## API, trợ lý và điện thoại

| Thiết lập | Mặc định | Tác dụng | Khu quản trị |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Một trang của danh sách API chứa bao nhiêu mục khi người gọi không yêu cầu gì. | Có |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | Trang lớn nhất mà người gọi được yêu cầu. | Có |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | Hai con số tương tự cho danh sách tóm tắt liên hệ. | Không |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Hoạt động tích hợp được giữ bao nhiêu ngày: mọi yêu cầu do các khóa API, ứng dụng đã kết nối và trợ lý AI thực hiện. `MONICA_MCP_CALL_RETENTION_IN_DAYS` cũ hơn vẫn được đọc khi giá trị này chưa đặt. | Không |
| `LARAVELSABRE_ENABLED` | `true` | Điện thoại và các ứng dụng khác có được đồng bộ qua CardDAV và CalDAV hay không. | Không |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Không có | Số phiên bản cũ nhất của mỗi ứng dụng di động mà bản chạy chấp nhận, chẳng hạn `1.2.0`. Để trống là chấp nhận mọi phiên bản. | Không |

Các khóa ký token của những trợ lý đã kết nối là hai tệp, `storage/oauth-private.key` và `storage/oauth-public.key`. `php artisan monica:setup` tạo chúng khi chúng chưa có. Để cung cấp chúng qua môi trường, hãy đặt `PASSPORT_PRIVATE_KEY` và `PASSPORT_PUBLIC_KEY`.

## Tìm kiếm

| Thiết lập | Mặc định | Tác dụng |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | Công cụ tìm kiếm: `database`, `meilisearch`, `typesense`, `algolia`, hoặc `null` để tắt tìm kiếm. `database` không cần gì khác và không bỏ qua được lỗi gõ sai. |
| `SCOUT_PREFIX` | Không có | Tiền tố cho tên của các chỉ mục, khi nhiều phiên bản dùng chung một công cụ. |
| `SCOUT_QUEUE` | `true` | Các bản ghi có được lập chỉ mục ở chế độ nền hay không. |
| `SCOUT_QUEUE_CONNECTION` | Giá trị của `QUEUE_CONNECTION` | Kết nối hàng đợi mà việc lập chỉ mục dùng. |
| `FULL_TEXT_INDEX` | `true` | Công cụ `database` có dùng các chỉ mục toàn văn của MySQL, MariaDB và PostgreSQL hay không. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, không có | Máy chủ Meilisearch và khóa của nó. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, một giá trị giữ chỗ | Máy chủ Typesense và khóa của nó. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Không có | Các mã định danh của ứng dụng Algolia của bạn. |

Sau khi chọn một công cụ, hãy chạy `php artisan monica:rebuild-search-index`. Meilisearch, Typesense và Algolia đều cần một gói ứng dụng khách, và image container đã phát hành không kèm gói nào trong số đó. Không thiết lập nào trong số này đổi được từ khu quản trị.

## Nhật ký và báo cáo lỗi

| Thiết lập | Mặc định | Tác dụng |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Nơi nhật ký đi tới: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` hoặc `null`. Image container đã phát hành đặt `stderr`. |
| `LOG_STACK` | `single` | Các kênh mà kênh `stack` ghi vào, cách nhau bằng dấu phẩy. |
| `LOG_LEVEL` | `debug` | Thông điệp ít nghiêm trọng nhất còn được giữ. `warning` hoặc `error` giữ cho các tệp nhỏ. |
| `LOG_DAILY_DAYS` | `14` | Kênh `daily` giữ bao nhiêu ngày. |
| `SENTRY_LARAVEL_DSN` | Không có | Địa chỉ của dự án Sentry của bạn. Khi đã đặt, lỗi được gửi tới đó. `SENTRY_DSN` được đọc khi giá trị này trống. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Không có | Môi trường và bản phát hành mà một báo cáo lỗi mang theo. |
| `SENTRY_SAMPLE_RATE` | `1.0` | Tỷ lệ lỗi được gửi đi. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Không có | Tỷ lệ yêu cầu được truy vết và lập hồ sơ. Khi chúng còn trống, không có gì được truy vết. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, không có | Laravel Nightwatch có theo dõi phiên bản hay không, và token của tài khoản Nightwatch của bạn. Khi nó bật, hãy chạy `php artisan nightwatch:agent` bên cạnh ứng dụng. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Tỷ lệ yêu cầu mà Nightwatch truy vết. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Những gì một biểu mẫu mang theo có được giữ trong một bản truy vết hay không. Hãy để tắt: một biểu mẫu gửi tới Monica là sổ địa chỉ của ai đó. |

Không thiết lập nào trong số này đổi được từ khu quản trị.

## Thiết lập chỉ dành cho monicahq.com

Các thiết lập này định hình những gì monicahq.com bán. Một phiên bản tự lưu trữ bỏ qua các giới hạn và không rao bán gì, nên đừng đặt chúng.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

Bốn giới hạn và `CASHIER_CURRENCY` xuất hiện trên màn hình **Cài đặt bản chạy** của khu quản trị.

## Thiết lập chỉ dành cho phát triển

Các thiết lập này dành cho những người làm việc trên chính Monica. Đừng đặt chúng trên một phiên bản có người dùng.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope là một công cụ gỡ lỗi, mặc định tắt: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Thiết lập bạn có thể để yên

Monica cũng đọc những thiết lập này. Mỗi thiết lập tinh chỉnh một dịch vụ đã nêu ở trên, hoặc nối một phần của framework, và giá trị mặc định của nó phù hợp với một phiên bản. Chúng được liệt kê để mọi tên mà Monica đọc đều có trên trang này. Các tệp trong `config/` của kho mã cho biết mỗi thiết lập làm gì.

- **Xác thực.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Phiên.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Bộ nhớ đệm.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Các dịch vụ thư khác**, cần một gói mà Monica không cài. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Các hàng đợi khác.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, mà Monica không hỗ trợ. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, cho image `main-octane-frankenphp`. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **Ứng dụng MCP.** `OPENAI_APPS_CHALLENGE_TOKEN`, token OpenAI cấp để xác minh tên miền của máy chủ MCP. Hãy để trống trừ khi bạn đăng một ứng dụng.
- **Nhật ký.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Tìm kiếm.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Tin nhắn văn bản.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
