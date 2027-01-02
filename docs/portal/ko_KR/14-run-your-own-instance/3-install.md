---
id: hosting.install
title: Monica 설치하기
description: 공개된 이미지를 사용하는 Docker Compose 또는 직접 관리하는 서버에서 소스로 Monica 인스턴스를 설치하고, 첫 번째 계정을 만드세요.
slug: monica-seolchihagi
section: jikjeop-inseuteonseu-unyeonghagi
last_updated: 2026-12-27
---

# Monica 설치하기

이 페이지는 빈 서버에서 시작해 로그인할 수 있는 인스턴스를 만들 때까지 안내합니다. 방법은 세 가지입니다. 프로젝트가 공개한 이미지로 Docker Compose를 쓰는 방법, 직접 구성한 서버에서 소스로 설치하는 방법, 호스팅 제공업체를 이용하는 방법입니다.

*직접 호스팅하는 인스턴스의 운영자를 위한 안내입니다.*

## 설치 방법 고르기

어느 방법으로 설치해도 같은 Monica를 얻습니다. 달라지는 것은 직접 챙겨야 하는 부분입니다.

- **Docker Compose.** 이미지에 PHP, 웹 서버, Monica가 모두 들어 있습니다. 파일 두 개를 작성하고 컨테이너 네 개를 시작합니다. 서버에서 Docker를 이미 쓰고 있거나 PHP를 직접 설치하고 싶지 않다면 이 방법을 고르세요.
- **소스로 설치.** PHP, 웹 서버, 데이터베이스를 설치한 다음 코드를 가져와 빌드합니다. 서버에서 이미 PHP 애플리케이션을 운영하고 있고 Monica도 그 옆에 두고 싶다면 이 방법을 고르세요.
- **호스팅 제공업체.** 일부 제공업체는 Monica를 바로 쓸 수 있게 배포해 줍니다. 파일을 직접 작성하지 않아도 되지만, 이 구성은 Monica 팀이 아니라 제공업체가 관리합니다. 배포를 제공하는 업체는 다음과 같습니다.
  - [Weeny Cloud](https://weeny.cloud/deploy/monica)는 데이터베이스, 큐 워커, 스케줄러를 포함한 Docker Compose 버전을 실행하고, 비공개 HTTPS 주소를 제공합니다.
  - [Pethost](https://pethost.dev/templates/monica/)는 PostgreSQL, 큐 워커, 스케줄러와 함께 Monica를 실행합니다. 인스턴스가 시작되기 전에 관리자 계정을 만들어 두고, 공개 가입은 닫아 둡니다.

## 시작하기 전에

어느 방법을 고르든 세 가지가 필요합니다.

- **HTTPS로 제공되는 주소.** Monica는 모든 링크를 `https`로 쓰고, 패스키는 보안 주소에서만 작동합니다. 이 페이지에서는 `https://monica.example.com`을 씁니다. 이 주소가 나오는 곳마다 직접 사용할 주소로 바꾸세요.
- **그 주소의 HTTPS 요청에 응답하는 것.** Docker Compose에서는 컨테이너 앞에 두는 리버스 프록시입니다. 소스로 설치할 때는 인증서가 있는 웹 서버입니다.
- **암호화 키.** Monica는 저장하는 것의 일부를 이 키로 암호화합니다. 지금 키를 만들어 보관하세요.

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
키는 서버 밖에도 사본을 보관하세요. 키를 잃어버리면 Monica가 암호화한 것을 더 이상 읽을 수 없고, 데이터베이스 백업으로도 되살릴 수 없습니다. 키가 무엇을 보호하는지는 @doc(hosting.configuration)에서 설명합니다.
:::

## Docker Compose로 설치

서버에 Compose 플러그인이 포함된 Docker가 필요합니다. 프로젝트는 GitHub 컨테이너 레지스트리에 `ghcr.io/monicahq/monica`라는 이름으로 이미지를 공개합니다. 이 페이지에서는 Apache 웹 서버가 포함된 최신 버전의 Monica를 가리키는 `main-apache` 레이블을 씁니다.

인스턴스는 컨테이너 네 개로 이루어지며, 모두 파일 하나에 정의합니다.

- `app`은 브라우저에 응답합니다. 시작할 때 데이터베이스도 최신 상태로 맞춥니다.
- `queue`는 이메일 발송 같은 백그라운드 작업을 처리합니다.
- `cron`은 리마인더처럼 정해진 시각에 실행되는 작업을 시작합니다.
- `database`는 MySQL 서버입니다.

앞의 셋은 같은 이미지를 실행하며, 무엇보다 위의 키를 포함해 같은 설정을 받아야 합니다. 아래 파일이 이를 처리합니다.

::::steps
:::step title="폴더 만들기"
서버에 인스턴스용 폴더를 만들고, 그 폴더에서 작업하세요.

```
mkdir monica
cd monica
```
:::

:::step title="설정 작성하기"
그 폴더에 `.env`라는 파일을 만드세요. 직접 만든 키, 주소, 데이터베이스 비밀번호를 넣습니다. 비밀번호는 글자와 숫자로 이루어진 긴 것으로 정하세요.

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

:::step title="Compose 파일 작성하기"
같은 폴더에 `compose.yaml`이라는 파일을 만드세요.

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

:::step title="인스턴스 시작하기"
컨테이너를 시작한 다음, 첫 번째 컨테이너가 데이터베이스를 준비하는 과정을 지켜보세요.

```
docker compose up -d
docker compose logs -f app
```

처음 시작할 때는 1~2분이 걸립니다. 로그에 Apache가 시작되었다고 나오면 Ctrl+C를 눌러 로그에서 나오세요. 컨테이너는 계속 실행됩니다.
:::

:::step title="앞에 HTTPS 두기"
`app` 컨테이너는 서버의 8080 포트에서 서버 자신만을 위해 대기합니다. 리버스 프록시가 이 포트를 가리키게 하세요. 인증서를 스스로 받아 오는 Caddy를 쓰면 설정은 이것이 전부입니다.

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

`https://monica.example.com`을 여세요. Monica의 로그인 화면이 보여야 합니다.

### 두 파일이 정하는 것

- **`MONICA_SELF_HOSTED=true`** 설정은 보관함, 연락처, 저장 공간의 한도를 없앱니다. 이 설정이 없으면 monicahq.com 무료 요금제의 한도가 모든 계정에 적용됩니다.
- **`APP_TRUSTED_PROXIES=*`** 설정은 리버스 프록시가 각 요청에 대해 알려 주는 내용을 Monica가 믿게 합니다. 여기서는 포트가 서버에만 열려 있어 프록시만 컨테이너에 닿을 수 있으므로 안전합니다. 포트를 더 넓게 열었다면 “*” 대신 프록시의 주소를 적으세요.
- **`QUEUE_CONNECTION=database`** 설정은 백그라운드 작업을 `queue` 컨테이너에 맡깁니다. 이미지만으로는 사람들이 화면을 기다리는 동안 그 작업을 처리하게 됩니다.
- **`storage` 볼륨**에는 사람들이 첨부한 파일과 Monica가 스스로 만든 키가 들어 있습니다. `database` 볼륨에는 그 밖의 모든 것이 들어 있습니다. 둘 중 하나라도 삭제하면 데이터가 사라집니다.

:::warning
`docker compose down`은 데이터를 그대로 둡니다. `docker compose down --volumes`는 두 볼륨을 모두 삭제하고, 인스턴스의 모든 계정도 함께 사라집니다.
:::

`.env`의 설정을 바꾼 뒤에는 `docker compose up -d`를 다시 실행하세요. Compose가 새 값으로 컨테이너를 다시 만듭니다.

관리자를 지정하는 명령처럼 Monica의 명령을 실행하려면 `app` 컨테이너에서 실행하세요.

```
docker compose exec app php artisan monica:list-flags
```

### Monica가 저장소에 쓸 수 없는 경우

Monica는 컨테이너 안에서 `www-data` 사용자로 실행됩니다. 2026년 12월 16일 전에 게시된 이미지는 다른 사용자를 썼고, `storage` 볼륨의 파일은 아직 그 사용자의 소유입니다. 그런 이미지에서 업데이트하면 `app` 컨테이너가 계속 다시 시작되고, 로그에 Monica가 저장소에 쓸 수 없다고 나옵니다.

파일의 소유자를 새 사용자로 바꾼 뒤 Monica를 다시 시작하세요.

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

파일의 소유자만 바뀌고 내용은 바뀌지 않습니다. 이전 이미지로 만든 볼륨 백업을 복원한 뒤에도 똑같이 하세요.

### FrankenPHP로 Monica를 메모리에 유지하기

`main-apache` 이미지는 요청마다 Monica를 다시 시작합니다. 프로젝트는 `main-octane-frankenphp`도 공개합니다. 이 이미지는 Monica를 한 번만 시작해 메모리에 두고, 모든 요청에 그 상태에서 응답합니다. 서버가 같은 작업을 반복하는 부담을 덜고 싶다면 이 이미지를 고르세요. 바꿀 이유가 없다면 `main-apache`를 그대로 쓰세요. 둘 다 같은 Monica를 실행합니다.

이 이미지는 브라우저에 응답하는 일만 합니다. `queue`와 `cron` 컨테이너는 `main-apache` 이미지를 그대로 씁니다. `compose.yaml`에서 `app`에는 새 이미지를 지정하고, 나머지 둘에는 이전 이미지를 명시하세요.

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

`image` 줄만 바꾸고 파일의 나머지는 그대로 두세요. 그런 다음 `docker compose up -d`를 실행하세요. 데이터는 그대로 남아 있고, 이전 줄을 되돌리면 원래대로 돌아갈 수 있습니다.

## 소스로 설치

### 서버에 필요한 것

| 소프트웨어 | 버전 | 용도 |
| --- | --- | --- |
| PHP | 8.4 이상, PHP-FPM 포함 | Monica를 실행합니다 |
| Composer | 2 | PHP 패키지를 설치합니다 |
| Bun | `package.json`의 `packageManager` 아래에 적힌 버전 | 스타일과 스크립트를 한 번 빌드합니다 |
| Git | 최근 버전이면 무엇이든 | 코드를 가져옵니다 |
| 웹 서버 | nginx, Apache 또는 Caddy | HTTPS에 응답하고 요청을 PHP에 넘깁니다 |
| 데이터베이스 | SQLite, MySQL, MariaDB 또는 PostgreSQL | 사람들이 기록하는 모든 것을 담습니다 |

PHP에는 `bcmath`, `curl`, `intl`, `mbstring`, `sodium` 등의 확장도 필요합니다. 이 목록을 직접 확인하지 않아도 됩니다. 아래 단계의 명령이 빠진 확장을 알려 줍니다. Composer가 확인하지 않는 확장 세 가지는 공개된 이미지에 들어 있으므로 이것들도 설치하세요. `gd`, `zip`, 그리고 데이터베이스의 PDO 드라이버(`pdo_sqlite`, `pdo_mysql` 또는 `pdo_pgsql`)입니다. `php -m`으로 PHP에 설치된 확장을 볼 수 있습니다.

아래 단계는 Monica를 `/var/www/monica`에 설치하고 웹 서버가 `www-data` 사용자로 실행된다고 가정합니다. 둘 다 서버에 맞게 바꾸세요.

::::steps
:::step title="코드 가져오기"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="PHP 패키지 설치하기"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

첫 번째 명령은 PHP에 없는 것을 알려 줍니다. 빠진 확장을 설치한 다음 두 번째 명령을 실행하세요.
:::

:::step title="설정 작성하기"
예시 파일을 복사한 다음 편집기로 `.env`를 여세요.

```
cp .env.example .env
```

다음 줄을 바꾸세요.

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

`MONICA_SELF_HOSTED=true`는 예시 파일에 있는 그대로 두세요. 보관함, 연락처, 저장 공간의 한도를 없앱니다.

예시 파일은 데이터베이스 서버가 필요 없는 SQLite를 씁니다. MySQL, MariaDB 또는 PostgreSQL을 쓰려면 `DB_CONNECTION`을 설정하고 그 아래의 `DB_` 줄을 채우세요. 모든 설정은 @doc(hosting.configuration)에 정리되어 있습니다.
:::

:::step title="스타일과 스크립트 빌드하기"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="데이터베이스와 애플리케이션 준비하기"
설정 명령의 두 부분을 이 순서대로 실행하세요.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

첫 번째 명령은 저장 폴더를 연결하고, AI 어시스턴트의 토큰에 서명하는 키를 만들고, 구성을 컴파일합니다. 두 번째 명령은 테이블을 만들고, 마켓플레이스 카테고리 같은 참조 데이터를 채웁니다. 두 명령 모두 아직 시작 중인 데이터베이스를 최대 1분 기다리고, SQLite 파일이 없으면 만듭니다.
:::

:::step title="웹 서버에 파일 권한 주기"
웹 서버는 폴더 두 곳에 쓸 수 있어야 하며, SQLite를 쓴다면 데이터베이스 폴더에도 쓸 수 있어야 합니다.

```
chown -R www-data:www-data storage bootstrap/cache database
```

이제부터 모든 `php artisan` 명령은 그 사용자로 실행하세요. 명령 앞에 `sudo -u www-data`를 붙이면 됩니다. 다른 사용자로 실행한 명령은 웹 서버가 쓸 수 없는 파일을 남깁니다.
:::
::::

:::note
Monica는 구성을 컴파일합니다. `.env`를 수정할 때마다 `sudo -u www-data php artisan monica:setup --build --force`를 다시 실행하고, 큐 워커를 다시 시작하세요.
:::

### 웹 서버가 Monica를 가리키게 하기

웹 서버는 `public` 폴더만 제공해야 하고, 파일이 아닌 모든 요청을 `index.php`로 보내야 합니다. PHP-FPM을 쓰는 nginx의 사이트 설정은 다음과 같습니다.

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

PHP-FPM 소켓의 경로는 시스템마다 다릅니다. nginx와 PHP는 기본적으로 작은 업로드만 받아들이므로, 사람들이 첨부할 파일의 크기에 맞게 nginx의 `client_max_body_size`와 PHP의 `upload_max_filesize`, `post_max_size`를 높이세요. 그다음 예를 들어 Certbot으로 인증서를 추가해서 그 주소가 HTTPS로 응답하게 하세요.

:::warning
웹 서버가 `/var/www/monica` 자체를 가리키게 하지 마세요. 그 폴더에는 키와 비밀번호가 담긴 `.env`가 있어서, 웹 서버가 요청하는 누구에게나 그 파일을 내주게 됩니다.
:::

### 백그라운드 작업 계속 실행하기

웹 서버 옆에서 두 가지가 실행되어야 합니다. 그렇지 않으면 이메일이 나가지 않고 리마인더도 전송되지 않습니다.

**큐 워커**는 멈추지 않는 프로세스입니다. 시스템이 계속 살려 두게 하세요. systemd에서는 `/etc/systemd/system/monica-queue.service`를 만듭니다.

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

그다음 지금 시작하고, 부팅할 때마다 시작되게 하세요.

```
systemctl enable --now monica-queue
```

**스케줄러**는 cron이 1분마다 실행하는 명령입니다. `crontab -u www-data -e`로 웹 서버 사용자의 crontab을 열어 다음 줄을 추가하세요.

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

`https://monica.example.com`을 여세요. Monica의 로그인 화면이 보여야 합니다.

## 설치 후

호스팅 제공업체가 이미 관리자 계정을 만들어 두었다면, 설정할 때 정한 이메일 주소와 비밀번호로 로그인하세요. 아래 세 단계는 건너뛰어도 됩니다.

아직 아무도 계정이 없다면 다음 단계에 따라 첫 번째 관리자를 만드세요.

::::steps
:::step title="계정 만들기"
브라우저에서 인스턴스를 열고 가입하세요. 과정은 @doc(start.create-account)에서 안내합니다.
:::

:::step title="이메일 주소 확인하기"
Monica가 주소를 확인하는 링크를 이메일로 보냅니다. 새 인스턴스는 이메일을 보내지 않고 각 이메일을 로그에 기록합니다. 로그에서 링크를 찾아, 가입한 브라우저에서 여세요.

Docker Compose에서는 다음 명령을 씁니다.

```
docker compose logs queue app
```

소스로 설치했다면 로그는 `storage/logs/laravel.log` 파일입니다. `Confirm my email address:`로 시작하는 줄을 찾으세요. 이 줄은 큐 워커가 기록하므로, 워커가 실행 중일 때만 나타납니다.
:::

:::step title="관리자로 지정하기"
@doc(admin.first-administrator)을 따르세요. Docker Compose에서는 거기에 나오는 명령 앞에 `docker compose exec app`을 붙이세요.
:::
::::

Monica를 직접 설치하면 다음 기본값이 적용됩니다. 호스팅 제공업체가 이를 바꿔 두었을 수 있습니다.

- **접속할 수 있는 사람은 누구나 가입할 수 있습니다.** 가입은 기본적으로 열려 있습니다. 관리자가 관리자 공간에서 닫을 수 있습니다. @doc(admin.configuration)을 참고하세요.
- **이메일을 보내지 않습니다.** `MAIL_MAILER`와 그에 딸린 설정을 지정하기 전까지는 그렇습니다. @doc(hosting.configuration)의 이메일 부분에 그 설정이 정리되어 있습니다.
- **일부 기능은 꺼져 있습니다.** 아직 만드는 중인 기능은 플래그 뒤에 있으며, 새 인스턴스에서는 하나를 제외한 모든 플래그가 꺼져 있습니다. 켜는 방법은 @doc(admin.flags)에서 보여 줍니다.

## 다음 단계

- 관리자 공간을 열려면 @doc(admin.first-administrator)을 보세요.
- 모든 설정과 기본값은 @doc(hosting.configuration)에 있습니다.
- 아직 만드는 중인 기능을 켜려면 @doc(admin.flags)를 보세요.

## 릴리스 아카이브 확인

GitHub의 모든 릴리스에는 아카이브 하나와 인벤토리 두 개가 들어 있습니다. `monica-v1.2.3.tar.bz2`가 애플리케이션입니다. `monica-v1.2.3.php.cdx.json`과 `monica-v1.2.3.js.cdx.json`은 애플리케이션에 들어간 PHP 패키지와 JavaScript 패키지를 버전 및 라이선스와 함께 나열합니다. 두 인벤토리 모두 보안 도구가 읽을 수 있는 CycloneDX 형식입니다.

아카이브에는 GitHub가 서명한 증명이 붙어 있습니다. 어떤 저장소의 어떤 워크플로가 파일을 빌드했는지 알려 주므로, 진짜 릴리스와 누군가 변조한 사본을 구별할 수 있습니다. 각 인벤토리는 애플리케이션 아카이브에 대한 서명된 증명 안에 들어 있습니다. [GitHub CLI](https://cli.github.com)로 확인합니다. `v1.2.3`을 내려받은 릴리스로 바꾸세요.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

각 명령은 파일이 검증되었다고 출력하고, 검증되지 않으면 실패합니다. 실패는 그 파일이 릴리스가 빌드한 파일이 아니라는 뜻이므로 설치하지 마세요.

인벤토리가 릴리스가 빌드한 것인지 확인하려면 애플리케이션 아카이브에 대한 증명과 비교합니다. 파일이 그중 하나와 일치하면 명령이 `true`를 출력합니다. JavaScript 인벤토리는 `.js.cdx.json` 파일로 같은 명령을 반복하세요.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
증명은 공개 저장소에서 빌드한 릴리스에만 있습니다. 직접 만든 포크처럼 다른 곳에서 빌드한 릴리스에는 파일만 들어 있고 증명은 없습니다.
:::
