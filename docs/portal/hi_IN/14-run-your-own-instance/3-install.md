---
id: hosting.install
title: Monica इंस्टॉल करें
description: प्रकाशित इमेज से Docker Compose के साथ, या अपने सँभाले सर्वर पर सोर्स से Monica का इंस्टेंस इंस्टॉल करें, फिर पहला खाता बनाएँ।
slug: monica-install-karen
section: apna-instance-chalayen
last_updated: 2026-12-27
---

# Monica इंस्टॉल करें

यह पेज आपको खाली सर्वर से ऐसे इंस्टेंस तक ले जाता है जिसमें आप साइन इन कर सकें। यह वहाँ पहुँचने के तीन तरीके दिखाता है: Docker Compose के साथ, प्रोजेक्ट की प्रकाशित इमेज से; सोर्स से, किसी ऐसे सर्वर पर जिसे आप खुद सेट अप करते हैं; या किसी होस्टिंग प्रदाता के ज़रिए।

*स्वयं होस्ट किए गए इंस्टेंस चलाने वालों के लिए।*

## इंस्टॉल करने का तरीका चुनें

इन सबसे आपको वही Monica मिलता है। फ़र्क़ इसमें है कि आपको किसकी देखभाल करनी पड़ती है।

- **Docker Compose।** इमेज में PHP, वेब सर्वर और खुद Monica रहते हैं। आप दो फ़ाइलें लिखते हैं और चार कंटेनर शुरू करते हैं। इसे तब चुनें जब आपके सर्वर पर Docker पहले से चलता हो, या आप PHP खुद इंस्टॉल करना न चाहें।
- **सोर्स से।** आप PHP, एक वेब सर्वर और एक डेटाबेस इंस्टॉल करते हैं, फिर कोड लाकर उसे बिल्ड करते हैं। इसे तब चुनें जब आप सर्वर पर पहले से PHP ऐप्लिकेशन चलाते हों और Monica को उनके बगल में चाहते हों।
- **होस्टिंग प्रदाता से।** कुछ प्रदाता Monica की तैयार तैनाती देते हैं। फ़ाइलें आपको खुद नहीं लिखनी पड़तीं, लेकिन उस सेट अप की देखभाल Monica टीम नहीं, प्रदाता करता है। जो प्रदाता यह देते हैं:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) Docker Compose वाला संस्करण उसके डेटाबेस, क्यू वर्कर और शेड्यूलर के साथ चलाता है, और आपको एक निजी HTTPS पता देता है।
  - [Pethost](https://pethost.dev/templates/monica/) Monica को PostgreSQL, एक क्यू वर्कर और एक शेड्यूलर के साथ चलाता है। वह इंस्टेंस शुरू होने से पहले आपका प्रशासक खाता बना देता है और सार्वजनिक पंजीकरण बंद रखता है।

## शुरू करने से पहले

आप जो भी तरीका चुनें, आपको तीन चीज़ें चाहिए।

- **HTTPS पर परोसा जाने वाला पता।** Monica अपना हर लिंक `https` के साथ लिखता है, और पासकी केवल सुरक्षित पते पर काम करती हैं। यह पेज `https://monica.example.com` इस्तेमाल करता है। जहाँ भी यह दिखे, वहाँ अपना पता लगाएँ।
- **कुछ ऐसा जो उस पते के लिए HTTPS का जवाब दे।** Docker Compose के साथ यह कंटेनर के आगे एक रिवर्स प्रॉक्सी है। सोर्स से यह आपका वेब सर्वर है, प्रमाणपत्र के साथ।
- **एक एन्क्रिप्शन कुंजी।** Monica जो कुछ रखता है, उसका एक हिस्सा इसी से एन्क्रिप्ट करता है। अभी एक बनाएँ और उसे सँभालकर रखें:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
कुंजी की एक प्रति सर्वर के बाहर रखें। अगर वह खो जाए, तो Monica ने जो एन्क्रिप्ट किया था वह फिर पढ़ा नहीं जा सकता, और डेटाबेस का कोई बैकअप उसे वापस नहीं लाता। @doc(hosting.configuration) बताता है कि कुंजी किसकी रक्षा करती है।
:::

## Docker Compose से इंस्टॉल करें

सर्वर पर Compose प्लगइन के साथ Docker चाहिए। प्रोजेक्ट अपनी इमेज GitHub कंटेनर रजिस्ट्री पर `ghcr.io/monicahq/monica` के नाम से प्रकाशित करता है। यह पेज `main-apache` लेबल इस्तेमाल करता है, जिसमें Apache वेब सर्वर के साथ Monica का मौजूदा संस्करण है।

इंस्टेंस चार कंटेनरों से बना है, जो सब एक फ़ाइल में वर्णित हैं:

- `app` ब्राउज़र को जवाब देता है। शुरू होते समय वह डेटाबेस को भी अद्यतन कर देता है।
- `queue` बैकग्राउंड कार्य करता है, जैसे ईमेल भेजना।
- `cron` वह कार्य शुरू करता है जो तय समय पर चलता है, जैसे अनुस्मारक।
- `database` एक MySQL सर्वर है।

पहले तीन एक ही इमेज चलाते हैं और उन्हें एक जैसी सेटिंग मिलनी चाहिए, सबसे पहले कुंजी। नीचे की फ़ाइलें इसका ध्यान रखती हैं।

::::steps
:::step title="फ़ोल्डर बनाएँ"
सर्वर पर इंस्टेंस के लिए एक फ़ोल्डर बनाएँ, और उसी में काम करें।

```
mkdir monica
cd monica
```
:::

:::step title="सेटिंग लिखें"
उस फ़ोल्डर में `.env` नाम की फ़ाइल बनाएँ। उसमें अपनी कुंजी, पता और डेटाबेस पासवर्ड रखें। अक्षरों और अंकों से बना लंबा पासवर्ड चुनें।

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

:::step title="Compose फ़ाइल लिखें"
उसके बगल में `compose.yaml` नाम की फ़ाइल बनाएँ।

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

:::step title="इंस्टेंस शुरू करें"
कंटेनर शुरू करें, फिर देखें कि पहला कंटेनर डेटाबेस कैसे तैयार करता है।

```
docker compose up -d
docker compose logs -f app
```

पहली शुरुआत में एक-दो मिनट लगते हैं। जब लॉग दिखाए कि Apache शुरू हो गया है, तो लॉग से बाहर निकलने के लिए Ctrl+C दबाएँ। कंटेनर चलते रहते हैं।
:::

:::step title="उसके आगे HTTPS लगाएँ"
`app` कंटेनर सर्वर के पोर्ट 8080 पर सुनता है, केवल सर्वर के लिए। अपने रिवर्स प्रॉक्सी को उसकी ओर इंगित करें। Caddy के साथ, जो प्रमाणपत्र खुद ले लेता है, पूरा कॉन्फ़िगरेशन यह है:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

`https://monica.example.com` खोलें। आपको Monica की साइन इन स्क्रीन दिखनी चाहिए।

### दोनों फ़ाइलें क्या तय करती हैं

- **`MONICA_SELF_HOSTED=true`** तिजोरियों, संपर्कों और भंडारण की सीमाएँ हटा देता है। इसके बिना monicahq.com के निःशुल्क प्लान की सीमाएँ हर खाते पर लागू होती हैं।
- **`APP_TRUSTED_PROXIES=*`** Monica को बताता है कि हर अनुरोध के बारे में रिवर्स प्रॉक्सी जो कहता है, उस पर भरोसा करे। यहाँ यह सुरक्षित है क्योंकि पोर्ट केवल सर्वर के लिए खुला है, इसलिए कंटेनर तक केवल आपका प्रॉक्सी पहुँच सकता है। अगर आप पोर्ट को और चौड़ा खोलें, तो इसकी जगह अपने प्रॉक्सी का पता दें।
- **`QUEUE_CONNECTION=database`** बैकग्राउंड कार्य `queue` कंटेनर को सौंप देता है। अकेली इमेज वह कार्य तब करती जब लोग स्क्रीन पर इंतज़ार कर रहे होते।
- **`storage` वॉल्यूम** में वे फ़ाइलें रहती हैं जो लोग संलग्न करते हैं और वे कुंजियाँ जो Monica अपने लिए बनाता है। `database` वॉल्यूम में बाकी सब कुछ रहता है। दोनों में से किसी को भी हटाने से डेटा नष्ट हो जाता है।

:::warning
`docker compose down` आपके डेटा को रखता है। `docker compose down --volumes` दोनों वॉल्यूम हटा देता है, और उनके साथ इंस्टेंस का हर खाता।
:::

`.env` में कोई सेटिंग बदलने पर `docker compose up -d` फिर से चलाएँ। Compose कंटेनरों को नए मानों के साथ फिर से बनाता है।

Monica का कोई कमांड चलाने के लिए, जैसे वह जो किसी को प्रशासक नामित करता है, उसे `app` कंटेनर में चलाएँ:

```
docker compose exec app php artisan monica:list-flags
```

### अगर Monica अपने स्टोरेज में लिख न सके

Monica कंटेनर के अंदर `www-data` उपयोगकर्ता के रूप में चलता है। 16 दिसंबर 2026 से पहले प्रकाशित इमेज किसी और उपयोगकर्ता का इस्तेमाल करती थीं, और `storage` वॉल्यूम की फ़ाइलें अब भी उसी की हैं। ऐसी इमेज से अपडेट करने के बाद `app` कंटेनर बार-बार रीस्टार्ट होता है, और उसका लॉग बताता है कि Monica अपने स्टोरेज में लिख नहीं सकता।

फ़ाइलों का स्वामित्व नए उपयोगकर्ता को दें, फिर Monica को दोबारा शुरू करें:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

इससे फ़ाइलों का स्वामी बदलता है, उनकी सामग्री नहीं। पुरानी इमेज के साथ बनाए गए वॉल्यूम के बैकअप को पुनर्स्थापित करने के बाद भी यही करें।

### FrankenPHP के साथ Monica को लोड रखें

`main-apache` इमेज हर अनुरोध के लिए Monica को फिर से शुरू करती है। प्रोजेक्ट `main-octane-frankenphp` भी प्रकाशित करता है, जो Monica को एक बार शुरू करता है, उसे मेमोरी में रखता है और हर अनुरोध का उत्तर वहीं से देता है। सर्वर को यह बार-बार का काम बचाना चाहते हैं तो इसे चुनें। बदलने का कोई कारण न हो तो `main-apache` पर बने रहें: दोनों में एक ही Monica चलती है।

यह इमेज केवल ब्राउज़र को उत्तर देती है, और किसी को नहीं। `queue` और `cron` कंटेनर `main-apache` इमेज ही रखते हैं। `compose.yaml` में नई इमेज `app` को दें, और बाकी दोनों में पुरानी इमेज का नाम लिखें:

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

केवल `image` वाली पंक्तियाँ बदलें और फ़ाइल का बाकी हिस्सा जैसा है वैसा रहने दें। फिर `docker compose up -d` चलाएँ। आपका डेटा वहीं रहता है जहाँ वह है, और पुरानी पंक्तियाँ लौटाकर आप पहले जैसी स्थिति में आ सकते हैं।

## सोर्स से इंस्टॉल करें

### सर्वर को क्या चाहिए

| सॉफ़्टवेयर | संस्करण | किसलिए |
| --- | --- | --- |
| PHP | 8.4 या उसके बाद, PHP-FPM के साथ | Monica को चलाता है |
| Composer | 2 | PHP पैकेज इंस्टॉल करता है |
| Bun | वह संस्करण जो `package.json` में `packageManager` के नीचे नामित है | स्टाइल और स्क्रिप्ट बनाता है, एक बार |
| Git | कोई भी हालिया संस्करण | कोड लाता है |
| एक वेब सर्वर | nginx, Apache या Caddy | HTTPS का जवाब देता है और अनुरोध PHP को सौंपता है |
| एक डेटाबेस | SQLite, MySQL, MariaDB या PostgreSQL | वह सब रखता है जो लोग दर्ज करते हैं |

PHP को एक्सटेंशन भी चाहिए, जिनमें `bcmath`, `curl`, `intl`, `mbstring` और `sodium` शामिल हैं। उस सूची को हाथ से जाँचने की ज़रूरत नहीं: नीचे के चरणों में एक कमांड बताता है कि कौन-से नहीं हैं। Composer तीन और की जाँच नहीं करता, जो प्रकाशित इमेज में होते हैं, इसलिए उन्हें भी इंस्टॉल करें: `gd`, `zip`, और आपके डेटाबेस का PDO ड्राइवर (`pdo_sqlite`, `pdo_mysql` या `pdo_pgsql`)। `php -m` बताता है कि आपके PHP में क्या है।

चरण Monica को `/var/www/monica` में इंस्टॉल करते हैं और मानते हैं कि वेब सर्वर `www-data` उपयोगकर्ता के रूप में चलता है। दोनों को अपने सर्वर के अनुसार बदलें।

::::steps
:::step title="कोड लाएँ"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="PHP पैकेज इंस्टॉल करें"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

पहला कमांड बताता है कि आपके PHP में क्या कमी है। जो एक्सटेंशन नहीं हैं उन्हें इंस्टॉल करें, फिर दूसरा चलाएँ।
:::

:::step title="सेटिंग लिखें"
उदाहरण फ़ाइल की प्रति बनाएँ, फिर `.env` को किसी एडिटर में खोलें।

```
cp .env.example .env
```

ये पंक्तियाँ बदलें:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

`MONICA_SELF_HOSTED=true` को वैसा ही रहने दें जैसा उदाहरण फ़ाइल में है। वह तिजोरियों, संपर्कों और भंडारण की सीमाएँ हटा देता है।

उदाहरण फ़ाइल SQLite इस्तेमाल करती है, जिसे डेटाबेस सर्वर नहीं चाहिए। MySQL, MariaDB या PostgreSQL इस्तेमाल करने के लिए `DB_CONNECTION` सेट करें और उसके नीचे की `DB_` पंक्तियाँ भरें। @doc(hosting.configuration) हर सेटिंग सूचीबद्ध करता है।
:::

:::step title="स्टाइल और स्क्रिप्ट बिल्ड करें"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="डेटाबेस और ऐप्लिकेशन तैयार करें"
सेटअप कमांड के दोनों हिस्से इसी क्रम में चलाएँ।

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

पहला स्टोरेज फ़ोल्डर को जोड़ता है, AI सहायकों के टोकन पर हस्ताक्षर करने वाली कुंजियाँ बनाता है, और कॉन्फ़िगरेशन संकलित करता है। दूसरा तालिकाएँ बनाता है और संदर्भ डेटा भरता है, जैसे मार्केटप्लेस की श्रेणियाँ। डेटाबेस अभी शुरू हो रहा हो तो दोनों एक मिनट तक प्रतीक्षा करते हैं, और SQLite फ़ाइल न हो तो उसे बनाते हैं।
:::

:::step title="फ़ाइलें वेब सर्वर को दें"
वेब सर्वर को दो फ़ोल्डरों में लिख पाना चाहिए, और SQLite इस्तेमाल करने पर डेटाबेस फ़ोल्डर में भी।

```
chown -R www-data:www-data storage bootstrap/cache database
```

अब से हर `php artisan` कमांड उसी उपयोगकर्ता के रूप में चलाएँ, उसके आगे `sudo -u www-data` लगाकर। किसी और उपयोगकर्ता के रूप में चलाया गया कमांड ऐसी फ़ाइलें छोड़ता है जिनमें वेब सर्वर लिख नहीं सकता।
:::
::::

:::note
Monica अपना कॉन्फ़िगरेशन संकलित करता है। हर बार `.env` बदलने पर `sudo -u www-data php artisan monica:setup --build --force` फिर से चलाएँ, फिर क्यू वर्कर को पुनः आरंभ करें।
:::

### वेब सर्वर को Monica की ओर इंगित करें

वेब सर्वर को `public` फ़ोल्डर परोसना चाहिए, और कोई दूसरा नहीं, और जो भी अनुरोध फ़ाइल नहीं है उसे `index.php` को भेजना चाहिए। PHP-FPM के साथ nginx के लिए साइट ऐसी दिखती है:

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

PHP-FPM सॉकेट का पथ आपके सिस्टम पर निर्भर करता है। nginx और PHP डिफ़ॉल्ट रूप से केवल छोटे अपलोड स्वीकार करते हैं, इसलिए nginx में `client_max_body_size` को, और PHP में `upload_max_filesize` और `post_max_size` को, उन फ़ाइलों के आकार तक बढ़ाएँ जो लोग संलग्न करेंगे। फिर एक प्रमाणपत्र जोड़ें, उदाहरण के लिए Certbot से, ताकि पता HTTPS पर जवाब दे।

:::warning
वेब सर्वर को कभी `/var/www/monica` की ओर इंगित न करें। उस फ़ोल्डर में `.env` है, जिसमें आपकी कुंजी और पासवर्ड हैं, और वेब सर्वर उसे हर माँगने वाले को दे देगा।
:::

### बैकग्राउंड कार्य चालू रखें

वेब सर्वर के बगल में दो चीज़ें चलती रहनी चाहिए। उनके बिना कोई ईमेल नहीं जाता और कोई अनुस्मारक नहीं भेजा जाता।

**क्यू वर्कर** एक ऐसी प्रोसेस है जो कभी रुकती नहीं। उसे अपने सिस्टम से जीवित रखवाएँ। systemd के साथ `/etc/systemd/system/monica-queue.service` बनाएँ:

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

फिर उसे शुरू करें, अभी और हर बूट पर:

```
systemctl enable --now monica-queue
```

**शेड्यूलर** एक कमांड है जिसे cron हर मिनट चलाता है। `crontab -u www-data -e` से वेब सर्वर उपयोगकर्ता का crontab खोलें और यह पंक्ति जोड़ें:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

`https://monica.example.com` खोलें। आपको Monica की साइन इन स्क्रीन दिखनी चाहिए।

## इंस्टॉलेशन के बाद

अगर आपके होस्टिंग प्रदाता ने आपका प्रशासक खाता पहले ही बना दिया है, तो उस ईमेल पते और पासवर्ड से साइन इन करें जो आपने सेट अप के दौरान चुना था। नीचे के तीन चरण छोड़ दें।

अगर अभी किसी का खाता नहीं है, तो पहला प्रशासक बनाने के लिए ये चरण अपनाएँ।

::::steps
:::step title="अपना खाता बनाएँ"
अपना इंस्टेंस ब्राउज़र में खोलें और साइन अप करें। @doc(start.create-account) आपको इसके चरण बताता है।
:::

:::step title="अपने ईमेल पते की पुष्टि करें"
Monica आपको अपने पते की पुष्टि करने के लिए एक लिंक ईमेल करता है। नया इंस्टेंस कोई ईमेल नहीं भेजता: वह हर ईमेल को अपने लॉग में लिख देता है। लिंक वहाँ से पढ़ें, और उसे उसी ब्राउज़र में खोलें जिसमें आपने साइन अप किया था।

Docker Compose के साथ:

```
docker compose logs queue app
```

सोर्स से, लॉग `storage/logs/laravel.log` फ़ाइल है। वह पंक्ति खोजें जो `Confirm my email address:` से शुरू होती है। उसे क्यू वर्कर लिखता है, इसलिए वह तभी दिखती है जब वर्कर चल रहा हो।
:::

:::step title="खुद को प्रशासक नामित करें"
@doc(admin.first-administrator) देखें। Docker Compose के साथ, वह जो कमांड देता है उसके आगे `docker compose exec app` लगाएँ।
:::
::::

ये डिफ़ॉल्ट तब लागू होते हैं जब आप Monica खुद इंस्टॉल करते हैं। आपका होस्टिंग प्रदाता इन्हें बदल सकता है।

- **जो भी उस तक पहुँचे, साइन अप कर सकता है।** पंजीकरण डिफ़ॉल्ट रूप से खुला है। प्रशासक उसे प्रशासन क्षेत्र से बंद करता है: @doc(admin.configuration) देखें।
- **वह कोई ईमेल नहीं भेजता** जब तक आप `MAIL_MAILER` और उसके साथ की सेटिंग सेट न करें। @doc(hosting.configuration) का ईमेल भाग उन्हें सूचीबद्ध करता है।
- **कुछ क्षमताएँ बंद हैं।** जो अभी बन रही हैं, वे फ़्लैग के पीछे हैं, और नए इंस्टेंस पर एक को छोड़कर हर फ़्लैग बंद है। @doc(admin.flags) दिखाता है कि उन्हें कैसे चालू करें।

## अगले क़दम

- @doc(admin.first-administrator), प्रशासन क्षेत्र खोलने के लिए।
- @doc(hosting.configuration), हर सेटिंग और उसके डिफ़ॉल्ट के लिए।
- @doc(admin.flags), उन क्षमताओं को चालू करने के लिए जो अभी बन रही हैं।

## रिलीज़ आर्काइव जाँचें

GitHub पर हर रिलीज़ के साथ एक आर्काइव और दो इन्वेंटरी होती हैं। `monica-v1.2.3.tar.bz2` एप्लिकेशन है। `monica-v1.2.3.php.cdx.json` और `monica-v1.2.3.js.cdx.json` उन PHP पैकेज और JavaScript पैकेज की सूची देती हैं जो एप्लिकेशन में शामिल हुए, उनके संस्करणों और लाइसेंस के साथ। दोनों इन्वेंटरी CycloneDX प्रारूप में हैं, जिसे सुरक्षा टूल पढ़ सकते हैं।

आर्काइव के पीछे GitHub का हस्ताक्षरित कथन है। वह बताता है कि फ़ाइल किस रिपॉज़िटरी और किस वर्कफ़्लो ने बनाई, ताकि आप असली रिलीज़ और किसी के बदले हुए प्रतिलिपि में फ़र्क़ कर सकें। हर इन्वेंटरी एप्लिकेशन आर्काइव के बारे में हस्ताक्षरित कथन के भीतर रहती है। आप इसे [GitHub CLI](https://cli.github.com) से जाँचते हैं। `v1.2.3` की जगह वह रिलीज़ लिखें जो आपने डाउनलोड की।

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

हर कमांड बताती है कि फ़ाइल सत्यापित है, और सत्यापित न होने पर विफल होती है। विफलता का अर्थ है कि फ़ाइल वह नहीं है जो रिलीज़ ने बनाई, इसलिए उसे इंस्टॉल न करें।

यह जाँचने के लिए कि इन्वेंटरी वही है जो रिलीज़ ने बनाई, उसकी तुलना एप्लिकेशन आर्काइव के कथनों से करें। फ़ाइल उनमें से किसी एक से मेल खाने पर कमांड `true` छापती है। JavaScript इन्वेंटरी के लिए इसे `.js.cdx.json` फ़ाइल के साथ दोहराएँ।

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
कथन उन रिलीज़ के लिए मौजूद हैं जो सार्वजनिक रिपॉज़िटरी में बनीं। कहीं और बनी रिलीज़, जैसे आपके अपने फ़ोर्क में, फ़ाइलें उनके बिना लाती है।
:::
