---
id: customise.possession-provenance
title: Registra da dove viene un bene
description: Registra dove è stato fatto un bene, chi lo ha posseduto o tenuto e che cosa lo prova, nell’ordine in cui è successo.
slug: provenienza-dei-beni
section: modelli-e-personalizzazione
last_updated: 2026-11-20
---

# Registra da dove viene un bene

La provenienza di uno dei tuoi @doc(customise.possessions, "beni") è la sua storia: dove è stato fatto, chi lo ha posseduto, chi lo ha tenuto per un periodo e che cosa lo prova. Ogni momento di quella storia è un evento, e gli eventi si leggono nell’ordine in cui sono accaduti.

Monica Geller conserva l’anello di sua nonna. È stato fatto a New York intorno al 1940, sua nonna l’ha lasciato a sua madre nel 1985, e sua madre l’ha dato a lei per il matrimonio nel 2001. Un gioielliere l’ha certificato nel 2026. Sono quattro eventi: un’origine, un’eredità, un regalo e un’autenticazione.

Apri un bene e scegli **Provenienza** nell’elenco delle sue sezioni. Il numero accanto indica quanti eventi contiene.

## Che cosa va qui, e che cosa no

La provenienza registra chi ha tenuto il bene e come lo si sa. Non contiene denaro. Quando un momento è costato qualcosa, come un acquisto, registra il prezzo come @doc(customise.possession-transactions, "transazione") e collega l’evento. L’evento mostra allora il totale della transazione, e un prezzo non viene mai scritto due volte.

Usa un evento per qualsiasi cosa racconti la storia: l’origine, un acquisto, un regalo, un’eredità, una vendita, un periodo presso qualcun altro, uno smarrimento e un ritrovamento, un certificato, una mostra, una citazione in un catalogo.

## Leggi la storia

La parte alta della sezione riassume gli eventi:

- **Origine**: dove è stato fatto il bene, letto dal suo evento di origine, con la sua data e se è verificato.
- **Catena di proprietà**: quanti proprietari sono noti, nominati in ordine. Vengono dal campo **A** degli eventi di proprietà.
- **Verificato**: quanti eventi sono sostenuti da una registrazione, e quanti poggiano solo sulla memoria.

Seguono gli eventi, i più vecchi per primi. Un evento la cui data è sconosciuta viene per ultimo. Ciascuno indica la sua data, il suo tipo, se è verificato, il suo titolo, da chi a chi è passato e dove, e la sua descrizione, il suo riferimento e il suo link all’origine quando ce ne sono. Un evento collegato mostra anche la sua transazione e quanto è costata; sceglila per aprire **Transazioni**.

Scegli **Tutti gli eventi**, **Proprietà**, **Custodia** o **Autenticità** sopra l’elenco per vedere un genere alla volta.

## Aggiungi un evento

::::steps
:::step title="Apri il modulo"
In **Provenienza**, scegli **Aggiungi un evento**.

::screenshot{label="La pagina Provenienza dell’Anello di fidanzamento, con il pulsante Aggiungi un evento e tre eventi in elenco" src="1-possessions.provenance.index.webp"}
:::

:::step title="Indica che cosa è successo"
Scegli un **Tipo**, poi dagli un **Titolo** se vuoi. Lasciato vuoto, l’evento prende il nome del suo tipo.
:::

:::step title="Indica quando, con la precisione che hai"
Scegli una **Precisione della data**: una data esatta, un mese e un anno, un anno, circa un anno, o sconosciuta. Il campo della data cambia di conseguenza, e un evento intorno a un anno si legge «Circa 1940».

::screenshot{label="Il modulo dell’evento di provenienza, compilato con l’origine dell’anello di fidanzamento, fatto a mano a New York intorno all’anno 2000" src="2-possessions.provenance.edit.webp"}
:::

:::step title="Indica chi e dove"
Compila **Da parte di**, **A** e **Posizione**, una descrizione di che cosa è successo e di come lo si sa, un numero di riferimento e un link all’origine.
:::

:::step title="Collegalo e salvalo"
Scegli una **Transazione collegata** quando il momento è costato qualcosa, spunta **Questo evento è stato verificato** quando un documento, una registrazione o un esperto lo conferma, poi scegli **Aggiungi evento**.
:::
::::

Servono solo il tipo e la precisione della data. La sola memoria familiare resta non verificata: spunta la casella quando una registrazione la sostiene.

## Modifica o elimina un evento

Scegli **Modifica** su un evento per correggerlo. Si sposta al suo nuovo posto nell’elenco quando la sua data cambia.

Scegli **Elimina** per rimuovere un evento registrato per errore. La transazione a cui è collegato resta in **Transazioni**.

:::warning
Eliminare un evento non può essere annullato.
:::

Scegli di nuovo **Elimina** per confermare, oppure **Tienila** per lasciarlo com’era. Eliminare una transazione conserva gli eventi collegati, senza il collegamento. Eliminare un bene elimina anche i suoi eventi.

## Dall’API o da un assistente

Gli eventi si possono anche elencare, registrare, modificare ed eliminare tramite il [riferimento dell’API](/docs/api) e tramite un assistente collegato, come spiega la [guida MCP](/docs/mcp).
