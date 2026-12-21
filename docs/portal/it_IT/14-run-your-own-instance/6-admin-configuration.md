---
id: admin.configuration
title: Modifica le impostazioni dell’istanza dallo spazio di amministrazione
description: Modifica un’impostazione della tua istanza dallo spazio di amministrazione, riportala al valore del deployment, leggi gli avvisi e registra il bot Telegram.
slug: modifica-le-impostazioni-dell-istanza
section: gestisci-la-tua-istanza
last_updated: 2026-12-20
---

# Modifica le impostazioni dell’istanza dallo spazio di amministrazione

La schermata **Impostazioni dell’istanza** ti permette di cambiare il comportamento della tua istanza senza un terminale e senza un riavvio. Questa pagina mostra come cambiare un’impostazione, come ripristinarla e cosa ti dice la schermata lungo il percorso.

*Per gli amministratori di un’istanza.*

Ogni impostazione di questa schermata ha anche una variabile d’ambiente. @doc(hosting.configuration) le elenca tutte, con i loro valori predefiniti. Usa la schermata quando vuoi un cambiamento subito, e l’ambiente quando vuoi che sia scritto insieme al resto del tuo deployment.

## Apri la schermata

Scegli **Spazio di amministrazione** nella barra in alto, poi **Impostazioni dell’istanza**, sotto **Istanza** nella barra laterale. Se non vedi **Spazio di amministrazione**, non sei ancora un amministratore: vedi @doc(admin.first-administrator).

Le impostazioni sono ordinate in gruppi: **Questa istanza**, **Conti**, **Accesso**, **Accesso tramite un fornitore esterno**, **Promemoria e notifiche**, **File**, **API**, **Novità** e **Servizi in uscita**. Sotto di essi vengono il pannello **Bot Telegram** e, quando contiene qualcosa, **Non più usato**.

## Cosa mostra ogni impostazione

Ogni impostazione è una riga, con una frase che dice cosa decide e un campo che contiene il valore che la tua istanza segue ora. Accanto a essi:

- **Variabile d’ambiente**: il nome della variabile che fornisce il valore quando nessuno l’ha cambiato qui, ad esempio `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Ripristina**: questo pulsante c’è solo quando il valore è stato cambiato in questa schermata. Un’impostazione che non lo ha funziona ancora con il valore del deployment.
- Una frase come «Questa istanza è stata distribuita con 5. Quel valore non è più quello applicato.», quando il valore salvato qui differisce da quello dell’ambiente.

## Cambia un’impostazione

Supponiamo che i link di accesso scadano troppo in fretta per le persone della tua istanza. Per impostazione predefinita un link funziona per 5 minuti, e tu ne vuoi 15.

::::steps
:::step title="Trova l’impostazione"
Sotto **Accesso**, trova «Per quanto tempo un link di accesso resta utilizzabile.»
:::

:::step title="Scrivi il nuovo valore"
Sostituisci il valore con `15`, poi scegli **Salva**. Un’impostazione che può essere attiva o disattivata offre **Sì** e **No** al posto di un campo.
:::

:::step title="Conferma che sei tu"
Una scheda chiamata **Conferma che sei tu** ti chiede la password. Puoi anche usare una passkey, se ne hai una, oppure scegliere **Inviami un collegamento per confermare** per ricevere un link per email. Una volta confermato, Monica salva l’impostazione. Per un po’ non ti viene chiesto di nuovo.
:::
::::

La modifica si applica a ogni account. Vale dalla prossima pagina che qualcuno apre, e il lavoro in background la recepisce entro circa un minuto. Il lavoro già in corso termina con il vecchio valore.

Monica rifiuta un valore privo di senso e dice perché sotto il campo. Un numero deve essere intero e almeno 1. La dimensione predefinita di pagina dell’API non può superare la sua pagina più grande, e il limite di archiviazione gratuita non può superare quello a pagamento.

## Ripristina un’impostazione

Un valore salvato qui prevale sulla variabile d’ambiente finché resta memorizzato. Modificare l’ambiente non ha alcun effetto su quell’impostazione finché non rimuovi il valore memorizzato.

Per rimuoverlo, scegli **Ripristina**, poi **Ripristinalo**, e conferma che sei tu. L’istanza torna al valore fornito dal suo deployment e il pulsante **Ripristina** scompare.

## Segreti

Un segreto, come la password del tuo server di posta, non viene mai mostrato di nuovo. Il campo resta vuoto e la schermata dice solo «Un segreto è impostato. Non viene mai mostrato di nuovo.» oppure «Nessun segreto è impostato.»

Per sostituire un segreto, scrivi il nuovo, ad esempio `your-new-secret`, e salva. Salvare un campo vuoto mantiene il segreto com’è. Per eliminare un segreto memorizzato qui, scegli **Svuota**, poi **Cancellalo**. Se l’ambiente fornisce un segreto, l’istanza usa di nuovo quello.

## Impostazioni che non puoi cambiare qui

Un’impostazione che non puoi cambiare resta sulla schermata, con il motivo sotto:

- «Stabilito dal deployment di questa istanza.» L’impostazione descrive il deployment stesso. Se l’istanza sia self hosted è l’unica impostazione di questo tipo, e lo decide solo l’ambiente.
- «Non disponibile su questo server, perché il suo pacchetto non è installato.» L’impostazione appartiene a qualcosa che richiede un pacchetto opzionale: Telegram, i messaggi di testo o uno dei provider di accesso esterni. Installa prima il pacchetto.

## Avvisi prima di una modifica rischiosa

Alcune modifiche tolgono qualcosa. Per queste, il primo clic su **Salva** mostra un avviso e scegli **Salva** di nuovo per procedere.

| Modifica | Cosa succede |
| --- | --- |
| Disattivare i link di accesso | I link già inviati per email smettono di funzionare, e chi ne ha uno ha bisogno di un altro modo per entrare. |
| Aprire la registrazione | Chiunque raggiunga l’istanza può creare un account finché non la richiudi. |
| Disattivare le testimonianze | Nessuno potrà più condividere o modificare una testimonianza. |
| Conservare le notifiche per meno mesi | Le notifiche più vecchie vengono rimosse alla prossima pulizia, definitivamente. |
| Conservare i file non collegati per meno giorni | I file scollegati da più tempo possono essere rimossi, e ripristinare un elemento non li riporta più indietro. |
| Sostituire il token o il segreto del bot Telegram | Telegram smette di raggiungere l’istanza finché non registri di nuovo il bot. |

L’avviso su Telegram compare solo mentre il bot è registrato e aggiornato.

## Il pannello del bot Telegram

Le persone collegano Telegram parlando con un bot, e Telegram inoltra ciò che dicono solo quando conosce l’indirizzo della tua istanza. Il pannello **Bot Telegram** comunica quell’indirizzo a Telegram.

Il pannello mostra se il bot è registrato e da quando, e l’**Indirizzo comunicato a Telegram**. Se qualcosa è cambiato dopo la registrazione (l’indirizzo dell’istanza, il token del bot o il segreto), dice che la registrazione non è aggiornata e ti chiede di registrare di nuovo.

:::note
Telegram richiede il pacchetto `laravel-notification-channels/telegram`, che l’immagine Docker non include. Senza di esso, le tre impostazioni di Telegram sono in sola lettura e i pulsanti del pannello non fanno nulla.
:::

1. Sotto **Servizi in uscita**, salva il token del tuo bot.
2. Scegli **Genera un segreto**. Monica memorizza un nuovo segreto casuale, che Telegram usa per dimostrare le sue chiamate. Non lo vedi mai. Se una registrazione si basa sul segreto attuale, un avviso ti chiede di scegliere **Genera un segreto** una seconda volta.
3. Scegli **Registra presso Telegram** e conferma che sei tu.

Quando **Registra presso Telegram** non è disponibile, il pannello dice cosa manca: «Imposta prima il token del bot.», «Imposta prima il segreto.», oppure che Telegram chiama solo un indirizzo HTTPS raggiungibile da internet. Se l’indirizzo del bot è vuoto, la registrazione lo compila con ciò che Telegram riporta.

**Verifica con Telegram** non cambia nulla e richiede solo il token. Ti dice dove Telegram invia ora i messaggi (a questa istanza, altrove o da nessuna parte) e se l’ultima consegna è fallita. Non può confermare il segreto, perché Telegram non dice quale conservi.

## Valori non più usati

Quando una versione più recente di Monica elimina un’impostazione, un valore che avevi salvato per essa resta memorizzato e nulla lo legge più. Monica lo conserva e lo elenca sotto **Non più usato** con il suo nome, così un aggiornamento non rimuove mai in silenzio una tua decisione.

Per riordinare la schermata, scegli **Rimuovi**, poi **Toglilo**, e conferma che sei tu. Questo non cambia nulla nel comportamento dell’istanza.

## Cosa viene registrato

Ogni modifica, ogni valore ripristinato, ogni valore rimosso e ogni registrazione del bot viene scritta nel **Registro degli amministratori**. Per un segreto, il registro dice che è cambiato e mai cosa contiene.

## Passi successivi

- @doc(hosting.configuration) per ogni impostazione e il suo valore predefinito.
- @doc(admin.flags) per rilasciare una funzionalità ancora in costruzione.
- @doc(admin.overview) per il resto dello spazio di amministrazione.
