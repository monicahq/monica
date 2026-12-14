---
id: customise.possession-maintenance
title: Registra i lavori eseguiti su un bene
description: Registra i lavori eseguiti su un bene, una scheda per ogni intervento, e vedi quando è previsto il prossimo.
slug: manutenzione-dei-beni
section: modelli-e-personalizzazione
last_updated: 2026-11-20
---

# Registra i lavori eseguiti su un bene

Una scheda di manutenzione dice quale lavoro è stato eseguito su uno dei tuoi @doc(customise.possessions, "beni"), da chi, e quando andrebbe rifatto. Ogni scheda è un intervento su un esemplare: un controllo, una pulizia, una riparazione, un restauro. L’elenco delle schede è la storia di come il bene è stato curato.

Rachel Green fa revisionare l’orologio di sua nonna da un orologiaio il 12 marzo 2026 per 40 $. È entrato **Consumato** ed è tornato **Come nuovo**, e l’orologiaio chiede di rivederlo tra un anno. Rachel aggiunge una scheda di manutenzione per quell’intervento. Quando porterà l’orologio di nuovo l’anno prossimo, ne aggiungerà un’altra.

Apri un bene e scegli **Manutenzione** nell’elenco delle sue sezioni, tra **Provenienza** e **Prestiti**. Il numero accanto indica quante schede contiene.

## Che cosa contiene una scheda

- **Tipo**: che genere di intervento era. Scegli tra **Ispezione**, **Pulizia**, **Revisione**, **Riparazione**, **Restauro**, **Sostituzione di parti**, **Conservazione** o **Altro**. Ogni tipo ha il suo colore nell’elenco.
- **Titolo**: che cosa è stato fatto, in poche parole, come `Revisione annuale` o `Cinturino nuovo`.
- **Eseguito da**: la persona o il laboratorio che ha eseguito l’intervento, scritto come testo.
- **Eseguito il**: il giorno in cui l’intervento è stato eseguito. Non può essere nel futuro.
- **Costo** e **Valuta**: quanto è costato l’intervento. Un costo richiede la sua valuta e non può essere inferiore a zero.
- **Condizione prima** e **Condizione dopo**: lo stato in cui si trovava il bene prima e dopo l’intervento. Insieme mostrano che cosa ha cambiato l’intervento.
- **Prossima dose**: il giorno in cui l’intervento andrebbe rifatto. Non può precedere il giorno in cui è stato eseguito.
- **Descrizione**: che cosa è stato trovato e che cosa è stato fatto, con tutto il dettaglio che vuoi.

Le condizioni sono quelle del tuo account, elencate nell’ordine che hai dato in @doc(customise.possession-conditions, "Condizioni dei beni"). Rinomina una condizione lì e ogni scheda mostra il nuovo nome. Eliminane una e le schede che la nominavano riportano **Non registrato** da quel lato.

Il costo è conservato solo sulla scheda. Non viene contato nelle @doc(customise.possession-transactions, "transazioni") del bene, né nel suo valore dichiarato, e non viene mai convertito in un’altra valuta. Se vuoi che il denaro compaia insieme alle transazioni, registra anche una transazione.

## Aggiungi una scheda

::::steps
:::step title="Apri il modulo"
In **Manutenzione**, scegli **Scheda di manutenzione**. Il modulo **Nuova scheda di manutenzione** si apre sopra l’elenco.

::screenshot{label="La pagina Manutenzione dell’Anello di fidanzamento, con il pulsante Scheda di manutenzione e la pulizia e il controllo dei castoni in elenco" src="1-possessions.maintenanceRecords.index.webp"}
:::

:::step title="Indica che cosa è stato fatto"
Scegli un **Tipo**, scrivi un **Titolo** e inserisci il giorno in cui è stato **Eseguito il**.
:::

:::step title="Aggiungi i dettagli che hai"
Compila **Eseguito da**, il **Costo** e la sua **Valuta**, la **Condizione prima** e la **Condizione dopo**, il giorno della **Prossima dose** dell’intervento e una **Descrizione**, se li conosci.

::screenshot{label="Il modulo della scheda di manutenzione, compilato con la pulizia e il controllo dei castoni dell’anello di fidanzamento, con il suo costo, le condizioni e la data del prossimo intervento" src="2-possessions.maintenanceRecords.edit.webp"}
:::

:::step title="Salvala"
Scegli **Aggiungi scheda**. La scheda entra nell’elenco e il conteggio accanto a **Manutenzione** si aggiorna.
:::
::::

Il tipo, il titolo e il giorno di esecuzione sono obbligatori. Tutto il resto può essere lasciato vuoto e aggiunto più tardi.

## Leggi l’elenco

L’intervento più recente viene per primo. Quando due interventi sono stati eseguiti lo stesso giorno, quello che hai aggiunto per ultimo viene per primo.

Ogni scheda indica il suo tipo, il suo titolo, il suo costo (o **Nessun costo**), chi l’ha eseguito, il giorno in cui è stato eseguito, la condizione prima e dopo (per esempio **Consumato → Come nuovo**), il giorno in cui è previsto il prossimo (o **Non programmato**) e la sua descrizione.

## Quando un intervento è in ritardo

La scheda più recente porta un segno **In ritardo** quando la data del prossimo intervento è passata. Una data prevista per oggi non è in ritardo fino a domani.

Solo la scheda più recente può essere in ritardo. Un intervento successivo sostituisce la programmazione di uno precedente: se l’orologio doveva essere revisionato a febbraio e Rachel l’ha fatto revisionare a marzo, la data di febbraio non conta più, e conta solo la data fissata a marzo.

## Correggi o elimina una scheda

Ogni intervento è una scheda a sé. Quando il lavoro viene rifatto, aggiungi una nuova scheda invece di modificare la vecchia, così la storia resta completa.

Per correggere un errore, scegli **Modifica** sulla scheda. Il modulo **Modifica scheda di manutenzione** si apre compilato. Cambia ciò che serve e scegli **Salva le modifiche**. L’ordine dell’elenco e il segno **In ritardo** seguono la modifica.

:::warning
Eliminare una scheda non può essere annullato, e la storia della manutenzione perde quell’intervento.
:::

Scegli **Elimina**, leggi l’avviso, poi scegli di nuovo **Elimina**, oppure **Tienila** per lasciarla com’era. Eliminare un bene elimina anche le sue schede di manutenzione.

## Che cosa non c’è ancora

I documenti, come una fattura o un certificato del laboratorio, non si possono ancora allegare a una scheda di manutenzione. Per ora scrivi nella descrizione ciò che conta.

## Dall’API o da un assistente

Le schede di manutenzione si possono anche elencare, aggiungere, modificare ed eliminare tramite il [riferimento dell’API](/docs/api) e tramite un assistente collegato, come spiega la [guida MCP](/docs/mcp).
