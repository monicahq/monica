---
id: customise.possession-transactions
title: Registra ciò che è passato di mano
description: Registra ogni volta che denaro o proprietà sono passati di mano per un bene, e vedi come se ne ricava l’acquisizione.
slug: transazioni-dei-beni
section: modelli-e-personalizzazione
last_updated: 2026-11-20
---

# Registra ciò che è passato di mano

Una transazione è un momento in cui denaro o proprietà sono passati di mano per uno dei tuoi @doc(customise.possessions, "beni"): il giorno in cui l’hai comprato, la spedizione che hai pagato, l’eredità che te l’ha portato, la vendita che l’ha portato via.

Monica Geller ha comprato un robot da cucina per 299 $ più 24 $ di imposta, ha pagato 15 $ per farselo spedire e in seguito ha pagato 40 $ di riparazione. Registrate come transazioni, la pagina del bene le dice quando l’ha ottenuto, quanto le è costato e quanto è costato da allora.

Apri un bene e scegli **Transazioni** nell’elenco delle sue sezioni. Il numero accanto indica quante ne contiene.

## Perché è utile

Il primo acquisto, scambio, regalo ricevuto o eredità è l’**acquisizione** del bene. La parte alta della sezione la riporta:

- **Acquisizione**: il giorno, e come e da chi.
- **Prezzo di acquisizione**: il totale di quella transazione, nella sua valuta.
- **Costi da**: le commissioni, le imposte, la spedizione e le altre spese da quel giorno in poi, meno ogni rimborso.

Nulla viene copiato sul bene stesso, quindi correggere la transazione corregge tutti e tre. La **Panoramica** del bene legge le sue righe **Acquisizione** e **Da parte di** dalla stessa transazione.

Gli importi non vengono mai convertiti. I costi in una valuta diversa da quella dell’acquisizione sono esclusi da **Costi da**, e la riga sotto indica quanti sono stati esclusi.

## Registra una transazione

::::steps
:::step title="Apri il modulo"
In **Transazioni**, scegli **Aggiungi una transazione**.

::screenshot{label="La pagina Transazioni dell’Anello di fidanzamento, con il pulsante Aggiungi una transazione e l’acquisto da Tiffany in elenco" src="1-possessions.transactions.index.webp"}
:::

:::step title="Indica che cosa è successo"
Scegli un **Tipo**. Acquisto, vendita, scambio, regalo ricevuto, regalo fatto ed eredità cambiano chi ne è proprietario; rimborso, commissione, imposta, spedizione e altro spostano soltanto denaro. Il campo successivo prende un nome corrispondente, come **Venditore** per un acquisto.
:::

:::step title="Inserisci le cifre"
Compila **Importo**, **Imposta**, **Commissioni** e **Spedizione** che conosci, e scegli la **Valuta** in cui sono. La riga sotto li somma mentre scrivi. Compila **Totale** solo quando il totale reale è diverso da quella somma.
:::

:::step title="Salvala"
Aggiungi una data, un numero di riferimento, un link dove si può verificare o una nota, se vuoi, poi scegli **Aggiungi transazione**.
:::
::::

Serve solo il tipo, e una valuta una volta inserita una cifra. Un’eredità ricordata senza data né prezzo vale comunque la pena di essere registrata: riporta **Data sconosciuta** e conta come la più vecchia.

## Leggi l’elenco

L’elenco mostra per prima la transazione più recente. **Passaggi di proprietà** mostra gli acquisti, le vendite, i regali, gli scambi e le eredità; **Tutte le transazioni** aggiunge le commissioni, le imposte, la spedizione e i rimborsi. Ogni transazione indica il suo totale e come si è ottenuto, le sue quattro cifre, la sua nota, il suo riferimento e il suo link, e quando è stata aggiunta e modificata l’ultima volta. L’acquisizione porta un segno **Acquisizione**.

## Conserva la fattura o la ricevuta

Scegli un file sotto **Fattura o ricevuta** mentre aggiungi una transazione, oppure sotto **Allega una fattura o una ricevuta** su una transazione già registrata, poi scegli **Allega**. Ogni documento riporta il suo nome, il suo tipo e la sua dimensione, e si apre quando lo scegli. Un documento conta nello spazio di archiviazione del tuo account.

Per toglierne uno, scegli **Rimuovi** accanto e conferma. Eliminare una transazione rimuove anche i suoi documenti.

## Correggi o elimina una transazione

Scegli **Modifica** su una transazione per aprirla nel modulo, cambia ciò che serve e scegli **Salva le modifiche**.

:::warning
Eliminare una transazione non può essere annullato. Quando era l’acquisizione, al suo posto subentra il primo acquisto, scambio, regalo ricevuto o eredità successivo, e l’avviso lo indica prima che tu confermi.
:::

Scegli **Elimina**, leggi l’avviso, poi scegli di nuovo **Elimina**, oppure **Tienila** per lasciarla com’era. Eliminare un bene elimina anche le sue transazioni. Un @doc(customise.possession-provenance, "evento di provenienza") collegato a una transazione eliminata resta, senza il collegamento.

## Beni registrati prima delle transazioni

Un bene registrato in precedenza come acquistato, regalato, ereditato o fatto da te contiene ora una transazione che lo dice, alla data che portava, con il nome della persona da cui proviene. Non ha cifre, perché non ne erano state registrate: modificala per aggiungere il prezzo.

## Dall’API o da un assistente

Le transazioni si possono anche elencare, registrare, modificare ed eliminare, e i loro documenti si possono allegare e rimuovere, tramite il [riferimento dell’API](/docs/api) e tramite un assistente collegato, come spiega la [guida MCP](/docs/mcp).
