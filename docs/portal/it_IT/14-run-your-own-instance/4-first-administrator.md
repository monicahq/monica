---
id: admin.first-administrator
title: Diventa amministratore
description: Designa il primo amministratore della tua istanza dalla riga di comando, poi concedi e revoca l’accesso da amministratore dallo spazio di amministrazione.
slug: diventa-amministratore
section: gestisci-la-tua-istanza
last_updated: 2026-12-05
---

# Diventa amministratore

Una nuova istanza non ha alcun amministratore. Questa pagina ti mostra come designare il primo dalla riga di comando, e come dare lo stesso accesso a un’altra persona, o toglierlo, in seguito.

*Per chi gestisce un’istanza self hosted.*

## Perché serve un comando

Nessuno diventa amministratore iscrivendosi, nemmeno la prima persona che crea un account. Finché non esegui il comando qui sotto, lo @doc(admin.overview, "spazio di amministrazione") risponde «non trovato» a tutti.

Il comando funziona solo su un account che esiste già, quindi crei prima il tuo, come fa chiunque altro.

:::note
L’unica eccezione è l’account di esempio. Popolare il database su un’istanza che non è in produzione crea Monica Geller e la rende amministratrice.
:::

## Designa il primo amministratore

::::steps
:::step title="Crea il tuo account"
Apri la tua istanza in un browser e iscriviti. @doc(start.create-account) ti accompagna passo dopo passo.
:::

:::step title="Esegui il comando"
Sul server, dalla cartella in cui Monica è installata, esegui il comando con l’indirizzo usato per l’iscrizione:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

`--email` è l’unica opzione. Le lettere maiuscole nell’indirizzo non contano.
:::

:::step title="Apri lo spazio di amministrazione"
Ricarica Monica nel browser. Un pulsante **Spazio di amministrazione** compare ora nella barra in alto, accanto a **Impostazioni account**. Sceglilo.
:::
::::

Quando ha funzionato, il comando risponde con il tuo nome:

```
Monica Geller now administers this instance.
```

Rifiuta in due casi e in nessuno dei due cambia nulla:

| Il comando risponde | Cosa significa |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Nessun account ha quell’indirizzo. Controlla l’ortografia, oppure iscriviti prima. |
| `Monica Geller already administers this instance.` | Quella persona è già un amministratore. |

## Dai l’accesso da amministratore a qualcun altro

Una volta dentro, non hai più bisogno della riga di comando. La persona deve già avere un account sulla tua istanza, perché nessuno viene invitato nello spazio di amministrazione dall’esterno.

::::steps
:::step title="Apri l’elenco degli amministratori"
Nello spazio di amministrazione, scegli **Amministratori**.
:::

:::step title="Avvia la concessione"
Sotto **Aggiungi un amministratore**, scegli **Concedi l’accesso da amministratore**.
:::

:::step title="Indica la persona"
Scrivi l’indirizzo del suo account in **Il suo indirizzo**, poi scegli **Concedila**.
:::
::::

Vede il pulsante **Spazio di amministrazione** a partire dalla pagina successiva. L’elenco mostra chi ha concesso l’accesso e quando. Per il primo amministratore, riporta «designato dalla console».

Prima di concederlo, sappi cosa stai dando. Un amministratore può cercare qualsiasi account, disattivarlo o eliminarlo, e cambiare il comportamento dell’intera istanza. Non può vedere ciò che è contenuto in una cassaforte. @doc(admin.overview) descrive i limiti.

Se l’indirizzo non appartiene a nessuno, il modulo risponde «Nessuno su questa istanza usa quell’indirizzo.»

## Togli l’accesso da amministratore

:::warning
Revocare l’accesso ha effetto immediato. La persona perde ogni schermata dello spazio di amministrazione, anche quella che ha già aperta.
:::

Nella schermata **Amministratori**, scegli **Revoca** accanto alla persona, poi **Revocala**. Il suo account e tutto ciò che contiene restano come prima. Potrai concedere di nuovo l’accesso in seguito.

Due regole evitano che un’istanza perda il suo ultimo amministratore:

- Non puoi revocare il tuo stesso accesso. La tua riga riporta **Questo sei tu** e non ha alcun pulsante. Deve farlo un altro amministratore.
- Finché è elencato un solo amministratore, nessuno mostra un pulsante **Revoca**, e la schermata dice: «C’è un solo amministratore su questa istanza, quindi l’accesso non può essere revocato a nessuno. Concedilo prima a una seconda persona.»

Se perdi l’accesso all’unico account amministratore, esegui di nuovo il comando per un altro account.

## Quando un amministratore è disattivato

Un amministratore il cui account è stato disattivato (vedi @doc(admin.accounts)) non può accedere, quindi non può raggiungere lo spazio di amministrazione. Resta nell’elenco **Amministratori**, contrassegnato da **Non può accedere**. Il suo accesso è conservato, non revocato: funziona di nuovo non appena il suo account viene riattivato.

Per la stessa ragione, non puoi nemmeno disattivare il tuo account.

Poi leggi @doc(admin.overview) per vedere a cosa serve ogni area, quindi rivedi @doc(admin.configuration, "le impostazioni dell’istanza").
