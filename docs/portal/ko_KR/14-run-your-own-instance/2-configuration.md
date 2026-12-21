---
id: hosting.configuration
title: 설정 참조
description: 인스턴스가 환경에서 읽는 모든 설정을 기본값, 하는 일, 관리자 공간에서 바꿀 수 있는지 여부와 함께 찾아보세요.
slug: seoljeong-chamjo
section: jikjeop-inseuteonseu-unyeonghagi
last_updated: 2026-12-20
---

# 설정 참조

Monica가 환경에서 읽는 모든 설정입니다. 각 설정이 하는 일, 기본값, 관리자가 관리자 공간에서 바꿀 수 있는지 여부를 정리했습니다. 인스턴스를 시작하는 데 꼭 필요한 설정이 맨 앞에 있습니다.

*직접 호스팅하는 인스턴스의 운영자를 위한 안내입니다.*

## 설정이 Monica에 전달되는 방식

Monica는 환경 변수에서 설정을 읽습니다. 서버에서는 설치 폴더의 루트에 있는 `.env` 파일에 설정을 적습니다. `.env.example`을 복사해서 시작하세요. 컨테이너에서는 설정을 컨테이너에 전달합니다.

Monica는 운영 환경용으로 설정될 때 구성을 미리 컴파일합니다. 서버에서 값을 바꾼 뒤에는 `php artisan monica:setup --build`를 다시 실행하고, 큐 워커를 다시 시작하세요. 큐 워커는 시작할 때 한 번만 설정을 읽습니다.

### 관리자 공간이 우선합니다

일부 설정은 관리자 공간의 **인스턴스 설정** 화면에서도 바꿀 수 있습니다. 어느 설정인지는 각 표의 **관리자 공간** 열에 나와 있습니다. 이런 설정에는 다음 규칙이 적용됩니다.

- 관리자 공간에서 저장한 값이 환경에 있는 값보다 우선합니다.
- 관리자 공간에서 설정을 되돌리면 저장한 값이 지워지고, 환경에 있는 값이 다시 적용됩니다.
- 변경은 웹 애플리케이션에 즉시 반영되고, 큐 워커에는 1분 안에 반영됩니다.

@doc(admin.configuration)에서 이 화면을 설명합니다.

## 모든 인스턴스에 필요한 설정

| 설정 | 기본값 | 하는 일 |
| --- | --- | --- |
| `APP_KEY` | 없음. **필수** | 인스턴스의 암호화 키입니다. 아래를 참고하세요. |
| `APP_URL` | `http://localhost`. **필수** | 인스턴스의 공개 주소입니다. 예: `https://monica.example.com`. Monica는 이 주소로 링크를 만들고, 패스키는 이 주소의 호스트에 묶입니다. |
| `APP_ENV` | `production` | 사람들이 사용하는 인스턴스에는 `production`입니다. `local`과 `testing`이 아니면 Monica는 모든 링크를 `https`로 쓰므로, 인스턴스를 HTTPS로 제공해야 합니다. |
| `MONICA_SELF_HOSTED` | `false`. **필수** | `true`로 설정하세요. 그러면 계정에 보관함, 연락처, 저장 공간의 한도가 없고, 판매하는 것이 없으며, AI 어시스턴트에도 요청 제한이 없습니다. 관리자 공간에 표시되지만 그곳에서 바꿀 수는 없습니다. |
| `DB_CONNECTION` | `sqlite` | 데이터를 담을 데이터베이스입니다. `sqlite`, `mysql`, `mariadb`, `pgsql` 중 하나입니다. 아래의 데이터베이스 항목을 참고하세요. |
| `APP_TRUSTED_PROXIES` | 없음 | **리버스 프록시 뒤에서는 필수입니다.** 인스턴스 앞에 있는 프록시의 주소나 범위를 쉼표로 구분해 적습니다. 연결하는 모든 프록시를 믿으려면 `*`를 적습니다. 설정하지 않으면 Monica는 프록시를 방문자로 착각하고, 프록시가 전달하는 요청 정보를 무시합니다. |

### 암호화 키

`APP_KEY`는 Monica가 데이터베이스에 암호화해서 저장하는 모든 것을 암호화합니다. 관리자 공간에서 저장한 모든 설정이 여기에 해당하며, 이메일로 보내는 링크에 서명하는 데에도 쓰입니다.

다음 두 명령 중 하나로 키를 만들고, `base64:` 접두사는 그대로 두세요.

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

인스턴스의 모든 프로세스, 즉 웹 애플리케이션, 큐 워커, 스케줄러에 같은 키를 주세요.

:::warning
`APP_KEY`는 서버 밖에도 사본을 보관하세요. 키를 잃어버리거나 아래 설명대로 이전 키를 남기지 않고 바꾸면, 관리자 공간에서 저장한 설정과 Monica가 암호화한 모든 것을 더 이상 읽을 수 없습니다. 데이터베이스 백업으로도 되살릴 수 없습니다.
:::

키를 바꾸려면 새 키를 `APP_KEY`에, 이전 키를 `APP_PREVIOUS_KEYS`에 넣으세요. Monica는 새 키로 암호화하고, 이전 키로 암호화된 것도 계속 읽을 수 있습니다. `APP_PREVIOUS_KEYS`에는 키를 여러 개 쉼표로 구분해 적을 수 있습니다.

패스키는 `PASSKEYS_USER_HANDLE_SECRET`을 사용하며, 따로 설정하지 않으면 `APP_KEY` 값이 쓰입니다. `APP_KEY`를 바꾸기 전에 `PASSKEYS_USER_HANDLE_SECRET`을 이전 키로 설정하세요. 그러면 사람들이 이미 등록한 패스키가 만들어질 때의 비밀 값을 그대로 유지합니다.

## 애플리케이션

| 설정 | 기본값 | 하는 일 | 관리자 공간 |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | 페이지 제목과 이메일에 표시되는 이름입니다. | 아니요 |
| `APP_DEBUG` | `false` | 오류의 상세 내용을 화면에 보여 줍니다. 상세 내용에 구성의 일부가 포함되므로, 사람들이 사용하는 인스턴스에서는 `false`로 두세요. | 아니요 |
| `APP_LOCALE` | `en` | 읽는 사람이 원하는 언어를 알 수 없을 때 쓰는 언어입니다. | 아니요 |
| `APP_FALLBACK_LOCALE` | `en` | 번역이 없는 문장에 쓰는 언어입니다. | 아니요 |
| `APP_TRUSTED_HOSTS` | 없음 | `APP_URL`의 호스트와 그 하위 도메인 외에 인스턴스가 응답할 호스트를 정규식으로, 쉼표로 구분해 적습니다. 설정하면 다른 호스트로 온 요청은 모두 거부됩니다. | 아니요 |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | 인스턴스를 Cloudflare를 거쳐 제공할 때 `true`로 설정하세요. 그러면 Cloudflare의 주소 범위가 `APP_TRUSTED_PROXIES`와 함께 신뢰됩니다. 둘 중 하나를 바꾼 뒤에는 `php artisan cloudflare:reload`를 실행하세요. | 아니요 |
| `APP_PREVIOUS_KEYS` | 없음 | `APP_KEY`의 이전 값들을 쉼표로 구분해 적습니다. | 아니요 |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | `php artisan down`의 상태를 보관하는 위치입니다. | 아니요 |
| `MONICA_INSTANCE` | `APP_URL`의 호스트 | 인스턴스가 `/api/status`에서 알리는 이름입니다. | 아니요 |
| `MONICA_VERSION` | 설치된 릴리스 | 인스턴스가 `/api/status`에서 알리는 버전입니다. 설정하지 마세요. | 아니요 |
| `MONICA_COMMIT` | 설치된 커밋 | `monica:setup`이 참조 데이터를 다시 채워야 하는지 판단하려고 비교하는 커밋입니다. 설정하지 마세요. | 아니요 |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | 이 인스턴스의 이용 약관이 있는 주소입니다. | 아니요 |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | 이 인스턴스의 개인정보 처리방침이 있는 주소입니다. | 아니요 |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | 이 가이드의 헤더가 연결되는 공개 사이트입니다. | 아니요 |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | 검색 엔진이 누구나 읽을 수 있는 페이지, 즉 이 가이드, 개발자 문서, 마켓플레이스를 목록에 올려도 되는지 여부입니다. 그 밖의 페이지는 이 값과 상관없이 항상 제외됩니다. | 아니요 |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | 없음 | 공유 링크 방문 기록을 보관하는 기간(일)입니다. 비워 두면 모든 방문 기록을 보관합니다. | 아니요 |
| `MONICA_SUPPORT_ENABLED` | `false` | Monica 안에서 관리자에게 글을 쓸 수 있게 할지 여부입니다. | 아니요 |
| `MONICA_CHANGELOG_ENABLED` | `false` | 인스턴스에 새로운 소식을 투표와 댓글과 함께 보여 줄지 여부입니다. | 예 |

## 데이터베이스

| 설정 | 기본값 | 하는 일 |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb`, `pgsql` 중 하나입니다. |
| `DB_DATABASE` | SQLite는 `database/database.sqlite`, 그 밖에는 `laravel` | SQLite 파일의 경로 또는 데이터베이스의 이름입니다. |
| `DB_HOST` | `127.0.0.1` | 데이터베이스 서버의 호스트입니다. |
| `DB_PORT` | `3306`, PostgreSQL은 `5432` | 데이터베이스 서버의 포트입니다. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, 빈 값 | Monica가 접속하는 계정입니다. |
| `DB_URL` | 없음 | 위의 설정들 대신 쓰는, 하나의 주소로 된 전체 연결 정보입니다. |
| `DB_SOCKET` | 없음 | MySQL과 MariaDB용 Unix 소켓입니다. |
| `DB_CHARSET`, `DB_COLLATION` | MySQL과 MariaDB는 `utf8mb4`와 `utf8mb4_unicode_ci`, PostgreSQL은 `utf8` | 연결의 문자 집합과 정렬 규칙입니다. |
| `MYSQL_ATTR_SSL_CA` | 없음 | TLS로 MySQL이나 MariaDB에 접속할 때 쓰는 인증 기관 파일입니다. |
| `DB_SSLMODE` | `prefer` | PostgreSQL이 TLS를 사용하는 방식입니다. |
| `DB_FOREIGN_KEYS` | `true` | SQLite가 외래 키를 강제할지 여부입니다. 켜 두세요. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | 스마트 리스트 뒤의 쿼리가 MySQL, MariaDB, PostgreSQL에서 중단되기 전까지 실행될 수 있는 시간입니다. SQLite에는 이런 제한이 없습니다. |

이 설정은 어느 것도 관리자 공간에서 바꿀 수 없습니다.

## 세션과 캐시

| 설정 | 기본값 | 하는 일 |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | 세션을 보관하는 위치입니다. `database`, `file`, `redis`, `memcached` 중 하나입니다. |
| `SESSION_LIFETIME` | `120` | 활동이 없을 때 세션이 유지되는 시간(분)입니다. |
| `SESSION_ENCRYPT` | `false` | 세션의 내용을 보관 위치에서 암호화할지 여부입니다. |
| `SESSION_DOMAIN` | 없음 | 하위 도메인과 세션 쿠키를 공유할 때만 필요합니다. |
| `SESSION_SECURE_COOKIE` | 없음 | 세션 쿠키를 HTTPS로만 보내려면 `true`로 설정하세요. |
| `SESSION_COOKIE` | 애플리케이션 이름 뒤에 `-session`을 붙인 이름 | 세션 쿠키의 이름입니다. |
| `CACHE_STORE` | `database` | 캐시를 보관하는 위치입니다. `database`, `file`, `redis`, `memcached`, `dynamodb` 중 하나입니다. |
| `CACHE_PREFIX` | `APP_NAME`으로 만듭니다 | 여러 애플리케이션이 캐시 하나를 함께 쓸 때만 필요합니다. |
| `PENNANT_STORE` | `database` | 플래그의 상태를 보관하는 위치입니다. 그대로 두세요. |
| `REDIS_CLIENT` | `phpredis` | Monica가 Redis에 접속할 때 쓰는 PHP 확장입니다. 그대로 두세요. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | 캐시, 세션, 큐가 Redis를 쓸 때의 Redis 서버입니다. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | 없음 | Monica가 Redis에 접속하는 계정입니다. |
| `REDIS_URL` | 없음 | 하나의 주소로 된 Redis 전체 연결 정보입니다. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | 없음 | Redis 캐시가 값을 저장하는 방식입니다. `php`, `igbinary`, `msgpack`, `json` 중에서 고른 뒤 `lzf`, `zstd`, `lz4` 중에서 고릅니다. PHP Redis 확장은 선택한 항목을 지원하도록 빌드되어 있어야 합니다. 둘 중 하나를 바꾼 뒤에는 `php artisan cache:clear`를 실행하세요. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | 캐시나 세션이 Memcached를 쓸 때의 Memcached 서버입니다. |

이 설정은 어느 것도 관리자 공간에서 바꿀 수 없습니다.

## 백그라운드 작업

| 설정 | 기본값 | 하는 일 |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | 백그라운드 작업이 대기하는 위치입니다. `database`, `redis`, `sqs`, `sync` 중 하나입니다. `sync`에서는 아무것도 대기하지 않습니다. 작업을 요청한 바로 그 요청 중에 처리하므로 큐 워커가 필요 없습니다. `.env.example`과 공개된 컨테이너 이미지는 모두 `sync`로 설정되어 있습니다. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Monica가 작업을 보내는 세 가지 우선순위 각각에 해당하는 큐의 이름입니다. 이름은 큐가 비어 있을 때 바꾸고, 그다음 워커를 다시 시작하세요. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | 실패한 작업을 기록하는 위치입니다. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | 기본 데이터베이스, `jobs`, `default`, `90` | `database` 큐의 연결, 테이블, 기본 큐, 끝나지 않은 작업을 다시 시도하기까지의 시간(초)입니다. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | `redis` 큐에 대한 같은 설정입니다. |

이 설정은 어느 것도 관리자 공간에서 바꿀 수 없습니다.

## 이메일

| 설정 | 기본값 | 하는 일 | 관리자 공간 |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | 이메일을 전달하는 수단입니다. `smtp`, `resend`, `sendmail`, `ses` 중 하나입니다. `log`는 아무것도 보내지 않고 이메일을 로그에 기록합니다. | 예 |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | SMTP 서버입니다. | 예 |
| `MAIL_SCHEME` | 없음 | SMTP 연결의 스킴입니다. 예: `smtps`. | 예 |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | 없음 | 메일 제공업체에서 받은 SMTP 서버의 계정입니다. | 예 |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, `APP_NAME`의 값 | 이메일을 보내는 주소와 이름입니다. | 예 |
| `RESEND_API_KEY` | 없음 | `MAIL_MAILER`가 `resend`일 때 쓰는 Resend 계정의 키입니다. Resend 대시보드에서 받습니다. | 예 |
| `RESEND_WEBHOOK_SECRET` | 없음 | Resend 웹훅의 서명 비밀 값입니다. Resend 대시보드에서 받습니다. 없으면 Resend가 보내는 전송 결과 보고서는 무시됩니다. | 예 |
| `MAIL_URL` | 없음 | 하나의 주소로 된 SMTP 전체 연결 정보입니다. | 아니요 |
| `MAIL_EHLO_DOMAIN` | `APP_URL`의 호스트 | Monica가 SMTP 서버에 자신을 소개할 때 쓰는 이름입니다. | 아니요 |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | `sendmail` 메일러의 명령입니다. | 아니요 |
| `MAIL_LOG_CHANNEL` | 없음 | `log` 메일러가 기록하는 로그 채널입니다. | 아니요 |

`ses` 메일러는 파일 항목에 나오는 `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION` 설정을 사용합니다.

## 파일

| 설정 | 기본값 | 하는 일 | 관리자 공간 |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | 업로드한 파일을 보관하는 위치입니다. `local`은 설치 폴더의 `storage/app/private` 폴더, `s3`는 버킷입니다. | 아니요 |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | 없음 | 저장소 제공업체에서 받은 버킷의 자격 증명입니다. | 아니요 |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | 없음 | 버킷과 그 리전입니다. | 아니요 |
| `AWS_ENDPOINT` | 없음 | Amazon의 것이 아닌, S3와 호환되는 저장소 서비스의 주소입니다. | 아니요 |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | MinIO 같은 서비스에서는 `true`로 설정하세요. | 아니요 |
| `AWS_URL` | 없음 | 엔드포인트와 다를 때 쓰는 버킷의 공개 주소입니다. | 아니요 |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | 한 번에 업로드할 수 있는 가장 큰 파일 크기입니다. PHP 설정의 `upload_max_filesize`와 `post_max_size`보다 작게 유지하세요. | 예 |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | 없음 | 이미지 필드에 추가한 JPEG, PNG, WebP 사진이 유지할 수 있는 가장 긴 변의 길이(픽셀)입니다. 더 큰 사진은 줄여서 EXIF 데이터 없이 WebP로 저장되며 원본은 보관되지 않습니다. 비워 두면 모든 사진을 올린 그대로 보관합니다. | 아니요 |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | 어떤 것도 가리키지 않는 파일을 삭제하기 전에 보관하는 기간(일)입니다. 삭제한 기록이 휴지통에서 기다리는 기간인 30일 이상으로 유지하세요. | 예 |

## 로그인

| 설정 | 기본값 | 하는 일 | 관리자 공간 |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | 누구나 계정을 만들 수 있는지 여부입니다. 이미 계정이 있는 사람에게는 영향이 없습니다. | 예 |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | 등록이 닫혀 있는 동안 방문자가 계정을 기다리려고 이메일 주소를 남길 수 있는지 여부입니다. 관리자는 관리자 공간의 **대기 목록**에서 들여보냅니다. | 예 |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | 이메일로 받은 링크로 로그인할 수 있는지 여부입니다. | 예 |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | 로그인 링크가 유효한 시간(분)입니다. | 예 |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | “로그인 상태 유지”를 선택한 사람이 로그인 상태로 남는 기간(일)입니다. | 예 |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | 본인 확인이 유효한 시간(초)입니다. 이 시간이 지나면 민감한 변경 시 다시 본인 확인을 요구합니다. | 아니요 |
| `TURNSTILE_ENABLED` | `false` | Cloudflare Turnstile로 공개 양식에서 로봇을 막을지 여부입니다. | 아니요 |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | 없음 | Cloudflare 대시보드에서 받은 Turnstile 위젯의 키입니다. | 아니요 |
| `PASSKEYS_USER_HANDLE_SECRET` | `APP_KEY`의 값 | 패스키가 사용하는 비밀 값입니다. `APP_KEY`를 바꾸기 전에 위의 암호화 키 항목을 확인하세요. | 아니요 |

### 외부 제공자로 로그인

제공자는 모든 설정이 채워져야 제공됩니다. 제공자의 콘솔에서 클라이언트 식별자와 비밀 값을 만들고, 반환 주소로는 인스턴스 주소 아래의 `/sso/{name}/callback`을 등록하세요. 이 설정은 모두 관리자 공간에서 바꿀 수 있습니다.

| 제공자 | `{name}` | 설정 |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, 그리고 `ENTRA_TENANT` (기본값 `common`, 모든 Microsoft 계정을 허용) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, 그리고 사용자 지정 인증 서버용 `OKTA_AUTH_SERVER` |
| 그 밖의 OpenID Connect 제공자 | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (버튼에 표시되는 이름), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, 또는 키 대신 `APPLE_CLIENT_SECRET` |

Apple에는 `socialiteproviders/apple` 패키지가 필요하며, 공개된 컨테이너 이미지에는 이 패키지가 들어 있지 않습니다. 패키지가 없으면 Apple은 제공되지 않습니다.

제공자마다 반환 주소도 따로 읽는데, 직접 설정할 일은 드물고 관리자 공간에서도 바꿀 수 없습니다. `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`입니다.

## 리마인더와 알림

| 설정 | 기본값 | 하는 일 | 관리자 공간 |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | 리마인더 날짜를 얼마나 앞서 준비해 둘지(일)입니다. | 예 |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | 거부된 알림을 다시 시도하는 횟수입니다. | 예 |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | 몇 번 실패하면 채널을 끌지입니다. | 예 |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | 알림을 보관하는 기간(개월)입니다. | 예 |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | 전화번호를 확인하는 코드가 유효한 시간(분)입니다. | 아니요 |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | 코드 하나로 시도할 수 있는 횟수입니다. | 아니요 |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | 코드를 보낼 수 있는 횟수입니다. | 아니요 |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | 코드를 다시 요청하기까지 기다려야 하는 시간(초)입니다. | 아니요 |
| `TELEGRAM_BOT_TOKEN` | 없음 | BotFather에서 받은, 이 인스턴스의 Telegram 봇 토큰입니다. | 예 |
| `TELEGRAM_BOT_URL` | 없음 | 봇의 공개 주소입니다. 예: `https://t.me/YourBot`. | 예 |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | 없음 | 호출이 실제로 Telegram에서 왔음을 증명하는 비밀 값입니다. `openssl rand -hex 32`로 만드세요. | 예 |
| `VONAGE_KEY`, `VONAGE_SECRET` | 없음 | 문자 메시지에 쓰는 Vonage 계정의 자격 증명입니다. 발송 비용은 인스턴스를 운영하는 사람이 부담합니다. | 예 |
| `VONAGE_SMS_FROM` | 없음 | 받는 사람에게 보이는 발신자입니다. 일부 국가에서는 실제 번호가 아닌 것을 거부합니다. | 예 |

Telegram에는 `laravel-notification-channels/telegram` 패키지가, 문자 메시지에는 `laravel/vonage-notification-channel`이 필요합니다. 공개된 컨테이너 이미지에는 둘 다 들어 있지 않습니다. 패키지가 없으면 채널은 목록에 나오지만 사용할 수 없다고 표시됩니다.

## API, 어시스턴트, 휴대전화

| 설정 | 기본값 | 하는 일 | 관리자 공간 |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | 호출하는 쪽이 아무것도 요청하지 않았을 때 API 목록의 한 페이지에 담기는 항목 수입니다. | 예 |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | 호출하는 쪽이 요청할 수 있는 가장 큰 페이지 크기입니다. | 예 |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | 연락처 요약 목록에 대한 같은 두 숫자입니다. | 아니요 |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | 연동 활동, 즉 API 키, 연결된 앱, AI 어시스턴트가 보낸 모든 요청을 보관하는 기간(일)입니다. 이 값이 설정되지 않으면 이전 이름인 `MONICA_MCP_CALL_RETENTION_IN_DAYS`를 계속 읽습니다. | 아니요 |
| `LARAVELSABRE_ENABLED` | `true` | 휴대전화와 다른 앱이 CardDAV와 CalDAV로 동기화할 수 있는지 여부입니다. | 아니요 |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | 없음 | 인스턴스가 받아들이는 각 모바일 앱의 가장 오래된 버전입니다. 예: `1.2.0`. 비워 두면 모든 버전을 받아들입니다. | 아니요 |

연결된 어시스턴트의 토큰에 서명하는 키는 `storage/oauth-private.key`와 `storage/oauth-public.key` 두 파일입니다. 파일이 없으면 `php artisan monica:setup`이 만듭니다. 환경으로 키를 전달하려면 `PASSPORT_PRIVATE_KEY`와 `PASSPORT_PUBLIC_KEY`를 설정하세요.

## 검색

| 설정 | 기본값 | 하는 일 |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | 검색 엔진입니다. `database`, `meilisearch`, `typesense`, `algolia` 중 하나이며, 검색을 끄려면 `null`을 씁니다. `database`는 다른 것이 필요 없지만 오타를 허용하지 않습니다. |
| `SCOUT_PREFIX` | 없음 | 여러 인스턴스가 하나의 엔진을 함께 쓸 때 인덱스 이름에 붙이는 접두사입니다. |
| `SCOUT_QUEUE` | `true` | 기록을 백그라운드에서 인덱싱할지 여부입니다. |
| `SCOUT_QUEUE_CONNECTION` | `QUEUE_CONNECTION`의 값 | 인덱싱에 쓰는 큐 연결입니다. |
| `FULL_TEXT_INDEX` | `true` | `database` 엔진이 MySQL, MariaDB, PostgreSQL의 전문 검색 인덱스를 사용할지 여부입니다. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, 없음 | Meilisearch 서버와 그 키입니다. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, 자리 표시자 | Typesense 서버와 그 키입니다. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | 없음 | Algolia 애플리케이션의 식별 정보입니다. |

엔진을 고른 뒤에는 `php artisan monica:rebuild-search-index`를 실행하세요. Meilisearch, Typesense, Algolia는 각각 클라이언트 패키지가 필요하며, 공개된 컨테이너 이미지에는 이 중 어느 것도 들어 있지 않습니다. 이 설정은 어느 것도 관리자 공간에서 바꿀 수 없습니다.

## 로그와 오류 보고

| 설정 | 기본값 | 하는 일 |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | 로그가 가는 곳입니다. `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail`, `null` 중 하나입니다. 공개된 컨테이너 이미지는 `stderr`로 설정합니다. |
| `LOG_STACK` | `single` | `stack` 채널이 기록하는 채널들을 쉼표로 구분해 적습니다. |
| `LOG_LEVEL` | `debug` | 보관할 가장 낮은 심각도의 메시지입니다. `warning`이나 `error`로 하면 파일이 작게 유지됩니다. |
| `LOG_DAILY_DAYS` | `14` | `daily` 채널이 보관하는 기간(일)입니다. |
| `SENTRY_LARAVEL_DSN` | 없음 | Sentry 프로젝트의 주소입니다. 설정하면 오류가 그곳으로 전송됩니다. 이 값이 비어 있으면 `SENTRY_DSN`을 읽습니다. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | 없음 | 오류 보고서에 담기는 환경과 릴리스입니다. |
| `SENTRY_SAMPLE_RATE` | `1.0` | 전송하는 오류의 비율입니다. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | 없음 | 추적하고 프로파일링하는 요청의 비율입니다. 비어 있는 동안에는 아무것도 추적하지 않습니다. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, 없음 | Laravel Nightwatch가 인스턴스를 감시할지 여부와 Nightwatch 계정의 토큰입니다. 켜져 있는 동안에는 애플리케이션과 함께 `php artisan nightwatch:agent`를 실행하세요. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Nightwatch가 추적하는 요청의 비율입니다. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | 양식에 담긴 내용을 추적 기록에 보관할지 여부입니다. 꺼 두세요. Monica에 제출된 양식은 누군가의 주소록입니다. |

이 설정은 어느 것도 관리자 공간에서 바꿀 수 없습니다.

## monicahq.com 전용 설정

이 설정들은 monicahq.com이 판매하는 것을 정합니다. 직접 호스팅하는 인스턴스는 한도를 무시하고 판매하는 것도 없으므로, 설정하지 마세요.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

네 가지 한도와 `CASHIER_CURRENCY`는 관리자 공간의 **인스턴스 설정** 화면에 나타납니다.

## 개발 전용 설정

Monica 자체를 개발하는 사람을 위한 설정입니다. 사람들이 사용하는 인스턴스에서는 설정하지 마세요.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope는 기본적으로 꺼져 있는 디버깅 도구입니다. `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## 그대로 두어도 되는 설정

Monica는 이 설정들도 읽습니다. 각각 위에서 다룬 서비스를 세부적으로 조정하거나 프레임워크의 일부를 연결하는 것이며, 기본값이 인스턴스에 알맞습니다. Monica가 읽는 모든 이름이 이 페이지에 있도록 나열했습니다. 각 설정이 하는 일은 저장소의 `config/` 아래 파일에 나와 있습니다.

- **인증.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **세션.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **캐시.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **그 밖의 메일 서비스.** Monica가 설치하지 않는 패키지가 필요합니다. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **그 밖의 큐.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server.** Monica가 지원하지 않습니다. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane.** `main-octane-frankenphp` 이미지용입니다. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **MCP 앱.** `OPENAI_APPS_CHALLENGE_TOKEN`, MCP 서버의 도메인을 확인하려고 OpenAI가 주는 토큰입니다. 앱을 게시하지 않는 한 비워 두세요.
- **로그.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **검색.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **문자 메시지.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
