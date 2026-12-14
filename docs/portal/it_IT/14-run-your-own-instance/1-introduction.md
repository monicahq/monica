---
id: hosting.introduction
title: Gestisci la tua istanza
description: Scopri di cosa è fatta un’istanza di Monica, cosa cambia quando gestisci la tua e quale pagina leggere per ogni compito.
slug: gestisci-la-tua-istanza
section: gestisci-la-tua-istanza
last_updated: 2026-12-06
---

# Gestisci la tua istanza

Monica è open source e puoi eseguirne una copia su un tuo server. Quella copia si chiama istanza. Queste pagine sono per chi ne gestisce una.

*Per chi gestisce un’istanza ospitata in autonomia.*

## Lo stesso prodotto, senza i limiti

Un’istanza che gestisci tu è lo stesso Monica di monicahq.com. Nessuna funzione è riservata alla versione ospitata, e tutta questa guida vale per le persone che usano la tua istanza.

Cambiano i limiti. Una volta dichiarata come ospitata in autonomia, un account su di essa non ha limiti su casseforti, contatti o spazio di archiviazione, non viene proposto nulla in vendita e gli assistenti IA non vengono rallentati. @doc(reference.limits) elenca ogni numero e indica quali puoi modificare.

:::note
Un’istanza non è ospitata in autonomia finché non lo dichiari, impostando `MONICA_SELF_HOSTED` su `true`. Senza questa impostazione, a ogni account si applicano i limiti del piano gratuito di monicahq.com. Vedi @doc(hosting.configuration).
:::

## Due ruoli

Queste pagine si rivolgono a due persone, che spesso coincidono.

- **L’operatore** gestisce il server: installa Monica, ne imposta l’ambiente, lo mantiene in funzione e ne fa i backup.
- **L’amministratore** ha un account sull’istanza e dispone dell’accesso da amministratore. Lavora nello spazio di amministrazione, dentro Monica, e non ha mai bisogno di una shell.

Ogni pagina indica sotto il primo paragrafo a quale dei due è rivolta.

## Di cosa è fatta un’istanza

- **L’applicazione web.** Monica stessa, scritta in PHP, che risponde nel browser, all’API e ai telefoni che si sincronizzano con essa.
- **Un database.** SQLite, MySQL, MariaDB o PostgreSQL. Contiene tutto ciò che le persone registrano.
- **Un worker della coda.** Un processo che svolge lavoro in background, come l’invio di un’email, in modo che nessuno debba attenderlo davanti a una schermata.
- **Uno scheduler.** Un processo che avvia operazioni a orari stabiliti. Consegna le notifiche in scadenza ogni cinque minuti e fa pulizia ogni notte.
- **La posta in uscita.** Monica invia per email link di accesso, avvisi di sicurezza e promemoria. Finché non configuri un servizio di posta, scrive ogni email nel proprio registro e non ne invia nessuna.
- **L’archiviazione dei file.** I file e le foto che le persone allegano, sul disco del server per impostazione predefinita, oppure in un bucket compatibile con S3.
- **Un motore di ricerca.** Facoltativo. Senza di esso, Monica cerca nel proprio database.

## La licenza

Monica è pubblicata con la GNU Affero General Public License, versione 3 o successiva (`AGPL-3.0-or-later`). Puoi eseguirla, studiarla e modificarla. Se permetti ad altre persone di usare una versione che hai modificato, la licenza ti chiede di offrire loro il sorgente delle tue modifiche. Il testo completo si trova nel file `LICENSE.md` del repository.

## Configura la tua istanza

1. @doc(hosting.configuration). Ogni impostazione che dai a Monica tramite il suo ambiente.
2. @doc(hosting.install). Installa un’istanza con Docker Compose o dai sorgenti.

## Amministra la tua istanza

3. @doc(admin.first-administrator). Nessuno è amministratore finché non ne nomini uno.
4. @doc(admin.overview). Cosa può fare un amministratore e cosa non può mai fare.
5. @doc(admin.configuration). Cambia un’impostazione senza toccare il server.
6. @doc(admin.accounts). Archiviazione, accesso, disattivazione ed eliminazione.
7. @doc(admin.moderation). Esamina ciò che le persone inviano al mercato.
8. @doc(admin.flags). Decidi chi vede una funzione ancora in costruzione.
9. @doc(admin.other-areas). Richieste di assistenza, segnalazioni degli agenti, feedback sulle novità e fatturazione.

:::note
Questa sezione è ancora in fase di scrittura. Non copre ancora email, archiviazione dei file, opzioni di accesso, ricerca, backup, aggiornamenti e monitoraggio.
:::
