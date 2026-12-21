---
id: hosting.configuration
title: அமைப்புகள் குறிப்பு
description: ஓர் இன்ஸ்டன்ஸ் தனது சூழலிலிருந்து படிக்கும் ஒவ்வோர் அமைப்பையும், அதன் இயல்பு மதிப்பு, அது என்ன செய்கிறது, நிர்வாக இடத்தால் அதை மாற்ற முடியுமா என்பவற்றுடன் பாருங்கள்.
slug: amaippugal-kurippu
section: ungal-sontha-instance-iyakkungal
last_updated: 2026-12-20
---

# அமைப்புகள் குறிப்பு

Monica தனது சூழலிலிருந்து படிக்கும் ஒவ்வோர் அமைப்பும்: அது என்ன செய்கிறது, அதன் இயல்பு மதிப்பு என்ன, நிர்வாக இடத்திலிருந்து நிர்வாகி அதை மாற்ற முடியுமா என்பவை. இன்ஸ்டன்ஸ் தொடங்குவதற்கு அவசியமான அமைப்புகள் முதலில் வருகின்றன.

*தானே ஹோஸ்ட் செய்யும் இன்ஸ்டன்ஸை இயக்குபவர்களுக்கு.*

## ஓர் அமைப்பு Monica வை எப்படி அடைகிறது

Monica தனது அமைப்புகளைச் சூழல் மாறிகளிலிருந்து படிக்கிறது. சேவையகத்தில், நிறுவலின் வேரில் `.env` என்ற பெயருடைய கோப்பில் அவற்றை எழுதுகிறீர்கள், `.env.example` இன் நகலிலிருந்து தொடங்கி. கொள்கலனில், அவற்றைக் கொள்கலனுக்குக் கொடுக்கிறீர்கள்.

Monica உற்பத்திக்காக அமைக்கப்படும்போது தனது உள்ளமைவைத் தொகுத்துக்கொள்கிறது. சேவையகத்தில் ஒரு மதிப்பை மாற்றிய பின், `php artisan monica:setup --build` ஐ மீண்டும் இயக்குங்கள், பிறகு வரிசைப் பணியாளர்களை மறுதொடக்கம் செய்யுங்கள், ஏனெனில் அவை தொடங்கும்போது மட்டுமே தங்கள் அமைப்புகளைப் படிக்கின்றன.

### நிர்வாக இடம் முதலில் வருகிறது

சில அமைப்புகளை நிர்வாக இடத்தில், **நிகழ்வு அமைப்புகள்** திரையிலிருந்தும் மாற்றலாம். ஒவ்வொரு அட்டவணையின் **நிர்வாக இடம்** நெடுவரிசை எவை என்று சொல்கிறது. அவற்றுக்கு:

- நிர்வாக இடத்திலிருந்து சேமித்த மதிப்பு, சூழலில் உள்ள மதிப்பை விட முன்னுரிமை பெறுகிறது.
- நிர்வாக இடத்தில் அமைப்பைத் திரும்பப் பெற்றால் சேமித்த மதிப்பு அகற்றப்படும், சூழலில் உள்ள மதிப்பு மீண்டும் பொருந்தும்.
- ஒரு மாற்றம் இணையப் பயன்பாட்டை உடனே அடைகிறது, வரிசைப் பணியாளரை ஒரு நிமிடத்துக்குள் அடைகிறது.

@doc(admin.configuration) அந்தத் திரையை விளக்குகிறது.

## ஒவ்வோர் இன்ஸ்டன்ஸுக்கும் தேவையான அமைப்புகள்

| அமைப்பு | இயல்பு | இது என்ன செய்கிறது |
| --- | --- | --- |
| `APP_KEY` | எதுவுமில்லை. **கட்டாயம்** | இன்ஸ்டன்ஸின் மறைகுறியாக்கச் சாவி. கீழே பாருங்கள். |
| `APP_URL` | `http://localhost`. **கட்டாயம்** | இன்ஸ்டன்ஸின் பொது முகவரி, எடுத்துக்காட்டாக `https://monica.example.com`. Monica தனது இணைப்புகளை இதிலிருந்து உருவாக்குகிறது, கடவுச்சாவிகள் இதன் ஹோஸ்டுடன் பிணைக்கப்பட்டுள்ளன. |
| `APP_ENV` | `production` | மக்கள் பயன்படுத்தும் இன்ஸ்டன்ஸுக்கு `production`. `local`, `testing` ஆகியவற்றைத் தவிர மற்ற நிலைகளில் Monica ஒவ்வோர் இணைப்பையும் `https` உடன் எழுதுகிறது, எனவே இன்ஸ்டன்ஸ் HTTPS வழியாக வழங்கப்பட வேண்டும். |
| `MONICA_SELF_HOSTED` | `false`. **கட்டாயம்** | இதை `true` என்று அமையுங்கள். அப்போது கணக்குகளுக்குப் பெட்டகங்கள், தொடர்புகள், சேமிப்பு ஆகியவற்றில் வரம்பு இல்லை, எதுவும் விற்பனைக்கு வழங்கப்படுவதில்லை, AI உதவியாளர்களுக்கு வேக வரம்பு இல்லை. இது நிர்வாக இடத்தில் காட்டப்படுகிறது, அங்கே மாற்ற முடியாது. |
| `DB_CONNECTION` | `sqlite` | எந்தத் தரவுத்தளம் தரவைக் கொண்டிருக்கிறது: `sqlite`, `mysql`, `mariadb` அல்லது `pgsql`. கீழே தரவுத்தளத்தைப் பாருங்கள். |
| `APP_TRUSTED_PROXIES` | எதுவுமில்லை | **ஒரு தலைகீழ் ப்ராக்ஸிக்குப் பின்னால் கட்டாயம்.** இன்ஸ்டன்ஸுக்கு முன்னால் உள்ள ப்ராக்ஸிகளின் முகவரிகள் அல்லது வரம்புகள், காற்புள்ளிகளால் பிரிக்கப்பட்டு, அல்லது இணைக்கும் எதையும் நம்புவதற்கு `*`. இது இல்லாமல், Monica ப்ராக்ஸியையே பார்வையாளராக எடுத்துக்கொள்கிறது, கோரிக்கையைப் பற்றி ப்ராக்ஸி சொல்வதைப் புறக்கணிக்கிறது. |

### மறைகுறியாக்கச் சாவி

`APP_KEY` தரவுத்தளத்தில் Monica மறைகுறியாக்கி சேமிப்பவற்றை, நிர்வாக இடத்திலிருந்து சேமிக்கும் ஒவ்வோர் அமைப்பிலிருந்தும் தொடங்கி, மறைகுறியாக்குகிறது, மின்னஞ்சலில் அனுப்பும் இணைப்புகளில் கையொப்பமிடுகிறது.

இரண்டில் ஏதேனும் ஒரு கட்டளையால் ஒன்றை உருவாக்குங்கள், `base64:` முன்னொட்டை வைத்திருங்கள்:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

இன்ஸ்டன்ஸின் ஒவ்வொரு செயல்முறைக்கும் ஒரே சாவியைக் கொடுங்கள்: இணையப் பயன்பாடு, வரிசைப் பணியாளர், நேரத்திட்டமிடுபவர்.

:::warning
`APP_KEY` இன் நகலைச் சேவையகத்துக்கு வெளியே வைத்திருங்கள். அதை இழந்தால், அல்லது கீழே விவரித்தபடி பழையதை வைத்திருக்காமல் மாற்றினால், நிர்வாக இடத்திலிருந்து சேமித்த அமைப்புகளையும் Monica மறைகுறியாக்கிய மற்ற அனைத்தையும் இனி படிக்க முடியாது, தரவுத்தளத்தின் எந்தக் காப்புப்பிரதியும் அவற்றை மீட்காது.
:::

சாவியை மாற்ற, புதியதை `APP_KEY` இலும் பழையதை `APP_PREVIOUS_KEYS` இலும் வையுங்கள். Monica புதிய சாவியால் மறைகுறியாக்குகிறது, பழைய சாவி மறைகுறியாக்கியதையும் இன்னும் படிக்க முடியும். `APP_PREVIOUS_KEYS` பல சாவிகளைக் காற்புள்ளிகளால் பிரித்து ஏற்கிறது.

கடவுச்சாவிகள் `PASSKEYS_USER_HANDLE_SECRET` ஐச் சார்ந்துள்ளன, நீங்கள் அமைக்காவிட்டால் இது `APP_KEY` இன் மதிப்பை எடுத்துக்கொள்ளும். `APP_KEY` ஐ மாற்றுவதற்கு முன், `PASSKEYS_USER_HANDLE_SECRET` ஐப் பழைய சாவிக்கு அமையுங்கள், அப்போது மக்கள் ஏற்கெனவே பதிவுசெய்த கடவுச்சாவிகள் தாங்கள் உருவாக்கப்பட்டபோது இருந்த ரகசியத்தையே வைத்திருக்கும்.

## பயன்பாடு

| அமைப்பு | இயல்பு | இது என்ன செய்கிறது | நிர்வாக இடம் |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | பக்கத் தலைப்புகளிலும் மின்னஞ்சல்களிலும் காட்டப்படும் பெயர். | இல்லை |
| `APP_DEBUG` | `false` | பிழையின் விவரத்தைத் திரையில் காட்டுகிறது. மக்கள் பயன்படுத்தும் இன்ஸ்டன்ஸில் இதை `false` ஆக வையுங்கள், ஏனெனில் அந்த விவரத்தில் உங்கள் உள்ளமைவின் பகுதிகள் உள்ளன. | இல்லை |
| `APP_LOCALE` | `en` | வாசகர் எந்த மொழியை விரும்புகிறார் என்று எதுவும் சொல்லாதபோது பயன்படுத்தப்படும் மொழி. | இல்லை |
| `APP_FALLBACK_LOCALE` | `en` | மொழிபெயர்ப்பு இல்லாத வாக்கியத்துக்குப் பயன்படுத்தப்படும் மொழி. | இல்லை |
| `APP_TRUSTED_HOSTS` | எதுவுமில்லை | `APP_URL` இன் ஹோஸ்ட், அதன் துணை டொமைன்கள் தவிர இன்ஸ்டன்ஸ் பதிலளிக்கும் ஹோஸ்ட்களைப் பெயரிடும் வழக்கவெளிப்பாடுகள், காற்புள்ளிகளால் பிரிக்கப்பட்டவை. இது அமைக்கப்பட்டவுடன், வேறு எந்த ஹோஸ்டுக்கான கோரிக்கையும் மறுக்கப்படும். | இல்லை |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | இன்ஸ்டன்ஸ் Cloudflare வழியாக வழங்கப்பட்டால் இதை `true` என அமையுங்கள். அப்போது அதன் முகவரி வரம்புகள் `APP_TRUSTED_PROXIES` உடன் சேர்ந்து நம்பப்படும். இவற்றில் எதை மாற்றினாலும் `php artisan cloudflare:reload` ஐ இயக்குங்கள். | இல்லை |
| `APP_PREVIOUS_KEYS` | எதுவுமில்லை | `APP_KEY` இன் முந்தைய மதிப்புகள், காற்புள்ளிகளால் பிரிக்கப்பட்டவை. | இல்லை |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | `php artisan down` இன் நிலை எங்கே வைக்கப்படுகிறது. | இல்லை |
| `MONICA_INSTANCE` | `APP_URL` இன் ஹோஸ்ட் | `/api/status` இல் இன்ஸ்டன்ஸ் தெரிவிக்கும் பெயர். | இல்லை |
| `MONICA_VERSION` | நிறுவப்பட்ட வெளியீடு | `/api/status` இல் இன்ஸ்டன்ஸ் தெரிவிக்கும் பதிப்பு. இதை அமைக்காமல் விடுங்கள். | இல்லை |
| `MONICA_COMMIT` | நிறுவப்பட்ட கமிட் | குறிப்புத் தரவை மீண்டும் விதைக்க வேண்டுமா என்பதைத் தீர்மானிக்க `monica:setup` ஒப்பிடும் கமிட். இதை அமைக்காமல் விடுங்கள். | இல்லை |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | உங்கள் இன்ஸ்டன்ஸின் பயன்பாட்டு விதிமுறைகள் எங்கே உள்ளன. | இல்லை |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | உங்கள் இன்ஸ்டன்ஸின் தனியுரிமைக் கொள்கை எங்கே உள்ளது. | இல்லை |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | இந்த வழிகாட்டியின் தலைப்புப் பட்டை இணைக்கும் பொதுத் தளம். | இல்லை |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | யாரும் படிக்கக்கூடிய பக்கங்களை, அதாவது இந்த வழிகாட்டி, உருவாக்குநர் ஆவணங்கள், சந்தை ஆகியவற்றைத் தேடுபொறிகள் பட்டியலிடலாமா. இது எதைச் சொன்னாலும் மற்ற எல்லாப் பக்கங்களும் விலக்கப்படுகின்றன. | இல்லை |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | எதுவுமில்லை | ஒரு பகிர்வு இணைப்பின் வருகைகள் எத்தனை நாட்கள் வைக்கப்படுகின்றன. காலியாக விட்டால் ஒவ்வொரு வருகையும் வைக்கப்படும். | இல்லை |
| `MONICA_SUPPORT_ENABLED` | `false` | Monica வுக்குள்ளிருந்தே நிர்வாகிகளுக்கு மக்கள் எழுதலாமா. | இல்லை |
| `MONICA_CHANGELOG_ENABLED` | `false` | இன்ஸ்டன்ஸ் புதிதாக என்ன என்பதை அதன் வாக்குகள், கருத்துகளுடன் காட்டுகிறதா. | ஆம் |

## தரவுத்தளம்

| அமைப்பு | இயல்பு | இது என்ன செய்கிறது |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` அல்லது `pgsql`. |
| `DB_DATABASE` | SQLite க்கு `database/database.sqlite`, மற்றவற்றுக்கு `laravel` | SQLite கோப்பின் பாதை, அல்லது தரவுத்தளத்தின் பெயர். |
| `DB_HOST` | `127.0.0.1` | தரவுத்தளச் சேவையகத்தின் ஹோஸ்ட். |
| `DB_PORT` | `3306`, PostgreSQL க்கு `5432` | தரவுத்தளச் சேவையகத்தின் போர்ட். |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, காலி | Monica இணையும் கணக்கு. |
| `DB_URL` | எதுவுமில்லை | மேலே உள்ள அமைப்புகளுக்குப் பதிலாக, முழு இணைப்பும் ஒரே முகவரியாக. |
| `DB_SOCKET` | எதுவுமில்லை | MySQL, MariaDB க்கான Unix சாக்கெட். |
| `DB_CHARSET`, `DB_COLLATION` | MySQL, MariaDB க்கு `utf8mb4` மற்றும் `utf8mb4_unicode_ci`, PostgreSQL க்கு `utf8` | இணைப்பின் எழுத்துத் தொகுப்பும் ஒப்பீட்டு விதியும். |
| `MYSQL_ATTR_SSL_CA` | எதுவுமில்லை | MySQL அல்லது MariaDB ஐ TLS வழியாக அடைவதற்கான சான்றிதழ் வழங்குநர் கோப்பு. |
| `DB_SSLMODE` | `prefer` | PostgreSQL TLS ஐ எப்படிப் பயன்படுத்துகிறது. |
| `DB_FOREIGN_KEYS` | `true` | SQLite வெளிநிலை விசைகளைக் கட்டாயப்படுத்துகிறதா. இதை இயக்கத்திலேயே வையுங்கள். |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | MySQL, MariaDB அல்லது PostgreSQL இல் ஒரு ஸ்மார்ட் பட்டியலுக்குப் பின்னால் உள்ள வினவல் கைவிடப்படுவதற்கு முன் எவ்வளவு நேரம் இயங்கலாம். SQLite க்கு அப்படி வரம்பு இல்லை. |

இவற்றில் எதையும் நிர்வாக இடத்திலிருந்து மாற்ற முடியாது.

## அமர்வுகளும் தற்காலிகச் சேமிப்பும்

| அமைப்பு | இயல்பு | இது என்ன செய்கிறது |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | அமர்வுகள் எங்கே வைக்கப்படுகின்றன: `database`, `file`, `redis` அல்லது `memcached`. |
| `SESSION_LIFETIME` | `120` | செயல்பாடு இல்லாமல் ஓர் அமர்வு எத்தனை நிமிடங்கள் நீடிக்கும். |
| `SESSION_ENCRYPT` | `false` | அமர்வின் உள்ளடக்கம் வைக்கப்படும் இடத்தில் மறைகுறியாக்கப்படுகிறதா. |
| `SESSION_DOMAIN` | எதுவுமில்லை | அமர்வுக் குக்கீயைத் துணை டொமைன்களுடன் பகிர்வதற்கு மட்டுமே தேவை. |
| `SESSION_SECURE_COOKIE` | எதுவுமில்லை | அமர்வுக் குக்கீயை HTTPS வழியாக மட்டும் அனுப்ப இதை `true` என அமையுங்கள். |
| `SESSION_COOKIE` | பயன்பாட்டின் பெயர், அதைத் தொடர்ந்து `-session` | அமர்வுக் குக்கீயின் பெயர். |
| `CACHE_STORE` | `database` | தற்காலிகச் சேமிப்பு எங்கே வைக்கப்படுகிறது: `database`, `file`, `redis`, `memcached` அல்லது `dynamodb`. |
| `CACHE_PREFIX` | `APP_NAME` இலிருந்து உருவாக்கப்படுகிறது | பல பயன்பாடுகள் ஒரே தற்காலிகச் சேமிப்பைப் பகிரும்போது மட்டுமே தேவை. |
| `PENNANT_STORE` | `database` | கொடிகளின் நிலை எங்கே வைக்கப்படுகிறது. இதை அப்படியே விடுங்கள். |
| `REDIS_CLIENT` | `phpredis` | Monica Redis ஐ அடையும் PHP நீட்சி. இதை அப்படியே விடுங்கள். |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | தற்காலிகச் சேமிப்பு, அமர்வுகள் அல்லது வரிசை Redis ஐப் பயன்படுத்தும்போது, Redis சேவையகம். |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | எதுவுமில்லை | Monica Redis உடன் இணையும் கணக்கு. |
| `REDIS_URL` | எதுவுமில்லை | முழு Redis இணைப்பும் ஒரே முகவரியாக. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | எதுவுமில்லை | Redis தற்காலிகச் சேமிப்பு அதன் மதிப்புகளை எவ்வாறு சேமிக்கிறது: `php`, `igbinary`, `msgpack` அல்லது `json`, பிறகு `lzf`, `zstd` அல்லது `lz4`. நீங்கள் தேர்ந்தெடுப்பதுடன் PHP Redis நீட்சி கட்டமைக்கப்பட்டிருக்க வேண்டும். இரண்டில் ஏதேனும் ஒன்றை மாற்றிய பின் `php artisan cache:clear` ஐ இயக்குங்கள். |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | தற்காலிகச் சேமிப்பு அல்லது அமர்வுகள் Memcached ஐப் பயன்படுத்தும்போது, Memcached சேவையகம். |

இவற்றில் எதையும் நிர்வாக இடத்திலிருந்து மாற்ற முடியாது.

## பின்னணிப் பணி

| அமைப்பு | இயல்பு | இது என்ன செய்கிறது |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | பின்னணிப் பணி எங்கே காத்திருக்கிறது: `database`, `redis`, `sqs` அல்லது `sync`. `sync` உடன் எதுவும் காத்திருப்பதில்லை: பணியைக் கேட்ட கோரிக்கையின்போதே பணி செய்யப்படுகிறது, வரிசைப் பணியாளர் தேவையில்லை. `.env.example` உம் வெளியிடப்பட்ட கொள்கலன் படிமமும் இரண்டும் `sync` ஐ அமைக்கின்றன. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Monica தன் பணியை அனுப்பும் மூன்று முன்னுரிமைகளில் ஒவ்வொன்றுக்குப் பின்னால் உள்ள வரிசையின் பெயர். ஒரு பெயரை அதன் வரிசை காலியாக இருக்கும்போது மாற்றுங்கள், பிறகு பணியாளர்களை மறுதொடக்கம் செய்யுங்கள். |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | தோல்வியடைந்த பணி எங்கே பதிவு செய்யப்படுகிறது. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | முதன்மைத் தரவுத்தளம், `jobs`, `default`, `90` | `database` வரிசை: அதன் இணைப்பு, அதன் அட்டவணை, அதன் இயல்பு வரிசை, முடிக்கப்படாத பணி மீண்டும் முயற்சிக்கப்படுவதற்கு முன் கடக்கும் விநாடிகள். |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | `redis` வரிசைக்கும் இதே. |

இவற்றில் எதையும் நிர்வாக இடத்திலிருந்து மாற்ற முடியாது.

## மின்னஞ்சல்

| அமைப்பு | இயல்பு | இது என்ன செய்கிறது | நிர்வாக இடம் |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | மின்னஞ்சலைச் சுமப்பது எது: `smtp`, `resend`, `sendmail` அல்லது `ses`. `log` எதையும் அனுப்புவதில்லை, ஒவ்வொரு மின்னஞ்சலையும் பதிவில் எழுதுகிறது. | ஆம் |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | SMTP சேவையகம். | ஆம் |
| `MAIL_SCHEME` | எதுவுமில்லை | SMTP இணைப்பின் திட்டம், எடுத்துக்காட்டாக `smtps`. | ஆம் |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | எதுவுமில்லை | உங்கள் அஞ்சல் வழங்குநரிடமிருந்து பெற்ற SMTP சேவையகத்தின் கணக்கு. | ஆம் |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, `APP_NAME` இன் மதிப்பு | மின்னஞ்சல் எந்த முகவரியிலிருந்து, எந்தப் பெயரில் அனுப்பப்படுகிறது. | ஆம் |
| `RESEND_API_KEY` | எதுவுமில்லை | `MAIL_MAILER` `resend` ஆக இருக்கும்போது, உங்கள் Resend கணக்கின் சாவி, அதன் டாஷ்போர்டிலிருந்து. | ஆம் |
| `RESEND_WEBHOOK_SECRET` | எதுவுமில்லை | Resend வெப்ஹுக்கின் கையொப்ப ரகசியம், அதன் டாஷ்போர்டிலிருந்து. இது இல்லாமல், Resend அனுப்பும் விநியோக அறிக்கைகள் புறக்கணிக்கப்படுகின்றன. | ஆம் |
| `MAIL_URL` | எதுவுமில்லை | முழு SMTP இணைப்பும் ஒரே முகவரியாக. | இல்லை |
| `MAIL_EHLO_DOMAIN` | `APP_URL` இன் ஹோஸ்ட் | SMTP சேவையகத்திடம் Monica தன்னை அறிமுகப்படுத்தும் பெயர். | இல்லை |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | `sendmail` அஞ்சல் அனுப்பியின் கட்டளை. | இல்லை |
| `MAIL_LOG_CHANNEL` | எதுவுமில்லை | `log` அஞ்சல் அனுப்பி எழுதும் பதிவு வழி. | இல்லை |

`ses` அஞ்சல் அனுப்பி, கோப்புகள் பகுதியில் பட்டியலிடப்பட்ட `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION` அமைப்புகளைப் பயன்படுத்துகிறது.

## கோப்புகள்

| அமைப்பு | இயல்பு | இது என்ன செய்கிறது | நிர்வாக இடம் |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | பதிவேற்றிய கோப்புகள் எங்கே வைக்கப்படுகின்றன: நிறுவலின் `storage/app/private` கோப்புறைக்கு `local`, ஒரு வாளிக்கு `s3`. | இல்லை |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | எதுவுமில்லை | வாளியின் சான்றுகள், உங்கள் சேமிப்பு வழங்குநரிடமிருந்து. | இல்லை |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | எதுவுமில்லை | வாளியும் அதன் பிராந்தியமும். | இல்லை |
| `AWS_ENDPOINT` | எதுவுமில்லை | S3 உடன் இணக்கமான, Amazon இன் சேவை அல்லாத ஒரு சேமிப்புச் சேவையின் முகவரி. | இல்லை |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | MinIO போன்ற சேவைகளுக்கு இதை `true` என அமையுங்கள். | இல்லை |
| `AWS_URL` | எதுவுமில்லை | முனைப்புள்ளியிலிருந்து வேறுபடும்போது, வாளியின் பொது முகவரி. | இல்லை |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | ஒற்றைப் பதிவேற்றத்தின் அதிகபட்ச அளவு. இதை PHP உள்ளமைவில் உள்ள `upload_max_filesize`, `post_max_size` ஆகியவற்றுக்குக் கீழே வையுங்கள். | ஆம் |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | எதுவுமில்லை | ஒரு பட புலத்தில் சேர்க்கப்படும் JPEG, PNG அல்லது WebP புகைப்படம் வைத்திருக்கக்கூடிய மிக நீளமான பக்கம், பிக்சல்களில். அதைவிடப் பெரியது சுருக்கப்பட்டு, அதன் EXIF தரவு இல்லாமல் WebP ஆகச் சேமிக்கப்படும், அசல் வைக்கப்படாது. காலியாக விட்டால் ஒவ்வொரு புகைப்படமும் பதிவேற்றியபடியே வைக்கப்படும். | இல்லை |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | எதுவும் சுட்டாத கோப்பு அகற்றப்படுவதற்கு முன் எத்தனை நாட்கள் வைக்கப்படுகிறது. நீக்கிய பதிவு குப்பைத்தொட்டியில் காத்திருக்கும் நாட்களான 30 அல்லது அதற்கு மேல் வையுங்கள். | ஆம் |

## உள்நுழைவு

| அமைப்பு | இயல்பு | இது என்ன செய்கிறது | நிர்வாக இடம் |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | ஒருவர் கணக்கை உருவாக்கலாமா. ஏற்கெனவே கணக்கு உள்ளவர்கள் பாதிக்கப்படுவதில்லை. | ஆம் |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | பதிவு மூடப்பட்டிருக்கும்போது, ஒரு கணக்குக்காகக் காத்திருக்க ஒரு பார்வையாளர் மின்னஞ்சல் முகவரியை விட்டுச் செல்லலாமா. ஒரு நிர்வாகி அவர்களை நிர்வாக இடத்தின் **காத்திருப்புப் பட்டியல்** என்பதிலிருந்து அனுமதிக்கிறார். | ஆம் |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | ஒருவர் தனக்கு மின்னஞ்சலில் அனுப்பிய இணைப்பு மூலம் உள்நுழையலாமா. | ஆம் |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | உள்நுழைவு இணைப்பு எவ்வளவு நேரம் செயல்படும். | ஆம் |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | “என்னை நினைவில் வை” என்பதைத் தேர்ந்தெடுத்த ஒருவர் எவ்வளவு காலம் உள்நுழைந்தே இருப்பார். | ஆம் |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | முக்கியமான மாற்றம் மீண்டும் கேட்பதற்கு முன், அடையாள உறுதிப்படுத்தல் எத்தனை விநாடிகள் நீடிக்கும். | இல்லை |
| `TURNSTILE_ENABLED` | `false` | Cloudflare Turnstile பொதுப் படிவங்களிலிருந்து தானியங்கிகளை விலக்கி வைக்கிறதா. | இல்லை |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | எதுவுமில்லை | உங்கள் Turnstile விட்ஜெட்டின் சாவிகள், Cloudflare டாஷ்போர்டிலிருந்து. | இல்லை |
| `PASSKEYS_USER_HANDLE_SECRET` | `APP_KEY` இன் மதிப்பு | கடவுச்சாவிகள் சார்ந்திருக்கும் ரகசியம். `APP_KEY` ஐ மாற்றுவதற்கு முன் மேலே மறைகுறியாக்கச் சாவியைப் பாருங்கள். | இல்லை |

### வெளி வழங்குநர் மூலம் உள்நுழைவு

ஒரு வழங்குநரின் அனைத்து அமைப்புகளும் நிரப்பப்பட்டவுடன் அது வழங்கப்படுகிறது. வாடிக்கையாளர் அடையாளங்காட்டியையும் ரகசியத்தையும் வழங்குநரின் சொந்த கன்சோலில் உருவாக்குங்கள், உங்கள் இன்ஸ்டன்ஸின் முகவரிக்குக் கீழே `/sso/{name}/callback` ஐ அங்கே திரும்புதல் முகவரியாகப் பதிவுசெய்யுங்கள். இந்த அமைப்புகள் அனைத்தையும் நிர்வாக இடத்திலிருந்து மாற்றலாம்.

| வழங்குநர் | `{name}` | அமைப்புகள் |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, மற்றும் `ENTRA_TENANT` (இயல்பு `common`, இது எந்த Microsoft கணக்கையும் ஏற்கிறது) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, தனிப்பயன் அங்கீகாரச் சேவையகத்துக்கு `OKTA_AUTH_SERVER` |
| வேறு எந்த OpenID Connect வழங்குநரும் | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (பொத்தானில் உள்ள பெயர்), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, அல்லது சாவிக்குப் பதிலாக `APPLE_CLIENT_SECRET` |

Apple க்கு `socialiteproviders/apple` தொகுப்பு தேவை, வெளியிடப்பட்ட கொள்கலன் படிமத்தில் அது இல்லை. அது இல்லாமல், Apple வழங்கப்படாது.

ஒவ்வொரு வழங்குநரும் நீங்கள் அரிதாகவே அமைக்க வேண்டிய ஒரு திரும்புதல் முகவரியையும் படிக்கிறது, அதை நிர்வாக இடத்தால் மாற்ற முடியாது: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## நினைவூட்டல்களும் அறிவிப்புகளும்

| அமைப்பு | இயல்பு | இது என்ன செய்கிறது | நிர்வாக இடம் |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | நினைவூட்டல்களின் தேதிகள் எவ்வளவு முன்கூட்டியே தயாரிக்கப்படுகின்றன. | ஆம் |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | மறுக்கப்பட்ட அறிவிப்பு எத்தனை முறை முயற்சிக்கப்படுகிறது. | ஆம் |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | எத்தனை தோல்விகள் ஒரு வழியை அணைக்கின்றன. | ஆம் |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | ஓர் அறிவிப்பு எவ்வளவு காலம் வைக்கப்படுகிறது. | ஆம் |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | தொலைபேசி எண்ணை நிரூபிக்கும் குறியீடு எவ்வளவு நேரம் செயல்படும். | இல்லை |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | ஒரு குறியீடு எத்தனை முயற்சிகளை அனுமதிக்கிறது. | இல்லை |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | ஒரு குறியீடு எத்தனை முறை அனுப்பப்படுகிறது. | இல்லை |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | குறியீட்டை மீண்டும் கேட்பதற்கு முன் ஒருவர் எவ்வளவு நேரம் காத்திருக்க வேண்டும். | இல்லை |
| `TELEGRAM_BOT_TOKEN` | எதுவுமில்லை | உங்கள் இன்ஸ்டன்ஸின் Telegram பாட்டின் டோக்கன், BotFather இடமிருந்து. | ஆம் |
| `TELEGRAM_BOT_URL` | எதுவுமில்லை | பாட்டின் பொது முகவரி, எடுத்துக்காட்டாக `https://t.me/YourBot`. | ஆம் |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | எதுவுமில்லை | ஓர் அழைப்பு உண்மையில் Telegram இலிருந்து வந்தது என்பதை நிரூபிக்கும் ரகசியம். இதை `openssl rand -hex 32` மூலம் உருவாக்குங்கள். | ஆம் |
| `VONAGE_KEY`, `VONAGE_SECRET` | எதுவுமில்லை | உங்கள் Vonage கணக்கின் சான்றுகள், குறுஞ்செய்திகளுக்கு. அனுப்பப்படுவதற்கான கட்டணத்தை இன்ஸ்டன்ஸை இயக்குபவர் செலுத்துகிறார். | ஆம் |
| `VONAGE_SMS_FROM` | எதுவுமில்லை | பெறுபவர் பார்க்கும் அனுப்புநர். சில நாடுகள் உண்மையான எண்ணாக இல்லாத எதையும் மறுக்கின்றன. | ஆம் |

Telegram க்கு `laravel-notification-channels/telegram` தொகுப்பும், குறுஞ்செய்திகளுக்கு `laravel/vonage-notification-channel` உம் தேவை. வெளியிடப்பட்ட கொள்கலன் படிமத்தில் இரண்டும் இல்லை. தொகுப்பு இல்லாவிட்டால், ஒரு வழி பட்டியலிடப்படுகிறது, ஆனால் அது கிடைக்கவில்லை என்று சொல்கிறது.

## API, உதவியாளர்கள், தொலைபேசிகள்

| அமைப்பு | இயல்பு | இது என்ன செய்கிறது | நிர்வாக இடம் |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | அழைப்பவர் எதுவும் கேட்காதபோது, API பட்டியலின் ஒரு பக்கம் எத்தனை உருப்படிகளைக் கொண்டிருக்கும். | ஆம் |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | அழைப்பவர் கேட்கக்கூடிய மிகப் பெரிய பக்கம். | ஆம் |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | தொடர்புச் சுருக்கங்களின் பட்டியலுக்கான அதே இரண்டு எண்கள். | இல்லை |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | ஒருங்கிணைப்புச் செயல்பாடு எத்தனை நாட்கள் வைக்கப்படுகிறது: API சாவிகள், இணைக்கப்பட்ட பயன்பாடுகள், AI உதவியாளர்கள் செய்த ஒவ்வொரு கோரிக்கையும். இது அமைக்கப்படாதபோது பழைய `MONICA_MCP_CALL_RETENTION_IN_DAYS` இன்னும் படிக்கப்படுகிறது. | இல்லை |
| `LARAVELSABRE_ENABLED` | `true` | தொலைபேசிகளும் பிற பயன்பாடுகளும் CardDAV, CalDAV வழியாக ஒத்திசைக்கலாமா. | இல்லை |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | எதுவுமில்லை | ஒவ்வொரு மொபைல் பயன்பாட்டின் இன்ஸ்டன்ஸ் ஏற்கும் மிகப் பழைய பதிப்பு, எடுத்துக்காட்டாக `1.2.0`. காலியாக இருந்தால் ஒவ்வொரு பதிப்பும் ஏற்கப்படும். | இல்லை |

இணைக்கப்பட்ட உதவியாளர்களின் டோக்கன்களில் கையொப்பமிடும் சாவிகள் இரண்டு கோப்புகள், `storage/oauth-private.key` மற்றும் `storage/oauth-public.key`. அவை இல்லாதபோது `php artisan monica:setup` அவற்றை உருவாக்குகிறது. அவற்றைச் சூழல் வழியாக வழங்க, `PASSPORT_PRIVATE_KEY`, `PASSPORT_PUBLIC_KEY` ஐ அமையுங்கள்.

## தேடல்

| அமைப்பு | இயல்பு | இது என்ன செய்கிறது |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | தேடுபொறி: `database`, `meilisearch`, `typesense`, `algolia`, அல்லது தேடலை அணைக்க `null`. `database` க்கு வேறு எதுவும் தேவையில்லை, தட்டச்சுப் பிழைகளைப் பொறுத்துக்கொள்ளாது. |
| `SCOUT_PREFIX` | எதுவுமில்லை | பல இன்ஸ்டன்ஸ்கள் ஒரு பொறியைப் பகிரும்போது, குறியீடுகளின் பெயர்களுக்கான முன்னொட்டு. |
| `SCOUT_QUEUE` | `true` | பதிவுகள் பின்னணியில் குறியிடப்படுகின்றனவா. |
| `SCOUT_QUEUE_CONNECTION` | `QUEUE_CONNECTION` இன் மதிப்பு | குறியிடல் பயன்படுத்தும் வரிசை இணைப்பு. |
| `FULL_TEXT_INDEX` | `true` | `database` பொறி MySQL, MariaDB, PostgreSQL இன் முழு உரைக் குறியீடுகளைப் பயன்படுத்துகிறதா. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, எதுவுமில்லை | Meilisearch சேவையகமும் அதன் சாவியும். |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, ஒரு இடக்குறி | Typesense சேவையகமும் அதன் சாவியும். |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | எதுவுமில்லை | உங்கள் Algolia பயன்பாட்டின் அடையாளங்காட்டிகள். |

ஒரு பொறியைத் தேர்ந்தெடுத்த பின், `php artisan monica:rebuild-search-index` ஐ இயக்குங்கள். Meilisearch, Typesense, Algolia ஒவ்வொன்றுக்கும் ஒரு கிளையன்ட் தொகுப்பு தேவை, வெளியிடப்பட்ட கொள்கலன் படிமத்தில் அவற்றில் எதுவும் இல்லை. இந்த அமைப்புகள் எதையும் நிர்வாக இடத்திலிருந்து மாற்ற முடியாது.

## பதிவுகளும் பிழை அறிக்கைகளும்

| அமைப்பு | இயல்பு | இது என்ன செய்கிறது |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | பதிவுகள் எங்கே செல்கின்றன: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` அல்லது `null`. வெளியிடப்பட்ட கொள்கலன் படிமம் `stderr` ஐ அமைக்கிறது. |
| `LOG_STACK` | `single` | `stack` வழி எழுதும் வழிகள், காற்புள்ளிகளால் பிரிக்கப்பட்டவை. |
| `LOG_LEVEL` | `debug` | வைக்கப்படும் மிகக் குறைந்த தீவிரமான செய்தி. `warning` அல்லது `error` கோப்புகளைச் சிறியதாக வைக்கிறது. |
| `LOG_DAILY_DAYS` | `14` | `daily` வழி எத்தனை நாட்களை வைத்திருக்கிறது. |
| `SENTRY_LARAVEL_DSN` | எதுவுமில்லை | உங்கள் Sentry திட்டத்தின் முகவரி. இது அமைக்கப்பட்டவுடன் பிழைகள் அங்கே அனுப்பப்படும். இது காலியாக இருக்கும்போது `SENTRY_DSN` படிக்கப்படுகிறது. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | எதுவுமில்லை | பிழை அறிக்கை கொண்டிருக்கும் சூழலும் வெளியீடும். |
| `SENTRY_SAMPLE_RATE` | `1.0` | அனுப்பப்படும் பிழைகளின் பங்கு. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | எதுவுமில்லை | தடமறியப்பட்டு விவரப்படுத்தப்படும் கோரிக்கைகளின் பங்கு. அவை காலியாக இருக்கும் வரை எதுவும் தடமறியப்படாது. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, எதுவுமில்லை | Laravel Nightwatch இன்ஸ்டன்ஸைக் கண்காணிக்கிறதா, உங்கள் Nightwatch கணக்கின் டோக்கன். இது இயக்கத்தில் இருக்கும்போது, பயன்பாட்டுடன் சேர்ந்து `php artisan nightwatch:agent` ஐ இயக்குங்கள். |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Nightwatch தடமறியும் கோரிக்கைகளின் பங்கு. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | படிவத்தில் அனுப்பப்பட்டவை தடத்தில் வைக்கப்படுகின்றனவா. இதை நிறுத்தியே வையுங்கள்: Monica வுக்குச் சமர்ப்பிக்கப்படும் படிவம் ஒருவரின் முகவரிப் புத்தகம். |

இவற்றில் எதையும் நிர்வாக இடத்திலிருந்து மாற்ற முடியாது.

## monicahq.com க்கு மட்டுமான அமைப்புகள்

இந்த அமைப்புகள் monicahq.com எதை விற்கிறது என்பதை வடிவமைக்கின்றன. தானே ஹோஸ்ட் செய்யும் இன்ஸ்டன்ஸ் வரம்புகளைப் புறக்கணிக்கிறது, எதையும் விற்பனைக்கு வழங்குவதில்லை, எனவே இவற்றை அமைக்காமல் விடுங்கள்.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

நான்கு வரம்புகளும் `CASHIER_CURRENCY` உம் நிர்வாக இடத்தின் **நிகழ்வு அமைப்புகள்** திரையில் தோன்றுகின்றன.

## மேம்பாட்டுக்கு மட்டுமான அமைப்புகள்

இவை Monica வையே உருவாக்குபவர்களுக்கானவை. மக்கள் பயன்படுத்தும் இன்ஸ்டன்ஸில் இவற்றை அமைக்காமல் விடுங்கள்.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope ஒரு பிழைத்திருத்தக் கருவி, இயல்பாக நிறுத்தப்பட்டுள்ளது: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## அப்படியே விடக்கூடிய அமைப்புகள்

Monica இவற்றையும் படிக்கிறது. ஒவ்வொன்றும் மேலே பெயரிடப்பட்ட ஒரு சேவையைச் சரிசெய்கிறது, அல்லது கட்டமைப்பின் ஒரு பகுதியை இணைக்கிறது, அதன் இயல்பு மதிப்பு ஓர் இன்ஸ்டன்ஸுக்குப் பொருந்தும். Monica படிக்கும் ஒவ்வொரு பெயரும் இந்தப் பக்கத்தில் இருக்க வேண்டும் என்பதற்காகவே இவை பட்டியலிடப்பட்டுள்ளன. ஒவ்வொன்றும் என்ன செய்கிறது என்பதைக் களஞ்சியத்தின் `config/` கீழ் உள்ள கோப்புகள் சொல்கின்றன.

- **நம்பகத்தன்மை சான்று.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **அமர்வுகள்.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **தற்காலிகச் சேமிப்பு.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **பிற அஞ்சல் சேவைகள்**, Monica நிறுவாத ஒரு தொகுப்பு தேவை. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **பிற வரிசைகள்.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, Monica ஆதரிக்காதது. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, `main-octane-frankenphp` படிமத்துக்கு. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **MCP செயலிகள்.** `OPENAI_APPS_CHALLENGE_TOKEN`, MCP சேவையகத்தின் டொமைனைச் சரிபார்க்க OpenAI தரும் டோக்கன். ஒரு செயலியை நீங்கள் வெளியிடாவிட்டால் இதைக் காலியாக விடுங்கள்.
- **பதிவுகள்.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **தேடல்.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **குறுஞ்செய்திகள்.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
