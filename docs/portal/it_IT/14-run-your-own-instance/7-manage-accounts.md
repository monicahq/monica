---
id: admin.accounts
title: Gestisci gli account
description: Trova un account dallo spazio di amministrazione, cambia il suo limite di archiviazione o l’accesso a vita, impedisci al suo proprietario di accedere, attiva un flag per esso o eliminalo definitivamente.
slug: gestisci-gli-account
section: gestisci-la-tua-istanza
last_updated: 2026-12-05
---

# Gestisci gli account

Dallo spazio di amministrazione puoi trovare qualsiasi account della tua istanza e agire su di esso. Questa pagina passa in rassegna ogni cosa che puoi fare e cosa cambia per la persona a cui l’account appartiene.

*Per gli amministratori di un’istanza.*

Vedi cos’è un account, mai cosa c’è dentro le sue casseforti. @doc(admin.overview) spiega quel confine. Tutto ciò che fai qui viene scritto nel registro degli amministratori, a tuo nome.

## Trova un account

Nello spazio di amministrazione, scegli **Conti**. L’elenco mostra ogni account, dal più recente, 20 per pagina per impostazione predefinita. Ogni riga riporta il nome e l’indirizzo della persona, il giorno dell’iscrizione e «disattivato» o «eliminato» quando è il caso.

Scrivi parte di un indirizzo o di un nome in **Indirizzo o nome**, poi scegli **Cerca**. Puoi restringere ulteriormente l’elenco:

- **Stato**: gli account che possono accedere, quelli disattivati, quelli la cui persona è stata eliminata, o quelli senza nessuno.
- **Iscrizione**: gli ultimi 7 giorni, 30 giorni o 12 mesi.
- **Flag**: gli account per cui un dato flag è attivato.
- **Accesso**: come l’account possiede il prodotto completo. Questo filtro è assente su un’istanza self hosted, che non fattura nessuno.

**Svuota** riporta l’elenco intero. Scegli un nome per aprire l’account.

## Leggi la pagina dell’account

**Il conto** mostra quando è stato creato, quante casseforti e quanti contatti contiene e dove funziona. **La persona** mostra il suo nome, il suo indirizzo e se è confermato, come accede, se l’autenticazione a due fattori è attiva e quando ha acceduto l’ultima volta.

Su un’istanza che fattura le persone, un pannello **Fatturazione** aggiunge ciò che l’account paga. Un’istanza self hosted non lo mostra.

:::note
Un’istanza conta come self hosted solo quando `MONICA_SELF_HOSTED` è attiva, e il valore predefinito è disattivata. Finché non la attivi, la tua istanza misura l’archiviazione e mostra le schermate di fatturazione. Vedi @doc(hosting.configuration).
:::

Quando l’account è il tuo, un avviso lo dice. Puoi cambiare il tuo limite di archiviazione e il tuo accesso a vita, ma non puoi disattivarti né eliminarti da qui.

## Cambia il limite di archiviazione

Sotto **Limiti e accesso**, la riga **Archiviazione** mostra quanto contiene l’account e il suo limite, se ne ha uno.

::::steps
:::step title="Apri il modulo"
Scegli **Modifica il limite**.
:::

:::step title="Scrivi il limite"
Scrivi il nuovo limite in **Limite in byte**. Lascia vuoto per nessun limite.
:::

:::step title="Salva"
Scegli **Salva il limite**.
:::
::::

Un limite inferiore a ciò che l’account contiene già non elimina nulla. Rifiuta il prossimo caricamento finché l’account non torna sotto il limite. @doc(reference.limits) elenca i limiti con cui parte un account.

Su un’istanza self hosted nessun account viene misurato. La riga riporta «senza limite» e, anche se il pulsante c’è, una cifra che salvi non viene applicata.

## Concedi o revoca l’accesso a vita

L’accesso a vita dà a un account il prodotto completo, senza pagamento e senza fattura, come se l’acquisto una tantum fosse stato fatto.

Nella riga **Accesso a vita**, scegli **Concedi l’accesso a vita**, poi **Concedila**. Ha effetto subito.

Per ritirarlo, scegli **Revoca l’accesso a vita**, poi **Revocala**. L’account torna al piano gratuito. Se l’accesso era stato acquistato, l’ordine resta registrato, contrassegnato come rimborsato. Nulla viene eliminato.

Su un’istanza self hosted i limiti del piano gratuito non si applicano a nessuno, quindi i pulsanti ci sono ma concedere non cambia nulla per la persona.

## Disattiva un account

Disattivare impedisce a una persona di usare Monica senza eliminare nulla. Usalo quando devi escludere qualcuno e potresti volerlo riammettere.

:::warning
Disattivare esclude subito la persona, su ogni dispositivo e con ogni chiave. Nulla viene eliminato e puoi annullare l’operazione in qualsiasi momento.
:::

Sotto **Disattiva questo account**, scegli **Disattiva l’account**, poi **Disattivalo**. Da quel momento:

- Non può accedere, né con una password, né con un link inviato per email, né con una passkey, né con un provider come Google.
- Una sessione che ha aperta si ferma al clic successivo e lo manda alla pagina di accesso.
- Le sue @doc(security.api-keys, "chiavi API") vengono rifiutate. Questo include i dispositivi che sincronizzano i contatti tramite CardDAV, perché usano una chiave API.
- I suoi @doc(security.assistants, "assistenti collegati") e @doc(security.mobile-app, "l’app mobile") vengono rifiutati.

Le sue casseforti, i suoi contatti, le sue chiavi API e i suoi collegamenti restano dove sono. Nessuno di essi viene revocato.

Per annullare, apri l’account, scegli **Riattiva l’account**, poi **Riattivalo**. Può accedere di nuovo e le sue chiavi e i suoi collegamenti funzionano come prima.

## Attiva un flag per un account

La sezione **Flag delle funzionalità** della pagina dell’account elenca ogni flag con **Attiva** o **Disattiva**. Un flag attivato qui vale per questo account soltanto, finché qualcuno non lo attiva per ogni account. @doc(admin.flags) spiega a cosa servono i flag.

## Elimina un account

Eliminare rimuove l’account e tutto ciò che contiene: ogni cassaforte, ogni contatto, ogni file archiviato, ogni chiave API e ogni sessione. Su un’istanza che fattura le persone, un abbonamento in corso viene prima interrotto e i giorni già pagati non vengono rimborsati.

Puoi eliminare qualsiasi account tranne il tuo. Per eliminare il tuo, vedi @doc(account.delete).

:::warning
Eliminare un account non può essere annullato. Nulla può essere recuperato in seguito, né da te né dalla persona. Se hai solo bisogno di escludere qualcuno, disattiva invece l’account.
:::

::::steps
:::step title="Apri la conferma"
In fondo alla pagina dell’account, sotto **Elimina questo account**, scegli **Elimina account**.
:::

:::step title="Scrivi l’indirizzo"
In **Indirizzo email**, scrivi l’indirizzo dell’account esattamente come lo mostra la finestra, ad esempio `rachel.green@fortunata.example`. Le lettere maiuscole non contano. Quando nessuno è nell’account, la finestra chiede invece il **Numero account**.
:::

:::step title="Conferma"
Scegli **Elimina l’account**. Torni all’elenco, con il messaggio «L’account è stato eliminato.»
:::
::::

Il registro degli amministratori conserva il numero dell’account e nient’altro su chi ne fosse il titolare. Se qualcosa va storto, ad esempio Stripe non può essere raggiunto per interrompere l’abbonamento, nulla viene eliminato e la finestra ti dice di riprovare.
