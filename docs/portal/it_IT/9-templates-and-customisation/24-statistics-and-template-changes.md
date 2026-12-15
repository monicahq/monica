---
id: templates.change-many
title: Vedi come le tue schede usano i modelli e cambiane molte insieme
description: Conta le persone, gli animali o le altre schede di una cassaforte per modello e versione, vedi quali campi sono compilati e sposta molte schede su un altro modello in un colpo solo.
slug: statistiche-e-cambi-di-modello
section: modelli-e-personalizzazione
last_updated: 2026-11-25
---

# Vedi come le tue schede usano i modelli e cambiane molte insieme

Ogni persona, animale o altra scheda di una cassaforte segue un modello, e una versione precisa di quel modello. Col tempo, una cassaforte finisce con schede distribuite su diversi modelli e diverse versioni. La pagina **Statistiche** ti mostra questa distribuzione a colpo d’occhio, ti dice quali campi vengono davvero compilati e ti permette di spostare molte schede su un altro modello con un’unica decisione.

Se non hai ancora incontrato i modelli, @doc(templates.introduction) spiega che cosa sono, e @doc(templates.versions) spiega perché una scheda resta sulla versione con cui è stata creata.

## Apri le statistiche

Ogni elenco di schede ha un pulsante **Statistiche** accanto al pulsante di aggiunta: **Aggiungi qualcuno** nell’elenco delle persone, **Aggiungi animale** nell’elenco degli animali, e così via per ogni tipo di scheda che hai creato. Su uno schermo stretto, il pulsante passa nel menu in alto nell’elenco.

La pagina conta ogni scheda di quel tipo nella cassaforte in cui ti trovi. Una ricerca, un filtro o una pagina che hai scelto nell’elenco non cambiano le cifre. La riga sotto il titolo, come **Cassaforte Famiglia · Non archiviati: Animali**, ti ricorda che cosa viene contato.

## Che cosa mostra la pagina

### Panoramica

Le cifre in alto:

- **Il numero di schede**, come **Animali 18**. Le schede archiviate non sono incluse.
- **Modelli in uso**: quanti modelli seguono almeno una di quelle schede.
- **Su versioni precedenti**: quante schede seguono una versione del loro modello diversa da quella che pubblica adesso. Questa cifra è nascosta quando è zero.
- **Archiviati**, come **Archiviati: Animali 2**. Le schede archiviate sono contate qui e da nessun’altra parte.

Per le persone compare anche una cifra **Contatti parziali**. I contatti parziali contano nel totale, sono mostrati a parte e sono esclusi dalla compilazione dei campi, perché non sono ancora compilati.

### Modelli

Una riga per modello di quel tipo:

- il nome del modello, contrassegnato **Predefinito** quando le nuove schede di quel tipo partono da esso in questa cassaforte, e **Inattivo** quando è disattivato ma ancora seguito da alcune schede;
- quante schede lo seguono, e la loro quota sul totale, come **14 animali · 78%**;
- le versioni su cui sono quelle schede, come **v3 · 11 schede** e **v2 · 3 schede**.

Scegli una versione per aprire l’elenco filtrato su quel modello e quella versione. Scegli **Vedi 14 animali** per aprire l’elenco filtrato solo sul modello. L’elenco mostra i filtri in alto, come **Modello: Animale domestico** e **Versione: v2**. Rimuovine uno scegliendolo, oppure scegli **Cancella filtri**.

Un modello che nessuno segue ha comunque la sua riga, con **0**, così vedi che è disponibile.

### Compilazione dei campi

Scegli un modello e, se vuoi, una delle sue versioni. Monica elenca ogni campo di quel modello, raggruppato per sezione, con quante schede lo compilano, come **Numero del microchip: 5 su 11 · 45%**.

- Il secondo numero conta le schede a cui il campo viene proposto. Un campo aggiunto nella versione 3 viene proposto solo alle schede sulla versione 3, e Monica scrive **Disponibile dalla v3** sotto di esso.
- Una scheda conta una volta per campo, anche quando contiene più valori.
- Un valore messo da parte da un precedente cambio di modello non conta.
- Scegli **Prima i meno compilati** per vedere in alto i campi trascurati, oppure **Ordine del modulo** per leggerli come li mostra il modulo.

Quando nessuno segue il modello che hai scelto, Monica dice **Nessuna scheda usa ancora questo modello.**

## Sposta molte schede su un altro modello

Cambiare il modello di una persona è spiegato in @doc(contacts.change-template). Quando molte schede hanno bisogno dello stesso cambio, fallo invece dalle statistiche.

::::steps
:::step title="Scegli il modello da lasciare"
Sulla riga **Modelli** del modello che le tue schede lasciano, come **Cavallo**, apri il menu e scegli **Cambia modello…**. Il menu lo propone solo quando la riga ha schede e un altro modello può accoglierle.
:::

:::step title="Controlla quali schede si spostano"
Monica mostra il gruppo, come **Cavallo · 4 animali · cassaforte Famiglia**. Prende ogni scheda di quel modello in questa cassaforte che non sia archiviata. Per prendere solo le schede su una versione, scegli quella versione sopra il conteggio. Scegli **Vedi questi 4 animali** per vederli nell’elenco.
:::

:::step title="Scegli dove vanno"
Sotto **Sposta su**, scegli il modello che le schede dovranno seguire. Viene proposto ogni altro modello attivo e con una versione pubblicata. Le schede vanno alla versione che pubblica adesso. Poi scegli **Anteprima delle modifiche**.
:::

:::step title="Leggi l’anteprima"
Monica calcola che cosa farebbe lo spostamento, senza ancora cambiare nulla, come descritto qui sotto. Scegli **Indietro** per cambiare la tua scelta.
:::

:::step title="Conferma"
Scegli **Sposta 4 animali**. Il numero è il numero di schede che l’anteprima dice di poter spostare.
:::
::::

Monica mostra poi il risultato. Un gruppo grande richiede un momento: la pagina mostra a che punto è e si aggiorna da sola. Puoi lasciarla e tornare.

### Aggiorna le schede alla versione più recente del loro modello

Quando alcune schede di un modello sono su una versione precedente, la sua riga propone **Aggiorna alla v3…**, indicando la versione che il modello pubblica adesso. Sono gli stessi tre passaggi, con la destinazione già impostata e solo le schede su versioni precedenti prese. Può usarlo anche una cassaforte con un solo modello.

### Che cosa ti dice l’anteprima

L’anteprima nomina lo spostamento, come **Cavallo → Animale domestico v3**, dice quante schede possono spostarsi e conta:

- **Schede pronte da spostare**;
- **Schede senza valori dei campi messi da parte o ripristinati**: la loro pagina cambia semplicemente forma;
- **Schede con valori dei campi messi da parte**: alcuni dei loro valori non hanno un campo corrispondente nel nuovo modello;
- **Schede con valori dei campi ripristinati**: i valori messi da parte da un cambio precedente tornano, perché il nuovo modello ha di nuovo un campo per loro;
- **Promemoria in pausa** e **Promemoria ripresi**.

Scegli **Dettaglio per campo** per vedere ogni campo toccato e quante schede riguarda, come **Nome della scuderia · 2 animali**.

**Messo da parte** significa che Monica conserva il valore ma non lo mostra più, perché la pagina non lo richiede più. Nulla viene eliminato. Un valore messo da parte torna da solo non appena la scheda segue di nuovo un modello con un campo corrispondente. Per una persona, puoi leggere questi valori sotto **Risposte non usate**, come spiega @doc(contacts.change-template).

Se un altro cambio di modello sta già spostando alcune delle schede, l’anteprima le elenca e dice quante ne restano in questo gruppo. Quelle schede vengono lasciate fuori.

### Che cosa succede durante lo spostamento

Ogni scheda viene spostata esattamente come un singolo contatto: Monica conserva prima il suo stato attuale nella cronologia delle versioni, poi sposta ogni valore sul campo corrispondente, mette da parte ciò che non ha posto e mette in pausa i promemoria su ciò che ha messo da parte. Puoi ripristinare qualsiasi scheda dalla sua cronologia delle versioni.

Una scheda che è cambiata dopo l’anteprima, per esempio perché qualcuno l’ha spostata a mano, viene saltata invece di essere spostata su qualcosa che nessuno ha visto in anteprima. Lo stesso vale per una scheda archiviata o eliminata nel frattempo. Le altre si spostano comunque.

### Il risultato

Il risultato dice quante schede sono state spostate, saltate o non riuscite, come **Spostamento eseguito per 3 animali · 1 saltato**, e dà il motivo per ogni scheda che non si è spostata, come **Il modello di questo animale è cambiato dopo l’anteprima.** Le statistiche contano solo le schede che si sono davvero spostate.

Scegli **Vedi gli animali interessati** per aprire l’elenco che mostra solo le schede che questo cambio ha spostato, oppure **Torna alle statistiche**. Il filtro compare sopra l’elenco e puoi rimuoverlo come qualsiasi altro.

## Che cosa non puoi fare

- Spostare schede da una cassaforte a un’altra, o trasformare una persona in un animale. Un cambio di modello lascia la scheda dov’è e del tipo che è.
- Scegliere le schede una per una. Un gruppo è un modello, o una sua versione, in una cassaforte. Un tipo di scheda può contenerne migliaia, e scegliere tra di esse è ciò a cui serve l’elenco filtrato.
- Spostare schede su una versione precedente di un altro modello. Un gruppo va sempre alla versione che il modello pubblica adesso.
