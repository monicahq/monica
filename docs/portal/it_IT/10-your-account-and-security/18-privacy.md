---
id: concepts.privacy
title: Cosa conserva Monica e chi può vederlo
description: Scopri cosa Monica conserva su di te e sui tuoi contatti, cosa gli amministratori possono e non possono vedere, e cosa lascia il tuo account.
slug: privacy
section: il-tuo-account-e-la-sicurezza
last_updated: 2026-11-27
---

# Cosa conserva Monica e chi può vederlo

Cosa viene conservato su di te e sulle persone che registri, e chi può raggiungerlo.

## Il tuo account è solo tuo

Un account contiene una sola persona. Nessun altro vi accede, e nessuno entra nelle tue casseforti. Le persone di cui scrivi non vengono mai avvisate, e non hanno accesso a ciò che hai scritto. @doc(concepts.model) spiega l’idea.

## Cosa vede l’amministratore della tua Monica

Ogni istanza di Monica, monicahq.com compreso, ha amministratori che se ne occupano: i suoi account, il suo spazio di archiviazione e le sue impostazioni. Le loro schermate mostrano cos’è un account, mai cosa c’è nelle sue casseforti:

- **Vedono:** il tuo nome e il tuo indirizzo email, quando l’account è stato creato e quando ci si è acceduti l’ultima volta, come accedi e se l’autenticazione a due fattori è attiva, quante casseforti e quanti contatti hai, e quanto spazio di archiviazione usi.
- **Non vedono mai attraverso le loro schermate:** i tuoi contatti, ciò che hai scritto su di loro, i tuoi promemoria o i tuoi file.

Un assistente collegato al tuo account può anche inviare agli amministratori una segnalazione su uno strumento che non ha funzionato. Gli viene chiesto di omettere i dettagli delle tue casseforti, ma ciò che scrive dipende dall’assistente. Vedi @doc(security.assistants).

Ciò che un amministratore fa a un account, come disattivarlo, viene registrato a suo nome. Un amministratore può anche eliminare un account e tutto ciò che contiene, di solito perché il titolare lo ha chiesto all’assistenza. La registrazione di questo conserva il numero dell’account e nient’altro su di te.

## Cosa lascia il tuo account, e solo quando lo scegli

- **Un link di condivisione** mostra un contatto, con ciò che hai scelto, a chiunque lo possieda. @doc(sharing.what-a-link-shows) elenca esattamente cosa.
- **Un file vCard** contiene un contatto, compresi i campi contrassegnati come riservati. Vedi @doc(export.vcard).
- **Una chiave API o un assistente collegato** agisce a tuo nome, con il tuo accesso. Vedi @doc(integrations.overview).

## Campi contrassegnati come riservati

Un campo contrassegnato come riservato in un modello è nascosto sullo schermo finché non lo mostri. Viene escluso dai link di condivisione a meno che tu non lo includa, escluso dalla rubrica del telefono a meno che la chiave lo consenta, ed escluso dalle colonne dell’elenco delle persone. Non è un lucchetto: chiunque abbia effettuato l’accesso al tuo account può mostrarlo.

## Come vengono conservati i segreti

- **La tua password** è conservata rimescolata, quindi non può essere riletta, nemmeno da un amministratore.
- **L’abbinamento a due fattori e i codici di recupero** sono conservati cifrati.
- **I link di accesso, i link di condivisione e le chiavi API** sono conservati rimescolati. Per questo Monica mostra ogni chiave e ogni link di condivisione una sola volta.

## Cosa registra Monica su di te

I tuoi @doc(account.logs, "registri") conservano ogni azione sul tuo account, con la sua ora e il suo indirizzo internet, e una copia di ogni email che ti è stata inviata, senza i suoi link. Puoi leggerli in qualsiasi momento. Vengono eliminati insieme al tuo account.

## Chi è responsabile

Su monicahq.com il servizio lo gestiamo noi, e si applicano i nostri [termini](https://monicahq.com/terms) e la nostra [informativa sulla privacy](https://monicahq.com/privacy). Su un’istanza che qualcuno gestisce sul proprio server, è lui a detenere i tuoi dati e a decidere come vengono conservati e salvati.
