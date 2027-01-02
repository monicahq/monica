---
id: hosting.configuration
title: Referência de configuração
description: Consulte cada configuração que uma instância lê do ambiente, com seu valor padrão, o que ela faz e se o espaço de administração pode alterá-la.
slug: referencia-de-configuracao
section: execute-sua-propria-instancia
last_updated: 2026-12-20
---

# Referência de configuração

Todas as configurações que o Monica lê do ambiente: o que cada uma faz, seu valor padrão e se um administrador pode alterá-la pelo espaço de administração. As configurações sem as quais uma instância não inicia vêm primeiro.

*Para quem opera uma instância própria.*

## Como uma configuração chega ao Monica

O Monica lê suas configurações de variáveis de ambiente. Em um servidor, você as escreve em um arquivo chamado `.env`, na raiz da instalação, a partir de uma cópia de `.env.example`. Em um contêiner, você as passa ao contêiner.

O Monica compila sua configuração quando é preparado para produção. Depois de alterar um valor em um servidor, execute `php artisan monica:setup --build` de novo e reinicie os workers da fila, que leem suas configurações uma única vez, ao iniciar.

### O espaço de administração tem prioridade

Algumas configurações também podem ser alteradas pelo espaço de administração, na tela **Configurações da instância**. A coluna **Espaço de administração** de cada tabela indica quais. Para essas:

- Um valor salvo pelo espaço de administração prevalece sobre o valor do ambiente.
- Restaurar a configuração no espaço de administração remove o valor salvo, e o valor do ambiente volta a valer.
- Uma alteração chega à aplicação web de imediato, e a um worker da fila em até um minuto.

@doc(admin.configuration) explica a tela.

## Configurações de que toda instância precisa

| Configuração | Padrão | O que faz |
| --- | --- | --- |
| `APP_KEY` | Nenhum. **Obrigatório** | A chave de criptografia da instância. Veja abaixo. |
| `APP_URL` | `http://localhost`. **Obrigatório** | O endereço público da instância, como `https://monica.example.com`. O Monica monta seus links a partir dele, e as chaves de acesso ficam vinculadas ao seu host. |
| `APP_ENV` | `production` | `production` para uma instância que as pessoas usam. Fora de `local` e `testing`, o Monica escreve todo link com `https`, então a instância precisa ser servida por HTTPS. |
| `MONICA_SELF_HOSTED` | `false`. **Obrigatório** | Defina como `true`. As contas passam a não ter limite de cofres, contatos ou armazenamento, nada é oferecido à venda e os assistentes de IA não têm limite de requisições. Ela aparece no espaço de administração e não pode ser alterada ali. |
| `DB_CONNECTION` | `sqlite` | Qual banco de dados guarda os dados: `sqlite`, `mysql`, `mariadb` ou `pgsql`. Veja Banco de dados abaixo. |
| `APP_TRUSTED_PROXIES` | Nenhum | **Obrigatório atrás de um proxy reverso.** Os endereços ou as faixas dos proxies na frente da instância, separados por vírgulas, ou `*` para acreditar em qualquer um que se conecte. Sem ela, o Monica toma o proxy pelo visitante e ignora o que o proxy diz sobre a requisição. |

### A chave de criptografia

`APP_KEY` criptografa o que o Monica guarda criptografado em seu banco de dados, a começar por todas as configurações salvas pelo espaço de administração, e assina os links que ele envia por e-mail.

Gere uma com qualquer um dos dois comandos e mantenha o prefixo `base64:`:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Dê a mesma chave a todos os processos da instância: a aplicação web, o worker da fila e o agendador.

:::warning
Guarde uma cópia de `APP_KEY` fora do servidor. Se você a perder, ou a substituir sem manter a antiga como descrito abaixo, as configurações salvas pelo espaço de administração e tudo o mais que o Monica criptografou deixam de poder ser lidos, e nenhum backup do banco de dados os recupera.
:::

Para trocar a chave, coloque a nova em `APP_KEY` e a antiga em `APP_PREVIOUS_KEYS`. O Monica passa a criptografar com a nova e continua lendo o que a antiga criptografou. `APP_PREVIOUS_KEYS` aceita várias chaves separadas por vírgulas.

As chaves de acesso dependem de `PASSKEYS_USER_HANDLE_SECRET`, que assume o valor de `APP_KEY` se você não a definir. Antes de alterar `APP_KEY`, defina `PASSKEYS_USER_HANDLE_SECRET` com a chave antiga, para que as chaves de acesso que as pessoas já registraram mantenham o segredo com que foram criadas.

## A aplicação

| Configuração | Padrão | O que faz | Espaço de administração |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | O nome exibido nos títulos das páginas e nos e-mails. | Não |
| `APP_DEBUG` | `false` | Mostra na tela o detalhe de um erro. Mantenha em `false` em uma instância que as pessoas usam, pois esse detalhe inclui partes da sua configuração. | Não |
| `APP_LOCALE` | `en` | O idioma usado quando nada indica qual a pessoa quer. | Não |
| `APP_FALLBACK_LOCALE` | `en` | O idioma usado para uma frase que não tem tradução. | Não |
| `APP_TRUSTED_HOSTS` | Nenhum | Expressões regulares, separadas por vírgulas, que nomeiam os hosts em que a instância responde além do host de `APP_URL` e seus subdomínios. Depois de definida, uma requisição para qualquer outro host é recusada. | Não |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Defina como `true` quando a instância for servida pela Cloudflare. As faixas de endereços dela passam então a ser confiáveis, junto com `APP_TRUSTED_PROXIES`. Execute `php artisan cloudflare:reload` depois de alterar qualquer uma. | Não |
| `APP_PREVIOUS_KEYS` | Nenhum | Valores anteriores de `APP_KEY`, separados por vírgulas. | Não |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | Onde fica guardado o estado de `php artisan down`. | Não |
| `MONICA_INSTANCE` | O host de `APP_URL` | O nome que a instância informa em `/api/status`. | Não |
| `MONICA_VERSION` | A versão instalada | A versão que a instância informa em `/api/status`. Deixe sem definir. | Não |
| `MONICA_COMMIT` | O commit instalado | O commit que `monica:setup` compara para decidir se os dados de referência precisam ser semeados de novo. Deixe sem definir. | Não |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Onde ficam os termos de uso da sua instância. | Não |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Onde fica a política de privacidade da sua instância. | Não |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | O site público para o qual o cabeçalho deste guia aponta. | Não |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Se os mecanismos de busca podem listar as páginas que qualquer pessoa pode ler: este guia, a documentação para desenvolvedores e o mercado. Todas as outras páginas ficam de fora, seja qual for o valor. | Não |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Nenhum | Quantos dias as visitas a um link de compartilhamento são mantidas. Vazio mantém todas as visitas. | Não |
| `MONICA_SUPPORT_ENABLED` | `false` | Se as pessoas podem escrever aos administradores de dentro do Monica. | Não |
| `MONICA_CHANGELOG_ENABLED` | `false` | Se a instância exibe Novidades, com seus votos e comentários. | Sim |

## Banco de dados

| Configuração | Padrão | O que faz |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` ou `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` para SQLite, `laravel` nos demais | O caminho do arquivo SQLite, ou o nome do banco de dados. |
| `DB_HOST` | `127.0.0.1` | O host do servidor de banco de dados. |
| `DB_PORT` | `3306`, ou `5432` para PostgreSQL | A porta do servidor de banco de dados. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, vazio | A conta com a qual o Monica se conecta. |
| `DB_URL` | Nenhum | A conexão inteira como um único endereço, no lugar das configurações acima. |
| `DB_SOCKET` | Nenhum | Um socket Unix, para MySQL e MariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` e `utf8mb4_unicode_ci` para MySQL e MariaDB, `utf8` para PostgreSQL | O conjunto de caracteres e a collation da conexão. |
| `MYSQL_ATTR_SSL_CA` | Nenhum | O arquivo da autoridade certificadora, para acessar MySQL ou MariaDB por TLS. |
| `DB_SSLMODE` | `prefer` | Como o PostgreSQL usa TLS. |
| `DB_FOREIGN_KEYS` | `true` | Se o SQLite impõe chaves estrangeiras. Mantenha ativado. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Quanto tempo a consulta por trás de uma lista inteligente pode rodar no MySQL, MariaDB ou PostgreSQL antes de ser abandonada. O SQLite não tem esse limite. |

Nenhuma delas pode ser alterada pelo espaço de administração.

## Sessões e cache

| Configuração | Padrão | O que faz |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Onde as sessões são guardadas: `database`, `file`, `redis` ou `memcached`. |
| `SESSION_LIFETIME` | `120` | Quantos minutos uma sessão dura sem atividade. |
| `SESSION_ENCRYPT` | `false` | Se o conteúdo de uma sessão é criptografado onde é guardado. |
| `SESSION_DOMAIN` | Nenhum | Necessária apenas para compartilhar o cookie de sessão com subdomínios. |
| `SESSION_SECURE_COOKIE` | Nenhum | Defina como `true` para enviar o cookie de sessão somente por HTTPS. |
| `SESSION_COOKIE` | O nome da aplicação seguido de `-session` | O nome do cookie de sessão. |
| `CACHE_STORE` | `database` | Onde o cache é guardado: `database`, `file`, `redis`, `memcached` ou `dynamodb`. |
| `CACHE_PREFIX` | Montado a partir de `APP_NAME` | Necessária apenas quando várias aplicações compartilham um mesmo cache. |
| `PENNANT_STORE` | `database` | Onde o estado dos sinalizadores é guardado. Deixe como está. |
| `REDIS_CLIENT` | `phpredis` | A extensão PHP com a qual o Monica acessa o Redis. Deixe como está. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | O servidor Redis, quando o cache, as sessões ou a fila usam Redis. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Nenhum | A conta com a qual o Monica se conecta ao Redis. |
| `REDIS_URL` | Nenhum | A conexão inteira com o Redis como um único endereço. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Nenhum | Como o cache do Redis armazena seus valores: `php`, `igbinary`, `msgpack` ou `json`, depois `lzf`, `zstd` ou `lz4`. A extensão PHP Redis precisa ser compilada com a que você escolher. Execute `php artisan cache:clear` depois de alterar qualquer uma delas. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | O servidor Memcached, quando o cache ou as sessões o usam. |

Nenhuma delas pode ser alterada pelo espaço de administração.

## Trabalho em segundo plano

| Configuração | Padrão | O que faz |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Onde o trabalho em segundo plano espera: `database`, `redis`, `sqs` ou `sync`. Com `sync`, nada espera: o trabalho é feito durante a requisição que o pediu, e nenhum worker da fila é necessário. `.env.example` e a imagem de contêiner publicada definem `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | O nome da fila por trás de cada uma das três prioridades com que o Monica envia seu trabalho. Altere um nome enquanto sua fila estiver vazia e depois reinicie os workers. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Onde o trabalho que falhou é registrado. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | O banco de dados principal, `jobs`, `default`, `90` | A fila `database`: sua conexão, sua tabela, sua fila padrão e quantos segundos passam antes de um trabalho que não terminou ser tentado de novo. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | O mesmo para a fila `redis`. |

Nenhuma delas pode ser alterada pelo espaço de administração.

## E-mail

| Configuração | Padrão | O que faz | Espaço de administração |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | O que transporta o e-mail: `smtp`, `resend`, `sendmail` ou `ses`. `log` não envia nada e escreve cada e-mail no log. | Sim |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | O servidor SMTP. | Sim |
| `MAIL_SCHEME` | Nenhum | O esquema da conexão SMTP, como `smtps`. | Sim |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Nenhum | A conta do servidor SMTP, fornecida pelo seu provedor de e-mail. | Sim |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, o valor de `APP_NAME` | O endereço e o nome de onde o e-mail é enviado. | Sim |
| `RESEND_API_KEY` | Nenhum | A chave da sua conta Resend, tirada do painel dela, quando `MAIL_MAILER` é `resend`. | Sim |
| `RESEND_WEBHOOK_SECRET` | Nenhum | O segredo de assinatura do webhook da Resend, tirado do painel dela. Sem ele, os relatórios de entrega que a Resend envia são ignorados. | Sim |
| `MAIL_URL` | Nenhum | A conexão SMTP inteira como um único endereço. | Não |
| `MAIL_EHLO_DOMAIN` | O host de `APP_URL` | O nome com que o Monica se apresenta ao servidor SMTP. | Não |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | O comando do mailer `sendmail`. | Não |
| `MAIL_LOG_CHANNEL` | Nenhum | O canal de log em que o mailer `log` escreve. | Não |

O mailer `ses` usa as configurações `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` e `AWS_DEFAULT_REGION`, listadas em Arquivos.

## Arquivos

| Configuração | Padrão | O que faz | Espaço de administração |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Onde os arquivos enviados são guardados: `local` para a pasta `storage/app/private` da instalação, `s3` para um bucket. | Não |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Nenhum | As credenciais do bucket, fornecidas pelo seu provedor de armazenamento. | Não |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Nenhum | O bucket e sua região. | Não |
| `AWS_ENDPOINT` | Nenhum | O endereço de um serviço de armazenamento compatível com S3 que não é o da Amazon. | Não |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Defina como `true` para serviços como o MinIO. | Não |
| `AWS_URL` | Nenhum | O endereço público do bucket, quando difere do endpoint. | Não |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | O maior envio individual. Mantenha abaixo de `upload_max_filesize` e `post_max_size` na configuração do PHP. | Sim |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Nenhum | O maior lado, em pixels, que uma foto JPEG, PNG ou WebP adicionada a um campo de imagem pode manter. Uma foto maior é reduzida e salva como WebP, sem os dados EXIF, e o original não é mantido. Vazio mantém todas as fotos como foram enviadas. | Não |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Quantos dias um arquivo para o qual nada aponta é mantido antes de ser removido. Mantenha em 30 ou mais, o número de dias que um registro excluído espera na lixeira. | Sim |

## Acesso

| Configuração | Padrão | O que faz | Espaço de administração |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Se alguém pode criar uma conta. Quem já tem uma não é afetado. | Sim |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Se um visitante pode deixar um endereço de e-mail para esperar por uma conta enquanto o registro está fechado. Um administrador o admite pela **Lista de espera** do espaço de administração. | Sim |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Se alguém pode entrar com um link enviado por e-mail. | Sim |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Por quanto tempo um link de acesso funciona. | Sim |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Por quanto tempo permanece conectado quem marca “continuar conectado”. | Sim |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Quantos segundos dura uma confirmação de identidade antes de uma alteração sensível pedi-la de novo. | Não |
| `TURNSTILE_ENABLED` | `false` | Se o Turnstile da Cloudflare mantém os robôs longe dos formulários públicos. | Não |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Nenhum | As chaves do seu widget Turnstile, fornecidas pelo painel da Cloudflare. | Não |
| `PASSKEYS_USER_HANDLE_SECRET` | O valor de `APP_KEY` | Um segredo de que as chaves de acesso dependem. Veja a chave de criptografia acima antes de alterar `APP_KEY`. | Não |

### Acesso por meio de um provedor externo

Um provedor é oferecido quando todas as suas configurações estão preenchidas. Crie o identificador do cliente e o segredo no console do próprio provedor e registre ali `/sso/{name}/callback` como endereço de retorno, sob o endereço da sua instância. Todas essas configurações podem ser alteradas pelo espaço de administração.

| Provedor | `{name}` | Configurações |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` e `ENTRA_TENANT` (padrão `common`, que aceita qualquer conta Microsoft) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` e `OKTA_AUTH_SERVER` para um servidor de autorização personalizado |
| Qualquer outro provedor OpenID Connect | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (o nome no botão), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, ou `APPLE_CLIENT_SECRET` no lugar da chave |

A Apple precisa do pacote `socialiteproviders/apple`, que a imagem de contêiner publicada não traz. Sem ele, a Apple não é oferecida.

Cada provedor também lê um endereço de retorno que raramente você precisa definir e que o espaço de administração não pode alterar: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Lembretes e notificações

| Configuração | Padrão | O que faz | Espaço de administração |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Com quanta antecedência as datas dos lembretes são preparadas. | Sim |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Quantas vezes uma notificação que foi recusada é tentada. | Sim |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Quantas falhas desativam um canal. | Sim |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Por quanto tempo uma notificação é mantida. | Sim |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Por quanto tempo funciona o código que comprova um número de telefone. | Não |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Quantas tentativas um código permite. | Não |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Quantas vezes um código é enviado. | Não |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Quanto tempo a pessoa espera antes de pedir o código de novo. | Não |
| `TELEGRAM_BOT_TOKEN` | Nenhum | O token do bot do Telegram da sua instância, fornecido pelo BotFather. | Sim |
| `TELEGRAM_BOT_URL` | Nenhum | O endereço público do bot, como `https://t.me/YourBot`. | Sim |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Nenhum | O segredo que comprova que uma chamada veio mesmo do Telegram. Gere-o com `openssl rand -hex 32`. | Sim |
| `VONAGE_KEY`, `VONAGE_SECRET` | Nenhum | As credenciais da sua conta Vonage, para mensagens de texto. Quem opera a instância paga pelo que é enviado. | Sim |
| `VONAGE_SMS_FROM` | Nenhum | O remetente que o destinatário vê. Alguns países recusam qualquer coisa que não seja um número real. | Sim |

O Telegram precisa do pacote `laravel-notification-channels/telegram`, e as mensagens de texto precisam de `laravel/vonage-notification-channel`. A imagem de contêiner publicada não traz nenhum dos dois. Sem o seu pacote, um canal aparece na lista e informa que não está disponível.

## API, assistentes e celulares

| Configuração | Padrão | O que faz | Espaço de administração |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Quantos itens uma página de uma lista da API contém quando quem chama não pede nada. | Sim |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | A maior página que quem chama pode pedir. | Sim |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | Os mesmos dois números para a lista de resumos de contatos. | Não |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Quantos dias a atividade das integrações é mantida: cada requisição feita por chaves de API, aplicativos conectados e assistentes de IA. A mais antiga, `MONICA_MCP_CALL_RETENTION_IN_DAYS`, ainda é lida quando esta não está definida. | Não |
| `LARAVELSABRE_ENABLED` | `true` | Se celulares e outros aplicativos podem sincronizar por CardDAV e CalDAV. | Não |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Nenhum | A versão mais antiga de cada aplicativo móvel que a instância aceita, como `1.2.0`. Vazio aceita todas as versões. | Não |

As chaves que assinam os tokens dos assistentes conectados são dois arquivos, `storage/oauth-private.key` e `storage/oauth-public.key`. `php artisan monica:setup` os cria quando faltam. Para fornecê-las pelo ambiente, defina `PASSPORT_PRIVATE_KEY` e `PASSPORT_PUBLIC_KEY`.

## Busca

| Configuração | Padrão | O que faz |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | O mecanismo de busca: `database`, `meilisearch`, `typesense`, `algolia`, ou `null` para desativar a busca. `database` não precisa de mais nada e não tolera erros de digitação. |
| `SCOUT_PREFIX` | Nenhum | Um prefixo para os nomes dos índices, quando várias instâncias compartilham um mesmo mecanismo. |
| `SCOUT_QUEUE` | `true` | Se os registros são indexados em segundo plano. |
| `SCOUT_QUEUE_CONNECTION` | O valor de `QUEUE_CONNECTION` | A conexão de fila que a indexação usa. |
| `FULL_TEXT_INDEX` | `true` | Se o mecanismo `database` usa os índices de texto completo do MySQL, do MariaDB e do PostgreSQL. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, nenhuma | O servidor Meilisearch e sua chave. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, um valor provisório | O servidor Typesense e sua chave. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Nenhum | Os identificadores da sua aplicação Algolia. |

Depois de escolher um mecanismo, execute `php artisan monica:rebuild-search-index`. Meilisearch, Typesense e Algolia precisam, cada um, de um pacote cliente, e a imagem de contêiner publicada não traz nenhum deles. Nenhuma dessas configurações pode ser alterada pelo espaço de administração.

## Logs e relatórios de erro

| Configuração | Padrão | O que faz |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Para onde vão os logs: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` ou `null`. A imagem de contêiner publicada define `stderr`. |
| `LOG_STACK` | `single` | Os canais em que o canal `stack` escreve, separados por vírgulas. |
| `LOG_LEVEL` | `debug` | A mensagem menos grave que é mantida. `warning` ou `error` mantém os arquivos pequenos. |
| `LOG_DAILY_DAYS` | `14` | Quantos dias o canal `daily` mantém. |
| `SENTRY_LARAVEL_DSN` | Nenhum | O endereço do seu projeto no Sentry. Os erros são enviados para lá assim que ele é definido. `SENTRY_DSN` é lido quando este está vazio. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Nenhum | O ambiente e a versão que um relatório de erro carrega. |
| `SENTRY_SAMPLE_RATE` | `1.0` | A parcela dos erros que é enviada. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Nenhum | A parcela das requisições que é rastreada e perfilada. Nada é rastreado enquanto estiverem vazias. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, nenhum | Se o Laravel Nightwatch monitora a instância, e o token da sua conta Nightwatch. Enquanto estiver ativado, execute `php artisan nightwatch:agent` ao lado da aplicação. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | A parcela das requisições que o Nightwatch rastreia. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Se o que um formulário carregava é guardado em um rastro. Deixe desativado: um formulário enviado ao Monica é a agenda de contatos de alguém. |

Nenhuma delas pode ser alterada pelo espaço de administração.

## Configurações apenas para monicahq.com

Essas configurações definem o que o monicahq.com vende. Uma instância própria ignora os limites e não oferece nada à venda, então deixe-as sem definir.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

Os quatro limites e `CASHIER_CURRENCY` aparecem na tela **Configurações da instância** do espaço de administração.

## Configurações apenas para desenvolvimento

Essas existem para quem trabalha no próprio Monica. Deixe-as sem definir em uma instância que as pessoas usam.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

O Laravel Telescope é uma ferramenta de depuração, desativada por padrão: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Configurações que você pode deixar como estão

O Monica lê estas também. Cada uma ajusta um serviço citado acima, ou liga uma parte do framework, e seu valor padrão serve a uma instância. Elas estão listadas para que todo nome que o Monica lê conste nesta página. Os arquivos em `config/` no repositório dizem o que cada uma faz.

- **Autenticação.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Sessões.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Cache.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Outros serviços de e-mail**, que precisam de um pacote que o Monica não instala. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Outras filas.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, que o Monica não suporta. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, para a imagem `main-octane-frankenphp`. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **Apps MCP.** `OPENAI_APPS_CHALLENGE_TOKEN`, o token que a OpenAI dá para verificar o domínio do servidor MCP. Deixe vazio, a menos que você publique um app.
- **Logs.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Busca.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Mensagens de texto.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
