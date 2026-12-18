---
id: hosting.install
title: Установка Monica
description: Установите экземпляр Monica через Docker Compose из опубликованного образа или из исходников на управляемом вами сервере, затем создайте первый аккаунт.
slug: ustanovka-monica
section: zapusk-sobstvennogo-ekzemplyara
last_updated: 2026-12-15
---

# Установка Monica

Эта страница ведёт от пустого сервера к экземпляру, в который можно войти. На ней показаны три способа: через Docker Compose из образа, который публикует проект, из исходников на сервере, который вы настраиваете сами, или через хостинг-провайдера.

*Для тех, кто обслуживает собственный экземпляр.*

## Выбор способа установки

Все способы дают одну и ту же Monica. Различается то, о чём приходится заботиться.

- **Docker Compose.** В образе есть PHP, веб-сервер и сама Monica. Нужно написать два файла и запустить четыре контейнера. Подходит, если на сервере уже работает Docker или если не хочется самостоятельно устанавливать PHP.
- **Из исходников.** Устанавливаются PHP, веб-сервер и база данных, затем загружается и собирается код. Подходит, если на сервере уже работают приложения на PHP и Monica должна быть рядом с ними.
- **Через хостинг-провайдера.** Некоторые провайдеры предлагают готовое развёртывание Monica. Файлы писать самому не нужно, но эту конфигурацию поддерживает провайдер, а не команда Monica. Провайдеры, у которых оно есть:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) запускает версию на Docker Compose вместе с базой данных, обработчиком очереди и планировщиком и выдаёт закрытый адрес с HTTPS.
  - [Pethost](https://pethost.dev/templates/monica/) запускает Monica с PostgreSQL, обработчиком очереди и планировщиком. Он создаёт аккаунт администратора до запуска экземпляра и держит публичную регистрацию закрытой.

## Прежде чем начать

Каким бы способом вы ни пошли, понадобятся три вещи.

- **Адрес, доступный по HTTPS.** Monica пишет все свои ссылки с `https`, а ключи доступа работают только на защищённом адресе. На этой странице используется `https://monica.example.com`. Везде, где он встречается, подставьте свой адрес.
- **То, что отвечает по HTTPS на запросы к этому адресу.** При Docker Compose это обратный прокси перед контейнером. При установке из исходников это ваш веб-сервер с сертификатом.
- **Ключ шифрования.** Monica шифрует им часть того, что хранит. Создайте его сейчас и сохраните:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Храните копию ключа вне сервера. Если ключ потерян, то, что Monica зашифровала, больше не прочитать, и резервная копия базы данных этого не исправит. В @doc(hosting.configuration) сказано, что защищает ключ.
:::

## Установка через Docker Compose

На сервере нужен Docker с плагином Compose. Проект публикует образ в реестре контейнеров GitHub как `ghcr.io/monicahq/monica`. На этой странице используется метка `main-apache`: она соответствует текущей версии Monica с веб-сервером Apache.

Экземпляр состоит из четырёх контейнеров, и все они описаны в одном файле:

- `app` отвечает браузеру. При запуске он же обновляет базу данных.
- `queue` выполняет фоновую работу, например отправку писем.
- `cron` запускает работу, которая выполняется в заданное время, например напоминания.
- `database` — это сервер MySQL.

Первые три запускают один и тот же образ и должны получать одни и те же настройки, прежде всего ключ. Файлы ниже это обеспечивают.

::::steps
:::step title="Создайте папку"
Создайте на сервере папку для экземпляра и работайте из неё.

```
mkdir monica
cd monica
```
:::

:::step title="Запишите настройки"
В этой папке создайте файл `.env`. Впишите в него свой ключ, адрес и пароль базы данных. Выберите длинный пароль из букв и цифр.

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

:::step title="Напишите файл Compose"
Рядом создайте файл `compose.yaml`.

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

:::step title="Запустите экземпляр"
Запустите контейнеры и посмотрите, как первый из них готовит базу данных.

```
docker compose up -d
docker compose logs -f app
```

Первый запуск занимает минуту или две. Когда в журнале появится сообщение о запуске Apache, нажмите Ctrl+C, чтобы выйти из журнала. Контейнеры продолжат работать.
:::

:::step title="Поставьте перед ним HTTPS"
Контейнер `app` слушает порт 8080 сервера, причём только для самого сервера. Направьте на него обратный прокси. С Caddy, который сам получает сертификат, вся конфигурация выглядит так:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Откройте `https://monica.example.com`. Должен появиться экран входа Monica.

### Что определяют эти два файла

- **`MONICA_SELF_HOSTED=true`** снимает ограничения на хранилища, контакты и место на диске. Без неё для каждого аккаунта действуют ограничения бесплатного тарифа на monicahq.com.
- **`APP_TRUSTED_PROXIES=*`** велит Monica доверять тому, что обратный прокси сообщает о каждом запросе. Здесь это безопасно, потому что порт открыт только для самого сервера, поэтому добраться до контейнера может лишь ваш прокси. Если открыть порт шире, укажите вместо этого адрес своего прокси.
- **`QUEUE_CONNECTION=database`** передаёт фоновую работу контейнеру `queue`. Без этого образ выполнял бы её в то время, пока люди ждут у экрана.
- **Том `storage`** хранит файлы, которые прикрепляют люди, и ключи, которые Monica создаёт для себя. Том `database` хранит всё остальное. Удаление любого из них уничтожает данные.

:::warning
`docker compose down` сохраняет ваши данные. `docker compose down --volumes` удаляет оба тома, а с ними каждый аккаунт на экземпляре.
:::

Когда вы меняете настройку в `.env`, снова выполните `docker compose up -d`. Compose пересоздаст контейнеры с новыми значениями.

Чтобы выполнить команду Monica, например ту, которая назначает администратора, запускайте её в контейнере `app`:

```
docker compose exec app php artisan monica:list-flags
```

### Держите Monica загруженной с FrankenPHP

Образ `main-apache` запускает Monica заново на каждый запрос. Проект также публикует `main-octane-frankenphp`: он запускает Monica один раз, держит её в памяти и отвечает на каждый запрос оттуда. Выберите его, если хотите избавить сервер от этой повторяющейся работы. Оставайтесь на `main-apache`, если нет причин менять: оба образа запускают одну и ту же Monica.

Этот образ отвечает только браузеру. Контейнеры `queue` и `cron` остаются на образе `main-apache`. В `compose.yaml` укажите новый образ для `app`, а в двух других назовите прежний:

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

Измените только строки `image`, остальную часть файла оставьте как есть. Затем выполните `docker compose up -d`. Ваши данные останутся на месте, а вернуться можно, восстановив прежние строки.

## Установка из исходников

### Что нужно серверу

| Программа | Версия | Для чего нужна |
| --- | --- | --- |
| PHP | 8.4 или новее, с PHP-FPM | Запускает Monica |
| Composer | 2 | Устанавливает пакеты PHP |
| Bun | Версия, указанная в `packageManager` файла `package.json` | Один раз собирает стили и скрипты |
| Git | Любая недавняя версия | Загружает код |
| Веб-сервер | nginx, Apache или Caddy | Отвечает по HTTPS и передаёт запросы PHP |
| База данных | SQLite, MySQL, MariaDB или PostgreSQL | Хранит всё, что записывают люди |

PHP нужны и расширения, среди них `bcmath`, `curl`, `intl`, `mbstring` и `sodium`. Проверять этот список вручную не нужно: команда в шагах ниже назовёт те, которых нет. Ещё три расширения Composer не проверяет, хотя они есть в опубликованном образе, поэтому установите и их: `gd`, `zip` и драйвер PDO вашей базы данных (`pdo_sqlite`, `pdo_mysql` или `pdo_pgsql`). `php -m` показывает, что есть в вашем PHP.

В шагах Monica устанавливается в `/var/www/monica`, и предполагается, что веб-сервер работает от пользователя `www-data`. Подстройте оба значения под свой сервер.

::::steps
:::step title="Загрузите код"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="Установите пакеты PHP"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

Первая команда перечисляет то, чего не хватает вашему PHP. Установите недостающие расширения, затем выполните вторую.
:::

:::step title="Запишите настройки"
Скопируйте файл-образец, затем откройте `.env` в редакторе.

```
cp .env.example .env
```

Измените эти строки:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

Оставьте `MONICA_SELF_HOSTED=true` так, как оно записано в файле-образце. Оно снимает ограничения на хранилища, контакты и место на диске.

В файле-образце используется SQLite, которой не нужен сервер базы данных. Чтобы использовать MySQL, MariaDB или PostgreSQL, задайте `DB_CONNECTION` и заполните строки `DB_` под ним. Все настройки перечислены в @doc(hosting.configuration).
:::

:::step title="Соберите стили и скрипты"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Подготовьте базу данных и приложение"
Выполните две половины команды настройки в таком порядке.

```
php artisan monica:setup --deploy --force
php artisan monica:setup --build --force
```

Первая создаёт таблицы и заполняет справочные данные, например категории маркетплейса. Она ждёт до минуты базу данных, которая ещё запускается, и создаёт файл SQLite, если его нет. Вторая связывает папку хранения, создаёт ключи, которыми подписываются токены ИИ-ассистентов, и компилирует конфигурацию.
:::

:::step title="Передайте файлы веб-серверу"
Веб-сервер должен иметь возможность писать в две папки, а при использовании SQLite ещё и в папку базы данных.

```
chown -R www-data:www-data storage bootstrap/cache database
```

С этого момента запускайте каждую команду `php artisan` от этого пользователя, поставив перед ней `sudo -u www-data`. Команда, запущенная от другого пользователя, оставляет файлы, в которые веб-сервер не может писать.
:::
::::

:::note
Monica компилирует свою конфигурацию. Каждый раз после правки `.env` снова выполняйте `sudo -u www-data php artisan monica:setup --build --force`, а затем перезапускайте обработчик очереди.
:::

### Направить веб-сервер на Monica

Веб-сервер должен отдавать папку `public` и никакую другую, а каждый запрос, который не является файлом, передавать в `index.php`. Для nginx с PHP-FPM сайт выглядит так:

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

Путь к сокету PHP-FPM зависит от вашей системы. По умолчанию nginx и PHP принимают только небольшие загрузки, поэтому увеличьте `client_max_body_size` в nginx, а `upload_max_filesize` и `post_max_size` в PHP до размера файлов, которые будут прикреплять люди. Затем добавьте сертификат, например с помощью Certbot, чтобы адрес отвечал по HTTPS.

:::warning
Никогда не направляйте веб-сервер на сам `/var/www/monica`. В этой папке лежит `.env` с вашим ключом и паролями, и веб-сервер отдал бы его любому, кто попросит.
:::

### Обеспечить работу фоновых процессов

Рядом с веб-сервером должны работать две вещи. Без них не уходит ни одно письмо и не отправляется ни одно напоминание.

**Обработчик очереди** — это процесс, который никогда не останавливается. Пусть система следит за тем, чтобы он работал. С systemd создайте файл `/etc/systemd/system/monica-queue.service`:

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

Затем запустите его, сейчас и при каждой загрузке:

```
systemctl enable --now monica-queue
```

**Планировщик** — это команда, которую cron запускает каждую минуту. Откройте crontab пользователя веб-сервера командой `crontab -u www-data -e` и добавьте такую строку:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Откройте `https://monica.example.com`. Должен появиться экран входа Monica.

## После установки

Если хостинг-провайдер уже создал аккаунт администратора, войдите с адресом электронной почты и паролем, выбранными при настройке. Три шага ниже пропустите.

Если ни у кого ещё нет аккаунта, выполните эти шаги, чтобы создать первого администратора.

::::steps
:::step title="Создайте аккаунт"
Откройте экземпляр в браузере и зарегистрируйтесь. Как это сделать, описано в @doc(start.create-account).
:::

:::step title="Подтвердите адрес электронной почты"
Monica присылает по почте ссылку для подтверждения адреса. Новый экземпляр не отправляет писем: он записывает каждое из них в свой журнал. Прочитайте ссылку там и откройте её в том браузере, в котором выполнялась регистрация.

С Docker Compose:

```
docker compose logs queue app
```

При установке из исходников журнал — это файл `storage/logs/laravel.log`. Найдите строку, которая начинается с `Confirm my email address:`. Её пишет обработчик очереди, поэтому она появится, только когда обработчик запущен.
:::

:::step title="Назначьте себя администратором"
Следуйте @doc(admin.first-administrator). С Docker Compose поставьте `docker compose exec app` перед командой, которая там приведена.
:::
::::

Эти значения по умолчанию действуют, когда Monica устанавливается самостоятельно. Хостинг-провайдер может их изменить.

- **Зарегистрироваться может любой, кто сюда доберётся.** По умолчанию регистрация открыта. Администратор закрывает её в панели администратора: см. @doc(admin.configuration).
- **Письма не отправляются**, пока не заданы `MAIL_MAILER` и связанные с ним настройки. Они перечислены в части «Электронная почта» страницы @doc(hosting.configuration).
- **Часть возможностей выключена.** Те, что ещё разрабатываются, скрыты за флагами, и на новом экземпляре выключены все флаги, кроме одного. Как их включить, показано в @doc(admin.flags).

## Следующие шаги

- @doc(admin.first-administrator), чтобы открыть панель администратора.
- @doc(hosting.configuration), где собраны все настройки и их значения по умолчанию.
- @doc(admin.flags), чтобы включить возможности, которые ещё разрабатываются.

## Проверка архива выпуска

Каждый выпуск на GitHub содержит один архив и два перечня. В файле `monica-v1.2.3.tar.bz2` находится приложение. Файлы `monica-v1.2.3.php.cdx.json` и `monica-v1.2.3.js.cdx.json` перечисляют пакеты PHP и пакеты JavaScript, вошедшие в приложение, с их версиями и лицензиями. Оба перечня записаны в формате CycloneDX, который умеют читать средства безопасности.

Архив подтверждён подписанным заявлением GitHub. В нём указано, какой репозиторий и какой workflow собрали файл, поэтому настоящий выпуск можно отличить от изменённой копии. Каждый перечень содержится в подписанном заявлении об архиве приложения. Проверить его можно с помощью [GitHub CLI](https://cli.github.com). Замените `v1.2.3` на выпуск, который вы скачали.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Каждая команда сообщает, что файл проверен, и завершается ошибкой, если это не так. Ошибка означает, что файл не тот, который собрал выпуск, поэтому не устанавливайте его.

Чтобы проверить, что перечень создан этим выпуском, сравните его с заявлениями об архиве приложения. Команда выводит `true`, если файл совпадает с одним из них. Повторите её с файлом `.js.cdx.json`, чтобы проверить перечень JavaScript.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
Заявления существуют для выпусков, собранных в публичном репозитории. Выпуск, собранный в другом месте, например в вашем собственном форке, содержит файлы без них.
:::
