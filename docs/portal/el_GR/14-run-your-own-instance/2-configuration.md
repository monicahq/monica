---
id: hosting.configuration
title: Αναφορά ρυθμίσεων
description: Βρείτε κάθε ρύθμιση που διαβάζει μια εγκατάσταση από το περιβάλλον της, με την προεπιλογή της, τι κάνει και αν ο χώρος διαχείρισης μπορεί να την αλλάξει.
slug: anafora-rythmiseon
section: trexte-ti-diki-sas-egkatastasi
last_updated: 2026-12-20
---

# Αναφορά ρυθμίσεων

Κάθε ρύθμιση που διαβάζει το Monica από το περιβάλλον του: τι κάνει, ποια είναι η προεπιλογή της και αν ένας διαχειριστής μπορεί να την αλλάξει από τον χώρο διαχείρισης. Πρώτες έρχονται οι ρυθμίσεις χωρίς τις οποίες μια εγκατάσταση δεν μπορεί να ξεκινήσει.

*Για τους χειριστές μιας εγκατάστασης που φιλοξενείται από τους ίδιους.*

## Πώς φτάνει μια ρύθμιση στο Monica

Το Monica διαβάζει τις ρυθμίσεις του από μεταβλητές περιβάλλοντος. Σε έναν διακομιστή, τις γράφετε σε ένα αρχείο με όνομα `.env` στη ρίζα της εγκατάστασης, ξεκινώντας από ένα αντίγραφο του `.env.example`. Σε ένα container, τις περνάτε στο container.

Το Monica μεταγλωττίζει τις ρυθμίσεις του όταν προετοιμάζεται για παραγωγή. Αφού αλλάξετε μια τιμή σε έναν διακομιστή, τρέξτε ξανά `php artisan monica:setup --build` και έπειτα επανεκκινήστε τους εργάτες ουράς, που διαβάζουν τις ρυθμίσεις τους μία φορά, όταν ξεκινούν.

### Πρώτα ο χώρος διαχείρισης

Ορισμένες ρυθμίσεις μπορούν επίσης να αλλάξουν από τον χώρο διαχείρισης, στην οθόνη **Ρυθμίσεις της εγκατάστασης**. Η στήλη **Χώρος διαχείρισης** κάθε πίνακα λέει ποιες. Για αυτές:

- Μια τιμή που αποθηκεύτηκε από τον χώρο διαχείρισης υπερισχύει της τιμής στο περιβάλλον.
- Αν επαναφέρετε τη ρύθμιση στον χώρο διαχείρισης, η αποθηκευμένη τιμή αφαιρείται και ισχύει ξανά η τιμή του περιβάλλοντος.
- Μια αλλαγή φτάνει στη διαδικτυακή εφαρμογή αμέσως και σε έναν εργάτη ουράς μέσα σε ένα λεπτό.

Το @doc(admin.configuration) εξηγεί την οθόνη.

## Ρυθμίσεις που χρειάζεται κάθε εγκατάσταση

| Ρύθμιση | Προεπιλογή | Τι κάνει |
| --- | --- | --- |
| `APP_KEY` | Καμία. **Υποχρεωτικό** | Το κλειδί κρυπτογράφησης της εγκατάστασης. Δείτε παρακάτω. |
| `APP_URL` | `http://localhost`. **Υποχρεωτικό** | Η δημόσια διεύθυνση της εγκατάστασης, όπως `https://monica.example.com`. Το Monica φτιάχνει από αυτήν τους συνδέσμους του και τα κλειδιά πρόσβασης δένονται με τον κεντρικό υπολογιστή της. |
| `APP_ENV` | `production` | `production` για μια εγκατάσταση που χρησιμοποιούν άνθρωποι. Εκτός από τα `local` και `testing`, το Monica γράφει κάθε σύνδεσμο με `https`, άρα η εγκατάσταση πρέπει να εξυπηρετείται μέσω HTTPS. |
| `MONICA_SELF_HOSTED` | `false`. **Υποχρεωτικό** | Ορίστε το σε `true`. Τότε οι λογαριασμοί δεν έχουν όριο σε θησαυροφυλάκια, επαφές ή αποθηκευτικό χώρο, δεν προσφέρεται τίποτα προς πώληση και οι βοηθοί AI δεν έχουν όριο ρυθμού. Εμφανίζεται στον χώρο διαχείρισης και δεν αλλάζει από εκεί. |
| `DB_CONNECTION` | `sqlite` | Ποια βάση δεδομένων κρατά τα δεδομένα: `sqlite`, `mysql`, `mariadb` ή `pgsql`. Δείτε παρακάτω την ενότητα Βάση δεδομένων. |
| `APP_TRUSTED_PROXIES` | Καμία | **Υποχρεωτικό πίσω από αντίστροφο διαμεσολαβητή.** Οι διευθύνσεις ή τα εύρη των διαμεσολαβητών μπροστά από την εγκατάσταση, χωρισμένα με κόμμα, ή `*` για να πιστεύεται όποιος συνδέεται. Χωρίς αυτό, το Monica θεωρεί τον διαμεσολαβητή επισκέπτη και αγνοεί όσα λέει ο διαμεσολαβητής για το αίτημα. |

### Το κλειδί κρυπτογράφησης

Το `APP_KEY` κρυπτογραφεί όσα το Monica αποθηκεύει κρυπτογραφημένα στη βάση δεδομένων του, ξεκινώντας από κάθε ρύθμιση που αποθηκεύεται από τον χώρο διαχείρισης, και υπογράφει τους συνδέσμους που στέλνει με email.

Δημιουργήστε ένα με μία από τις δύο εντολές και κρατήστε το πρόθεμα `base64:`:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Δώστε το ίδιο κλειδί σε κάθε διεργασία της εγκατάστασης: τη διαδικτυακή εφαρμογή, τον εργάτη ουράς και τον χρονοπρογραμματιστή.

:::warning
Κρατήστε αντίγραφο του `APP_KEY` εκτός του διακομιστή. Αν το χάσετε ή το αντικαταστήσετε χωρίς να κρατήσετε το παλιό, όπως περιγράφεται παρακάτω, οι ρυθμίσεις που αποθηκεύτηκαν από τον χώρο διαχείρισης και όλα όσα κρυπτογράφησε το Monica δεν μπορούν πια να διαβαστούν, και κανένα αντίγραφο ασφαλείας της βάσης δεδομένων δεν τα επαναφέρει.
:::

Για να αλλάξετε το κλειδί, βάλτε το νέο στο `APP_KEY` και το παλιό στο `APP_PREVIOUS_KEYS`. Το Monica κρυπτογραφεί με το νέο κλειδί και εξακολουθεί να διαβάζει όσα κρυπτογράφησε το παλιό. Το `APP_PREVIOUS_KEYS` δέχεται πολλά κλειδιά χωρισμένα με κόμμα.

Τα κλειδιά πρόσβασης στηρίζονται στο `PASSKEYS_USER_HANDLE_SECRET`, που παίρνει την τιμή του `APP_KEY` αν δεν το ορίσετε. Πριν αλλάξετε το `APP_KEY`, ορίστε το `PASSKEYS_USER_HANDLE_SECRET` στο παλιό κλειδί, ώστε τα κλειδιά πρόσβασης που έχουν ήδη καταχωριστεί να κρατήσουν το μυστικό με το οποίο δημιουργήθηκαν.

## Η εφαρμογή

| Ρύθμιση | Προεπιλογή | Τι κάνει | Χώρος διαχείρισης |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | Το όνομα που εμφανίζεται στους τίτλους των σελίδων και στα email. | Όχι |
| `APP_DEBUG` | `false` | Εμφανίζει στην οθόνη τις λεπτομέρειες ενός σφάλματος. Κρατήστε το `false` σε μια εγκατάσταση που χρησιμοποιούν άνθρωποι, γιατί αυτές οι λεπτομέρειες περιλαμβάνουν μέρη των ρυθμίσεών σας. | Όχι |
| `APP_LOCALE` | `en` | Η γλώσσα που χρησιμοποιείται όταν τίποτα δεν λέει ποια θέλει ο αναγνώστης. | Όχι |
| `APP_FALLBACK_LOCALE` | `en` | Η γλώσσα που χρησιμοποιείται για μια φράση που δεν έχει μετάφραση. | Όχι |
| `APP_TRUSTED_HOSTS` | Καμία | Κανονικές εκφράσεις, χωρισμένες με κόμμα, που ονομάζουν τους κεντρικούς υπολογιστές στους οποίους απαντά η εγκατάσταση εκτός από αυτόν του `APP_URL` και τους υποτομείς του. Μόλις οριστεί, κάθε αίτημα για άλλον κεντρικό υπολογιστή απορρίπτεται. | Όχι |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Ορίστε το σε `true` όταν η εγκατάσταση εξυπηρετείται μέσω Cloudflare. Τα εύρη διευθύνσεών του θεωρούνται τότε αξιόπιστα, μαζί με το `APP_TRUSTED_PROXIES`. Τρέξτε `php artisan cloudflare:reload` αφού αλλάξετε κάποιο από τα δύο. | Όχι |
| `APP_PREVIOUS_KEYS` | Καμία | Προηγούμενες τιμές του `APP_KEY`, χωρισμένες με κόμμα. | Όχι |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | Πού κρατιέται η κατάσταση του `php artisan down`. | Όχι |
| `MONICA_INSTANCE` | Ο κεντρικός υπολογιστής του `APP_URL` | Το όνομα που αναφέρει η εγκατάσταση στο `/api/status`. | Όχι |
| `MONICA_VERSION` | Η έκδοση που έχει εγκατασταθεί | Η έκδοση που αναφέρει η εγκατάσταση στο `/api/status`. Μην το ορίσετε. | Όχι |
| `MONICA_COMMIT` | Το commit που έχει εγκατασταθεί | Το commit με το οποίο το `monica:setup` συγκρίνει για να αποφασίσει αν τα δεδομένα αναφοράς χρειάζονται ξανά φόρτωση. Μην το ορίσετε. | Όχι |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Πού βρίσκονται οι όροι χρήσης της εγκατάστασής σας. | Όχι |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Πού βρίσκεται η πολιτική απορρήτου της εγκατάστασής σας. | Όχι |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | Ο δημόσιος ιστότοπος στον οποίο οδηγεί η κεφαλίδα αυτού του οδηγού. | Όχι |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Αν οι μηχανές αναζήτησης μπορούν να καταχωρίζουν τις σελίδες που μπορεί να διαβάσει οποιοσδήποτε: αυτόν τον οδηγό, την τεκμηρίωση για προγραμματιστές και την αγορά. Κάθε άλλη σελίδα μένει εκτός, όποια τιμή κι αν έχει. | Όχι |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Καμία | Πόσες ημέρες κρατιούνται οι επισκέψεις ενός συνδέσμου κοινοποίησης. Αν μείνει κενό, κρατιούνται όλες. | Όχι |
| `MONICA_SUPPORT_ENABLED` | `false` | Αν οι χρήστες μπορούν να γράφουν στους διαχειριστές μέσα από το Monica. | Όχι |
| `MONICA_CHANGELOG_ENABLED` | `false` | Αν η εγκατάσταση εμφανίζει το «Τι νέο υπάρχει», με τις ψήφους και τα σχόλιά του. | Ναι |

## Βάση δεδομένων

| Ρύθμιση | Προεπιλογή | Τι κάνει |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` ή `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` για SQLite, αλλιώς `laravel` | Η διαδρομή του αρχείου SQLite ή το όνομα της βάσης δεδομένων. |
| `DB_HOST` | `127.0.0.1` | Ο κεντρικός υπολογιστής του διακομιστή της βάσης δεδομένων. |
| `DB_PORT` | `3306`, ή `5432` για PostgreSQL | Η θύρα του διακομιστή της βάσης δεδομένων. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, κενό | Ο λογαριασμός με τον οποίο συνδέεται το Monica. |
| `DB_URL` | Καμία | Ολόκληρη η σύνδεση ως μία διεύθυνση, στη θέση των παραπάνω ρυθμίσεων. |
| `DB_SOCKET` | Καμία | Ένα Unix socket, για MySQL και MariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` και `utf8mb4_unicode_ci` για MySQL και MariaDB, `utf8` για PostgreSQL | Το σύνολο χαρακτήρων και η συρραφή της σύνδεσης. |
| `MYSQL_ATTR_SSL_CA` | Καμία | Το αρχείο της αρχής πιστοποίησης, για σύνδεση με MySQL ή MariaDB μέσω TLS. |
| `DB_SSLMODE` | `prefer` | Πώς χρησιμοποιεί η PostgreSQL το TLS. |
| `DB_FOREIGN_KEYS` | `true` | Αν η SQLite επιβάλλει τα ξένα κλειδιά. Αφήστε το ενεργό. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Πόσο μπορεί να τρέχει το ερώτημα πίσω από μια έξυπνη λίστα σε MySQL, MariaDB ή PostgreSQL πριν εγκαταλειφθεί. Η SQLite δεν έχει τέτοιο όριο. |

Καμία από αυτές δεν αλλάζει από τον χώρο διαχείρισης.

## Συνεδρίες και κρυφή μνήμη

| Ρύθμιση | Προεπιλογή | Τι κάνει |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Πού κρατιούνται οι συνεδρίες: `database`, `file`, `redis` ή `memcached`. |
| `SESSION_LIFETIME` | `120` | Πόσα λεπτά διαρκεί μια συνεδρία χωρίς δραστηριότητα. |
| `SESSION_ENCRYPT` | `false` | Αν το περιεχόμενο μιας συνεδρίας κρυπτογραφείται εκεί όπου κρατιέται. |
| `SESSION_DOMAIN` | Καμία | Χρειάζεται μόνο για να μοιραστεί το cookie της συνεδρίας με υποτομείς. |
| `SESSION_SECURE_COOKIE` | Καμία | Ορίστε το σε `true` για να στέλνεται το cookie της συνεδρίας μόνο μέσω HTTPS. |
| `SESSION_COOKIE` | Το όνομα της εφαρμογής ακολουθούμενο από `-session` | Το όνομα του cookie της συνεδρίας. |
| `CACHE_STORE` | `database` | Πού κρατιέται η κρυφή μνήμη: `database`, `file`, `redis`, `memcached` ή `dynamodb`. |
| `CACHE_PREFIX` | Φτιάχνεται από το `APP_NAME` | Χρειάζεται μόνο όταν πολλές εφαρμογές μοιράζονται μία κρυφή μνήμη. |
| `PENNANT_STORE` | `database` | Πού κρατιέται η κατάσταση των σημαιών. Αφήστε το όπως είναι. |
| `REDIS_CLIENT` | `phpredis` | Η επέκταση της PHP με την οποία το Monica φτάνει στο Redis. Αφήστε το όπως είναι. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | Ο διακομιστής Redis, όταν η κρυφή μνήμη, οι συνεδρίες ή η ουρά χρησιμοποιούν Redis. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Καμία | Ο λογαριασμός με τον οποίο το Monica συνδέεται στο Redis. |
| `REDIS_URL` | Καμία | Ολόκληρη η σύνδεση με το Redis ως μία διεύθυνση. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Καμία | Ο τρόπος με τον οποίο η κρυφή μνήμη Redis αποθηκεύει τις τιμές της: `php`, `igbinary`, `msgpack` ή `json`, και μετά `lzf`, `zstd` ή `lz4`. Η επέκταση PHP Redis πρέπει να έχει μεταγλωττιστεί με αυτήν που θα επιλέξετε. Εκτελέστε `php artisan cache:clear` μετά την αλλαγή του ενός ή του άλλου. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | Ο διακομιστής Memcached, όταν η κρυφή μνήμη ή οι συνεδρίες τον χρησιμοποιούν. |

Καμία από αυτές δεν αλλάζει από τον χώρο διαχείρισης.

## Εργασίες στο παρασκήνιο

| Ρύθμιση | Προεπιλογή | Τι κάνει |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Πού περιμένουν οι εργασίες του παρασκηνίου: `database`, `redis`, `sqs` ή `sync`. Με το `sync`, τίποτα δεν περιμένει: η εργασία γίνεται κατά τη διάρκεια του αιτήματος που τη ζήτησε και δεν χρειάζεται εργάτης ουράς. Τόσο το `.env.example` όσο και η δημοσιευμένη εικόνα container ορίζουν `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Το όνομα της ουράς πίσω από καθεμία από τις τρεις προτεραιότητες με τις οποίες το Monica στέλνει τις εργασίες του. Αλλάξτε ένα όνομα ενώ η ουρά του είναι άδεια και έπειτα επανεκκινήστε τους εργάτες. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Πού καταγράφονται οι εργασίες που απέτυχαν. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | Η κύρια βάση δεδομένων, `jobs`, `default`, `90` | Η ουρά `database`: η σύνδεσή της, ο πίνακάς της, η προεπιλεγμένη ουρά της και πόσα δευτερόλεπτα περνούν πριν ξαναδοκιμαστεί μια εργασία που δεν ολοκληρώθηκε. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | Τα ίδια για την ουρά `redis`. |

Καμία από αυτές δεν αλλάζει από τον χώρο διαχείρισης.

## Email

| Ρύθμιση | Προεπιλογή | Τι κάνει | Χώρος διαχείρισης |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | Τι μεταφέρει το email: `smtp`, `resend`, `sendmail` ή `ses`. Το `log` δεν στέλνει τίποτα και γράφει κάθε email στο αρχείο καταγραφής. | Ναι |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | Ο διακομιστής SMTP. | Ναι |
| `MAIL_SCHEME` | Καμία | Το σχήμα της σύνδεσης SMTP, όπως `smtps`. | Ναι |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Καμία | Ο λογαριασμός του διακομιστή SMTP, από τον πάροχο email σας. | Ναι |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, η τιμή του `APP_NAME` | Η διεύθυνση και το όνομα από τα οποία στέλνεται το email. | Ναι |
| `RESEND_API_KEY` | Καμία | Το κλειδί του λογαριασμού σας στο Resend, από τον πίνακα ελέγχου του, όταν το `MAIL_MAILER` είναι `resend`. | Ναι |
| `RESEND_WEBHOOK_SECRET` | Καμία | Το μυστικό υπογραφής του webhook του Resend, από τον πίνακα ελέγχου του. Χωρίς αυτό, οι αναφορές παράδοσης που στέλνει το Resend αγνοούνται. | Ναι |
| `MAIL_URL` | Καμία | Ολόκληρη η σύνδεση SMTP ως μία διεύθυνση. | Όχι |
| `MAIL_EHLO_DOMAIN` | Ο κεντρικός υπολογιστής του `APP_URL` | Το όνομα με το οποίο συστήνεται το Monica στον διακομιστή SMTP. | Όχι |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | Η εντολή του μεταφορέα `sendmail`. | Όχι |
| `MAIL_LOG_CHANNEL` | Καμία | Το κανάλι καταγραφής στο οποίο γράφει ο μεταφορέας `log`. | Όχι |

Ο μεταφορέας `ses` χρησιμοποιεί τις ρυθμίσεις `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` και `AWS_DEFAULT_REGION` που αναφέρονται στα Αρχεία.

## Αρχεία

| Ρύθμιση | Προεπιλογή | Τι κάνει | Χώρος διαχείρισης |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Πού κρατιούνται τα αρχεία που ανεβάζονται: `local` για τον φάκελο `storage/app/private` της εγκατάστασης, `s3` για έναν κάδο. | Όχι |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Καμία | Τα διαπιστευτήρια του κάδου, από τον πάροχο αποθήκευσής σας. | Όχι |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Καμία | Ο κάδος και η περιοχή του. | Όχι |
| `AWS_ENDPOINT` | Καμία | Η διεύθυνση μιας υπηρεσίας αποθήκευσης που είναι συμβατή με το S3 και δεν είναι της Amazon. | Όχι |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Ορίστε το σε `true` για υπηρεσίες όπως το MinIO. | Όχι |
| `AWS_URL` | Καμία | Η δημόσια διεύθυνση του κάδου, όταν διαφέρει από το endpoint. | Όχι |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | Το μεγαλύτερο μεμονωμένο αρχείο που ανεβαίνει. Κρατήστε το κάτω από τα `upload_max_filesize` και `post_max_size` στις ρυθμίσεις της PHP. | Ναι |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Καμία | Η μεγαλύτερη πλευρά, σε pixel, που μπορεί να κρατήσει μια φωτογραφία JPEG, PNG ή WebP που προστίθεται σε πεδίο εικόνας. Μια μεγαλύτερη μικραίνει και αποθηκεύεται ως WebP, χωρίς τα δεδομένα EXIF, και το πρωτότυπο δεν κρατιέται. Αν μείνει κενό, κάθε φωτογραφία κρατιέται όπως ανέβηκε. | Όχι |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Πόσες ημέρες κρατιέται ένα αρχείο στο οποίο δεν δείχνει τίποτα πριν αφαιρεθεί. Κρατήστε το στις 30 ή περισσότερες, όσες ημέρες περιμένει στον κάδο ανακύκλωσης μια διαγραμμένη εγγραφή. | Ναι |

## Σύνδεση

| Ρύθμιση | Προεπιλογή | Τι κάνει | Χώρος διαχείρισης |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Αν μπορεί κάποιος να δημιουργήσει λογαριασμό. Όσοι έχουν ήδη έναν δεν επηρεάζονται. | Ναι |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Αν ένας επισκέπτης μπορεί να αφήσει μια διεύθυνση email για να περιμένει έναν λογαριασμό όσο οι εγγραφές είναι κλειστές. Ένας διαχειριστής τον δέχεται από τη **Λίστα αναμονής** του χώρου διαχείρισης. | Ναι |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Αν μπορεί κάποιος να συνδεθεί με έναν σύνδεσμο που του στέλνεται με email. | Ναι |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Πόσο λειτουργεί ένας σύνδεσμος σύνδεσης. | Ναι |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Πόσο μένει συνδεδεμένος όποιος επιλέγει «Να με θυμάσαι». | Ναι |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Πόσα δευτερόλεπτα διαρκεί μια επιβεβαίωση ταυτότητας πριν μια ευαίσθητη αλλαγή τη ζητήσει ξανά. | Όχι |
| `TURNSTILE_ENABLED` | `false` | Αν το Cloudflare Turnstile κρατά τα ρομπότ μακριά από τις δημόσιες φόρμες. | Όχι |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Καμία | Τα κλειδιά του widget Turnstile σας, από τον πίνακα ελέγχου του Cloudflare. | Όχι |
| `PASSKEYS_USER_HANDLE_SECRET` | Η τιμή του `APP_KEY` | Ένα μυστικό στο οποίο στηρίζονται τα κλειδιά πρόσβασης. Δείτε το κλειδί κρυπτογράφησης παραπάνω πριν αλλάξετε το `APP_KEY`. | Όχι |

### Σύνδεση μέσω εξωτερικού παρόχου

Ένας πάροχος προσφέρεται μόλις συμπληρωθούν όλες οι ρυθμίσεις του. Δημιουργήστε το αναγνωριστικό πελάτη και το μυστικό στη δική του κονσόλα και καταχωρίστε εκεί το `/sso/{name}/callback` ως διεύθυνση επιστροφής, κάτω από τη διεύθυνση της εγκατάστασής σας. Όλες αυτές οι ρυθμίσεις μπορούν να αλλάξουν από τον χώρο διαχείρισης.

| Πάροχος | `{name}` | Ρυθμίσεις |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` και `ENTRA_TENANT` (προεπιλογή `common`, που δέχεται οποιονδήποτε λογαριασμό Microsoft) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` και `OKTA_AUTH_SERVER` για έναν προσαρμοσμένο διακομιστή εξουσιοδότησης |
| Οποιοσδήποτε άλλος πάροχος OpenID Connect | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (το όνομα στο κουμπί), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, ή `APPLE_CLIENT_SECRET` στη θέση του κλειδιού |

Η Apple χρειάζεται το πακέτο `socialiteproviders/apple`, που δεν περιλαμβάνεται στη δημοσιευμένη εικόνα container. Χωρίς αυτό, η Apple δεν προσφέρεται.

Κάθε πάροχος διαβάζει επίσης μια διεύθυνση επιστροφής που σπάνια χρειάζεται να ορίσετε και που ο χώρος διαχείρισης δεν μπορεί να αλλάξει: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Υπενθυμίσεις και ειδοποιήσεις

| Ρύθμιση | Προεπιλογή | Τι κάνει | Χώρος διαχείρισης |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Πόσο μπροστά προετοιμάζονται οι ημερομηνίες των υπενθυμίσεων. | Ναι |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Πόσες φορές ξαναδοκιμάζεται μια ειδοποίηση που απορρίφθηκε. | Ναι |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Πόσες αποτυχίες απενεργοποιούν ένα κανάλι. | Ναι |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Πόσο κρατιέται μια ειδοποίηση. | Ναι |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Πόσο λειτουργεί ο κωδικός που αποδεικνύει έναν αριθμό τηλεφώνου. | Όχι |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Πόσες προσπάθειες επιτρέπει ένας κωδικός. | Όχι |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Πόσες φορές στέλνεται ένας κωδικός. | Όχι |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Πόσο περιμένει κάποιος πριν ζητήσει ξανά τον κωδικό. | Όχι |
| `TELEGRAM_BOT_TOKEN` | Καμία | Το διακριτικό του bot του Telegram της εγκατάστασής σας, από το BotFather. | Ναι |
| `TELEGRAM_BOT_URL` | Καμία | Η δημόσια διεύθυνση του bot, όπως `https://t.me/YourBot`. | Ναι |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Καμία | Το μυστικό που αποδεικνύει ότι μια κλήση προήλθε πράγματι από το Telegram. Δημιουργήστε το με `openssl rand -hex 32`. | Ναι |
| `VONAGE_KEY`, `VONAGE_SECRET` | Καμία | Τα διαπιστευτήρια του λογαριασμού σας στο Vonage, για μηνύματα κειμένου. Όποιος τρέχει την εγκατάσταση πληρώνει όσα στέλνονται. | Ναι |
| `VONAGE_SMS_FROM` | Καμία | Ο αποστολέας που βλέπει ο παραλήπτης. Ορισμένες χώρες απορρίπτουν ό,τι δεν είναι πραγματικός αριθμός. | Ναι |

Το Telegram χρειάζεται το πακέτο `laravel-notification-channels/telegram` και τα μηνύματα κειμένου χρειάζονται το `laravel/vonage-notification-channel`. Η δημοσιευμένη εικόνα container δεν περιλαμβάνει κανένα από τα δύο. Χωρίς το πακέτο του, ένα κανάλι εμφανίζεται στη λίστα και δηλώνει ότι δεν είναι διαθέσιμο.

## API, βοηθοί και τηλέφωνα

| Ρύθμιση | Προεπιλογή | Τι κάνει | Χώρος διαχείρισης |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Πόσα στοιχεία χωράει μια σελίδα μιας λίστας του API όταν ο καλών δεν ζητά τίποτα. | Ναι |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | Η μεγαλύτερη σελίδα που μπορεί να ζητήσει ένας καλών. | Ναι |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | Οι ίδιοι δύο αριθμοί για τη λίστα με τις συνόψεις επαφών. | Όχι |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Πόσες ημέρες κρατιέται η δραστηριότητα των ενσωματώσεων: κάθε αίτημα που έκαναν κλειδιά API, συνδεδεμένες εφαρμογές και βοηθοί AI. Το παλαιότερο `MONICA_MCP_CALL_RETENTION_IN_DAYS` εξακολουθεί να διαβάζεται όταν αυτό δεν έχει οριστεί. | Όχι |
| `LARAVELSABRE_ENABLED` | `true` | Αν τα τηλέφωνα και άλλες εφαρμογές μπορούν να συγχρονίζονται μέσω CardDAV και CalDAV. | Όχι |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Καμία | Η παλαιότερη έκδοση κάθε εφαρμογής κινητού που δέχεται η εγκατάσταση, όπως `1.2.0`. Αν είναι κενό, δέχεται κάθε έκδοση. | Όχι |

Τα κλειδιά που υπογράφουν τα διακριτικά των συνδεδεμένων βοηθών είναι δύο αρχεία, το `storage/oauth-private.key` και το `storage/oauth-public.key`. Το `php artisan monica:setup` τα δημιουργεί όταν λείπουν. Για να τα δώσετε μέσω του περιβάλλοντος, ορίστε τα `PASSPORT_PRIVATE_KEY` και `PASSPORT_PUBLIC_KEY`.

## Αναζήτηση

| Ρύθμιση | Προεπιλογή | Τι κάνει |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | Η μηχανή αναζήτησης: `database`, `meilisearch`, `typesense`, `algolia`, ή `null` για να απενεργοποιηθεί η αναζήτηση. Το `database` δεν χρειάζεται τίποτα άλλο και δεν ανέχεται τα λάθη πληκτρολόγησης. |
| `SCOUT_PREFIX` | Καμία | Ένα πρόθεμα για τα ονόματα των ευρετηρίων, όταν πολλές εγκαταστάσεις μοιράζονται μία μηχανή. |
| `SCOUT_QUEUE` | `true` | Αν οι εγγραφές ευρετηριάζονται στο παρασκήνιο. |
| `SCOUT_QUEUE_CONNECTION` | Η τιμή του `QUEUE_CONNECTION` | Η σύνδεση ουράς που χρησιμοποιεί η ευρετηρίαση. |
| `FULL_TEXT_INDEX` | `true` | Αν η μηχανή `database` χρησιμοποιεί τα ευρετήρια πλήρους κειμένου των MySQL, MariaDB και PostgreSQL. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, καμία | Ο διακομιστής Meilisearch και το κλειδί του. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, ένα κείμενο κράτησης θέσης | Ο διακομιστής Typesense και το κλειδί του. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Καμία | Τα αναγνωριστικά της εφαρμογής σας στο Algolia. |

Αφού επιλέξετε μηχανή, τρέξτε `php artisan monica:rebuild-search-index`. Το Meilisearch, το Typesense και το Algolia χρειάζονται το καθένα ένα πακέτο πελάτη και η δημοσιευμένη εικόνα container δεν περιλαμβάνει κανένα. Καμία από αυτές τις ρυθμίσεις δεν αλλάζει από τον χώρο διαχείρισης.

## Αρχεία καταγραφής και αναφορές σφαλμάτων

| Ρύθμιση | Προεπιλογή | Τι κάνει |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Πού πηγαίνουν τα αρχεία καταγραφής: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` ή `null`. Η δημοσιευμένη εικόνα container ορίζει `stderr`. |
| `LOG_STACK` | `single` | Τα κανάλια στα οποία γράφει το κανάλι `stack`, χωρισμένα με κόμμα. |
| `LOG_LEVEL` | `debug` | Το λιγότερο σοβαρό μήνυμα που κρατιέται. Τα `warning` ή `error` κρατούν μικρά τα αρχεία. |
| `LOG_DAILY_DAYS` | `14` | Πόσες ημέρες κρατά το κανάλι `daily`. |
| `SENTRY_LARAVEL_DSN` | Καμία | Η διεύθυνση του έργου σας στο Sentry. Τα σφάλματα στέλνονται εκεί μόλις οριστεί. Το `SENTRY_DSN` διαβάζεται όταν αυτό είναι κενό. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Καμία | Το περιβάλλον και η έκδοση που φέρει μια αναφορά σφάλματος. |
| `SENTRY_SAMPLE_RATE` | `1.0` | Το ποσοστό των σφαλμάτων που στέλνεται. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Καμία | Το ποσοστό των αιτημάτων που ιχνηλατείται και αναλύεται. Τίποτα δεν ιχνηλατείται όσο είναι κενά. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, καμία | Αν το Laravel Nightwatch παρακολουθεί την εγκατάσταση και το διακριτικό του λογαριασμού σας στο Nightwatch. Όσο είναι ενεργό, τρέξτε `php artisan nightwatch:agent` δίπλα στην εφαρμογή. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Το ποσοστό των αιτημάτων που ιχνηλατεί το Nightwatch. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Αν όσα μετέφερε μια φόρμα κρατιούνται σε ένα ίχνος. Αφήστε το ανενεργό: μια φόρμα που υποβάλλεται στο Monica είναι το βιβλίο διευθύνσεων κάποιου. |

Καμία από αυτές δεν αλλάζει από τον χώρο διαχείρισης.

## Ρυθμίσεις μόνο για το monicahq.com

Αυτές οι ρυθμίσεις διαμορφώνουν όσα πουλά το monicahq.com. Μια αυτοφιλοξενούμενη εγκατάσταση αγνοεί τα όρια και δεν προσφέρει τίποτα προς πώληση, γι’ αυτό μην τις ορίσετε.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

Τα τέσσερα όρια και το `CASHIER_CURRENCY` εμφανίζονται στην οθόνη **Ρυθμίσεις της εγκατάστασης** του χώρου διαχείρισης.

## Ρυθμίσεις μόνο για ανάπτυξη

Αυτές υπάρχουν για όσους εργάζονται στο ίδιο το Monica. Μην τις ορίσετε σε μια εγκατάσταση που χρησιμοποιούν άνθρωποι.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Το Laravel Telescope είναι ένα εργαλείο εντοπισμού σφαλμάτων, απενεργοποιημένο από προεπιλογή: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Ρυθμίσεις που μπορείτε να αφήσετε ως έχουν

Το Monica διαβάζει κι αυτές. Καθεμία ρυθμίζει μια υπηρεσία που αναφέρθηκε παραπάνω ή συνδέει ένα μέρος του πλαισίου, και η προεπιλογή της ταιριάζει σε μια εγκατάσταση. Αναφέρονται ώστε κάθε όνομα που διαβάζει το Monica να υπάρχει σε αυτή τη σελίδα. Τα αρχεία κάτω από το `config/` στο αποθετήριο λένε τι κάνει καθεμία.

- **Πιστοποίηση αυθεντικότητας.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Συνεδρίες.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Κρυφή μνήμη.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Άλλες υπηρεσίες email**, που χρειάζονται ένα πακέτο που το Monica δεν εγκαθιστά. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Άλλες ουρές.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, που το Monica δεν υποστηρίζει. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, για την εικόνα `main-octane-frankenphp`. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **Εφαρμογές MCP.** `OPENAI_APPS_CHALLENGE_TOKEN`, το διακριτικό που δίνει η OpenAI για να επαληθευτεί το domain του διακομιστή MCP. Αφήστε το κενό αν δεν δημοσιεύετε εφαρμογή.
- **Αρχεία καταγραφής.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Αναζήτηση.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Μηνύματα κειμένου.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
