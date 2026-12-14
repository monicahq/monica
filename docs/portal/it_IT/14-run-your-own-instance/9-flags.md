---
id: admin.flags
title: Attiva e disattiva i flag
description: Scopri cos’è un flag e attivalo o disattivalo per ogni account o per un solo account, dallo spazio di amministrazione o dalla riga di comando.
slug: attiva-e-disattiva-i-flag
section: gestisci-la-tua-istanza
last_updated: 2026-12-05
---

# Attiva e disattiva i flag

Un flag tiene fuori vista una funzionalità ancora in costruzione finché non la attivi. Questa pagina spiega cosa sono i flag e come attivarne uno per tutti o per un solo account.

*Per gli amministratori di un’istanza.*

## Cos’è un flag

Alcune parti di Monica escono prima di essere finite. Ognuna sta dietro un flag, e un flag è disattivato finché un amministratore non lo attiva. Puoi provare una funzionalità prima sul tuo account, poi darla a tutti quando ti fidi.

:::note
Su una nuova istanza ogni flag tranne `mcp-server` è disattivato per ogni account. Le funzionalità dietro gli altri sono assenti per tutti sulla tua istanza finché non le attivi.
:::

Un flag riguarda la prontezza e nient’altro. Non dipende mai da un piano e funziona allo stesso modo su un’istanza self hosted come ovunque altrove.

I flag sono temporanei. Quando una funzionalità è finita, una nuova versione di Monica la dà a tutti e il suo flag scompare. L’elenco cambia quindi da una versione all’altra e può essere vuoto. Al momento della scrittura contiene nomi come `groups`, `carddav` e `vcard-export`. Considerali solo come esempi.

## Cosa vedono le persone quando un flag è disattivato

Chi ha il flag disattivato non vede nulla della funzionalità: nessuna voce di menu, nessun pulsante, nessuna pagina. Monica non la mostra in grigio.

Disattivare un flag non elimina nulla. Ciò che le persone hanno creato con la funzionalità viene conservato e ritorna quando il flag viene riattivato.

## Apri la schermata Flag delle funzionalità

Scegli **Spazio di amministrazione** nella barra in alto, poi **Flag delle funzionalità**, sotto **Istanza** nella barra laterale.

La schermata elenca ogni flag con il suo nome. Sotto il nome, una riga come «Attivato per 3 su 12 account» dice a quanti account è attivo. Un’etichetta dice **Attivato per tutti gli account** oppure **Disattivato per tutti gli account**. Se la schermata dice **Nessun flag dichiarato**, ogni funzionalità della tua istanza è già disponibile per tutti.

## Attiva un flag per ogni account

::::steps
:::step title="Scegli il flag"
Accanto al flag, scegli **Attiva per tutti gli account**.
:::

:::step title="Leggi cosa fa"
Una scheda dice cosa sta per succedere. Scegli **Attivalo**.
:::

:::step title="Conferma che sei tu"
Inserisci la password, usa una passkey se ne hai una, oppure scegli **Inviami un collegamento per confermare**. Per un po’ non ti viene chiesto di nuovo.
:::
::::

La funzionalità compare per ogni account dalla prossima pagina che ogni persona apre. Anche gli account creati più tardi la hanno.

Per ritirarla, scegli **Disattiva per tutti gli account**, poi **Disattivalo**.

:::warning
Disattivare un flag per ogni account toglie la funzionalità a tutti in una volta, dalla prossima pagina che aprono. I loro dati vengono conservati, ma non possono raggiungerli finché il flag non è di nuovo attivo.
:::

## Attiva un flag per un solo account

Supponiamo che Rachel Green abbia chiesto di provare una funzionalità prima di tutti gli altri.

Apri **Conti** nella barra laterale e scegli il suo account (vedi @doc(admin.accounts)). Nella sezione **Flag delle funzionalità**, ogni flag mostra **Acceso** o **Disattivata** per questo account. Scegli **Attiva** o **Disattiva**. La modifica è immediata, e questa non chiede alcuna password.

Il link **Flag per tutti gli account** in quella sezione ti riporta alla schermata principale.

## Vince l’ultimo interruttore

Un flag attivato per un solo account vale per quell’account soltanto, finché qualcuno non attiva il flag per ogni account. Attivarlo per ogni account sostituisce ogni scelta fatta per un singolo account, in entrambe le direzioni.

Ad esempio, attivi `groups` per Rachel, poi lo disattivi per ogni account. Anche Rachel lo perde. Attivalo di nuovo per lei e solo lei lo avrà.

## Dalla riga di comando

Due comandi fanno lo stesso da un terminale sul server. Non chiedono alcuna password.

`monica:list-flags` mostra ogni flag, se è attivo per ogni account e quanti account lo hanno:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

Un’istanza reale elenca più flag di questo esempio abbreviato. Senza alcun flag, il comando risponde `No flag is declared.`

`monica:switch-flag` accetta il nome del flag, poi `on` oppure `off`, poi esattamente una di due opzioni: `--email=` con l’indirizzo della persona il cui account intendi, oppure `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

Il comando rifiuta un flag che non esiste, un indirizzo che nessuno usa sull’istanza, uno stato diverso da `on` o `off` e una chiamata con entrambe le opzioni o con nessuna. L’indirizzo viene confrontato senza distinguere le maiuscole.

## L’interruttore del server MCP

Un flag è diverso: `mcp-server`. Non aspetta di essere finito. È attivo dall’inizio e resta nell’elenco per sempre. È il tuo modo di ritirare il server MCP, che permette agli assistenti IA di raggiungere un account (vedi @doc(security.assistants)), da un account o da tutti.

Quando è disattivato per un account, gli assistenti non possono più raggiungere quell’account, nessun nuovo assistente può essere collegato e le pagine sul server MCP spariscono. Gli assistenti già collegati vengono conservati e la persona legge nelle sue impostazioni di sicurezza che il server MCP al momento non è disponibile.

## Cosa viene registrato

Ogni interruttore viene scritto nel **Registro degli amministratori**, con il nome del flag e, per un singolo account, il nome della persona. Anche un interruttore azionato dalla riga di comando vi viene scritto.

## Passi successivi

- @doc(admin.accounts) per aprire un account e vedere i suoi flag.
- @doc(admin.configuration) per le impostazioni che non sono flag.
- @doc(admin.overview) per il resto dello spazio di amministrazione.
