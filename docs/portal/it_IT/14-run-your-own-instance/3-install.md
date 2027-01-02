---
id: hosting.install
title: Installa Monica
description: Installa un’istanza di Monica con Docker Compose dall’immagine pubblicata, oppure dai sorgenti su un server che gestisci, poi crea il primo account.
slug: installa-monica
section: gestisci-la-tua-istanza
last_updated: 2026-12-27
---

# Installa Monica

Questa pagina ti porta da un server vuoto a un’istanza a cui puoi accedere. Mostra tre modi per arrivarci: con Docker Compose, dall’immagine che il progetto pubblica, dai sorgenti, su un server che configuri tu, oppure tramite un provider di hosting.

*Per chi gestisce un’istanza self hosted.*

## Scegli un modo per installare

Tutti ti danno la stessa Monica. Cambia ciò di cui devi occuparti.

- **Docker Compose.** L’immagine contiene PHP, il server web e Monica stessa. Scrivi due file e avvii quattro container. Scegli questo modo se Docker è già in funzione sul tuo server, o se preferisci non installare PHP da te.
- **Dai sorgenti.** Installi PHP, un server web e un database, poi scarichi il codice e lo compili. Scegli questo modo se sul server gestisci già applicazioni PHP e vuoi Monica accanto a loro.
- **Da un provider di hosting.** Alcuni provider offrono un’installazione di Monica già pronta. Non scrivi i file da te, ma quella configurazione è mantenuta dal provider, non dal team di Monica. I provider che ne offrono una:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) esegue la versione Docker Compose con il suo database, il queue worker e lo scheduler, e ti dà un indirizzo HTTPS privato.
  - [Pethost](https://pethost.dev/templates/monica/) esegue Monica con PostgreSQL, un queue worker e uno scheduler. Crea il tuo account amministratore prima che l’istanza si avvii e tiene chiusa la registrazione pubblica.

## Prima di iniziare

Qualunque modo tu scelga, ti servono tre cose.

- **Un indirizzo servito su HTTPS.** Monica scrive ogni suo link con `https` e le passkey funzionano solo su un indirizzo sicuro. Questa pagina usa `https://monica.example.com`. Usa il tuo indirizzo ovunque lo vedi.
- **Qualcosa che risponda in HTTPS per quell’indirizzo.** Con Docker Compose è un reverse proxy davanti al container. Dai sorgenti è il tuo server web, con un certificato.
- **Una chiave di cifratura.** Monica cifra con essa una parte di ciò che conserva. Generala ora e conservala:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Conserva una copia della chiave fuori dal server. Se la perdi, ciò che Monica ha cifrato non potrà più essere letto, e nessun backup del database lo riporta indietro. @doc(hosting.configuration) dice che cosa protegge la chiave.
:::

## Installa con Docker Compose

Ti serve Docker con il plugin Compose sul server. Il progetto pubblica la sua immagine nel registro di container di GitHub, come `ghcr.io/monicahq/monica`. Questa pagina usa l’etichetta `main-apache`, che contiene la versione attuale di Monica con il server web Apache.

L’istanza è fatta di quattro container, tutti descritti in un solo file:

- `app` risponde al browser. Quando si avvia, aggiorna anche il database.
- `queue` svolge il lavoro in background, come l’invio di un’email.
- `cron` avvia il lavoro che gira a orari stabiliti, come i promemoria.
- `database` è un server MySQL.

I primi tre eseguono la stessa immagine e devono ricevere le stesse impostazioni, prima fra tutte la chiave. I file qui sotto se ne occupano.

::::steps
:::step title="Crea una cartella"
Crea sul server una cartella per l’istanza e lavora da lì.

```
mkdir monica
cd monica
```
:::

:::step title="Scrivi le impostazioni"
In quella cartella, crea un file chiamato `.env`. Inserisci la tua chiave, il tuo indirizzo e la password del database. Scegli una password lunga fatta di lettere e cifre.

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

:::step title="Scrivi il file Compose"
Accanto a quello, crea un file chiamato `compose.yaml`.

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

:::step title="Avvia l’istanza"
Avvia i container, poi osserva il primo che prepara il database.

```
docker compose up -d
docker compose logs -f app
```

Il primo avvio richiede un minuto o due. Quando il registro mostra che Apache è partito, premi Ctrl+C per uscire dal registro. I container continuano a funzionare.
:::

:::step title="Metti HTTPS davanti all’istanza"
Il container `app` ascolta sulla porta 8080 del server, solo per il server stesso. Punta il tuo reverse proxy verso di essa. Con Caddy, che ottiene da solo il certificato, l’intera configurazione è:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Apri `https://monica.example.com`. Dovresti vedere la schermata di accesso di Monica.

### Cosa decidono i due file

- **`MONICA_SELF_HOSTED=true`** elimina i limiti di casseforti, contatti e archiviazione. Senza di essa, a ogni account si applicano i limiti del piano gratuito di monicahq.com.
- **`APP_TRUSTED_PROXIES=*`** dice a Monica di credere a ciò che il reverse proxy dice su ogni richiesta. Qui è sicuro perché la porta è aperta solo al server, quindi solo il tuo proxy può raggiungere il container. Se apri la porta più ampiamente, indica invece l’indirizzo del tuo proxy.
- **`QUEUE_CONNECTION=database`** affida il lavoro in background al container `queue`. L’immagine da sola svolgerebbe quel lavoro mentre le persone aspettano davanti allo schermo.
- **Il volume `storage`** contiene i file che le persone allegano e le chiavi che Monica genera per sé. Il volume `database` contiene tutto il resto. Rimuovere l’uno o l’altro distrugge dati.

:::warning
`docker compose down` conserva i tuoi dati. `docker compose down --volumes` elimina entrambi i volumi, e con loro ogni account dell’istanza.
:::

Quando cambi un’impostazione in `.env`, esegui di nuovo `docker compose up -d`. Compose ricrea i container con i nuovi valori.

Per eseguire un comando di Monica, come quello che nomina un amministratore, eseguilo nel container `app`:

```
docker compose exec app php artisan monica:list-flags
```

### Se Monica non riesce a scrivere nel suo spazio di archiviazione

Monica viene eseguita come utente `www-data` all’interno del container. Le immagini pubblicate prima del 16 dicembre 2026 usavano un altro utente, e i file nel volume `storage` appartengono ancora a quello. Dopo un aggiornamento da una di queste immagini, il container `app` si riavvia di continuo e il suo log dice che Monica non riesce a scrivere nel suo spazio di archiviazione.

Assegna i file al nuovo utente, poi avvia di nuovo Monica:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

Questo cambia il proprietario dei file, non il loro contenuto. Fai lo stesso dopo aver ripristinato un backup del volume creato con un’immagine precedente.

### Mantenere Monica caricata con FrankenPHP

L’immagine `main-apache` avvia di nuovo Monica a ogni richiesta. Il progetto pubblica anche `main-octane-frankenphp`, che avvia Monica una sola volta, la tiene in memoria e risponde a ogni richiesta da lì. Scegli questa se vuoi risparmiare al server quel lavoro ripetuto. Resta su `main-apache` se non hai motivo di cambiare: entrambe eseguono la stessa Monica.

Questa immagine risponde al browser e a nient’altro. I container `queue` e `cron` mantengono l’immagine `main-apache`. In `compose.yaml`, assegna la nuova immagine ad `app` e indica la precedente negli altri due:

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

Cambia solo le righe `image` e lascia il resto del file com’è. Poi esegui `docker compose up -d`. I tuoi dati restano dove sono e puoi tornare indietro ripristinando le righe precedenti.

## Installa dai sorgenti

### Di cosa ha bisogno il server

| Software | Versione | A cosa serve |
| --- | --- | --- |
| PHP | 8.4 o successiva, con PHP-FPM | Esegue Monica |
| Composer | 2 | Installa i pacchetti PHP |
| Bun | La versione indicata sotto `packageManager` in `package.json` | Compila stili e script, una sola volta |
| Git | Qualsiasi versione recente | Scarica il codice |
| Un server web | nginx, Apache o Caddy | Risponde in HTTPS e passa le richieste a PHP |
| Un database | SQLite, MySQL, MariaDB o PostgreSQL | Contiene tutto ciò che le persone registrano |

PHP richiede anche delle estensioni, tra cui `bcmath`, `curl`, `intl`, `mbstring` e `sodium`. Non devi controllare quell’elenco a mano: un comando dei passaggi qui sotto indica quelle che mancano. Composer non ne controlla altre tre, che l’immagine pubblicata include, quindi installale anche tu: `gd`, `zip` e il driver PDO del tuo database (`pdo_sqlite`, `pdo_mysql` o `pdo_pgsql`). `php -m` elenca ciò che il tuo PHP ha.

I passaggi installano Monica in `/var/www/monica` e presumono che il server web giri come utente `www-data`. Adatta entrambi al tuo server.

::::steps
:::step title="Scarica il codice"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="Installa i pacchetti PHP"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

Il primo comando elenca ciò che manca al tuo PHP. Installa le estensioni mancanti, poi esegui il secondo.
:::

:::step title="Scrivi le impostazioni"
Copia il file di esempio, poi apri `.env` in un editor.

```
cp .env.example .env
```

Cambia queste righe:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

Lascia `MONICA_SELF_HOSTED=true` com’è nel file di esempio. Toglie i limiti di casseforti, contatti e archiviazione.

Il file di esempio usa SQLite, che non richiede un server di database. Per usare MySQL, MariaDB o PostgreSQL, imposta `DB_CONNECTION` e compila le righe `DB_` che seguono. @doc(hosting.configuration) elenca ogni impostazione.
:::

:::step title="Compila stili e script"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Prepara il database e l’applicazione"
Esegui le due metà del comando di setup, in quest’ordine.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

Il primo collega la cartella di archiviazione, crea le chiavi che firmano i token degli assistenti IA e compila la configurazione. Il secondo crea le tabelle e popola i dati di riferimento, come le categorie del mercato. Entrambi aspettano fino a un minuto un database ancora in avvio e creano il file SQLite se non esiste.
:::

:::step title="Dai i file al server web"
Il server web deve poter scrivere in due cartelle, e nella cartella del database se usi SQLite.

```
chown -R www-data:www-data storage bootstrap/cache database
```

D’ora in poi, esegui ogni comando `php artisan` come quell’utente, con `sudo -u www-data` davanti. Un comando eseguito come un altro utente lascia file che il server web non può scrivere.
:::
::::

:::note
Monica compila la sua configurazione. Ogni volta che modifichi `.env`, esegui di nuovo `sudo -u www-data php artisan monica:setup --build --force`, poi riavvia il queue worker.
:::

### Punta il server web su Monica

Il server web deve servire la cartella `public`, e nessun’altra, e inviare a `index.php` ogni richiesta che non è un file. Per nginx con PHP-FPM, un sito si presenta così:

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

Il percorso del socket PHP-FPM dipende dal tuo sistema. nginx e PHP accettano per impostazione predefinita solo caricamenti piccoli, quindi alza `client_max_body_size` in nginx, e `upload_max_filesize` e `post_max_size` in PHP, alla dimensione dei file che le persone allegano. Poi aggiungi un certificato, ad esempio con Certbot, in modo che l’indirizzo risponda in HTTPS.

:::warning
Non puntare mai il server web su `/var/www/monica` stessa. Quella cartella contiene `.env`, con la tua chiave e le tue password, e il server web la consegnerebbe a chiunque la chieda.
:::

### Mantieni in funzione il lavoro in background

Due cose devono girare accanto al server web. Senza di esse, nessuna email parte e nessun promemoria viene inviato.

**Il queue worker** è un processo che non si ferma mai. Lascia che sia il tuo sistema a tenerlo in vita. Con systemd, crea `/etc/systemd/system/monica-queue.service`:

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

Poi avvialo, subito e a ogni avvio del sistema:

```
systemctl enable --now monica-queue
```

**Lo scheduler** è un comando che cron esegue ogni minuto. Apri il crontab dell’utente del server web con `crontab -u www-data -e` e aggiungi questa riga:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Apri `https://monica.example.com`. Dovresti vedere la schermata di accesso di Monica.

## Dopo l’installazione

Se il tuo provider di hosting ha già creato il tuo account amministratore, accedi con l’indirizzo email e la password che hai scelto durante la configurazione. Salta i tre passaggi qui sotto.

Se nessuno ha ancora un account, segui questi passaggi per creare il primo amministratore.

::::steps
:::step title="Crea il tuo account"
Apri la tua istanza in un browser e iscriviti. @doc(start.create-account) ti accompagna passo dopo passo.
:::

:::step title="Conferma il tuo indirizzo email"
Monica ti invia per email un link per confermare il tuo indirizzo. Una nuova istanza non invia email: scrive ciascuna nel suo registro. Leggi lì il link e aprilo nel browser da cui hai fatto l’iscrizione.

Con Docker Compose:

```
docker compose logs queue app
```

Dai sorgenti, il registro è il file `storage/logs/laravel.log`. Cerca la riga che comincia con `Confirm my email address:`. La scrive il queue worker, quindi compare solo quando il worker è in funzione.
:::

:::step title="Nominarti amministratore"
Segui @doc(admin.first-administrator). Con Docker Compose, metti `docker compose exec app` davanti al comando che indica.
:::
::::

Questi valori predefiniti si applicano quando installi Monica da te. Il tuo provider di hosting può cambiarli.

- **Chiunque la raggiunga può iscriversi.** La registrazione è aperta per impostazione predefinita. Un amministratore la chiude dallo spazio di amministrazione: vedi @doc(admin.configuration).
- **Non invia email** finché non imposti `MAIL_MAILER` e le impostazioni che lo accompagnano. La parte Email di @doc(hosting.configuration) le elenca.
- **Alcune funzionalità sono disattivate.** Quelle ancora in costruzione stanno dietro i flag, e ogni flag tranne uno è disattivato su una nuova istanza. @doc(admin.flags) mostra come attivarle.

## Passi successivi

- @doc(admin.first-administrator) per aprire lo spazio di amministrazione.
- @doc(hosting.configuration) per ogni impostazione e il suo valore predefinito.
- @doc(admin.flags) per attivare le funzionalità ancora in costruzione.

## Verifica un archivio di rilascio

Ogni rilascio su GitHub contiene un archivio e due inventari. `monica-v1.2.3.tar.bz2` è l’applicazione. `monica-v1.2.3.php.cdx.json` e `monica-v1.2.3.js.cdx.json` elencano i pacchetti PHP e i pacchetti JavaScript inclusi nell’applicazione, con le loro versioni e le loro licenze. Entrambi gli inventari sono nel formato CycloneDX, che gli strumenti di sicurezza sanno leggere.

L’archivio è coperto da una dichiarazione firmata da GitHub. Indica quale repository e quale workflow hanno prodotto il file, così puoi distinguere un rilascio autentico da una copia alterata. Ogni inventario è contenuto in una dichiarazione firmata che riguarda l’archivio dell’applicazione. Lo verifichi con la [GitHub CLI](https://cli.github.com). Sostituisci `v1.2.3` con il rilascio che hai scaricato.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Ogni comando stampa che il file è verificato e fallisce in caso contrario. Un errore significa che il file non è quello prodotto dal rilascio: non installarlo.

Per verificare che un inventario sia quello prodotto dal rilascio, confrontalo con le dichiarazioni che riguardano l’archivio dell’applicazione. Il comando stampa `true` quando il file corrisponde a una di esse. Ripetilo con il file `.js.cdx.json` per l’inventario JavaScript.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
Le dichiarazioni esistono per i rilasci prodotti nel repository pubblico. Un rilascio prodotto altrove, ad esempio nel tuo fork, contiene i file senza di esse.
:::
