---
id: customise.possession-locations
title: Registra dove è conservato un bene
description: Registra dove è conservato un bene adesso, spostalo altrove e tieni traccia di tutti i posti in cui è stato.
slug: luoghi-dei-beni
section: modelli-e-personalizzazione
last_updated: 2026-11-20
---

# Registra dove è conservato un bene

Le cose si spostano. Un orologio va dal gioielliere per una settimana, un quadro lascia il corridoio per lo studio, una scatola di lettere va in deposito mentre sei via. La sezione **Luoghi** di uno dei tuoi @doc(customise.possessions, "beni") risponde a due domande: dov’è adesso, e dov’è stato?

Il calciobalilla di Chandler e Joey è stato nel loro soggiorno dal 1996, è andato nel box di deposito nel 2004 quando si sono trasferiti, ed è tornato nella nuova casa di Joey nel 2005. Sono tre permanenze: una nel soggiorno, una nel box di deposito e una da Joey, che è dove si trova adesso il calciobalilla.

Apri un bene e scegli **Luoghi** nell’elenco delle sue sezioni. Il numero accanto indica quante permanenze ha.

## Permanenze e luoghi

Una permanenza è un posto e i giorni che il bene vi ha trascorso. Il posto è uno dei tuoi @doc(customise.locations, "luoghi"), impostato una sola volta nelle impostazioni e condiviso da tutti i beni. **Gestisci i luoghi**, in alto nella sezione, li apre.

La permanenza senza un giorno di partenza è la permanenza aperta: dove si trova il bene adesso. Un bene ne ha al massimo una. È anche il luogo mostrato in **Tutti i beni** e nella pagina del bene, quindi i due non sono mai in disaccordo.

## Leggi dov’è e dov’è stato

Quando il bene ha una permanenza aperta, **Conservato ora in** mostra il luogo con i posti che lo circondano, come `Central Perk › Retrobottega`, e l’indirizzo del posto più vicino che ne ha uno. Sotto, **Dal** indica il giorno in cui è arrivato, **Tempo trascorso lì** da quanto tempo è lì, e **Perché è lì** il motivo che hai indicato.

Quando nessuna permanenza è aperta, la sezione dice che il bene al momento non è conservato da nessuna parte.

Seguono **Tutte le permanenze**, la più recente per prima, con quante permanenze ci sono e in quanti luoghi. Ogni permanenza indica il suo luogo, il suo periodo, quanto è durata, il suo motivo e la sua nota. Quella aperta dice **Qui adesso**. Quando tra due permanenze non è stato registrato nulla, una riga in mezzo dice per quanto tempo.

## Spostalo altrove

Spostare un bene chiude la permanenza in cui si trova adesso e apre la successiva, lo stesso giorno.

::::steps
:::step title="Apri il modulo"
In **Luoghi**, scegli **Sposta altrove**.

::screenshot{label="La pagina Luoghi dell’Anello di fidanzamento, con il pulsante Sposta altrove e la sua permanenza nella Camera da letto di Casa" src="1-possessions.locationStays.index.webp"}
:::

:::step title="Scegli dove va"
Scegli un luogo sotto **Sposta su**. Ognuno è mostrato con i posti in cui si trova, così due ripiani con lo stesso nome si distinguono.
:::

:::step title="Indica quando e perché"
**Spostato il** parte da oggi; cambialo se lo spostamento è avvenuto prima. Aggiungi un **Motivo** e una **Nota** se vale la pena ricordarli. Una riga sotto il modulo dice quale permanenza si chiude e quale si apre.
:::

:::step title="Salva lo spostamento"
Scegli **Spostalo**.
:::
::::

Uno spostamento viene rifiutato quando il bene è già in quel luogo, e quando il suo giorno precede il giorno in cui è iniziata la permanenza aperta. Nel secondo caso, correggi invece la permanenza aperta.

Scegliere un luogo quando @doc(customise.possessions, "aggiungi un bene") apre la sua prima permanenza, il giorno in cui lo aggiungi. Cambiare il luogo nel modulo di modifica del bene è uno spostamento datato a quel giorno, e svuotarlo chiude la permanenza aperta in quel giorno.

## Correggi una permanenza

La memoria non è sempre affidabile. Scegli **Correggi** su una permanenza per cambiarne il luogo, il giorno di arrivo, il giorno di partenza, il motivo o la nota. Lascia vuoto **Arrivato** quando non conosci il giorno.

Correggere una permanenza cambia solo quella permanenza. Le permanenze prima e dopo conservano le loro date, quindi correggi anche quelle se sono cambiate. Una permanenza passata ha sempre un giorno di partenza. Quella aperta non ce l’ha: sposta il bene per chiuderla.

## Elimina una permanenza

Scegli **Elimina** su una permanenza registrata per errore. Il suo periodo risulta allora non registrato, e il luogo stesso resta tra i tuoi luoghi. Eliminare la permanenza aperta lascia il bene senza un luogo attuale finché non lo sposti.

:::warning
Eliminare una permanenza non può essere annullato.
:::

Scegli di nuovo **Elimina** per confermare, oppure **Tienila** per lasciarla com’era. Eliminare un bene elimina anche le sue permanenze.

## Un luogo con una storia non può essere eliminato

Un luogo a cui rimanda una qualsiasi permanenza, quella attuale o una passata, non può essere eliminato dai tuoi luoghi, così la storia dei tuoi beni non si perde mai per caso. Le impostazioni indicano quante permanenze ci sono. Correggi o elimina prima quelle permanenze.

## Dall’API o da un assistente

Le permanenze si possono anche elencare, spostare, correggere ed eliminare tramite il [riferimento dell’API](/docs/api) e tramite un assistente collegato, come spiega la [guida MCP](/docs/mcp).
