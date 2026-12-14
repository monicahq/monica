---
id: customise.possession-insurance
title: Registra come è assicurato un bene
description: Registra chi assicura un bene, per quanto e fino a quando, una scheda per ogni periodo di polizza.
slug: assicurazione-dei-beni
section: modelli-e-personalizzazione
last_updated: 2026-11-20
---

# Registra come è assicurato un bene

Una scheda assicurativa dice chi assicura uno dei tuoi @doc(customise.possessions, "beni"), per quanto e fino a quando. Ogni scheda copre un periodo di polizza, quindi l’elenco delle schede è la storia di come il bene è stato coperto.

Monica Geller assicura l’anello di sua nonna con l’assicurazione della casa per 1.900 $, elencato singolarmente, fino al 1° gennaio 2027. Quando la polizza si rinnova a un nuovo valore, aggiunge una nuova scheda e segna la vecchia come scaduta.

Apri un bene e scegli **Assicurazione** nell’elenco delle sue sezioni, subito sotto **Transazioni**. Il numero accanto indica quante schede contiene.

## Perché è utile

La parte alta della sezione riporta la copertura:

- **Assicurato per ora**: il valore assicurato della scheda attiva, l’assicuratore, e se il bene è elencato singolarmente o rientra nel contenuto generale della casa.
- **Valore stimato attuale**: l’ultima @doc(customise.possession-valuations, "valutazione") del bene, oppure il suo valore dichiarato finché non ne ha, e come si confronta con il valore assicurato.
- **Prossimo rinnovo**: il giorno in cui la scheda attiva termina o si rinnova, e quanto manca.

Quando il bene è assicurato per meno di quel valore, un avviso dice di quanto e suggerisce di chiedere all’assicuratore di aggiornare il valore assicurato prima del rinnovo. I due valori sono confrontati solo quando sono nella stessa valuta. Nulla viene mai convertito.

La **Panoramica** del bene legge la sua riga **Assicurato** dalla stessa scheda.

## Aggiungi una scheda

::::steps
:::step title="Apri il modulo"
In **Assicurazione**, scegli **Aggiungi una scheda assicurativa**.

::screenshot{label="La pagina Assicurazione dell’Anello di fidanzamento, con il pulsante Aggiungi una scheda assicurativa e la polizza Chubb in elenco" src="1-possessions.insuranceRecords.index.webp"}
:::

:::step title="Indica l’assicuratore e lo stato"
Scrivi l’**Assicuratore** e scegli uno **Stato**: attiva, in sospeso, scaduta o annullata. Lo stato è quello che scegli; non cambia da solo quando passa la data di fine.
:::

:::step title="Inserisci il valore e le date"
Compila il **Valore assicurato** e la sua **Valuta**, e la **Franchigia** se c’è. Aggiungi il giorno in cui il periodo **Inizia** e il giorno in cui **Scade o si rinnova**, oppure lascia vuota la fine per una polizza senza data di fine.

::screenshot{label="Il modulo della scheda assicurativa, compilato con la polizza Chubb dell’anello di fidanzamento, il suo valore assicurato, la valuta, la franchigia e la data di inizio" src="2-possessions.insuranceRecords.edit.webp"}
:::

:::step title="Salvala"
Spunta **Elencato singolarmente nella polizza** quando la polizza nomina questo bene. Aggiungi un numero di polizza, che cosa copre, chi chiamare presso l’assicuratore o una nota, se vuoi, poi scegli **Aggiungi scheda**.
:::
::::

L’assicuratore, lo stato e il valore assicurato con la sua valuta sono obbligatori.

## Leggi l’elenco

Le schede attive vengono per prime, poi quelle in sospeso, scadute e annullate, con l’inizio più recente per primo in ciascun gruppo. Ogni scheda indica il suo assicuratore e il suo stato, che cosa copre, il suo valore assicurato, il suo numero di polizza, il suo periodo, la sua franchigia, se è elencato singolarmente, chi chiamare, la sua nota, e quando è stata aggiunta e modificata l’ultima volta.

## Correggi o elimina una scheda

Quando una polizza si rinnova con un nuovo valore assicurato, o cambi assicuratore, aggiungi una nuova scheda invece di modificare la vecchia. Scegli **Modifica** per correggere un errore in una scheda, cambia ciò che serve e scegli **Salva le modifiche**. Le altre schede non vengono toccate.

:::warning
Eliminare una scheda non può essere annullato, e la storia della copertura perde quel periodo di polizza.
:::

Scegli **Elimina**, leggi l’avviso, poi scegli di nuovo **Elimina**, oppure **Tienila** per lasciarla com’era. Eliminare un bene elimina anche le sue schede assicurative.

## Dall’API o da un assistente

Le schede assicurative si possono anche elencare, aggiungere, modificare ed eliminare tramite il [riferimento dell’API](/docs/api) e tramite un assistente collegato, come spiega la [guida MCP](/docs/mcp).
