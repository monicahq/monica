---
id: admin.moderation
title: Modera le proposte del mercato
description: Leggi ciò che qualcuno ha inviato al mercato, ammettilo nel catalogo o rifiutalo con un motivo, e scopri cosa viene comunicato all’autore.
slug: modera-le-proposte-del-mercato
section: gestisci-la-tua-istanza
last_updated: 2026-12-05
---

# Modera le proposte del mercato

Nulla raggiunge il mercato della tua istanza prima che un amministratore l’abbia letto. Questa pagina mostra dove attendono le proposte, come accettarne o rifiutarne una e cosa riceve l’autore.

*Per gli amministratori di un’istanza.*

@doc(marketplace.overview, "Il mercato") è il catalogo pubblico di modelli e sezioni che le persone hanno costruito e offrono a tutti gli altri sull’istanza.

## Per ora la coda è vuota

Le persone non possono ancora proporre nulla. La schermata in cui qualcuno condivide un modello dice **Scrivere un annuncio non è ancora possibile**, e nessuna impostazione dell’istanza lo apre prima. Finché la pubblicazione non è pronta, **Revisione del mercato** mostra **Nulla è in attesa**, e tutto ciò che segue descrive cosa farai quando arriveranno le proposte.

Il catalogo stesso è trattenuto dal flag `marketplace`. @doc(admin.flags) spiega come si attiva un flag.

## Dove attendono le proposte

Nello spazio di amministrazione, scegli **Revisione del mercato**, sotto **Da gestire**. La **Panoramica** dice anche quante proposte sono in attesa, con un link chiamato **Apri la moderazione**.

L’elenco contiene ogni versione che attende una decisione, la più vecchia per prima. Ogni autore invia una versione di un annuncio, quindi un annuncio già nel catalogo torna qui ogni volta che il suo autore invia una nuova versione. Una riga riporta il nome dell’annuncio, il suo autore, la sua categoria, il numero di versione, il giorno in cui è stata inviata e da quanto tempo attende.

## Leggi una proposta

::::steps
:::step title="Apri la proposta"
Scegli **Leggila** sulla sua riga. La parte alta della schermata ripete l’autore, la categoria, la versione e il giorno in cui è stata proposta.
:::

:::step title="Leggi cosa dice l’autore"
**Che cosa dice l’autore** contiene il **Riassunto** e la **Descrizione** che le persone leggeranno nel catalogo. Quando l’autore ha spiegato un aggiornamento, **Che cosa è cambiato in questa versione** lo mostra.
:::

:::step title="Leggi cosa installeranno le persone"
**Che cosa installeranno le persone** mostra la struttura che questa versione copia in un account, esattamente com’è stata proposta. È mostrata come testo strutturato (JSON), non come anteprima del modello. Controlla che corrisponda alla descrizione e che nessun campo contenga qualcosa che non dovrebbe essere pubblico.
:::

:::step title="Decidi"
**La tua decisione** contiene le due scelte descritte qui sotto.
:::
::::

:::warning
Una decisione è definitiva. Una volta che una versione è accettata o rifiutata, la schermata dice solo chi ha deciso, e lo spazio di amministrazione non ha alcun modo di annullarla.
:::

## Ammettila nel catalogo

Scegli **Ammettila nel catalogo**. Monica conferma con **È nel catalogo.**

- La versione diventa quella che le persone installano dal catalogo, da quel momento.
- Nessuno che abbia una versione precedente viene spostato. Una copia già installata resta esattamente com’è.
- L’autore riceve un’email con un titolo formato dal nome dell’annuncio seguito da **è nel mercato**. Indica la versione che è stata approvata e contiene un pulsante, **Guardala nel mercato**.

## Rifiutala

Scrivi il motivo in **Perché viene rifiutata**, poi scegli **Rifiuta questa versione**. Il motivo è obbligatorio e l’autore lo legge parola per parola, quindi scrivi ciò che dovrebbe correggere.

Ad esempio, Ross Geller propone la versione 2 di un modello chiamato Colleghi del museo, e un campo chiede un indirizzo di casa che la descrizione non menziona mai. Potresti scrivere: «Il campo Indirizzo di casa non è menzionato nella descrizione. Rimuovilo o spiega a cosa serve, poi invia una nuova versione.»

- La versione resta fuori dal catalogo.
- Quando una versione precedente dello stesso annuncio è già nel catalogo, quella versione resta lì e le persone continuano a installarla.
- L’autore riceve un’email che dice che la versione non è stata accettata e mostra il tuo motivo. Gli dice anche che nulla di ciò che ha costruito è stato toccato e nulla è stato rimosso dal suo account.

L’autore risponde a un rifiuto inviando una nuova versione, che torna in questa coda.

## Cosa viene conservato

Entrambe le decisioni vengono scritte nel **Registro degli amministratori**, con il tuo nome, il numero di versione e il nome dell’annuncio. L’annuncio conserva anche il nome dell’amministratore che ha deciso, ed è ciò che vede un altro amministratore quando apre una versione già decisa.

## Passi successivi

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
