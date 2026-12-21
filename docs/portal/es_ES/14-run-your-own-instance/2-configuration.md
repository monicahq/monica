---
id: hosting.configuration
title: Referencia de configuración
description: Consulte cada ajuste que una instancia lee de su entorno, con su valor por defecto, lo que hace y si el espacio de administración puede modificarlo.
slug: referencia-de-configuracion
section: ejecutar-su-propia-instancia
last_updated: 2026-12-20
---

# Referencia de configuración

Todos los ajustes que Monica lee de su entorno: qué hace cada uno, su valor por defecto y si un administrador puede cambiarlo desde el espacio de administración. Primero van los ajustes sin los cuales una instancia no puede arrancar.

*Para quienes operan una instancia autoalojada.*

## Cómo llega un ajuste a Monica

Monica lee sus ajustes de variables de entorno. En un servidor, las escribe en un archivo llamado `.env` en la raíz de la instalación, a partir de una copia de `.env.example`. En un contenedor, se las pasa al contenedor.

Monica compila su configuración cuando se prepara para producción. Después de cambiar un valor en un servidor, vuelva a ejecutar `php artisan monica:setup --build` y reinicie los procesos de la cola, que leen sus ajustes una sola vez al arrancar.

### Primero, el espacio de administración

Algunos ajustes también se pueden cambiar desde el espacio de administración, en la pantalla **Ajustes de la instancia**. La columna **Espacio de administración** de cada tabla indica cuáles. Para esos:

- Un valor guardado desde el espacio de administración prevalece sobre el valor del entorno.
- Si revierte el ajuste en el espacio de administración, se elimina el valor guardado y vuelve a aplicarse el valor del entorno.
- Un cambio llega a la aplicación web de inmediato, y a un proceso de la cola en menos de un minuto.

@doc(admin.configuration) explica la pantalla.

## Ajustes que toda instancia necesita

| Ajuste | Valor por defecto | Qué hace |
| --- | --- | --- |
| `APP_KEY` | Ninguno. **Obligatorio** | La clave de cifrado de la instancia. Véase más abajo. |
| `APP_URL` | `http://localhost`. **Obligatorio** | La dirección pública de la instancia, como `https://monica.example.com`. Monica construye sus enlaces a partir de ella, y las claves de acceso están ligadas a su host. |
| `APP_ENV` | `production` | `production` para una instancia que usa gente. Fuera de `local` y `testing`, Monica escribe todos los enlaces con `https`, así que la instancia debe servirse por HTTPS. |
| `MONICA_SELF_HOSTED` | `false`. **Obligatorio** | Póngalo en `true`. Las cuentas dejan entonces de tener límite de bóvedas, contactos o almacenamiento, no se ofrece nada a la venta y los asistentes de IA no tienen límite de frecuencia. Se muestra en el espacio de administración y no se puede cambiar allí. |
| `DB_CONNECTION` | `sqlite` | Qué base de datos guarda los datos: `sqlite`, `mysql`, `mariadb` o `pgsql`. Véase Base de datos más abajo. |
| `APP_TRUSTED_PROXIES` | Ninguno | **Obligatorio detrás de un proxy inverso.** Las direcciones o los rangos de los proxies que están delante de la instancia, separados por comas, o `*` para fiarse de cualquiera que se conecte. Sin él, Monica toma el proxy por el visitante e ignora lo que el proxy dice de la solicitud. |

### La clave de cifrado

`APP_KEY` cifra lo que Monica guarda cifrado en su base de datos, empezando por todos los ajustes guardados desde el espacio de administración, y firma los enlaces que envía por correo.

Genere una con cualquiera de los dos comandos y conserve el prefijo `base64:`:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Dé la misma clave a todos los procesos de la instancia: la aplicación web, el proceso de la cola y el programador de tareas.

:::warning
Guarde una copia de `APP_KEY` fuera del servidor. Si la pierde, o la sustituye sin conservar la anterior como se describe a continuación, los ajustes guardados desde el espacio de administración y todo lo demás que Monica cifró dejarán de poder leerse, y ninguna copia de seguridad de la base de datos los recupera.
:::

Para cambiar la clave, ponga la nueva en `APP_KEY` y la antigua en `APP_PREVIOUS_KEYS`. Monica cifra con la clave nueva y sigue pudiendo leer lo que cifró la antigua. `APP_PREVIOUS_KEYS` admite varias claves separadas por comas.

Las claves de acceso dependen de `PASSKEYS_USER_HANDLE_SECRET`, que toma el valor de `APP_KEY` mientras no lo establezca. Antes de cambiar `APP_KEY`, ponga en `PASSKEYS_USER_HANDLE_SECRET` la clave antigua, para que las claves de acceso que la gente ya registró conserven el secreto con el que se crearon.

## La aplicación

| Ajuste | Valor por defecto | Qué hace | Espacio de administración |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | El nombre que se muestra en los títulos de página y en los correos. | No |
| `APP_DEBUG` | `false` | Muestra en pantalla el detalle de un error. Manténgalo en `false` en una instancia que usa gente, ya que ese detalle incluye partes de su configuración. | No |
| `APP_LOCALE` | `en` | El idioma que se usa cuando nada indica cuál desea quien lee. | No |
| `APP_FALLBACK_LOCALE` | `en` | El idioma que se usa para una frase que no tiene traducción. | No |
| `APP_TRUSTED_HOSTS` | Ninguno | Expresiones regulares, separadas por comas, que nombran los hosts en los que responde la instancia además del host de `APP_URL` y sus subdominios. Una vez establecido, se rechaza toda solicitud a cualquier otro host. | No |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Póngalo en `true` cuando la instancia se sirva a través de Cloudflare. Sus rangos de direcciones pasan entonces a ser de confianza junto con `APP_TRUSTED_PROXIES`. Ejecute `php artisan cloudflare:reload` después de cambiar cualquiera de los dos. | No |
| `APP_PREVIOUS_KEYS` | Ninguno | Valores anteriores de `APP_KEY`, separados por comas. | No |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | Dónde se guarda el estado de `php artisan down`. | No |
| `MONICA_INSTANCE` | El host de `APP_URL` | El nombre que la instancia comunica en `/api/status`. | No |
| `MONICA_VERSION` | La versión instalada | La versión que la instancia comunica en `/api/status`. Déjelo sin establecer. | No |
| `MONICA_COMMIT` | El commit instalado | El commit que `monica:setup` compara para decidir si hay que volver a cargar los datos de referencia. Déjelo sin establecer. | No |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Dónde están las condiciones de uso de su instancia. | No |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Dónde está la política de privacidad de su instancia. | No |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | El sitio público al que enlaza el encabezado de esta guía. | No |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Si los buscadores pueden listar las páginas que cualquiera puede leer: esta guía, la documentación para desarrolladores y el mercado. Las demás páginas quedan fuera diga lo que diga este ajuste. | No |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Ninguno | Cuántos días se conservan las visitas de un enlace para compartir. Vacío, se conservan todas las visitas. | No |
| `MONICA_SUPPORT_ENABLED` | `false` | Si las personas pueden escribir a los administradores desde dentro de Monica. | No |
| `MONICA_CHANGELOG_ENABLED` | `false` | Si la instancia muestra Novedades, con sus votos y comentarios. | Sí |

## Base de datos

| Ajuste | Valor por defecto | Qué hace |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` o `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` para SQLite, `laravel` en los demás casos | La ruta del archivo SQLite, o el nombre de la base de datos. |
| `DB_HOST` | `127.0.0.1` | El host del servidor de base de datos. |
| `DB_PORT` | `3306`, o `5432` para PostgreSQL | El puerto del servidor de base de datos. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, vacío | La cuenta con la que Monica se conecta. |
| `DB_URL` | Ninguno | Toda la conexión como una sola dirección, en lugar de los ajustes anteriores. |
| `DB_SOCKET` | Ninguno | Un socket Unix, para MySQL y MariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` y `utf8mb4_unicode_ci` para MySQL y MariaDB, `utf8` para PostgreSQL | El juego de caracteres y la colación de la conexión. |
| `MYSQL_ATTR_SSL_CA` | Ninguno | El archivo de la autoridad de certificación, para llegar a MySQL o MariaDB por TLS. |
| `DB_SSLMODE` | `prefer` | Cómo usa PostgreSQL el TLS. |
| `DB_FOREIGN_KEYS` | `true` | Si SQLite aplica las claves foráneas. Déjelo activado. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Cuánto tiempo puede ejecutarse la consulta de una lista inteligente en MySQL, MariaDB o PostgreSQL antes de abandonarse. SQLite no tiene ese límite. |

Ninguno de estos ajustes se puede cambiar desde el espacio de administración.

## Sesiones y caché

| Ajuste | Valor por defecto | Qué hace |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Dónde se guardan las sesiones: `database`, `file`, `redis` o `memcached`. |
| `SESSION_LIFETIME` | `120` | Cuántos minutos dura una sesión sin actividad. |
| `SESSION_ENCRYPT` | `false` | Si el contenido de una sesión se cifra donde se guarda. |
| `SESSION_DOMAIN` | Ninguno | Solo hace falta para compartir la cookie de sesión con subdominios. |
| `SESSION_SECURE_COOKIE` | Ninguno | Póngalo en `true` para enviar la cookie de sesión solo por HTTPS. |
| `SESSION_COOKIE` | El nombre de la aplicación seguido de `-session` | El nombre de la cookie de sesión. |
| `CACHE_STORE` | `database` | Dónde se guarda la caché: `database`, `file`, `redis`, `memcached` o `dynamodb`. |
| `CACHE_PREFIX` | Construido a partir de `APP_NAME` | Solo hace falta cuando varias aplicaciones comparten una caché. |
| `PENNANT_STORE` | `database` | Dónde se guarda el estado de los indicadores. Déjelo como está. |
| `REDIS_CLIENT` | `phpredis` | La extensión de PHP con la que Monica llega a Redis. Déjelo como está. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | El servidor Redis, cuando la caché, las sesiones o la cola usan Redis. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Ninguno | La cuenta con la que Monica se conecta a Redis. |
| `REDIS_URL` | Ninguno | Toda la conexión a Redis como una sola dirección. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Ninguno | Cómo guarda la caché de Redis sus valores: `php`, `igbinary`, `msgpack` o `json`, y después `lzf`, `zstd` o `lz4`. La extensión PHP Redis debe estar compilada con la que elija. Ejecute `php artisan cache:clear` tras cambiar cualquiera de las dos. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | El servidor Memcached, cuando la caché o las sesiones lo usan. |

Ninguno de estos ajustes se puede cambiar desde el espacio de administración.

## Trabajo en segundo plano

| Ajuste | Valor por defecto | Qué hace |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Dónde espera el trabajo en segundo plano: `database`, `redis`, `sqs` o `sync`. Con `sync`, nada espera: el trabajo se hace durante la solicitud que lo pidió y no hace falta ningún proceso de la cola. `.env.example` y la imagen de contenedor publicada establecen ambos `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | El nombre de la cola que hay detrás de cada una de las tres prioridades con las que Monica envía su trabajo. Cambie un nombre mientras su cola esté vacía y reinicie después los procesos. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Dónde se registra el trabajo que falló. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | La base de datos principal, `jobs`, `default`, `90` | La cola `database`: su conexión, su tabla, su cola por defecto y cuántos segundos pasan antes de reintentar un trabajo que no terminó. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | Lo mismo para la cola `redis`. |

Ninguno de estos ajustes se puede cambiar desde el espacio de administración.

## Correo electrónico

| Ajuste | Valor por defecto | Qué hace | Espacio de administración |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | Qué transporta el correo: `smtp`, `resend`, `sendmail` o `ses`. `log` no envía nada y escribe cada correo en el registro. | Sí |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | El servidor SMTP. | Sí |
| `MAIL_SCHEME` | Ninguno | El esquema de la conexión SMTP, como `smtps`. | Sí |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Ninguno | La cuenta del servidor SMTP, que le da su proveedor de correo. | Sí |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, el valor de `APP_NAME` | La dirección y el nombre desde los que se envía el correo. | Sí |
| `RESEND_API_KEY` | Ninguno | La clave de su cuenta de Resend, que figura en su panel, cuando `MAIL_MAILER` es `resend`. | Sí |
| `RESEND_WEBHOOK_SECRET` | Ninguno | El secreto de firma del webhook de Resend, que figura en su panel. Sin él, se ignoran los informes de entrega que envía Resend. | Sí |
| `MAIL_URL` | Ninguno | Toda la conexión SMTP como una sola dirección. | No |
| `MAIL_EHLO_DOMAIN` | El host de `APP_URL` | El nombre con el que Monica se presenta al servidor SMTP. | No |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | El comando del transporte `sendmail`. | No |
| `MAIL_LOG_CHANNEL` | Ninguno | El canal de registro en el que escribe el transporte `log`. | No |

El transporte `ses` usa los ajustes `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` y `AWS_DEFAULT_REGION` que figuran en Archivos.

## Archivos

| Ajuste | Valor por defecto | Qué hace | Espacio de administración |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Dónde se guardan los archivos subidos: `local` para la carpeta `storage/app/private` de la instalación, `s3` para un bucket. | No |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Ninguno | Las credenciales del bucket, que le da su proveedor de almacenamiento. | No |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Ninguno | El bucket y su región. | No |
| `AWS_ENDPOINT` | Ninguno | La dirección de un servicio de almacenamiento compatible con S3 que no es el de Amazon. | No |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Póngalo en `true` para servicios como MinIO. | No |
| `AWS_URL` | Ninguno | La dirección pública del bucket, cuando difiere del endpoint. | No |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | La subida individual más grande. Manténgalo por debajo de `upload_max_filesize` y `post_max_size` en la configuración de PHP. | Sí |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Ninguno | El lado más largo, en píxeles, que puede conservar una foto JPEG, PNG o WebP añadida a un campo de imagen. Una más grande se reduce y se guarda como WebP, sin sus datos EXIF, y no se conserva el original. Vacío, se conserva cada foto tal como se subió. | No |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Cuántos días se conserva un archivo al que nada apunta antes de eliminarlo. Manténgalo en 30 o más, el número de días que un registro eliminado espera en la papelera. | Sí |

## Inicio de sesión

| Ajuste | Valor por defecto | Qué hace | Espacio de administración |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Si alguien puede crear una cuenta. Las personas que ya tienen una no se ven afectadas. | Sí |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Si un visitante puede dejar una dirección de correo para esperar una cuenta mientras el registro está cerrado. Un administrador lo admite desde la **Lista de espera** del espacio de administración. | Sí |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Si alguien puede iniciar sesión con un enlace que se le envía por correo. | Sí |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Cuánto tiempo funciona un enlace de inicio de sesión. | Sí |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Cuánto tiempo permanece con la sesión iniciada quien marca «recordarme». | Sí |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Cuántos segundos dura una confirmación de identidad antes de que un cambio sensible vuelva a pedirla. | No |
| `TURNSTILE_ENABLED` | `false` | Si Cloudflare Turnstile mantiene a los robots lejos de los formularios públicos. | No |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Ninguno | Las claves de su widget de Turnstile, que figuran en el panel de Cloudflare. | No |
| `PASSKEYS_USER_HANDLE_SECRET` | El valor de `APP_KEY` | Un secreto del que dependen las claves de acceso. Véase la clave de cifrado más arriba antes de cambiar `APP_KEY`. | No |

### Iniciar sesión mediante un proveedor externo

Un proveedor se ofrece cuando todos sus ajustes están rellenados. Cree el identificador de cliente y el secreto en la propia consola del proveedor, y registre allí `/sso/{name}/callback` como dirección de retorno, después de la dirección de su instancia. Todos estos ajustes se pueden cambiar desde el espacio de administración.

| Proveedor | `{name}` | Ajustes |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, y `ENTRA_TENANT` (por defecto `common`, que acepta cualquier cuenta de Microsoft) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, y `OKTA_AUTH_SERVER` para un servidor de autorización personalizado |
| Cualquier otro proveedor de OpenID Connect | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (el nombre del botón), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, o `APPLE_CLIENT_SECRET` en lugar de la clave |

Apple necesita el paquete `socialiteproviders/apple`, que la imagen de contenedor publicada no incluye. Sin él, Apple no se ofrece.

Cada proveedor lee además una dirección de retorno que rara vez necesitará establecer y que el espacio de administración no puede cambiar: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Recordatorios y notificaciones

| Ajuste | Valor por defecto | Qué hace | Espacio de administración |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Con cuánta antelación se preparan las fechas de los recordatorios. | Sí |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Cuántas veces se reintenta una notificación que fue rechazada. | Sí |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Cuántos fallos desactivan un canal. | Sí |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Cuánto tiempo se conserva una notificación. | Sí |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Cuánto tiempo funciona el código que comprueba un número de teléfono. | No |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Cuántos intentos permite un código. | No |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Cuántas veces se envía un código. | No |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Cuánto tiene que esperar alguien antes de volver a pedir el código. | No |
| `TELEGRAM_BOT_TOKEN` | Ninguno | El token del bot de Telegram de su instancia, que da BotFather. | Sí |
| `TELEGRAM_BOT_URL` | Ninguno | La dirección pública del bot, como `https://t.me/YourBot`. | Sí |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Ninguno | El secreto que prueba que una llamada viene realmente de Telegram. Genérelo con `openssl rand -hex 32`. | Sí |
| `VONAGE_KEY`, `VONAGE_SECRET` | Ninguno | Las credenciales de su cuenta de Vonage, para los mensajes de texto. Quien ejecuta la instancia paga lo que se envía. | Sí |
| `VONAGE_SMS_FROM` | Ninguno | El remitente que ve el destinatario. Algunos países rechazan todo lo que no sea un número real. | Sí |

Telegram necesita el paquete `laravel-notification-channels/telegram` y los mensajes de texto necesitan `laravel/vonage-notification-channel`. La imagen de contenedor publicada no incluye ninguno de los dos. Sin su paquete, un canal aparece en la lista y dice que no está disponible.

## API, asistentes y teléfonos

| Ajuste | Valor por defecto | Qué hace | Espacio de administración |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Cuántos elementos tiene una página de una lista de la API cuando quien llama no pide nada. | Sí |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | La página más grande que puede pedir quien llama. | Sí |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | Los mismos dos números para la lista de resúmenes de contactos. | No |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Cuántos días se conserva la actividad de integración: cada solicitud que hicieron las claves de API, las aplicaciones conectadas y los asistentes de IA. El antiguo `MONICA_MCP_CALL_RETENTION_IN_DAYS` se sigue leyendo cuando este no está establecido. | No |
| `LARAVELSABRE_ENABLED` | `true` | Si los teléfonos y otras aplicaciones pueden sincronizarse por CardDAV y CalDAV. | No |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Ninguno | La versión más antigua de cada aplicación móvil que acepta la instancia, como `1.2.0`. Vacío acepta todas las versiones. | No |

Las claves que firman los tokens de los asistentes conectados son dos archivos, `storage/oauth-private.key` y `storage/oauth-public.key`. `php artisan monica:setup` las crea cuando faltan. Para proporcionarlas a través del entorno, establezca `PASSPORT_PRIVATE_KEY` y `PASSPORT_PUBLIC_KEY`.

## Búsqueda

| Ajuste | Valor por defecto | Qué hace |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | El motor de búsqueda: `database`, `meilisearch`, `typesense`, `algolia`, o `null` para desactivar la búsqueda. `database` no necesita nada más y no tolera errores de escritura. |
| `SCOUT_PREFIX` | Ninguno | Un prefijo para los nombres de los índices, cuando varias instancias comparten un motor. |
| `SCOUT_QUEUE` | `true` | Si los registros se indexan en segundo plano. |
| `SCOUT_QUEUE_CONNECTION` | El valor de `QUEUE_CONNECTION` | La conexión de cola que usa la indexación. |
| `FULL_TEXT_INDEX` | `true` | Si el motor `database` usa los índices de texto completo de MySQL, MariaDB y PostgreSQL. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, ninguno | El servidor Meilisearch y su clave. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, un marcador de posición | El servidor Typesense y su clave. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Ninguno | Los identificadores de su aplicación de Algolia. |

Después de elegir un motor, ejecute `php artisan monica:rebuild-search-index`. Meilisearch, Typesense y Algolia necesitan cada uno un paquete cliente, y la imagen de contenedor publicada no incluye ninguno. Ninguno de estos ajustes se puede cambiar desde el espacio de administración.

## Registros e informes de errores

| Ajuste | Valor por defecto | Qué hace |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Adónde van los registros: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` o `null`. La imagen de contenedor publicada establece `stderr`. |
| `LOG_STACK` | `single` | Los canales en los que escribe el canal `stack`, separados por comas. |
| `LOG_LEVEL` | `debug` | El mensaje menos grave que se conserva. `warning` o `error` mantiene pequeños los archivos. |
| `LOG_DAILY_DAYS` | `14` | Cuántos días conserva el canal `daily`. |
| `SENTRY_LARAVEL_DSN` | Ninguno | La dirección de su proyecto de Sentry. Los errores se envían allí una vez establecida. `SENTRY_DSN` se lee cuando este está vacío. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Ninguno | El entorno y la versión que lleva un informe de error. |
| `SENTRY_SAMPLE_RATE` | `1.0` | La proporción de errores que se envía. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Ninguno | La proporción de solicitudes que se trazan y se perfilan. No se traza nada mientras estén vacíos. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, ninguno | Si Laravel Nightwatch vigila la instancia, y el token de su cuenta de Nightwatch. Mientras esté activado, ejecute `php artisan nightwatch:agent` junto a la aplicación. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | La proporción de solicitudes que traza Nightwatch. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Si lo que llevaba un formulario se conserva en una traza. Déjelo desactivado: un formulario enviado a Monica es la agenda de alguien. |

Ninguno de estos ajustes se puede cambiar desde el espacio de administración.

## Ajustes solo para monicahq.com

Estos ajustes definen lo que vende monicahq.com. Una instancia autoalojada ignora los límites y no ofrece nada a la venta, así que déjelos sin establecer.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

Los cuatro límites y `CASHIER_CURRENCY` aparecen en la pantalla **Ajustes de la instancia** del espacio de administración.

## Ajustes solo para desarrollo

Existen para quienes trabajan en Monica en sí. Déjelos sin establecer en una instancia que usa gente.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope es una herramienta de depuración, desactivada por defecto: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Ajustes que puede dejar como están

Monica también lee estos. Cada uno afina un servicio mencionado más arriba, o conecta una parte del framework, y su valor por defecto es adecuado para una instancia. Se enumeran para que todos los nombres que Monica lee estén en esta página. Los archivos de `config/` del repositorio explican qué hace cada uno.

- **Autenticación.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Sesiones.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Caché.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Otros servicios de correo**, que necesitan un paquete que Monica no instala. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Otras colas.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, que Monica no admite. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, para la imagen `main-octane-frankenphp`. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **Aplicaciones MCP.** `OPENAI_APPS_CHALLENGE_TOKEN`, el token que da OpenAI para verificar el dominio del servidor MCP. Déjelo vacío salvo que publique una aplicación.
- **Registros.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Búsqueda.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Mensajes de texto.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
