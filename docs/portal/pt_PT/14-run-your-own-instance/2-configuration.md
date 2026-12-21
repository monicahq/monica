---
id: hosting.configuration
title: Referência de configuração
description: Consulte todas as definições que uma instância lê do seu ambiente, com o valor por omissão, o que fazem e se o espaço de administração as pode alterar.
slug: referencia-de-configuracao
section: gerir-a-sua-propria-instancia
last_updated: 2026-12-20
---

# Referência de configuração

Todas as definições que o Monica lê do seu ambiente: o que fazem, o valor por omissão e se um administrador as pode alterar a partir do espaço de administração. As definições sem as quais uma instância não arranca vêm primeiro.

*Para quem gere uma instância alojada por si.*

## Como uma definição chega ao Monica

O Monica lê as suas definições de variáveis de ambiente. Num servidor, escreve-as num ficheiro chamado `.env`, na raiz da instalação, a partir de uma cópia de `.env.example`. Num contentor, passa-as ao contentor.

O Monica compila a sua configuração quando é preparado para produção. Depois de alterar um valor num servidor, volte a executar `php artisan monica:setup --build` e reinicie os workers da fila, que leem as suas definições uma só vez, quando arrancam.

### O espaço de administração tem prioridade

Algumas definições também podem ser alteradas a partir do espaço de administração, no ecrã **Definições da instância**. A coluna **Espaço de administração** de cada tabela indica quais. Para essas:

- Um valor guardado a partir do espaço de administração prevalece sobre o valor do ambiente.
- Repor a definição no espaço de administração remove o valor guardado, e volta a aplicar-se o valor do ambiente.
- Uma alteração chega à aplicação web de imediato e a um worker da fila no espaço de um minuto.

@doc(admin.configuration) explica o ecrã.

## Definições de que toda a instância precisa

| Definição | Valor por omissão | O que faz |
| --- | --- | --- |
| `APP_KEY` | Nenhum. **Obrigatória** | A chave de cifragem da instância. Veja abaixo. |
| `APP_URL` | `http://localhost`. **Obrigatória** | O endereço público da instância, como `https://monica.example.com`. O Monica constrói os seus links a partir dele, e as chaves de acesso ficam associadas ao seu anfitrião. |
| `APP_ENV` | `production` | `production` para uma instância que as pessoas usam. Fora de `local` e `testing`, o Monica escreve todos os links com `https`, pelo que a instância tem de ser servida por HTTPS. |
| `MONICA_SELF_HOSTED` | `false`. **Obrigatória** | Defina-a como `true`. As contas deixam então de ter limite de cofres, contactos ou armazenamento, nada é posto à venda e os assistentes de IA não têm limite de pedidos. É mostrada no espaço de administração e não pode ser alterada aí. |
| `DB_CONNECTION` | `sqlite` | A base de dados onde ficam os dados: `sqlite`, `mysql`, `mariadb` ou `pgsql`. Veja Base de dados abaixo. |
| `APP_TRUSTED_PROXIES` | Nenhum | **Obrigatória atrás de um proxy inverso.** Os endereços ou intervalos dos proxies à frente da instância, separados por vírgulas, ou `*` para acreditar em qualquer um que se ligue. Sem ela, o Monica toma o proxy pelo visitante e ignora o que o proxy diz sobre o pedido. |

### A chave de cifragem

`APP_KEY` cifra o que o Monica guarda cifrado na sua base de dados, a começar por todas as definições guardadas a partir do espaço de administração, e assina os links que envia por e-mail.

Gere uma com qualquer um dos comandos e mantenha o prefixo `base64:`:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Dê a mesma chave a todos os processos da instância: a aplicação web, o worker da fila e o agendador.

:::warning
Guarde uma cópia de `APP_KEY` fora do servidor. Se a perder, ou se a substituir sem manter a antiga como descrito abaixo, as definições guardadas a partir do espaço de administração e tudo o resto que o Monica cifrou deixam de poder ser lidos, e nenhuma cópia de segurança da base de dados os recupera.
:::

Para mudar a chave, coloque a nova em `APP_KEY` e a antiga em `APP_PREVIOUS_KEYS`. O Monica cifra com a nova chave e continua a conseguir ler o que a antiga cifrou. `APP_PREVIOUS_KEYS` aceita várias chaves separadas por vírgulas.

As chaves de acesso dependem de `PASSKEYS_USER_HANDLE_SECRET`, que assume o valor de `APP_KEY` se não a definir. Antes de mudar `APP_KEY`, defina `PASSKEYS_USER_HANDLE_SECRET` com a chave antiga, para que as chaves de acesso que as pessoas já registaram mantenham o segredo com que foram criadas.

## A aplicação

| Definição | Valor por omissão | O que faz | Espaço de administração |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | O nome mostrado nos títulos das páginas e nos e-mails. | Não |
| `APP_DEBUG` | `false` | Mostra o detalhe de um erro no ecrã. Mantenha-a em `false` numa instância que as pessoas usam, porque esse detalhe inclui partes da sua configuração. | Não |
| `APP_LOCALE` | `en` | O idioma usado quando nada indica qual o idioma que o leitor quer. | Não |
| `APP_FALLBACK_LOCALE` | `en` | O idioma usado para uma frase que não tem tradução. | Não |
| `APP_TRUSTED_HOSTS` | Nenhum | Expressões regulares, separadas por vírgulas, que indicam os anfitriões em que a instância responde além do anfitrião de `APP_URL` e dos seus subdomínios. Depois de definida, um pedido para qualquer outro anfitrião é recusado. | Não |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Defina-a como `true` quando a instância é servida através da Cloudflare. Os seus intervalos de endereços passam então a ser de confiança, a par de `APP_TRUSTED_PROXIES`. Execute `php artisan cloudflare:reload` depois de alterar qualquer uma. | Não |
| `APP_PREVIOUS_KEYS` | Nenhum | Valores anteriores de `APP_KEY`, separados por vírgulas. | Não |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | Onde fica guardado o estado de `php artisan down`. | Não |
| `MONICA_INSTANCE` | O anfitrião de `APP_URL` | O nome que a instância indica em `/api/status`. | Não |
| `MONICA_VERSION` | A versão instalada | A versão que a instância indica em `/api/status`. Deixe-a por definir. | Não |
| `MONICA_COMMIT` | O commit instalado | O commit que `monica:setup` compara para decidir se os dados de referência têm de ser carregados outra vez. Deixe-o por definir. | Não |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Onde estão os termos de utilização da sua instância. | Não |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Onde está a política de privacidade da sua instância. | Não |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | O site público para o qual aponta o cabeçalho deste guia. | Não |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Se os motores de pesquisa podem listar as páginas que qualquer pessoa pode ler: este guia, a documentação para programadores e o mercado. Todas as outras páginas ficam de fora, seja qual for o valor. | Não |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Nenhum | Quantos dias se guardam as visitas de um link de partilha. Vazio guarda todas as visitas. | Não |
| `MONICA_SUPPORT_ENABLED` | `false` | Se as pessoas podem escrever aos administradores a partir do Monica. | Não |
| `MONICA_CHANGELOG_ENABLED` | `false` | Se a instância mostra as Novidades, com os votos e os comentários. | Sim |

## Base de dados

| Definição | Valor por omissão | O que faz |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` ou `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` para SQLite, `laravel` nos outros casos | O caminho do ficheiro SQLite ou o nome da base de dados. |
| `DB_HOST` | `127.0.0.1` | O anfitrião do servidor da base de dados. |
| `DB_PORT` | `3306`, ou `5432` para PostgreSQL | A porta do servidor da base de dados. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, vazio | A conta com que o Monica se liga. |
| `DB_URL` | Nenhum | Toda a ligação num só endereço, no lugar das definições acima. |
| `DB_SOCKET` | Nenhum | Um socket Unix, para MySQL e MariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` e `utf8mb4_unicode_ci` para MySQL e MariaDB, `utf8` para PostgreSQL | O conjunto de caracteres e a collation da ligação. |
| `MYSQL_ATTR_SSL_CA` | Nenhum | O ficheiro da autoridade de certificação, para chegar ao MySQL ou ao MariaDB por TLS. |
| `DB_SSLMODE` | `prefer` | Como o PostgreSQL usa TLS. |
| `DB_FOREIGN_KEYS` | `true` | Se o SQLite impõe chaves estrangeiras. Deixe-a ativa. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Quanto tempo a consulta por trás de uma lista inteligente pode correr no MySQL, MariaDB ou PostgreSQL antes de ser abandonada. O SQLite não tem esse limite. |

Nenhuma destas definições pode ser alterada a partir do espaço de administração.

## Sessões e cache

| Definição | Valor por omissão | O que faz |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Onde as sessões são guardadas: `database`, `file`, `redis` ou `memcached`. |
| `SESSION_LIFETIME` | `120` | Quantos minutos dura uma sessão sem atividade. |
| `SESSION_ENCRYPT` | `false` | Se o conteúdo de uma sessão é cifrado no local onde é guardado. |
| `SESSION_DOMAIN` | Nenhum | Só é necessária para partilhar o cookie de sessão com subdomínios. |
| `SESSION_SECURE_COOKIE` | Nenhum | Defina-a como `true` para enviar o cookie de sessão apenas por HTTPS. |
| `SESSION_COOKIE` | O nome da aplicação seguido de `-session` | O nome do cookie de sessão. |
| `CACHE_STORE` | `database` | Onde a cache é guardada: `database`, `file`, `redis`, `memcached` ou `dynamodb`. |
| `CACHE_PREFIX` | Construído a partir de `APP_NAME` | Só é necessária quando várias aplicações partilham a mesma cache. |
| `PENNANT_STORE` | `database` | Onde fica guardado o estado dos sinalizadores. Deixe-a como está. |
| `REDIS_CLIENT` | `phpredis` | A extensão PHP com que o Monica chega ao Redis. Deixe-a como está. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | O servidor Redis, quando a cache, as sessões ou a fila usam Redis. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Nenhum | A conta com que o Monica se liga ao Redis. |
| `REDIS_URL` | Nenhum | Toda a ligação ao Redis num só endereço. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Nenhum | Como a cache do Redis guarda os seus valores: `php`, `igbinary`, `msgpack` ou `json`, depois `lzf`, `zstd` ou `lz4`. A extensão PHP Redis tem de estar compilada com a que escolher. Execute `php artisan cache:clear` depois de alterar qualquer uma delas. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | O servidor Memcached, quando a cache ou as sessões o usam. |

Nenhuma destas definições pode ser alterada a partir do espaço de administração.

## Trabalho em segundo plano

| Definição | Valor por omissão | O que faz |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Onde o trabalho em segundo plano espera: `database`, `redis`, `sqs` ou `sync`. Com `sync`, nada espera: o trabalho é feito durante o pedido que o solicitou, e não é preciso nenhum worker da fila. `.env.example` e a imagem de contentor publicada definem ambos `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | O nome da fila por trás de cada uma das três prioridades com que o Monica envia o seu trabalho. Mude um nome enquanto a respetiva fila estiver vazia e reinicie depois os workers. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Onde fica registado o trabalho que falhou. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | A base de dados principal, `jobs`, `default`, `90` | A fila `database`: a sua ligação, a sua tabela, a sua fila por omissão e quantos segundos passam até o trabalho que não terminou ser tentado de novo. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | O mesmo para a fila `redis`. |

Nenhuma destas definições pode ser alterada a partir do espaço de administração.

## E-mail

| Definição | Valor por omissão | O que faz | Espaço de administração |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | O que transporta o e-mail: `smtp`, `resend`, `sendmail` ou `ses`. `log` não envia nada e escreve cada e-mail no registo. | Sim |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | O servidor SMTP. | Sim |
| `MAIL_SCHEME` | Nenhum | O esquema da ligação SMTP, como `smtps`. | Sim |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Nenhum | A conta do servidor SMTP, fornecida pelo seu fornecedor de e-mail. | Sim |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, o valor de `APP_NAME` | O endereço e o nome a partir dos quais o e-mail é enviado. | Sim |
| `RESEND_API_KEY` | Nenhum | A chave da sua conta Resend, obtida no respetivo painel, quando `MAIL_MAILER` é `resend`. | Sim |
| `RESEND_WEBHOOK_SECRET` | Nenhum | O segredo de assinatura do webhook do Resend, obtido no respetivo painel. Sem ele, os relatórios de entrega que o Resend envia são ignorados. | Sim |
| `MAIL_URL` | Nenhum | Toda a ligação SMTP num só endereço. | Não |
| `MAIL_EHLO_DOMAIN` | O anfitrião de `APP_URL` | O nome com que o Monica se apresenta ao servidor SMTP. | Não |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | O comando do transporte `sendmail`. | Não |
| `MAIL_LOG_CHANNEL` | Nenhum | O canal de registo em que o transporte `log` escreve. | Não |

O transporte `ses` usa as definições `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` e `AWS_DEFAULT_REGION` listadas em Ficheiros.

## Ficheiros

| Definição | Valor por omissão | O que faz | Espaço de administração |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Onde os ficheiros carregados são guardados: `local` para a pasta `storage/app/private` da instalação, `s3` para um bucket. | Não |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Nenhum | As credenciais do bucket, fornecidas pelo seu fornecedor de armazenamento. | Não |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Nenhum | O bucket e a sua região. | Não |
| `AWS_ENDPOINT` | Nenhum | O endereço de um serviço de armazenamento compatível com S3 que não seja o da Amazon. | Não |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Defina-a como `true` para serviços como o MinIO. | Não |
| `AWS_URL` | Nenhum | O endereço público do bucket, quando difere do endpoint. | Não |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | O maior carregamento individual. Mantenha-o abaixo de `upload_max_filesize` e `post_max_size` na configuração do PHP. | Sim |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Nenhum | O maior lado, em píxeis, que uma fotografia JPEG, PNG ou WebP adicionada a um campo de imagem pode manter. Uma fotografia maior é reduzida e guardada como WebP, sem os dados EXIF, e o original não é guardado. Vazio guarda todas as fotografias tal como foram carregadas. | Não |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Quantos dias se guarda um ficheiro para o qual nada aponta antes de ser removido. Mantenha-o em 30 ou mais, o número de dias que um registo eliminado espera na Reciclagem. | Sim |

## Início de sessão

| Definição | Valor por omissão | O que faz | Espaço de administração |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Se alguém pode criar uma conta. As pessoas que já têm uma não são afetadas. | Sim |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Se um visitante pode deixar um endereço de e-mail para aguardar por uma conta enquanto o registo está fechado. Um administrador admite-o a partir da **Lista de espera** do espaço de administração. | Sim |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Se alguém pode iniciar sessão com um link enviado por e-mail. | Sim |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Durante quanto tempo funciona um link de início de sessão. | Sim |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Durante quanto tempo fica com sessão iniciada quem assinala «Manter a sessão iniciada». | Sim |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Quantos segundos dura uma confirmação de identidade antes de uma alteração sensível voltar a pedi-la. | Não |
| `TURNSTILE_ENABLED` | `false` | Se o Cloudflare Turnstile mantém os robôs afastados dos formulários públicos. | Não |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Nenhum | As chaves do seu widget Turnstile, obtidas no painel da Cloudflare. | Não |
| `PASSKEYS_USER_HANDLE_SECRET` | O valor de `APP_KEY` | Um segredo de que as chaves de acesso dependem. Veja a chave de cifragem acima antes de mudar `APP_KEY`. | Não |

### Iniciar sessão através de um fornecedor externo

Um fornecedor é oferecido quando todas as suas definições estão preenchidas. Crie o identificador do cliente e o segredo na consola do próprio fornecedor e registe aí `/sso/{name}/callback` como endereço de regresso, a seguir ao endereço da sua instância. Todas estas definições podem ser alteradas a partir do espaço de administração.

| Fornecedor | `{name}` | Definições |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` e `ENTRA_TENANT` (por omissão `common`, que aceita qualquer conta Microsoft) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` e `OKTA_AUTH_SERVER` para um servidor de autorização personalizado |
| Qualquer outro fornecedor OpenID Connect | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (o nome no botão), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, ou `APPLE_CLIENT_SECRET` no lugar da chave |

A Apple precisa do pacote `socialiteproviders/apple`, que a imagem de contentor publicada não inclui. Sem ele, a Apple não é oferecida.

Cada fornecedor lê também um endereço de regresso que raramente precisa de definir e que o espaço de administração não pode alterar: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Lembretes e notificações

| Definição | Valor por omissão | O que faz | Espaço de administração |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Com quanta antecedência são preparadas as datas dos lembretes. | Sim |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Quantas vezes se tenta uma notificação que foi recusada. | Sim |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Quantas falhas desligam um canal. | Sim |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Durante quanto tempo se guarda uma notificação. | Sim |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Durante quanto tempo funciona o código que prova um número de telemóvel. | Não |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Quantas tentativas um código permite. | Não |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Quantas vezes um código é enviado. | Não |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Quanto tempo alguém espera antes de pedir o código de novo. | Não |
| `TELEGRAM_BOT_TOKEN` | Nenhum | O token do bot do Telegram da sua instância, obtido no BotFather. | Sim |
| `TELEGRAM_BOT_URL` | Nenhum | O endereço público do bot, como `https://t.me/YourBot`. | Sim |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Nenhum | O segredo que prova que uma chamada veio mesmo do Telegram. Gere-o com `openssl rand -hex 32`. | Sim |
| `VONAGE_KEY`, `VONAGE_SECRET` | Nenhum | As credenciais da sua conta Vonage, para mensagens de texto. Quem gere a instância paga o que for enviado. | Sim |
| `VONAGE_SMS_FROM` | Nenhum | O remetente que o destinatário vê. Alguns países recusam tudo o que não seja um número real. | Sim |

O Telegram precisa do pacote `laravel-notification-channels/telegram` e as mensagens de texto precisam de `laravel/vonage-notification-channel`. A imagem de contentor publicada não inclui nenhum dos dois. Sem o respetivo pacote, um canal aparece na lista e indica que está indisponível.

## API, assistentes e telemóveis

| Definição | Valor por omissão | O que faz | Espaço de administração |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Quantos itens tem uma página de uma lista da API quando quem chama não pede nada. | Sim |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | A maior página que quem chama pode pedir. | Sim |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | Os mesmos dois números para a lista de resumos de contactos. | Não |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Quantos dias se guarda a atividade das integrações: todos os pedidos feitos por chaves API, aplicações ligadas e assistentes de IA. A mais antiga `MONICA_MCP_CALL_RETENTION_IN_DAYS` continua a ser lida quando esta não está definida. | Não |
| `LARAVELSABRE_ENABLED` | `true` | Se os telemóveis e outras aplicações podem sincronizar por CardDAV e CalDAV. | Não |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Nenhum | A versão mais antiga de cada aplicação móvel que a instância aceita, como `1.2.0`. Vazio aceita todas as versões. | Não |

As chaves que assinam os tokens dos assistentes ligados são dois ficheiros, `storage/oauth-private.key` e `storage/oauth-public.key`. `php artisan monica:setup` cria-os quando faltam. Para os fornecer através do ambiente, defina `PASSPORT_PRIVATE_KEY` e `PASSPORT_PUBLIC_KEY`.

## Pesquisa

| Definição | Valor por omissão | O que faz |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | O motor de pesquisa: `database`, `meilisearch`, `typesense`, `algolia`, ou `null` para desligar a pesquisa. `database` não precisa de mais nada e não tolera erros de escrita. |
| `SCOUT_PREFIX` | Nenhum | Um prefixo para os nomes dos índices, quando várias instâncias partilham o mesmo motor. |
| `SCOUT_QUEUE` | `true` | Se os registos são indexados em segundo plano. |
| `SCOUT_QUEUE_CONNECTION` | O valor de `QUEUE_CONNECTION` | A ligação da fila que a indexação usa. |
| `FULL_TEXT_INDEX` | `true` | Se o motor `database` usa os índices de texto integral do MySQL, do MariaDB e do PostgreSQL. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, nenhuma | O servidor Meilisearch e a sua chave. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, um valor provisório | O servidor Typesense e a sua chave. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Nenhum | Os identificadores da sua aplicação Algolia. |

Depois de escolher um motor, execute `php artisan monica:rebuild-search-index`. O Meilisearch, o Typesense e o Algolia precisam cada um de um pacote cliente, e a imagem de contentor publicada não inclui nenhum deles. Nenhuma destas definições pode ser alterada a partir do espaço de administração.

## Registos e relatórios de erros

| Definição | Valor por omissão | O que faz |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Para onde vão os registos: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` ou `null`. A imagem de contentor publicada define `stderr`. |
| `LOG_STACK` | `single` | Os canais em que o canal `stack` escreve, separados por vírgulas. |
| `LOG_LEVEL` | `debug` | A mensagem menos grave que é guardada. `warning` ou `error` mantém os ficheiros pequenos. |
| `LOG_DAILY_DAYS` | `14` | Quantos dias o canal `daily` guarda. |
| `SENTRY_LARAVEL_DSN` | Nenhum | O endereço do seu projeto Sentry. Os erros são enviados para lá quando está definido. `SENTRY_DSN` é lido quando este está vazio. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Nenhum | O ambiente e a versão que um relatório de erro inclui. |
| `SENTRY_SAMPLE_RATE` | `1.0` | A parte dos erros que é enviada. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Nenhum | A parte dos pedidos que é rastreada e perfilada. Nada é rastreado enquanto estiverem vazias. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, nenhum | Se o Laravel Nightwatch vigia a instância, e o token da sua conta Nightwatch. Enquanto estiver ativo, execute `php artisan nightwatch:agent` junto da aplicação. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | A parte dos pedidos que o Nightwatch rastreia. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Se o que um formulário continha é guardado num rastreio. Deixe-a desligada: um formulário enviado ao Monica é a agenda de contactos de alguém. |

Nenhuma destas definições pode ser alterada a partir do espaço de administração.

## Definições só para o monicahq.com

Estas definições moldam o que o monicahq.com vende. Uma instância alojada por si ignora os limites e não oferece nada à venda, por isso deixe-as por definir.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

Os quatro limites e `CASHIER_CURRENCY` aparecem no ecrã **Definições da instância** do espaço de administração.

## Definições só para desenvolvimento

Existem para quem trabalha no próprio Monica. Deixe-as por definir numa instância que as pessoas usam.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

O Laravel Telescope é uma ferramenta de depuração, desligada por omissão: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Definições que pode deixar em paz

O Monica lê também estas. Cada uma ajusta um serviço indicado acima ou liga uma parte da framework, e o valor por omissão serve uma instância. Estão listadas para que todos os nomes que o Monica lê estejam nesta página. Os ficheiros em `config/`, no repositório, dizem o que cada uma faz.

- **Autenticação.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Sessões.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Cache.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Outros serviços de e-mail**, que precisam de um pacote que o Monica não instala. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Outras filas.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, que o Monica não suporta. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, para a imagem `main-octane-frankenphp`. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **Aplicações MCP.** `OPENAI_APPS_CHALLENGE_TOKEN`, o token que a OpenAI fornece para verificar o domínio do servidor MCP. Deixe-o vazio, a menos que publique uma aplicação.
- **Registos.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Pesquisa.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Mensagens de texto.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
