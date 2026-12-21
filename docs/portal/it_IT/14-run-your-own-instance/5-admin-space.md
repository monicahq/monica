---
id: admin.overview
title: A cosa serve lo spazio di amministrazione
description: Capisci cosa può fare un amministratore nello spazio di amministrazione, cosa contiene ogni area, cosa resta fuori portata e come ogni azione viene registrata.
slug: spazio-di-amministrazione
section: gestisci-la-tua-istanza
last_updated: 2026-12-20
---

# A cosa serve lo spazio di amministrazione

Lo spazio di amministrazione è il luogo dove ti prendi cura dell’istanza nel suo insieme: gli account che contiene, ciò che le persone inviano, le sue impostazioni e il suo registro delle decisioni. Questa pagina spiega cosa fa ogni area e cosa un amministratore non può mai fare.

*Per gli amministratori di un’istanza.*

## L’istanza, non le casseforti

Ognuno su Monica ha un account tutto suo, e ciò che vi conserva è solo suo. Un amministratore ha una capacità in più oltre al proprio account: governare l’istanza. È l’unica capacità elevata che Monica ha.

Entri con il pulsante **Spazio di amministrazione** nella barra in alto e torni al tuo account con **Esci dallo spazio di amministrazione**. Mentre sei dentro, un banner te lo ricorda: «Stai guardando l’istanza, non il tuo conto. Qualsiasi cosa modifichi qui si applica a ogni account.»

Per entrare la prima volta, vedi @doc(admin.first-administrator).

## Le aree

Lo spazio di amministrazione si apre su **Panoramica**. Conta ciò che l’istanza contiene da quando è stata installata (account, persone, casseforti, contatti, archiviazione ed email inviate), quante proposte del mercato attendono una decisione, quante persone hanno acceduto o si sono iscritte di recente e che fine hanno fatto le email inviate dall’istanza: consegnate, respinte, segnalate come spam o ancora in viaggio. **Conta di nuovo** aggiorna i numeri.

Le altre aree sono raggruppate in base a ciò che vi fai.

**Da gestire** contiene ciò che attende una decisione:

- **Revisione del mercato**: i modelli che le persone hanno proposto al @doc(marketplace.overview, "mercato"), che tu approvi o rifiuti. Vedi @doc(admin.moderation).
- **Segnalazioni degli agenti**: i problemi che gli agenti IA hanno incontrato lavorando nell’account di qualcuno, ciascuno con ciò che era stato chiesto e la correzione che l’agente suggerisce.
- **Lista d’attesa**: gli indirizzi che i visitatori hanno lasciato per attendere un account mentre la registrazione è chiusa. Ammetterne uno invia a quella persona un’email con un link per creare il suo account.

**Persone** contiene chi c’è sull’istanza:

- **Conti**: cerca un account, cambia i suoi limiti, disattivalo o eliminalo. Vedi @doc(admin.accounts).
- **Amministratori**: tutti coloro che possono raggiungere lo spazio di amministrazione, e il luogo dove concedere o revocare quell’accesso.

**Istanza** contiene come funziona l’istanza:

- **Impostazioni dell’istanza**: ciò che governa l’istanza, modificato senza toccare il server. Vedi @doc(admin.configuration).
- **Motore di ricerca**: quale motore di ricerca usa l’istanza, se risponde e cosa contiene ogni indice.
- **Fatturazione**: se l’istanza può incassare un pagamento tramite Stripe e cosa ha portato la fatturazione. Un’istanza self hosted non incassa pagamenti, quindi la schermata non ha nulla da mostrare.
- **Flag delle funzionalità**: funzionalità ancora in costruzione, attivate per ogni account o per uno solo. Vedi @doc(admin.flags).
- **Registro degli amministratori**: la registrazione di tutto ciò che viene fatto nello spazio di amministrazione.

@doc(admin.other-areas) tratta le aree che non hanno una pagina propria.

## Aree che compaiono solo quando sono attivate

Due aree sono assenti finché la funzionalità che le sostiene non è attiva. Entrambe sono disattivate per impostazione predefinita.

- **Richieste di assistenza** compare sotto **Da gestire** quando le persone possono scrivere agli amministratori dall’interno di Monica. Lì leggi ogni richiesta e rispondi. Si attiva con `MONICA_SUPPORT_ENABLED`.
- **Feedback sul registro delle modifiche** compare quando l’istanza mostra Novità. Contiene i commenti e i voti che le persone vi hanno lasciato. Si attiva con `MONICA_CHANGELOG_ENABLED`, oppure da **Impostazioni dell’istanza**.

Finché una di esse è disattivata, le sue schermate rispondono «non trovato», anche a un amministratore. @doc(hosting.configuration) elenca entrambe le impostazioni.

## Cosa un amministratore non può mai fare

Monica promette alle persone che ciò che registrano della loro vita resta loro. Lo spazio di amministrazione è costruito attorno a questa promessa.

- Leggere ciò che c’è dentro una cassaforte. Vedi cos’è un account: chi c’è, come accede, quante casseforti e contatti contiene, quanta archiviazione usa. Non vedi mai un contatto, una nota, un campo o un file conservato in una cassaforte, e nessuna schermata rimanda a uno di essi. Ciò che ti arriva è ciò che una persona ha scelto di inviare: il testo e i file di una richiesta di assistenza, e una segnalazione di un agente, che l’agente formula senza nomi né dettagli della cassaforte.
- Accedere come qualcun altro. Lo spazio di amministrazione non ha alcun modo di agire come un’altra persona o di aprire il suo account.
- Darti l’accesso, o togliertelo. L’accesso viene da un altro amministratore o dalla riga di comando, e solo un altro amministratore può revocarlo.
- Disattivare o eliminare il tuo account da qui. Questo evita che un amministratore si chiuda fuori per errore.
- Cambiare il registro. Nulla nel registro degli amministratori può essere modificato o rimosso.

@doc(concepts.privacy) spiega lo stesso confine dal punto di vista delle persone che usano la tua istanza.

## Chi può raggiungerlo

Solo un amministratore che può accedere. Per tutti gli altri, ogni indirizzo dello spazio di amministrazione risponde «non trovato», come se non esistesse: un visitatore, una persona con un account ordinario e un amministratore il cui account è stato disattivato.

Alcune modifiche ti chiedono prima di confermare che sei tu, con la tua password, una passkey o un link inviato per email, perché riguardano ogni account: cambiare un’impostazione dell’istanza, attivare un flag per ogni account e ricostruire un indice di ricerca.

## Il registro degli amministratori

Ogni azione compiuta nello spazio di amministrazione viene scritta nel **Registro degli amministratori**, dalla più recente, con chi l’ha fatta e quando. Le voci sono raggruppate per giorno. Puoi restringere il registro a un solo amministratore, e la pagina di un account ha un pulsante, **Vedi il registro di questo conto**, che lo restringe a quell’account.

Il registro riporta:

- l’approvazione o il rifiuto di una proposta del mercato;
- la disattivazione, la riattivazione o l’eliminazione di un account, e la modifica del suo limite di archiviazione o dell’accesso a vita;
- la concessione o la revoca dell’accesso da amministratore, anche dalla riga di comando;
- la modifica di un’impostazione dell’istanza o il suo ripristino, e la registrazione del bot Telegram;
- l’attivazione di un flag, per un account o per ogni account;
- l’avvio della ricostruzione di un indice di ricerca e la nuova lettura del catalogo di Stripe;
- la risposta a una richiesta di assistenza, la modifica del suo stato o una nota lasciata su di essa;
- la revisione, il nascondimento o la risposta a un commento su Novità;
- la modifica dello stato di una segnalazione di un agente, o una nota lasciata su di essa.

Quando un account viene eliminato, il registro conserva il suo numero di account e nient’altro su chi ne fosse il titolare.

:::note
Le voci vengono scritte in background, dal queue worker. Se una nuova azione non compare nel registro, controlla che il worker sia in funzione.
:::
