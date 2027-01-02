---
id: hosting.install
title: Cài đặt Monica
description: Cài đặt một phiên bản Monica bằng Docker Compose từ image đã phát hành, hoặc từ mã nguồn trên một máy chủ do bạn quản lý, rồi tạo tài khoản đầu tiên.
slug: cai-dat-monica
section: tu-chay-phien-ban-rieng
last_updated: 2026-12-27
---

# Cài đặt Monica

Trang này đưa bạn từ một máy chủ trống đến một phiên bản bạn có thể đăng nhập vào. Nó chỉ ba cách để đến đó: bằng Docker Compose, từ image mà dự án phát hành, từ mã nguồn, trên một máy chủ do bạn tự thiết lập, hoặc qua một nhà cung cấp dịch vụ lưu trữ.

*Dành cho người vận hành một phiên bản tự lưu trữ.*

## Chọn một cách cài đặt

Mọi cách đều cho bạn cùng một Monica. Chúng khác nhau ở những gì bạn phải chăm lo.

- **Docker Compose.** Image chứa PHP, máy chủ web và chính Monica. Bạn viết hai tệp và khởi động bốn container. Hãy chọn nó nếu Docker đã chạy trên máy chủ của bạn, hoặc nếu bạn không muốn tự cài PHP.
- **Từ mã nguồn.** Bạn cài PHP, một máy chủ web và một cơ sở dữ liệu, rồi tải mã về và biên dịch nó. Hãy chọn cách này nếu bạn đã chạy các ứng dụng PHP trên máy chủ và muốn Monica nằm cạnh chúng.
- **Từ một nhà cung cấp dịch vụ lưu trữ.** Một số nhà cung cấp có sẵn một bản triển khai Monica. Bạn không tự viết các tệp, nhưng nhà cung cấp, chứ không phải nhóm Monica, duy trì thiết lập đó. Các nhà cung cấp có sẵn:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) chạy phiên bản Docker Compose cùng cơ sở dữ liệu, tiến trình xử lý hàng đợi và bộ lập lịch của nó, và cho bạn một địa chỉ HTTPS riêng.
  - [Pethost](https://pethost.dev/templates/monica/) chạy Monica với PostgreSQL, một tiến trình xử lý hàng đợi và một bộ lập lịch. Nó tạo tài khoản người quản trị của bạn trước khi phiên bản khởi động và giữ cho việc đăng ký công khai luôn đóng.

## Trước khi bắt đầu

Dù chọn cách nào, bạn cần ba thứ.

- **Một địa chỉ được phục vụ qua HTTPS.** Monica viết mọi liên kết của nó bằng `https`, và khóa truy cập chỉ hoạt động trên một địa chỉ an toàn. Trang này dùng `https://monica.example.com`. Hãy dùng địa chỉ của riêng bạn ở mọi nơi bạn thấy nó.
- **Thứ trả lời HTTPS cho địa chỉ đó.** Với Docker Compose, đó là một reverse proxy đứng trước container. Từ mã nguồn, đó là máy chủ web của bạn, kèm một chứng chỉ.
- **Một khóa mã hóa.** Monica dùng nó để mã hóa một phần những gì nó lưu. Hãy tạo một khóa ngay bây giờ và giữ nó:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Hãy giữ một bản sao của khóa bên ngoài máy chủ. Nếu bạn làm mất nó, những gì Monica đã mã hóa sẽ không thể đọc được nữa, và không bản sao lưu cơ sở dữ liệu nào lấy lại được. @doc(hosting.configuration) cho biết khóa bảo vệ những gì.
:::

## Cài đặt bằng Docker Compose

Bạn cần Docker với plugin Compose trên máy chủ. Dự án phát hành image của nó trên GitHub container registry, dưới tên `ghcr.io/monicahq/monica`. Trang này dùng nhãn `main-apache`, chứa phiên bản hiện tại của Monica cùng máy chủ web Apache.

Phiên bản gồm bốn container, tất cả được mô tả trong một tệp:

- `app` trả lời trình duyệt. Khi khởi động, nó cũng đưa cơ sở dữ liệu lên bản mới nhất.
- `queue` làm công việc chạy nền, chẳng hạn gửi một email.
- `cron` bắt đầu những công việc chạy vào các thời điểm đã định, chẳng hạn lời nhắc.
- `database` là một máy chủ MySQL.

Ba container đầu chạy cùng một image và phải nhận cùng các thiết lập, trước hết là khóa ở trên. Các tệp dưới đây lo việc đó.

::::steps
:::step title="Tạo một thư mục"
Tạo một thư mục cho phiên bản trên máy chủ, và làm việc từ đó.

```
mkdir monica
cd monica
```
:::

:::step title="Viết các thiết lập"
Trong thư mục đó, tạo một tệp tên `.env`. Đặt khóa, địa chỉ và mật khẩu cơ sở dữ liệu của riêng bạn vào đó. Hãy chọn một mật khẩu dài gồm chữ cái và chữ số.

```
APP_KEY=base64:put-your-own-key-here
APP_URL=https://monica.example.com
APP_TRUSTED_PROXIES=*
MONICA_SELF_HOSTED=true

DB_CONNECTION=mysql
DB_HOST=database
DB_DATABASE=monica
DB_USERNAME=monica
DB_PASSWORD=choose-a-long-password

QUEUE_CONNECTION=database
```
:::

:::step title="Viết tệp Compose"
Cạnh nó, tạo một tệp tên `compose.yaml`.

```yaml
name: monica

services:
  app: &monica
    image: ghcr.io/monicahq/monica:main-apache
    restart: unless-stopped
    init: true
    env_file: .env
    volumes:
      - storage:/var/www/html/storage
    ports:
      - '127.0.0.1:8080:80'
    depends_on:
      database:
        condition: service_healthy
    healthcheck:
      test: ['CMD', 'php', '-r', "exit((int) ! @file_get_contents('http://127.0.0.1/up'));"]
      interval: 10s
      timeout: 5s
      retries: 6
      start_period: 120s

  queue:
    <<: *monica
    command: ['queue.sh']
    ports: []
    healthcheck:
      disable: true
    depends_on:
      app:
        condition: service_healthy
      database:
        condition: service_healthy

  cron:
    <<: *monica
    command: ['cron.sh']
    ports: []
    healthcheck:
      disable: true
    depends_on:
      app:
        condition: service_healthy
      database:
        condition: service_healthy

  database:
    image: mysql:8.4
    restart: unless-stopped
    environment:
      MYSQL_DATABASE: monica
      MYSQL_USER: monica
      MYSQL_PASSWORD: ${DB_PASSWORD}
      MYSQL_RANDOM_ROOT_PASSWORD: 'yes'
    volumes:
      - database:/var/lib/mysql
    healthcheck:
      test: ['CMD-SHELL', 'mysqladmin ping -h 127.0.0.1 -u monica -p"$$MYSQL_PASSWORD"']
      interval: 5s
      timeout: 5s
      retries: 20

volumes:
  storage:
  database:
```
:::

:::step title="Khởi động phiên bản"
Khởi động các container, rồi theo dõi container đầu tiên chuẩn bị cơ sở dữ liệu.

```
docker compose up -d
docker compose logs -f app
```

Lần khởi động đầu tiên mất một đến hai phút. Khi nhật ký cho thấy Apache đã khởi động, hãy nhấn Ctrl+C để rời khỏi nhật ký. Các container vẫn tiếp tục chạy.
:::

:::step title="Đặt HTTPS phía trước"
Container `app` lắng nghe ở cổng 8080 của máy chủ, chỉ cho riêng máy chủ. Hãy trỏ reverse proxy của bạn vào đó. Với Caddy, vốn tự lấy chứng chỉ, toàn bộ cấu hình là:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Mở `https://monica.example.com`. Bạn sẽ thấy màn hình đăng nhập của Monica.

### Hai tệp quyết định điều gì

- **`MONICA_SELF_HOSTED=true`** gỡ các giới hạn về kho, liên hệ và dung lượng lưu trữ. Nếu thiếu nó, các giới hạn của gói miễn phí trên monicahq.com áp dụng cho mọi tài khoản.
- **`APP_TRUSTED_PROXIES=*`** bảo Monica tin những gì reverse proxy nói về mỗi yêu cầu. Điều này an toàn ở đây vì cổng chỉ mở cho riêng máy chủ, nên chỉ proxy của bạn mới chạm được container. Nếu bạn mở cổng rộng hơn, hãy đưa địa chỉ của proxy thay vào.
- **`QUEUE_CONNECTION=database`** giao công việc chạy nền cho container `queue`. Chỉ riêng image thì sẽ làm công việc đó trong lúc mọi người chờ trên màn hình.
- **Volume `storage`** chứa các tệp mọi người đính kèm và các khóa Monica tự tạo cho mình. Volume `database` chứa mọi thứ còn lại. Gỡ bỏ một trong hai sẽ hủy dữ liệu.

:::warning
`docker compose down` giữ lại dữ liệu của bạn. `docker compose down --volumes` xóa cả hai volume, và cùng với chúng là mọi tài khoản trên phiên bản.
:::

Khi bạn đổi một thiết lập trong `.env`, hãy chạy lại `docker compose up -d`. Compose tạo lại các container với giá trị mới.

Để chạy một lệnh của Monica, chẳng hạn lệnh chỉ định người quản trị, hãy chạy nó trong container `app`:

```
docker compose exec app php artisan monica:list-flags
```

### Nếu Monica không ghi được vào nơi lưu trữ

Monica chạy dưới người dùng `www-data` bên trong container. Các image phát hành trước ngày 16 tháng 12 năm 2026 dùng một người dùng khác, và các tệp trong volume `storage` vẫn thuộc về người dùng đó. Sau khi cập nhật từ một image như vậy, container `app` khởi động lại liên tục, và nhật ký của nó báo rằng Monica không ghi được vào nơi lưu trữ.

Chuyển các tệp cho người dùng mới, rồi khởi động lại Monica:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

Việc này đổi chủ sở hữu của các tệp, không đổi nội dung của chúng. Hãy làm tương tự sau khi bạn khôi phục một bản sao lưu của volume được tạo với image cũ hơn.

### Giữ Monica luôn được nạp với FrankenPHP

Image `main-apache` khởi động lại Monica cho mỗi yêu cầu. Dự án cũng phát hành `main-octane-frankenphp`, image này khởi động Monica một lần, giữ nó trong bộ nhớ và trả lời mọi yêu cầu từ đó. Hãy chọn nó nếu bạn muốn máy chủ khỏi phải làm đi làm lại việc này. Hãy giữ `main-apache` nếu bạn không có lý do để đổi: cả hai đều chạy cùng một Monica.

Image này chỉ trả lời trình duyệt và không làm gì khác. Các container `queue` và `cron` vẫn dùng image `main-apache`. Trong `compose.yaml`, hãy gán image mới cho `app`, và ghi image cũ ở hai container còn lại:

```yaml
services:
  app: &monica
    image: ghcr.io/monicahq/monica:main-octane-frankenphp

  queue:
    <<: *monica
    image: ghcr.io/monicahq/monica:main-apache

  cron:
    <<: *monica
    image: ghcr.io/monicahq/monica:main-apache
```

Chỉ đổi các dòng `image` và giữ nguyên phần còn lại của tệp. Sau đó chạy `docker compose up -d`. Dữ liệu của bạn vẫn ở nguyên chỗ, và bạn có thể quay lại bằng cách khôi phục các dòng cũ.

## Cài đặt từ mã nguồn

### Máy chủ cần gì

| Phần mềm | Phiên bản | Dùng để làm gì |
| --- | --- | --- |
| PHP | 8.4 trở lên, kèm PHP-FPM | Chạy Monica |
| Composer | 2 | Cài các gói PHP |
| Bun | Phiên bản nêu trong `packageManager` của `package.json` | Biên dịch các kiểu dáng và tập lệnh, một lần |
| Git | Bất kỳ phiên bản gần đây nào | Tải mã về |
| Một máy chủ web | nginx, Apache hoặc Caddy | Trả lời HTTPS và chuyển các yêu cầu cho PHP |
| Một cơ sở dữ liệu | SQLite, MySQL, MariaDB hoặc PostgreSQL | Chứa mọi thứ mọi người ghi lại |

PHP cũng cần các tiện ích mở rộng, trong đó có `bcmath`, `curl`, `intl`, `mbstring` và `sodium`. Bạn không phải tự kiểm tra danh sách đó: một lệnh trong các bước dưới đây nêu tên những tiện ích còn thiếu. Composer không kiểm tra ba tiện ích khác, mà image đã phát hành có sẵn, nên hãy cài cả chúng: `gd`, `zip`, và trình điều khiển PDO của cơ sở dữ liệu của bạn (`pdo_sqlite`, `pdo_mysql` hoặc `pdo_pgsql`). `php -m` liệt kê những gì PHP của bạn có.

Các bước cài Monica vào `/var/www/monica` và giả định máy chủ web chạy dưới người dùng `www-data`. Hãy điều chỉnh cả hai cho phù hợp với máy chủ của bạn.

::::steps
:::step title="Tải mã về"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="Cài các gói PHP"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

Lệnh đầu tiên liệt kê những gì PHP của bạn còn thiếu. Hãy cài các tiện ích mở rộng còn thiếu, rồi chạy lệnh thứ hai.
:::

:::step title="Viết các thiết lập"
Sao chép tệp ví dụ, rồi mở `.env` trong một trình soạn thảo.

```
cp .env.example .env
```

Đổi các dòng sau:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

Hãy để nguyên `MONICA_SELF_HOSTED=true` như tệp ví dụ đã có. Nó gỡ các giới hạn về kho, liên hệ và dung lượng lưu trữ.

Tệp ví dụ dùng SQLite, không cần máy chủ cơ sở dữ liệu. Để dùng MySQL, MariaDB hoặc PostgreSQL, hãy đặt `DB_CONNECTION` và điền các dòng `DB_` bên dưới nó. @doc(hosting.configuration) liệt kê mọi thiết lập.
:::

:::step title="Biên dịch các kiểu dáng và tập lệnh"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Chuẩn bị cơ sở dữ liệu và ứng dụng"
Chạy hai nửa của lệnh thiết lập, theo thứ tự này.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

Lệnh đầu liên kết thư mục lưu trữ, tạo các khóa ký token của trợ lý AI, và biên dịch cấu hình. Lệnh thứ hai tạo các bảng và điền dữ liệu tham chiếu, chẳng hạn các danh mục của chợ. Cả hai lệnh chờ tối đa một phút nếu cơ sở dữ liệu vẫn đang khởi động, và tạo tệp SQLite khi chưa có.
:::

:::step title="Giao các tệp cho máy chủ web"
Máy chủ web phải ghi được vào hai thư mục, và vào thư mục cơ sở dữ liệu nếu bạn dùng SQLite.

```
chown -R www-data:www-data storage bootstrap/cache database
```

Từ giờ, hãy chạy mọi lệnh `php artisan` dưới người dùng đó, với `sudo -u www-data` ở phía trước. Một lệnh chạy dưới người dùng khác để lại những tệp mà máy chủ web không ghi được.
:::
::::

:::note
Monica biên dịch cấu hình của nó. Mỗi lần bạn sửa `.env`, hãy chạy lại `sudo -u www-data php artisan monica:setup --build --force`, rồi khởi động lại tiến trình xử lý hàng đợi.
:::

### Trỏ máy chủ web vào Monica

Máy chủ web phải phục vụ thư mục `public`, và không thư mục nào khác, và chuyển mọi yêu cầu không phải là tệp tới `index.php`. Với nginx và PHP-FPM, một site trông như sau:

```nginx
server {
    listen 80;
    server_name monica.example.com;
    root /var/www/monica/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ ^/index\.php(/|$) {
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Đường dẫn của socket PHP-FPM tùy hệ thống của bạn. Theo mặc định, nginx và PHP chỉ chấp nhận các lần tải lên nhỏ, nên hãy nâng `client_max_body_size` trong nginx, và `upload_max_filesize` cùng `post_max_size` trong PHP, lên bằng dung lượng của các tệp mọi người sẽ đính kèm. Sau đó hãy thêm một chứng chỉ, chẳng hạn bằng Certbot, để địa chỉ trả lời qua HTTPS.

:::warning
Đừng bao giờ trỏ máy chủ web vào chính `/var/www/monica`. Thư mục đó chứa `.env`, cùng khóa và mật khẩu của bạn, và máy chủ web sẽ trao nó cho bất kỳ ai hỏi.
:::

### Giữ cho công việc chạy nền hoạt động

Hai thứ phải chạy cạnh máy chủ web. Nếu thiếu chúng, không email nào được gửi đi và không lời nhắc nào được gửi.

**Tiến trình xử lý hàng đợi** là một tiến trình không bao giờ dừng. Hãy để hệ thống của bạn giữ nó sống. Với systemd, hãy tạo `/etc/systemd/system/monica-queue.service`:

```ini
[Unit]
Description=Monica queue worker
After=network.target

[Service]
User=www-data
WorkingDirectory=/var/www/monica
ExecStart=/usr/bin/php artisan queue:work --sleep=10 --timeout=0 --tries=3 --queue=high,default,low
Restart=always

[Install]
WantedBy=multi-user.target
```

Rồi khởi động nó, ngay bây giờ và ở mỗi lần khởi động máy:

```
systemctl enable --now monica-queue
```

**Bộ lập lịch** là một lệnh mà cron chạy mỗi phút. Mở crontab của người dùng máy chủ web bằng `crontab -u www-data -e` và thêm dòng này:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Mở `https://monica.example.com`. Bạn sẽ thấy màn hình đăng nhập của Monica.

## Sau khi cài đặt

Nếu nhà cung cấp dịch vụ lưu trữ của bạn đã tạo tài khoản người quản trị cho bạn, hãy đăng nhập bằng địa chỉ thư và mật khẩu bạn đã chọn khi thiết lập. Bỏ qua ba bước dưới đây.

Nếu chưa ai có tài khoản, hãy làm theo các bước này để tạo người quản trị đầu tiên.

::::steps
:::step title="Tạo tài khoản của bạn"
Mở phiên bản của bạn trong trình duyệt và đăng ký. @doc(start.create-account) hướng dẫn bạn từng bước.
:::

:::step title="Xác nhận địa chỉ thư của bạn"
Monica gửi thư cho bạn một liên kết để xác nhận địa chỉ. Một phiên bản mới không gửi email: nó ghi từng email vào nhật ký. Hãy đọc liên kết ở đó, và mở nó trong trình duyệt bạn đã đăng ký.

Với Docker Compose:

```
docker compose logs queue app
```

Từ mã nguồn, nhật ký là tệp `storage/logs/laravel.log`. Hãy tìm dòng bắt đầu bằng `Confirm my email address:`. Tiến trình xử lý hàng đợi ghi dòng này, nên nó chỉ xuất hiện khi tiến trình đó đang chạy.
:::

:::step title="Tự chỉ định mình là người quản trị"
Làm theo @doc(admin.first-administrator). Với Docker Compose, hãy đặt `docker compose exec app` ở phía trước lệnh mà nó đưa ra.
:::
::::

Các mặc định này áp dụng khi bạn tự cài Monica. Nhà cung cấp dịch vụ lưu trữ của bạn có thể thay đổi chúng.

- **Bất kỳ ai tới được nó đều có thể đăng ký.** Việc đăng ký mặc định là mở. Một người quản trị đóng nó từ khu quản trị: xem @doc(admin.configuration).
- **Nó không gửi email** cho đến khi bạn đặt `MAIL_MAILER` và các thiết lập đi kèm. Phần Thư của @doc(hosting.configuration) liệt kê chúng.
- **Một số tính năng bị tắt.** Những tính năng còn đang được xây dựng nằm sau các cờ tính năng, và mọi cờ trừ một cờ đều tắt trên một phiên bản mới. @doc(admin.flags) cho thấy cách bật chúng.

## Các bước tiếp theo

- @doc(admin.first-administrator) để mở khu quản trị.
- @doc(hosting.configuration) cho mọi thiết lập và giá trị mặc định của chúng.
- @doc(admin.flags) để bật những tính năng còn đang được xây dựng.

## Kiểm tra tệp nén của một bản phát hành

Mỗi bản phát hành trên GitHub đều có một tệp nén và hai bản kê. `monica-v1.2.3.tar.bz2` là ứng dụng. `monica-v1.2.3.php.cdx.json` và `monica-v1.2.3.js.cdx.json` liệt kê các gói PHP và các gói JavaScript đã đi vào ứng dụng, cùng phiên bản và giấy phép của chúng. Cả hai bản kê đều ở định dạng CycloneDX, mà các công cụ bảo mật có thể đọc được.

Tệp nén được bảo chứng bằng một bản xác nhận do GitHub ký. Bản xác nhận cho biết kho mã nào và workflow nào đã tạo ra tệp, nên bạn phân biệt được bản phát hành thật với một bản sao bị ai đó sửa. Mỗi bản kê nằm trong một bản xác nhận đã ký về tệp nén của ứng dụng. Bạn kiểm tra bằng [GitHub CLI](https://cli.github.com). Hãy thay `v1.2.3` bằng bản phát hành bạn đã tải về.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Mỗi lệnh in ra rằng tệp đã được xác minh, và báo lỗi khi tệp không đạt. Lỗi nghĩa là tệp không phải tệp mà bản phát hành đã tạo ra, vì vậy đừng cài đặt nó.

Để kiểm tra một bản kê có đúng là bản kê mà bản phát hành đã tạo ra, hãy so sánh nó với các bản xác nhận về tệp nén của ứng dụng. Lệnh in ra `true` khi tệp khớp với một trong số đó. Lặp lại với tệp `.js.cdx.json` để kiểm tra bản kê JavaScript.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
Các bản xác nhận chỉ có cho những bản phát hành được tạo trong kho mã công khai. Một bản phát hành được tạo ở nơi khác, chẳng hạn trong fork của chính bạn, vẫn có các tệp nhưng không có bản xác nhận.
:::
