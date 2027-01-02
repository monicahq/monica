---
id: hosting.configuration
title: कॉन्फ़िगरेशन संदर्भ
description: इंस्टेंस अपने परिवेश से जो भी सेटिंग पढ़ता है, उसे देखें: उसका डिफ़ॉल्ट, वह क्या करती है, और प्रशासन क्षेत्र उसे बदल सकता है या नहीं।
slug: konfigureshan-sandarbh
section: apna-instance-chalayen
last_updated: 2026-12-20
---

# कॉन्फ़िगरेशन संदर्भ

Monica अपने परिवेश से जो भी सेटिंग पढ़ता है: वह क्या करती है, उसका डिफ़ॉल्ट क्या है, और प्रशासक उसे प्रशासन क्षेत्र से बदल सकता है या नहीं। जिन सेटिंग के बिना इंस्टेंस शुरू नहीं हो सकता, वे सबसे पहले हैं।

*स्वयं होस्ट किए गए इंस्टेंस चलाने वालों के लिए।*

## सेटिंग Monica तक कैसे पहुँचती है

Monica अपनी सेटिंग परिवेश चर (environment variables) से पढ़ता है। सर्वर पर आप उन्हें इंस्टॉलेशन की रूट में `.env` नाम की फ़ाइल में लिखते हैं, जिसे `.env.example` की प्रति से शुरू करें। कंटेनर में आप उन्हें कंटेनर को देते हैं।

प्रोडक्शन के लिए सेट अप होते समय Monica अपना कॉन्फ़िगरेशन संकलित कर लेता है। सर्वर पर कोई मान बदलने के बाद `php artisan monica:setup --build` फिर से चलाएँ, और उसके बाद क्यू वर्कर को पुनः आरंभ करें, क्योंकि वे अपनी सेटिंग केवल शुरू होते समय पढ़ते हैं।

### प्रशासन क्षेत्र पहले आता है

कुछ सेटिंग प्रशासन क्षेत्र में **इंस्टेंस सेटिंग** स्क्रीन से भी बदली जा सकती हैं। हर तालिका का **प्रशासन क्षेत्र** स्तंभ बताता है कि कौन-सी। उनके लिए:

- प्रशासन क्षेत्र से सहेजा गया मान परिवेश के मान पर भारी पड़ता है।
- प्रशासन क्षेत्र में सेटिंग को पहले जैसा करने पर सहेजा गया मान हट जाता है, और परिवेश का मान फिर लागू होता है।
- बदलाव वेब ऐप्लिकेशन तक तुरंत पहुँचता है, और क्यू वर्कर तक एक मिनट के भीतर।

@doc(admin.configuration) इस स्क्रीन के बारे में बताता है।

## हर इंस्टेंस को चाहिए ये सेटिंग

| सेटिंग | डिफ़ॉल्ट | यह क्या करती है |
| --- | --- | --- |
| `APP_KEY` | कोई नहीं। **ज़रूरी** | इंस्टेंस की एन्क्रिप्शन कुंजी। नीचे देखें। |
| `APP_URL` | `http://localhost`। **ज़रूरी** | इंस्टेंस का सार्वजनिक पता, जैसे `https://monica.example.com`। Monica अपने लिंक इसी से बनाता है, और पासकी इसके होस्ट से बँधी होती हैं। |
| `APP_ENV` | `production` | जिस इंस्टेंस को लोग इस्तेमाल करते हैं, उसके लिए `production`। `local` और `testing` के अलावा Monica हर लिंक `https` के साथ लिखता है, इसलिए इंस्टेंस HTTPS पर परोसा जाना चाहिए। |
| `MONICA_SELF_HOSTED` | `false`। **ज़रूरी** | इसे `true` करें। तब खातों पर तिजोरियों, संपर्कों या भंडारण की कोई सीमा नहीं रहती, बिक्री के लिए कुछ नहीं दिखता, और AI सहायकों पर कोई दर सीमा नहीं रहती। यह प्रशासन क्षेत्र में दिखता है और वहाँ बदला नहीं जा सकता। |
| `DB_CONNECTION` | `sqlite` | डेटा किस डेटाबेस में रहता है: `sqlite`, `mysql`, `mariadb` या `pgsql`। नीचे डेटाबेस देखें। |
| `APP_TRUSTED_PROXIES` | कोई नहीं | **रिवर्स प्रॉक्सी के पीछे ज़रूरी।** इंस्टेंस के आगे लगे प्रॉक्सी के पते या दायरे, अल्पविराम से अलग किए हुए, या `*` ताकि जो भी जुड़े उस पर भरोसा किया जाए। इसके बिना Monica प्रॉक्सी को ही आगंतुक मान लेता है और अनुरोध के बारे में प्रॉक्सी जो कहता है उसे अनदेखा करता है। |

### एन्क्रिप्शन कुंजी

`APP_KEY` वह सब एन्क्रिप्ट करती है जिसे Monica अपने डेटाबेस में एन्क्रिप्ट करके रखता है, सबसे पहले प्रशासन क्षेत्र से सहेजी गई हर सेटिंग, और वह उन लिंक पर हस्ताक्षर करती है जो वह ईमेल करता है।

किसी भी एक कमांड से कुंजी बनाएँ, और `base64:` उपसर्ग रखें:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

इंस्टेंस की हर प्रोसेस को यही कुंजी दें: वेब ऐप्लिकेशन, क्यू वर्कर और शेड्यूलर।

:::warning
`APP_KEY` की एक प्रति सर्वर के बाहर रखें। अगर वह खो जाए, या नीचे बताए अनुसार पुरानी को सँभाले बिना बदल दी जाए, तो प्रशासन क्षेत्र से सहेजी गई सेटिंग और बाकी सब कुछ जिसे Monica ने एन्क्रिप्ट किया था, फिर पढ़ा नहीं जा सकता, और डेटाबेस का कोई बैकअप उन्हें वापस नहीं लाता।
:::

कुंजी बदलने के लिए नई कुंजी `APP_KEY` में और पुरानी `APP_PREVIOUS_KEYS` में रखें। Monica नई कुंजी से एन्क्रिप्ट करता है और पुरानी कुंजी से एन्क्रिप्ट किया हुआ अब भी पढ़ सकता है। `APP_PREVIOUS_KEYS` में अल्पविराम से अलग की हुई कई कुंजियाँ दी जा सकती हैं।

पासकी `PASSKEYS_USER_HANDLE_SECRET` पर निर्भर करती हैं, जो आपके सेट न करने पर `APP_KEY` का मान ले लेता है। `APP_KEY` बदलने से पहले `PASSKEYS_USER_HANDLE_SECRET` को पुरानी कुंजी पर सेट करें, ताकि लोगों की पहले से रजिस्टर की हुई पासकी वही गोपनीय मान रखें जिसके साथ वे बनी थीं।

## ऐप्लिकेशन

| सेटिंग | डिफ़ॉल्ट | यह क्या करती है | प्रशासन क्षेत्र |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | पेज के शीर्षकों और ईमेल में दिखने वाला नाम। | नहीं |
| `APP_DEBUG` | `false` | त्रुटि का ब्योरा स्क्रीन पर दिखाता है। जिस इंस्टेंस को लोग इस्तेमाल करते हैं, उस पर इसे `false` रखें, क्योंकि उस ब्योरे में आपके कॉन्फ़िगरेशन के हिस्से शामिल होते हैं। | नहीं |
| `APP_LOCALE` | `en` | वह भाषा जो तब इस्तेमाल होती है जब कुछ नहीं बताता कि पाठक कौन-सी चाहता है। | नहीं |
| `APP_FALLBACK_LOCALE` | `en` | वह भाषा जो उस वाक्य के लिए इस्तेमाल होती है जिसका अनुवाद नहीं है। | नहीं |
| `APP_TRUSTED_HOSTS` | कोई नहीं | अल्पविराम से अलग किए हुए रेगुलर एक्सप्रेशन, जो `APP_URL` के होस्ट और उसके सबडोमेन के अलावा उन होस्ट के नाम देते हैं जिन पर इंस्टेंस जवाब देता है। सेट करने के बाद किसी भी दूसरे होस्ट का अनुरोध ठुकरा दिया जाता है। | नहीं |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | जब इंस्टेंस Cloudflare के ज़रिए परोसा जाए तो इसे `true` करें। तब उसकी पता सीमाओं पर `APP_TRUSTED_PROXIES` के साथ-साथ भरोसा किया जाता है। दोनों में से कोई भी बदलने के बाद `php artisan cloudflare:reload` चलाएँ। | नहीं |
| `APP_PREVIOUS_KEYS` | कोई नहीं | `APP_KEY` के पुराने मान, अल्पविराम से अलग किए हुए। | नहीं |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | `php artisan down` की स्थिति कहाँ रखी जाती है। | नहीं |
| `MONICA_INSTANCE` | `APP_URL` का होस्ट | वह नाम जो इंस्टेंस `/api/status` पर बताता है। | नहीं |
| `MONICA_VERSION` | इंस्टॉल किया गया रिलीज़ | वह संस्करण जो इंस्टेंस `/api/status` पर बताता है। इसे सेट न करें। | नहीं |
| `MONICA_COMMIT` | इंस्टॉल किया गया कमिट | वह कमिट जिससे `monica:setup` तुलना करके तय करता है कि संदर्भ डेटा को फिर से भरना है या नहीं। इसे सेट न करें। | नहीं |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | आपके इंस्टेंस की उपयोग की शर्तें कहाँ हैं। | नहीं |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | आपके इंस्टेंस की गोपनीयता नीति कहाँ है। | नहीं |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | वह सार्वजनिक साइट जिससे इस गाइड का हेडर जुड़ता है। | नहीं |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | क्या सर्च इंजन उन पेजों को सूचीबद्ध कर सकते हैं जिन्हें कोई भी पढ़ सकता है: यह गाइड, डेवलपर दस्तावेज़ और मार्केटप्लेस। बाकी हर पेज को, इसके मान से कोई फ़र्क़ पड़े बिना, बाहर रखा जाता है। | नहीं |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | कोई नहीं | साझाकरण लिंक के दौरे कितने दिन रखे जाते हैं। खाली रखने पर हर दौरा रखा जाता है। | नहीं |
| `MONICA_SUPPORT_ENABLED` | `false` | क्या लोग Monica के भीतर से प्रशासकों को लिख सकते हैं। | नहीं |
| `MONICA_CHANGELOG_ENABLED` | `false` | क्या इंस्टेंस नया क्या है को उसके वोट और टिप्पणियों के साथ दिखाता है। | हाँ |

## डेटाबेस

| सेटिंग | डिफ़ॉल्ट | यह क्या करती है |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` या `pgsql`। |
| `DB_DATABASE` | SQLite के लिए `database/database.sqlite`, बाकी के लिए `laravel` | SQLite फ़ाइल का पथ, या डेटाबेस का नाम। |
| `DB_HOST` | `127.0.0.1` | डेटाबेस सर्वर का होस्ट। |
| `DB_PORT` | `3306`, या PostgreSQL के लिए `5432` | डेटाबेस सर्वर का पोर्ट। |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, खाली | वह खाता जिससे Monica जुड़ता है। |
| `DB_URL` | कोई नहीं | ऊपर की सेटिंग की जगह पूरा कनेक्शन एक पते के रूप में। |
| `DB_SOCKET` | कोई नहीं | एक Unix सॉकेट, MySQL और MariaDB के लिए। |
| `DB_CHARSET`, `DB_COLLATION` | MySQL और MariaDB के लिए `utf8mb4` और `utf8mb4_unicode_ci`, PostgreSQL के लिए `utf8` | कनेक्शन का वर्ण सेट और कोलेशन। |
| `MYSQL_ATTR_SSL_CA` | कोई नहीं | TLS पर MySQL या MariaDB तक पहुँचने के लिए प्रमाणन प्राधिकरण की फ़ाइल। |
| `DB_SSLMODE` | `prefer` | PostgreSQL TLS का इस्तेमाल कैसे करता है। |
| `DB_FOREIGN_KEYS` | `true` | क्या SQLite फ़ॉरेन की लागू करता है। इसे चालू रखें। |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | MySQL, MariaDB या PostgreSQL पर किसी स्मार्ट सूची के पीछे की क्वेरी छोड़ दिए जाने से पहले कितनी देर चल सकती है। SQLite में ऐसी कोई सीमा नहीं है। |

इनमें से कोई भी प्रशासन क्षेत्र से नहीं बदली जा सकती।

## सत्र और कैश

| सेटिंग | डिफ़ॉल्ट | यह क्या करती है |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | सत्र कहाँ रखे जाते हैं: `database`, `file`, `redis` या `memcached`। |
| `SESSION_LIFETIME` | `120` | बिना गतिविधि के सत्र कितने मिनट चलता है। |
| `SESSION_ENCRYPT` | `false` | क्या सत्र की सामग्री वहाँ एन्क्रिप्ट की जाती है जहाँ वह रखी जाती है। |
| `SESSION_DOMAIN` | कोई नहीं | केवल तब चाहिए जब सत्र कुकी सबडोमेन के साथ साझा करनी हो। |
| `SESSION_SECURE_COOKIE` | कोई नहीं | सत्र कुकी को केवल HTTPS पर भेजने के लिए इसे `true` करें। |
| `SESSION_COOKIE` | ऐप्लिकेशन का नाम, उसके बाद `-session` | सत्र कुकी का नाम। |
| `CACHE_STORE` | `database` | कैश कहाँ रखा जाता है: `database`, `file`, `redis`, `memcached` या `dynamodb`। |
| `CACHE_PREFIX` | `APP_NAME` से बना | केवल तब चाहिए जब कई ऐप्लिकेशन एक कैश साझा करें। |
| `PENNANT_STORE` | `database` | फ़्लैग की स्थिति कहाँ रखी जाती है। इसे जैसा है वैसा रहने दें। |
| `REDIS_CLIENT` | `phpredis` | वह PHP एक्सटेंशन जिससे Monica Redis तक पहुँचता है। इसे जैसा है वैसा रहने दें। |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | Redis सर्वर, जब कैश, सत्र या क्यू Redis का इस्तेमाल करें। |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | कोई नहीं | वह खाता जिससे Monica Redis से जुड़ता है। |
| `REDIS_URL` | कोई नहीं | पूरा Redis कनेक्शन एक पते के रूप में। |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | कोई नहीं | Redis कैश अपने मान कैसे सहेजता है: `php`, `igbinary`, `msgpack` या `json`, फिर `lzf`, `zstd` या `lz4`। PHP Redis एक्सटेंशन उसी के साथ बना होना चाहिए जिसे आप चुनें। इनमें से किसी को बदलने के बाद `php artisan cache:clear` चलाएँ। |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | Memcached सर्वर, जब कैश या सत्र उसका इस्तेमाल करें। |

इनमें से कोई भी प्रशासन क्षेत्र से नहीं बदली जा सकती।

## बैकग्राउंड कार्य

| सेटिंग | डिफ़ॉल्ट | यह क्या करती है |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | बैकग्राउंड कार्य कहाँ प्रतीक्षा करता है: `database`, `redis`, `sqs` या `sync`। `sync` के साथ कुछ प्रतीक्षा नहीं करता: कार्य उसी अनुरोध के दौरान हो जाता है जिसने उसे माँगा था, और किसी क्यू वर्कर की ज़रूरत नहीं होती। `.env.example` और प्रकाशित कंटेनर इमेज, दोनों `sync` सेट करते हैं। |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | उन तीन प्राथमिकताओं में से हर एक के पीछे की क्यू का नाम जिन पर Monica अपना कार्य भेजता है। नाम तब बदलें जब उसकी क्यू खाली हो, फिर वर्कर को पुनः आरंभ करें। |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | जो कार्य विफल हुआ, वह कहाँ दर्ज होता है। |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | मुख्य डेटाबेस, `jobs`, `default`, `90` | `database` क्यू: उसका कनेक्शन, उसकी तालिका, उसकी डिफ़ॉल्ट क्यू, और जो कार्य पूरा नहीं हुआ उसे फिर आज़माने से पहले कितने सेकंड बीतते हैं। |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | `redis` क्यू के लिए यही सब। |

इनमें से कोई भी प्रशासन क्षेत्र से नहीं बदली जा सकती।

## ईमेल

| सेटिंग | डिफ़ॉल्ट | यह क्या करती है | प्रशासन क्षेत्र |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | ईमेल को क्या ले जाता है: `smtp`, `resend`, `sendmail` या `ses`। `log` कुछ नहीं भेजता और हर ईमेल को लॉग में लिख देता है। | हाँ |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | SMTP सर्वर। | हाँ |
| `MAIL_SCHEME` | कोई नहीं | SMTP कनेक्शन की स्कीम, जैसे `smtps`। | हाँ |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | कोई नहीं | SMTP सर्वर का खाता, आपके मेल प्रदाता से। | हाँ |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, `APP_NAME` का मान | वह पता और नाम जिससे ईमेल भेजा जाता है। | हाँ |
| `RESEND_API_KEY` | कोई नहीं | आपके Resend खाते की कुंजी, उसके डैशबोर्ड से, जब `MAIL_MAILER` `resend` हो। | हाँ |
| `RESEND_WEBHOOK_SECRET` | कोई नहीं | Resend वेबहुक का हस्ताक्षर गोपनीय मान, उसके डैशबोर्ड से। इसके बिना Resend जो डिलीवरी रिपोर्ट भेजता है, वे अनदेखी की जाती हैं। | हाँ |
| `MAIL_URL` | कोई नहीं | पूरा SMTP कनेक्शन एक पते के रूप में। | नहीं |
| `MAIL_EHLO_DOMAIN` | `APP_URL` का होस्ट | वह नाम जिससे Monica SMTP सर्वर के सामने अपना परिचय देता है। | नहीं |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | `sendmail` मेलर का कमांड। | नहीं |
| `MAIL_LOG_CHANNEL` | कोई नहीं | वह लॉग चैनल जिसमें `log` मेलर लिखता है। | नहीं |

`ses` मेलर फ़ाइलें के अंतर्गत सूचीबद्ध `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` और `AWS_DEFAULT_REGION` सेटिंग का इस्तेमाल करता है।

## फ़ाइलें

| सेटिंग | डिफ़ॉल्ट | यह क्या करती है | प्रशासन क्षेत्र |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | अपलोड की गई फ़ाइलें कहाँ रखी जाती हैं: इंस्टॉलेशन के `storage/app/private` फ़ोल्डर के लिए `local`, बकेट के लिए `s3`। | नहीं |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | कोई नहीं | बकेट के क्रेडेंशियल, आपके भंडारण प्रदाता से। | नहीं |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | कोई नहीं | बकेट और उसका क्षेत्र। | नहीं |
| `AWS_ENDPOINT` | कोई नहीं | S3 के साथ संगत ऐसी भंडारण सेवा का पता जो Amazon की नहीं है। | नहीं |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | MinIO जैसी सेवाओं के लिए इसे `true` करें। | नहीं |
| `AWS_URL` | कोई नहीं | बकेट का सार्वजनिक पता, जब वह एंडपॉइंट से अलग हो। | नहीं |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | एक बार में सबसे बड़ा अपलोड। इसे PHP कॉन्फ़िगरेशन के `upload_max_filesize` और `post_max_size` से कम रखें। | हाँ |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | कोई नहीं | छवि फ़ील्ड में जोड़ी गई JPEG, PNG या WebP फ़ोटो का सबसे लंबा किनारा, पिक्सल में, जो वह रख सकती है। इससे बड़ी फ़ोटो घटा दी जाती है और EXIF डेटा के बिना WebP के रूप में सहेजी जाती है, और मूल नहीं रखी जाती। खाली रखने पर हर फ़ोटो जैसी अपलोड हुई वैसी रखी जाती है। | नहीं |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | जिस फ़ाइल की ओर कुछ इशारा नहीं करता, उसे हटाए जाने से पहले कितने दिन रखा जाता है। इसे 30 या उससे ज़्यादा रखें, जितने दिन हटाया गया रिकॉर्ड ट्रैश में रुकता है। | हाँ |

## साइन इन

| सेटिंग | डिफ़ॉल्ट | यह क्या करती है | प्रशासन क्षेत्र |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | क्या कोई खाता बना सकता है। जिनके पास पहले से खाता है, उन पर इसका असर नहीं होता। | हाँ |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | क्या पंजीकरण बंद रहते हुए कोई आगंतुक खाते की प्रतीक्षा करने के लिए ईमेल पता छोड़ सकता है। कोई प्रशासक उसे प्रशासन क्षेत्र की **प्रतीक्षा सूची** से प्रवेश देता है। | हाँ |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | क्या कोई ईमेल से भेजा गया लिंक से साइन इन कर सकता है। | हाँ |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | साइन इन लिंक कितनी देर काम करता है। | हाँ |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | जो “मुझे याद रखें” पर टिक करता है, वह कितने दिन साइन इन रहता है। | हाँ |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | पहचान की पुष्टि कितने सेकंड चलती है, उसके बाद संवेदनशील बदलाव पर उसे फिर माँगा जाता है। | नहीं |
| `TURNSTILE_ENABLED` | `false` | क्या Cloudflare Turnstile सार्वजनिक फ़ॉर्म से रोबोट को दूर रखता है। | नहीं |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | कोई नहीं | आपके Turnstile विजेट की कुंजियाँ, Cloudflare डैशबोर्ड से। | नहीं |
| `PASSKEYS_USER_HANDLE_SECRET` | `APP_KEY` का मान | एक गोपनीय मान जिस पर पासकी निर्भर करती हैं। `APP_KEY` बदलने से पहले ऊपर एन्क्रिप्शन कुंजी देखें। | नहीं |

### बाहरी प्रदाता से साइन इन

कोई प्रदाता तब दिखाया जाता है जब उसकी सारी सेटिंग भरी हों। क्लाइंट पहचानकर्ता और गोपनीय मान प्रदाता के अपने कंसोल में बनाएँ, और वहाँ अपने इंस्टेंस के पते के नीचे `/sso/{name}/callback` को वापसी पते के रूप में रजिस्टर करें। इन सभी सेटिंग को प्रशासन क्षेत्र से बदला जा सकता है।

| प्रदाता | `{name}` | सेटिंग |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, और `ENTRA_TENANT` (डिफ़ॉल्ट `common`, जो किसी भी Microsoft खाते को स्वीकार करता है) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, और कस्टम ऑथराइज़ेशन सर्वर के लिए `OKTA_AUTH_SERVER` |
| कोई भी अन्य OpenID Connect प्रदाता | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (बटन पर दिखने वाला नाम), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, या कुंजी की जगह `APPLE_CLIENT_SECRET` |

Apple को `socialiteproviders/apple` पैकेज चाहिए, जो प्रकाशित कंटेनर इमेज में नहीं है। उसके बिना Apple नहीं दिखाया जाता।

हर प्रदाता एक वापसी पता भी पढ़ता है जिसे आपको शायद ही कभी सेट करना पड़े, और जिसे प्रशासन क्षेत्र नहीं बदल सकता: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`।

## अनुस्मारक और सूचनाएँ

| सेटिंग | डिफ़ॉल्ट | यह क्या करती है | प्रशासन क्षेत्र |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | अनुस्मारकों की तारीख़ें कितने आगे तक तैयार की जाती हैं। | हाँ |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | जिस सूचना को ठुकरा दिया गया, उसे कितनी बार आज़माया जाता है। | हाँ |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | कितनी विफलताएँ किसी चैनल को बंद कर देती हैं। | हाँ |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | कोई सूचना कितने समय तक रखी जाती है। | हाँ |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | फ़ोन नंबर साबित करने वाला कोड कितनी देर काम करता है। | नहीं |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | एक कोड कितनी कोशिशें देता है। | नहीं |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | कोड कितनी बार भेजा जाता है। | नहीं |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | कोड दोबारा माँगने से पहले कितनी देर रुकना पड़ता है। | नहीं |
| `TELEGRAM_BOT_TOKEN` | कोई नहीं | आपके इंस्टेंस के Telegram बॉट का टोकन, BotFather से। | हाँ |
| `TELEGRAM_BOT_URL` | कोई नहीं | बॉट का सार्वजनिक पता, जैसे `https://t.me/YourBot`। | हाँ |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | कोई नहीं | वह गोपनीय मान जो साबित करता है कि कॉल सचमुच Telegram से आई। इसे `openssl rand -hex 32` से बनाएँ। | हाँ |
| `VONAGE_KEY`, `VONAGE_SECRET` | कोई नहीं | आपके Vonage खाते के क्रेडेंशियल, टेक्स्ट संदेशों के लिए। जो भेजा जाता है, उसका भुगतान इंस्टेंस चलाने वाला करता है। | हाँ |
| `VONAGE_SMS_FROM` | कोई नहीं | वह भेजने वाला जो पाने वाले को दिखता है। कुछ देश असली नंबर के अलावा कुछ भी ठुकरा देते हैं। | हाँ |

Telegram को `laravel-notification-channels/telegram` पैकेज चाहिए और टेक्स्ट संदेशों को `laravel/vonage-notification-channel`। प्रकाशित कंटेनर इमेज में इनमें से कोई नहीं है। अपने पैकेज के बिना चैनल सूची में दिखता है और बताता है कि वह उपलब्ध नहीं है।

## API, सहायक और फ़ोन

| सेटिंग | डिफ़ॉल्ट | यह क्या करती है | प्रशासन क्षेत्र |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | जब कॉल करने वाला कुछ न माँगे, तो API सूची के एक पेज में कितने आइटम होते हैं। | हाँ |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | कॉल करने वाला सबसे बड़ा कितना पेज माँग सकता है। | हाँ |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | संपर्क सारांशों की सूची के लिए यही दो संख्याएँ। | नहीं |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | इंटीग्रेशन गतिविधि कितने दिन रखी जाती है: API कुंजियों, कनेक्टेड ऐप्स और AI सहायकों के किए हर अनुरोध। पुरानी `MONICA_MCP_CALL_RETENTION_IN_DAYS` तब भी पढ़ी जाती है जब यह सेट न हो। | नहीं |
| `LARAVELSABRE_ENABLED` | `true` | क्या फ़ोन और दूसरे ऐप CardDAV और CalDAV पर सिंक कर सकते हैं। | नहीं |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | कोई नहीं | हर मोबाइल ऐप का सबसे पुराना संस्करण जिसे इंस्टेंस स्वीकार करता है, जैसे `1.2.0`। खाली हो तो हर संस्करण स्वीकार होता है। | नहीं |

कनेक्टेड सहायकों के टोकन पर हस्ताक्षर करने वाली कुंजियाँ दो फ़ाइलें हैं, `storage/oauth-private.key` और `storage/oauth-public.key`। `php artisan monica:setup` उन्हें तब बनाता है जब वे न हों। उन्हें परिवेश के ज़रिए देने के लिए `PASSPORT_PRIVATE_KEY` और `PASSPORT_PUBLIC_KEY` सेट करें।

## खोज

| सेटिंग | डिफ़ॉल्ट | यह क्या करती है |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | सर्च इंजन: `database`, `meilisearch`, `typesense`, `algolia`, या खोज बंद करने के लिए `null`। `database` को और कुछ नहीं चाहिए और वह टाइप की ग़लतियाँ बर्दाश्त नहीं करता। |
| `SCOUT_PREFIX` | कोई नहीं | इंडेक्स के नामों का उपसर्ग, जब कई इंस्टेंस एक इंजन साझा करें। |
| `SCOUT_QUEUE` | `true` | क्या रिकॉर्ड बैकग्राउंड में इंडेक्स किए जाते हैं। |
| `SCOUT_QUEUE_CONNECTION` | `QUEUE_CONNECTION` का मान | वह क्यू कनेक्शन जिसे इंडेक्सिंग इस्तेमाल करती है। |
| `FULL_TEXT_INDEX` | `true` | क्या `database` इंजन MySQL, MariaDB और PostgreSQL के फ़ुल टेक्स्ट इंडेक्स इस्तेमाल करता है। |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, कोई नहीं | Meilisearch सर्वर और उसकी कुंजी। |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, एक प्लेसहोल्डर | Typesense सर्वर और उसकी कुंजी। |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | कोई नहीं | आपके Algolia ऐप्लिकेशन के पहचानकर्ता। |

इंजन चुनने के बाद `php artisan monica:rebuild-search-index` चलाएँ। Meilisearch, Typesense और Algolia, हर एक को एक क्लाइंट पैकेज चाहिए, और प्रकाशित कंटेनर इमेज में इनमें से कोई नहीं है। इनमें से कोई भी सेटिंग प्रशासन क्षेत्र से नहीं बदली जा सकती।

## लॉग और त्रुटि रिपोर्ट

| सेटिंग | डिफ़ॉल्ट | यह क्या करती है |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | लॉग कहाँ जाते हैं: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` या `null`। प्रकाशित कंटेनर इमेज `stderr` सेट करती है। |
| `LOG_STACK` | `single` | वे चैनल जिनमें `stack` चैनल लिखता है, अल्पविराम से अलग किए हुए। |
| `LOG_LEVEL` | `debug` | सबसे कम गंभीर संदेश जो रखा जाता है। `warning` या `error` फ़ाइलें छोटी रखता है। |
| `LOG_DAILY_DAYS` | `14` | `daily` चैनल कितने दिन रखता है। |
| `SENTRY_LARAVEL_DSN` | कोई नहीं | आपके Sentry प्रोजेक्ट का पता। इसे सेट करते ही त्रुटियाँ वहाँ भेजी जाती हैं। जब यह खाली हो तो `SENTRY_DSN` पढ़ा जाता है। |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | कोई नहीं | वह परिवेश और रिलीज़ जो त्रुटि रिपोर्ट के साथ जाते हैं। |
| `SENTRY_SAMPLE_RATE` | `1.0` | त्रुटियों का वह हिस्सा जो भेजा जाता है। |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | कोई नहीं | अनुरोधों का वह हिस्सा जिसे ट्रेस और प्रोफ़ाइल किया जाता है। जब तक वे खाली हैं, कुछ ट्रेस नहीं होता। |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, कोई नहीं | क्या Laravel Nightwatch इंस्टेंस पर नज़र रखता है, और आपके Nightwatch खाते का टोकन। इसके चालू रहने तक ऐप्लिकेशन के बगल में `php artisan nightwatch:agent` चलाएँ। |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | अनुरोधों का वह हिस्सा जिसे Nightwatch ट्रेस करता है। |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | क्या फ़ॉर्म ने जो भेजा, वह ट्रेस में रखा जाता है। इसे बंद रखें: Monica में जमा किया गया फ़ॉर्म किसी की पता-बही होती है। |

इनमें से कोई भी प्रशासन क्षेत्र से नहीं बदली जा सकती।

## केवल monicahq.com की सेटिंग

ये सेटिंग तय करती हैं कि monicahq.com क्या बेचता है। स्वयं होस्ट किया गया इंस्टेंस सीमाओं को अनदेखा करता है और बिक्री के लिए कुछ नहीं दिखाता, इसलिए इन्हें सेट न करें।

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`।

चारों सीमाएँ और `CASHIER_CURRENCY` प्रशासन क्षेत्र की **इंस्टेंस सेटिंग** स्क्रीन पर दिखती हैं।

## केवल विकास की सेटिंग

ये उन लोगों के लिए हैं जो खुद Monica पर काम करते हैं। जिस इंस्टेंस को लोग इस्तेमाल करते हैं, उस पर इन्हें सेट न करें।

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`।

Laravel Telescope एक डीबगिंग टूल है, जो डिफ़ॉल्ट रूप से बंद रहता है: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`।

## जिन सेटिंग को आप छोड़ सकते हैं

Monica ये भी पढ़ता है। हर एक ऊपर बताई किसी सेवा को ट्यून करती है, या फ़्रेमवर्क का कोई हिस्सा जोड़ती है, और उसका डिफ़ॉल्ट इंस्टेंस के लिए ठीक है। इन्हें इसलिए सूचीबद्ध किया गया है कि Monica जो भी नाम पढ़ता है, वह इस पेज पर हो। रिपॉज़िटरी में `config/` की फ़ाइलें बताती हैं कि हर एक क्या करती है।

- **प्रामाणिकता**। `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`।
- **सत्र।** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`।
- **कैश।** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`।
- **Redis।** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`।
- **अन्य मेल सेवाएँ**, जिन्हें ऐसा पैकेज चाहिए जो Monica इंस्टॉल नहीं करता। `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`।
- **अन्य क्यू।** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`।
- **SQL Server**, जिसे Monica समर्थन नहीं देता। `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`।
- **Cloudflare।** `LARAVEL_CLOUDFLARE_REPLACE_IP`।
- **Octane**, `main-octane-frankenphp` इमेज के लिए। `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`।
- **MCP ऐप।** `OPENAI_APPS_CHALLENGE_TOKEN`, वह टोकन जो OpenAI MCP सर्वर का डोमेन सत्यापित करने के लिए देता है। जब तक आप कोई ऐप प्रकाशित न करें, इसे खाली छोड़ें।
- **लॉग**। `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`।
- **खोज।** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`।
- **टेक्स्ट संदेश।** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`।
- **Sentry।** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`।
- **Nightwatch।** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`।
