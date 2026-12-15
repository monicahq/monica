---
id: export.markdown
title: Esporta un contatto come Markdown
description: Scarica o copia tutto ciò che hai registrato su un contatto come documento di testo, per conservarlo o passarlo a un assistente IA.
slug: esporta-un-contatto-come-markdown
section: condivisione-esportazione-e-sincronizzazione
last_updated: 2026-11-20
---

# Esporta un contatto come Markdown

Markdown è testo semplice con qualche segno per titoli ed elenchi, quindi si legge bene così com’è e qualsiasi assistente IA lo capisce. Esporta un contatto in questo modo quando vuoi fare una domanda a un assistente su qualcuno, come cosa regalare a Jim per il compleanno, o per conservare una copia leggibile di tutto ciò che hai scritto su di lui o di lei.

## Scarica o copia un contatto

::::steps
:::step title="Apri il contatto"
Apri la pagina della persona che vuoi esportare, come Pam Beesly.
:::

:::step title="Scarica il file"
Apri il menu accanto a **Modifica il contatto** e scegli **Esporta come Markdown**. Il tuo browser scarica un file che prende il nome dal contatto, come `pam-beesly.md`.

::screenshot{label="La parte alta della pagina di Phoebe Buffay, con il pulsante Modifica il contatto e il pulsante del menu accanto" src="1-contacts.show.webp"}
:::

:::step title="Oppure copia il testo"
Scegli invece **Copia come Markdown**. Lo stesso testo viene messo negli appunti, pronto da incollare in una conversazione con un assistente. La pagina dice **Copiato** quando è arrivato.
:::
::::

## Cosa contiene il documento

Il documento contiene tutto ciò che mostra la pagina del contatto, nello stesso ordine:

- il nome, il soprannome e gli altri modi in cui il nome è scritto;
- ogni campo che contiene un valore, sotto la pagina e la sezione a cui appartiene;
- le relazioni, per categoria;
- le attività, dalla più recente, con chi altro c’era;
- i gruppi, i promemoria attivi e i prestiti.

Una parte vuota viene omessa. I titoli sono scritti nella tua lingua, e ciò che hai scritto resta esattamente com’era. Il documento viene creato quando lo chiedi e non viene mai conservato.

:::warning
Il documento include i campi che hai contrassegnato come sensibili. Chiunque o qualunque cosa a cui lo dai può leggerli, compresa l’azienda dietro un assistente. Rimuovi ciò che non vuoi condividere prima di incollarlo.
:::

## Da un programma o da un assistente

Lo stesso documento è disponibile tramite l’API e il server MCP, così un assistente che hai collegato può leggere un intero contatto in un solo passaggio. Tramite API e MCP, i valori sensibili sono inclusi solo quando la chiave ha l’ambito dei campi sensibili. Consulta il [riferimento dell’API](/docs/api) e il [server MCP](/docs/mcp).

Ogni esportazione, che sia scaricata, copiata o recuperata, viene scritta nel registro del tuo account.

## Passi successivi

- @doc(export.vcard, "Esporta il contatto come vCard") per metterlo invece in una rubrica.
- @doc(integrations.overview, "Collega Monica ad altri strumenti") per lasciare che un assistente legga direttamente le tue casseforti.
