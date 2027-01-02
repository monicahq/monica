---
id: hosting.install
title: Instale o Monica
description: Instale uma instância do Monica com Docker Compose a partir da imagem publicada, ou a partir do código-fonte em um servidor que você mesmo gerencia, e depois crie a primeira conta.
slug: instale-o-monica
section: execute-sua-propria-instancia
last_updated: 2026-12-27
---

# Instale o Monica

Esta página leva você de um servidor vazio a uma instância na qual é possível entrar. Ela mostra três caminhos: com Docker Compose, a partir da imagem que o projeto publica; a partir do código-fonte, em um servidor que você mesmo configura; ou por meio de um provedor de hospedagem.

*Para quem opera uma instância própria.*

## Escolha como instalar

Todos os caminhos dão o mesmo Monica. O que muda é aquilo de que você precisa cuidar.

- **Docker Compose.** A imagem traz o PHP, o servidor web e o próprio Monica. Você escreve dois arquivos e inicia quatro contêineres. Escolha-o se o Docker já roda no seu servidor ou se prefere não instalar o PHP você mesmo.
- **A partir do código-fonte.** Você instala o PHP, um servidor web e um banco de dados, depois baixa o código e o compila. Escolha-o se você já executa aplicações PHP no servidor e quer o Monica ao lado delas.
- **Por um provedor de hospedagem.** Alguns provedores oferecem uma implantação pronta do Monica. Você não escreve os arquivos, mas quem mantém essa configuração é o provedor, não a equipe do Monica. Provedores que oferecem uma:
  - A [Weeny Cloud](https://weeny.cloud/deploy/monica) executa a versão com Docker Compose, com seu banco de dados, seu worker da fila e seu agendador, e dá a você um endereço HTTPS privado.
  - A [Pethost](https://pethost.dev/templates/monica/) executa o Monica com PostgreSQL, um worker da fila e um agendador. Ela cria sua conta de administrador antes de a instância iniciar e mantém o registro público fechado.

## Antes de começar

Seja qual for o caminho escolhido, você precisa de três coisas.

- **Um endereço servido por HTTPS.** O Monica escreve todos os seus links com `https`, e as chaves de acesso só funcionam em um endereço seguro. Esta página usa `https://monica.example.com`. Use o seu próprio endereço em todo lugar em que o vir.
- **Algo que responda HTTPS nesse endereço.** Com Docker Compose, é um proxy reverso na frente do contêiner. A partir do código-fonte, é o seu servidor web, com um certificado.
- **Uma chave de criptografia.** O Monica criptografa com ela parte do que guarda. Gere uma agora e guarde-a:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Guarde uma cópia da chave fora do servidor. Se você a perder, o que o Monica criptografou deixa de poder ser lido, e nenhum backup do banco de dados o recupera. @doc(hosting.configuration) diz o que a chave protege.
:::

## Instale com Docker Compose

Você precisa do Docker com o plugin Compose no servidor. O projeto publica sua imagem no registro de contêineres do GitHub, como `ghcr.io/monicahq/monica`. Esta página usa a tag `main-apache`, que contém a versão atual do Monica com o servidor web Apache.

A instância é feita de quatro contêineres, todos descritos em um único arquivo:

- `app` responde ao navegador. Ao iniciar, ele também atualiza o banco de dados.
- `queue` faz o trabalho em segundo plano, como enviar um e-mail.
- `cron` inicia o trabalho que roda em horários definidos, como os lembretes.
- `database` é um servidor MySQL.

Os três primeiros executam a mesma imagem e precisam receber as mesmas configurações, a chave acima de tudo. Os arquivos abaixo cuidam disso.

::::steps
:::step title="Crie uma pasta"
Crie uma pasta para a instância no servidor e trabalhe a partir dela.

```
mkdir monica
cd monica
```
:::

:::step title="Escreva as configurações"
Nessa pasta, crie um arquivo chamado `.env`. Coloque nele a sua chave, o seu endereço e a senha do seu banco de dados. Escolha uma senha longa, feita de letras e dígitos.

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

:::step title="Escreva o arquivo Compose"
Ao lado dele, crie um arquivo chamado `compose.yaml`.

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

:::step title="Inicie a instância"
Inicie os contêineres e depois acompanhe o primeiro preparar o banco de dados.

```
docker compose up -d
docker compose logs -f app
```

A primeira inicialização leva um ou dois minutos. Quando o log mostrar que o Apache iniciou, pressione Ctrl+C para sair do log. Os contêineres continuam em execução.
:::

:::step title="Coloque o HTTPS na frente dela"
O contêiner `app` escuta na porta 8080 do servidor, apenas para o próprio servidor. Aponte o seu proxy reverso para ela. Com o Caddy, que obtém o certificado sozinho, toda a configuração é:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Abra `https://monica.example.com`. Você deve ver a tela de entrada do Monica.

### O que os dois arquivos decidem

- **`MONICA_SELF_HOSTED=true`** remove os limites de cofres, contatos e armazenamento. Sem ela, os limites do plano gratuito do monicahq.com valem para todas as contas.
- **`APP_TRUSTED_PROXIES=*`** diz ao Monica para acreditar no que o proxy reverso informa sobre cada requisição. Isso é seguro aqui porque a porta está aberta apenas para o servidor, então só o seu proxy alcança o contêiner. Se você abrir a porta mais amplamente, informe o endereço do seu proxy.
- **`QUEUE_CONNECTION=database`** entrega o trabalho em segundo plano ao contêiner `queue`. Só com a imagem, esse trabalho seria feito enquanto as pessoas esperam na tela.
- **O volume `storage`** guarda os arquivos que as pessoas anexam e as chaves que o Monica gera para si. O volume `database` guarda todo o resto. Remover qualquer um deles destrói dados.

:::warning
`docker compose down` mantém seus dados. `docker compose down --volumes` apaga os dois volumes e, com eles, todas as contas da instância.
:::

Quando você alterar uma configuração em `.env`, execute `docker compose up -d` de novo. O Compose recria os contêineres com os novos valores.

Para executar um comando do Monica, como o que nomeia um administrador, execute-o no contêiner `app`:

```
docker compose exec app php artisan monica:list-flags
```

### Se o Monica não conseguir escrever no armazenamento

O Monica roda como o usuário `www-data` dentro do contêiner. As imagens publicadas antes de 16 de dezembro de 2026 usavam outro usuário, e os arquivos do volume `storage` ainda pertencem a ele. Depois de atualizar a partir de uma dessas imagens, o contêiner `app` reinicia sem parar, e o log dele diz que o Monica não consegue escrever no armazenamento.

Passe os arquivos para o novo usuário e inicie o Monica de novo:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

Isso muda o dono dos arquivos, não o conteúdo deles. Faça o mesmo depois de restaurar um backup do volume feito com uma imagem anterior.

### Mantenha o Monica carregado com o FrankenPHP

A imagem `main-apache` inicia o Monica de novo a cada requisição. O projeto também publica a `main-octane-frankenphp`, que inicia o Monica uma vez, o mantém na memória e responde a cada requisição a partir daí. Escolha-a se quiser poupar o servidor desse trabalho repetido. Fique com a `main-apache` se não tiver motivo para mudar: as duas executam o mesmo Monica.

Esta imagem responde apenas ao navegador. Os contêineres `queue` e `cron` continuam com a imagem `main-apache`. No `compose.yaml`, dê a nova imagem ao `app` e informe a anterior nos outros dois:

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

Altere somente as linhas `image` e deixe o resto do arquivo como está. Depois execute `docker compose up -d`. Seus dados continuam onde estão, e você pode voltar restaurando as linhas anteriores.

## Instale a partir do código-fonte

### O que o servidor precisa ter

| Software | Versão | Para que serve |
| --- | --- | --- |
| PHP | 8.4 ou posterior, com PHP-FPM | Executa o Monica |
| Composer | 2 | Instala os pacotes PHP |
| Bun | A versão indicada em `packageManager` no `package.json` | Compila os estilos e os scripts, uma única vez |
| Git | Qualquer versão recente | Baixa o código |
| Um servidor web | nginx, Apache ou Caddy | Responde HTTPS e entrega as requisições ao PHP |
| Um banco de dados | SQLite, MySQL, MariaDB ou PostgreSQL | Guarda tudo o que as pessoas registram |

O PHP também precisa de extensões, entre elas `bcmath`, `curl`, `intl`, `mbstring` e `sodium`. Você não precisa conferir essa lista à mão: um comando nos passos abaixo nomeia as que faltam. O Composer não verifica outras três, que a imagem publicada traz, então instale-as também: `gd`, `zip` e o driver PDO do seu banco de dados (`pdo_sqlite`, `pdo_mysql` ou `pdo_pgsql`). `php -m` lista o que o seu PHP tem.

Os passos instalam o Monica em `/var/www/monica` e supõem que o servidor web roda como o usuário `www-data`. Adapte as duas coisas ao seu servidor.

::::steps
:::step title="Baixe o código"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="Instale os pacotes PHP"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

O primeiro comando lista o que falta ao seu PHP. Instale as extensões ausentes e depois execute o segundo.
:::

:::step title="Escreva as configurações"
Copie o arquivo de exemplo e depois abra `.env` em um editor.

```
cp .env.example .env
```

Altere estas linhas:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

Deixe `MONICA_SELF_HOSTED=true` como o arquivo de exemplo a traz. Ela remove os limites de cofres, contatos e armazenamento.

O arquivo de exemplo usa SQLite, que não precisa de servidor de banco de dados. Para usar MySQL, MariaDB ou PostgreSQL, defina `DB_CONNECTION` e preencha as linhas `DB_` logo abaixo. @doc(hosting.configuration) lista todas as configurações.
:::

:::step title="Compile os estilos e os scripts"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Prepare o banco de dados e a aplicação"
Execute as duas metades do comando de instalação, nesta ordem.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

A primeira vincula a pasta de armazenamento, cria as chaves que assinam os tokens dos assistentes de IA e compila a configuração. A segunda cria as tabelas e preenche os dados de referência, como as categorias do mercado. Ambas esperam até um minuto por um banco de dados que ainda está iniciando e criam o arquivo SQLite quando não existe.
:::

:::step title="Entregue os arquivos ao servidor web"
O servidor web precisa poder escrever em duas pastas e, se você usa SQLite, na pasta do banco de dados.

```
chown -R www-data:www-data storage bootstrap/cache database
```

A partir de agora, execute todo comando `php artisan` como esse usuário, com `sudo -u www-data` na frente. Um comando executado como outro usuário deixa arquivos nos quais o servidor web não consegue escrever.
:::
::::

:::note
O Monica compila sua configuração. Toda vez que você editar `.env`, execute `sudo -u www-data php artisan monica:setup --build --force` de novo e reinicie o worker da fila.
:::

### Aponte o servidor web para o Monica

O servidor web deve servir a pasta `public`, e nenhuma outra, e enviar ao `index.php` toda requisição que não seja um arquivo. Para o nginx com PHP-FPM, um site fica assim:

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

O caminho do socket do PHP-FPM depende do seu sistema. Por padrão, o nginx e o PHP aceitam apenas envios pequenos, então aumente `client_max_body_size` no nginx, e `upload_max_filesize` e `post_max_size` no PHP, até o tamanho dos arquivos que as pessoas vão anexar. Depois adicione um certificado, por exemplo com o Certbot, para que o endereço responda por HTTPS.

:::warning
Nunca aponte o servidor web para o próprio `/var/www/monica`. Essa pasta contém o `.env`, com a sua chave e as suas senhas, e o servidor web o entregaria a qualquer pessoa que o pedisse.
:::

### Mantenha o trabalho em segundo plano em execução

Duas coisas precisam rodar ao lado do servidor web. Sem elas, nenhum e-mail sai e nenhum lembrete é enviado.

**O worker da fila** é um processo que nunca para. Deixe o seu sistema mantê-lo ativo. Com o systemd, crie `/etc/systemd/system/monica-queue.service`:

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

Depois inicie-o, agora e em toda inicialização do sistema:

```
systemctl enable --now monica-queue
```

**O agendador** é um comando que o cron executa a cada minuto. Abra o crontab do usuário do servidor web com `crontab -u www-data -e` e adicione esta linha:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Abra `https://monica.example.com`. Você deve ver a tela de entrada do Monica.

## Depois da instalação

Se o seu provedor de hospedagem já criou a sua conta de administrador, entre com o endereço de e-mail e a senha que você escolheu durante a configuração. Pule os três passos abaixo.

Se ninguém tem uma conta ainda, siga estes passos para criar o primeiro administrador.

::::steps
:::step title="Crie a sua conta"
Abra a sua instância em um navegador e crie uma conta. @doc(start.create-account) acompanha você nesse processo.
:::

:::step title="Confirme o seu endereço de e-mail"
O Monica envia a você um link para confirmar o seu endereço. Uma instância nova não envia e-mail: ela escreve cada um no seu log. Leia o link ali e abra-o no navegador em que você criou a conta.

Com Docker Compose:

```
docker compose logs queue app
```

A partir do código-fonte, o log é o arquivo `storage/logs/laravel.log`. Procure a linha que começa com `Confirm my email address:`. O worker da fila a escreve, então ela só aparece depois que o worker estiver em execução.
:::

:::step title="Torne-se administrador"
Siga @doc(admin.first-administrator). Com Docker Compose, coloque `docker compose exec app` na frente do comando que ela indica.
:::
::::

Estes padrões valem quando você instala o Monica por conta própria. O seu provedor de hospedagem pode alterá-los.

- **Qualquer pessoa que o alcance pode criar uma conta.** O registro fica aberto por padrão. Um administrador o fecha pelo espaço de administração: veja @doc(admin.configuration).
- **Ele não envia e-mail** até você definir `MAIL_MAILER` e as configurações que o acompanham. A parte E-mail de @doc(hosting.configuration) as lista.
- **Algumas funcionalidades ficam desativadas.** As que ainda estão sendo construídas ficam atrás de sinalizadores, e todos os sinalizadores, exceto um, estão desativados em uma instância nova. @doc(admin.flags) mostra como ativá-los.

## Próximos passos

- @doc(admin.first-administrator) para abrir o espaço de administração.
- @doc(hosting.configuration) para todas as configurações e seus padrões.
- @doc(admin.flags) para ativar as funcionalidades que ainda estão sendo construídas.

## Verifique o arquivo compactado de uma versão

Cada versão no GitHub traz um arquivo compactado e dois inventários. `monica-v1.2.3.tar.bz2` é a aplicação. `monica-v1.2.3.php.cdx.json` e `monica-v1.2.3.js.cdx.json` listam os pacotes PHP e os pacotes JavaScript incluídos na aplicação, com suas versões e licenças. Os dois inventários estão no formato CycloneDX, que as ferramentas de segurança sabem ler.

O arquivo compactado é respaldado por uma declaração assinada pelo GitHub. Ela informa qual repositório e qual workflow geraram o arquivo, e assim você distingue uma versão genuína de uma cópia alterada. Cada inventário vem dentro de uma declaração assinada sobre o arquivo compactado da aplicação. Você o verifica com o [GitHub CLI](https://cli.github.com). Substitua `v1.2.3` pela versão que você baixou.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Cada comando informa que o arquivo foi verificado e falha quando não foi. Uma falha significa que o arquivo não é o que a versão gerou, então não o instale.

Para verificar se um inventário é o que a versão gerou, compare-o com as declarações sobre o arquivo compactado da aplicação. O comando exibe `true` quando o arquivo corresponde a uma delas. Repita-o com o arquivo `.js.cdx.json` para o inventário JavaScript.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
As declarações existem para versões geradas no repositório público. Uma versão gerada em outro lugar, como no seu próprio fork, traz os arquivos sem elas.
:::
