---
id: hosting.install
title: Instalar o Monica
description: Instale uma instância do Monica com o Docker Compose a partir da imagem publicada, ou a partir do código-fonte num servidor que gere, e crie depois a primeira conta.
slug: instalar
section: gerir-a-sua-propria-instancia
last_updated: 2026-12-27
---

# Instalar o Monica

Esta página leva-o de um servidor vazio a uma instância onde pode iniciar sessão. Mostra três maneiras de lá chegar: com o Docker Compose, a partir da imagem que o projeto publica, a partir do código-fonte, num servidor que prepara por si, ou através de um fornecedor de alojamento.

*Para quem gere uma instância alojada por si.*

## Escolher uma maneira de instalar

Todas dão o mesmo Monica. Diferem no que tem de manter.

- **Docker Compose.** A imagem inclui o PHP, o servidor web e o próprio Monica. Escreve dois ficheiros e arranca quatro contentores. Escolha-o se o Docker já funciona no seu servidor, ou se prefere não instalar o PHP.
- **A partir do código-fonte.** Instala o PHP, um servidor web e uma base de dados, e depois obtém o código e compila-o. Escolha-o se já executa aplicações PHP no servidor e quer o Monica ao lado delas.
- **Através de um fornecedor de alojamento.** Alguns fornecedores oferecem uma instalação do Monica já pronta. Não escreve os ficheiros, mas é o fornecedor, e não a equipa do Monica, que mantém essa configuração. Fornecedores que oferecem uma:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) executa a versão Docker Compose com a respetiva base de dados, worker da fila e agendador, e dá-lhe um endereço HTTPS privado.
  - [Pethost](https://pethost.dev/templates/monica/) executa o Monica com PostgreSQL, um worker da fila e um agendador. Cria a sua conta de administrador antes de a instância arrancar e mantém o registo público fechado.

## Antes de começar

Seja qual for a maneira que escolher, precisa de três coisas.

- **Um endereço servido por HTTPS.** O Monica escreve todos os seus links com `https`, e as chaves de acesso só funcionam num endereço seguro. Esta página usa `https://monica.example.com`. Use o seu endereço em todos os sítios onde o vir.
- **Algo que responda por HTTPS nesse endereço.** Com o Docker Compose, é um proxy inverso à frente do contentor. A partir do código-fonte, é o seu servidor web, com um certificado.
- **Uma chave de cifragem.** O Monica cifra com ela parte do que guarda. Gere uma agora e guarde-a:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Guarde uma cópia da chave fora do servidor. Se a perder, o que o Monica cifrou deixa de poder ser lido, e nenhuma cópia de segurança da base de dados o recupera. @doc(hosting.configuration) indica o que a chave protege.
:::

## Instalar com o Docker Compose

Precisa do Docker com o plugin Compose no servidor. O projeto publica a sua imagem no registo de contentores do GitHub, como `ghcr.io/monicahq/monica`. Esta página usa a etiqueta `main-apache`, que contém a versão atual do Monica com o servidor web Apache.

A instância é feita de quatro contentores, todos descritos num só ficheiro:

- `app` responde ao navegador. Quando arranca, atualiza também a base de dados.
- `queue` faz o trabalho em segundo plano, como enviar um e-mail.
- `cron` inicia o trabalho que corre a horas marcadas, como os lembretes.
- `database` é um servidor MySQL.

Os três primeiros executam a mesma imagem e têm de receber as mesmas definições, sobretudo a chave. Os ficheiros abaixo tratam disso.

::::steps
:::step title="Criar uma pasta"
Crie no servidor uma pasta para a instância e trabalhe a partir dela.

```
mkdir monica
cd monica
```
:::

:::step title="Escrever as definições"
Nessa pasta, crie um ficheiro chamado `.env`. Coloque nele a sua própria chave, o seu endereço e a palavra-passe da base de dados. Escolha uma palavra-passe longa, feita de letras e algarismos.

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

:::step title="Escrever o ficheiro Compose"
Ao lado dele, crie um ficheiro chamado `compose.yaml`.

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

:::step title="Arrancar a instância"
Arranque os contentores e observe depois o primeiro a preparar a base de dados.

```
docker compose up -d
docker compose logs -f app
```

O primeiro arranque demora um ou dois minutos. Quando o registo mostrar que o Apache arrancou, prima Ctrl+C para sair do registo. Os contentores continuam a funcionar.
:::

:::step title="Colocar o HTTPS à frente"
O contentor `app` escuta na porta 8080 do servidor, apenas para o próprio servidor. Aponte o seu proxy inverso para ela. Com o Caddy, que obtém o certificado sozinho, toda a configuração é:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Abra `https://monica.example.com`. Deverá ver o ecrã de início de sessão do Monica.

### O que os dois ficheiros decidem

- **`MONICA_SELF_HOSTED=true`** remove os limites de cofres, contactos e armazenamento. Sem ela, os limites do plano gratuito do monicahq.com aplicam-se a todas as contas.
- **`APP_TRUSTED_PROXIES=*`** diz ao Monica para acreditar no que o proxy inverso diz sobre cada pedido. Aqui é seguro porque a porta está aberta apenas ao próprio servidor, pelo que só o seu proxy chega ao contentor. Se abrir a porta mais, indique antes o endereço do seu proxy.
- **`QUEUE_CONNECTION=database`** entrega o trabalho em segundo plano ao contentor `queue`. Só com a imagem, esse trabalho seria feito enquanto as pessoas esperam no ecrã.
- **O volume `storage`** guarda os ficheiros que as pessoas anexam e as chaves que o Monica gera para si. O volume `database` guarda tudo o resto. Remover qualquer um destrói dados.

:::warning
`docker compose down` mantém os seus dados. `docker compose down --volumes` elimina os dois volumes e, com eles, todas as contas da instância.
:::

Quando mudar uma definição em `.env`, execute `docker compose up -d` de novo. O Compose recria os contentores com os novos valores.

Para executar um comando do Monica, como o que nomeia um administrador, execute-o no contentor `app`:

```
docker compose exec app php artisan monica:list-flags
```

### Se o Monica não conseguir escrever no armazenamento

O Monica é executado com o utilizador `www-data` dentro do contentor. As imagens publicadas antes de 16 de dezembro de 2026 usavam outro utilizador, e os ficheiros do volume `storage` ainda lhe pertencem. Depois de uma atualização a partir de uma dessas imagens, o contentor `app` reinicia repetidamente, e o seu registo diz que o Monica não consegue escrever no armazenamento.

Atribua os ficheiros ao novo utilizador e volte a iniciar o Monica:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

Isto muda o proprietário dos ficheiros, não o seu conteúdo. Faça o mesmo depois de restaurar uma cópia de segurança do volume feita com uma imagem anterior.

### Mantenha o Monica carregado com o FrankenPHP

A imagem `main-apache` inicia o Monica de novo a cada pedido. O projeto também publica a `main-octane-frankenphp`, que inicia o Monica uma vez, o mantém na memória e responde a cada pedido a partir daí. Escolha-a se quiser poupar o servidor a esse trabalho repetido. Fique com a `main-apache` se não tiver motivo para mudar: as duas executam o mesmo Monica.

Esta imagem responde apenas ao navegador. Os contentores `queue` e `cron` mantêm a imagem `main-apache`. No `compose.yaml`, dê a nova imagem ao `app` e indique a anterior nos outros dois:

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

Altere apenas as linhas `image` e deixe o resto do ficheiro como está. Depois execute `docker compose up -d`. Os seus dados ficam onde estão, e pode voltar atrás restaurando as linhas anteriores.

## Instalar a partir do código-fonte

### O que o servidor precisa

| Software | Versão | Para que serve |
| --- | --- | --- |
| PHP | 8.4 ou posterior, com PHP-FPM | Executa o Monica |
| Composer | 2 | Instala os pacotes PHP |
| Bun | A versão indicada em `packageManager` no `package.json` | Compila os estilos e os scripts, uma só vez |
| Git | Qualquer versão recente | Obtém o código |
| Um servidor web | nginx, Apache ou Caddy | Responde por HTTPS e entrega os pedidos ao PHP |
| Uma base de dados | SQLite, MySQL, MariaDB ou PostgreSQL | Guarda tudo o que as pessoas registam |

O PHP precisa também de extensões, entre elas `bcmath`, `curl`, `intl`, `mbstring` e `sodium`. Não tem de verificar essa lista à mão: um comando dos passos abaixo indica as que faltam. O Composer não verifica outras três, que a imagem publicada inclui, por isso instale-as também: `gd`, `zip` e o controlador PDO da sua base de dados (`pdo_sqlite`, `pdo_mysql` ou `pdo_pgsql`). `php -m` lista o que o seu PHP tem.

Os passos instalam o Monica em `/var/www/monica` e partem do princípio de que o servidor web corre com o utilizador `www-data`. Adapte ambos ao seu servidor.

::::steps
:::step title="Obter o código"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="Instalar os pacotes PHP"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

O primeiro comando lista o que falta ao seu PHP. Instale as extensões em falta e execute depois o segundo.
:::

:::step title="Escrever as definições"
Copie o ficheiro de exemplo e abra depois `.env` num editor.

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

Deixe `MONICA_SELF_HOSTED=true` como o ficheiro de exemplo a tem. Remove os limites de cofres, contactos e armazenamento.

O ficheiro de exemplo usa SQLite, que não precisa de servidor de base de dados. Para usar MySQL, MariaDB ou PostgreSQL, defina `DB_CONNECTION` e preencha as linhas `DB_` que lhe seguem. @doc(hosting.configuration) lista todas as definições.
:::

:::step title="Compilar os estilos e os scripts"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Preparar a base de dados e a aplicação"
Execute as duas metades do comando de instalação, por esta ordem.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

O primeiro liga a pasta de armazenamento, cria as chaves que assinam os tokens dos assistentes de IA e compila a configuração. O segundo cria as tabelas e preenche os dados de referência, como as categorias do mercado. Ambos esperam até um minuto por uma base de dados que ainda está a arrancar e criam o ficheiro SQLite quando não existe.
:::

:::step title="Dar os ficheiros ao servidor web"
O servidor web tem de poder escrever em duas pastas e, se usar SQLite, na pasta da base de dados.

```
chown -R www-data:www-data storage bootstrap/cache database
```

A partir de agora, execute todos os comandos `php artisan` com esse utilizador, com `sudo -u www-data` à frente. Um comando executado com outro utilizador deixa ficheiros em que o servidor web não consegue escrever.
:::
::::

:::note
O Monica compila a sua configuração. De cada vez que editar `.env`, execute de novo `sudo -u www-data php artisan monica:setup --build --force` e reinicie depois o worker da fila.
:::

### Apontar o servidor web para o Monica

O servidor web tem de servir a pasta `public`, e nenhuma outra, e enviar para `index.php` todos os pedidos que não sejam um ficheiro. Para o nginx com PHP-FPM, um site tem este aspeto:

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

O caminho do socket do PHP-FPM depende do seu sistema. Por omissão, o nginx e o PHP só aceitam carregamentos pequenos, por isso aumente `client_max_body_size` no nginx, e `upload_max_filesize` e `post_max_size` no PHP, até ao tamanho dos ficheiros que as pessoas vão anexar. Adicione depois um certificado, por exemplo com o Certbot, para que o endereço responda por HTTPS.

:::warning
Nunca aponte o servidor web para `/var/www/monica` propriamente dito. Essa pasta contém `.env`, com a sua chave e as suas palavras-passe, e o servidor web entregá-lo-ia a quem o pedisse.
:::

### Manter o trabalho em segundo plano a funcionar

Duas coisas têm de funcionar ao lado do servidor web. Sem elas, nenhum e-mail sai e nenhum lembrete é enviado.

**O worker da fila** é um processo que nunca para. Deixe que o seu sistema o mantenha vivo. Com o systemd, crie `/etc/systemd/system/monica-queue.service`:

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

Arranque-o depois, agora e em cada arranque do sistema:

```
systemctl enable --now monica-queue
```

**O agendador** é um comando que o cron executa todos os minutos. Abra o crontab do utilizador do servidor web com `crontab -u www-data -e` e adicione esta linha:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Abra `https://monica.example.com`. Deverá ver o ecrã de início de sessão do Monica.

## Depois da instalação

Se o seu fornecedor de alojamento já criou a sua conta de administrador, inicie sessão com o endereço de e-mail e a palavra-passe que escolheu durante a configuração. Salte os três passos abaixo.

Se ainda ninguém tem conta, siga estes passos para criar o primeiro administrador.

::::steps
:::step title="Criar a sua conta"
Abra a sua instância num navegador e registe-se. @doc(start.create-account) acompanha-o nesse processo.
:::

:::step title="Confirmar o seu endereço de e-mail"
O Monica envia-lhe por e-mail um link para confirmar o seu endereço. Uma instância nova não envia e-mails: escreve cada um no seu registo. Leia o link aí e abra-o no navegador com que se registou.

Com o Docker Compose:

```
docker compose logs queue app
```

A partir do código-fonte, o registo é o ficheiro `storage/logs/laravel.log`. Procure a linha que começa por `Confirm my email address:`. O worker da fila escreve-a, por isso só aparece depois de o worker estar a funcionar.
:::

:::step title="Designar-se administrador"
Siga @doc(admin.first-administrator). Com o Docker Compose, coloque `docker compose exec app` à frente do comando que ali é dado.
:::
::::

Estes valores por omissão aplicam-se quando instala o Monica por si. O seu fornecedor de alojamento pode alterá-los.

- **Qualquer pessoa que lhe aceda pode registar-se.** O registo está aberto por omissão. Um administrador fecha-o a partir do espaço de administração: veja @doc(admin.configuration).
- **Não envia e-mails** até definir `MAIL_MAILER` e as definições que o acompanham. A parte E-mail de @doc(hosting.configuration) lista-as.
- **Algumas capacidades estão desligadas.** As que ainda estão a ser construídas ficam atrás de sinalizadores, e todos os sinalizadores menos um estão desligados numa instância nova. @doc(admin.flags) mostra como as ligar.

## Passos seguintes

- @doc(admin.first-administrator) para abrir o espaço de administração.
- @doc(hosting.configuration) para todas as definições e o seu valor por omissão.
- @doc(admin.flags) para ligar as capacidades que ainda estão a ser construídas.

## Verifique o arquivo compactado de uma versão

Cada versão no GitHub inclui um arquivo compactado e dois inventários. `monica-v1.2.3.tar.bz2` é a aplicação. `monica-v1.2.3.php.cdx.json` e `monica-v1.2.3.js.cdx.json` enumeram os pacotes PHP e os pacotes JavaScript incluídos na aplicação, com as respetivas versões e licenças. Ambos os inventários estão no formato CycloneDX, que as ferramentas de segurança conseguem ler.

O arquivo compactado é acompanhado de uma declaração assinada pelo GitHub. Indica qual o repositório e qual o workflow que geraram o ficheiro, pelo que pode distinguir uma versão genuína de uma cópia alterada. Cada inventário vem dentro de uma declaração assinada sobre o arquivo compactado da aplicação. Verifica-o com o [GitHub CLI](https://cli.github.com). Substitua `v1.2.3` pela versão que transferiu.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Cada comando indica que o ficheiro foi verificado e falha quando não foi. Uma falha significa que o ficheiro não é o que a versão gerou, por isso não o instale.

Para verificar que um inventário é o que a versão gerou, compare-o com as declarações sobre o arquivo compactado da aplicação. O comando mostra `true` quando o ficheiro corresponde a uma delas. Repita-o com o ficheiro `.js.cdx.json` para o inventário JavaScript.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
As declarações existem para versões geradas no repositório público. Uma versão gerada noutro sítio, por exemplo no seu próprio fork, inclui os ficheiros sem elas.
:::
