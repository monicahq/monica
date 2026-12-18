---
id: integrations.overview
title: Collega Monica ad altri strumenti
description: Scegli tra la sincronizzazione del telefono, l’API e un assistente IA per permettere ad altri software di raggiungere le tue schede.
slug: collega-monica-ad-altri-strumenti
section: condivisione-esportazione-e-sincronizzazione
last_updated: 2026-12-18
---

# Collega Monica ad altri strumenti

Monica offre tre modi perché altri software raggiungano ciò che hai registrato. Differiscono per chi li usa e per ciò che possono fare. Le guide collegate più sotto contengono i dettagli; questa pagina ti aiuta a sceglierne uno.

## Il tuo telefono e il tuo computer: CardDAV e CalDAV

Usalo per vedere i tuoi contatti di Monica nelle app di contatti e di calendario che usi già.

- I **Contatti** si sincronizzano in entrambe le direzioni. Ogni cassaforte appare come una rubrica. Una persona che aggiungi sul telefono appare in Monica, e una modifica in Monica arriva sul telefono.
- I **Calendari** sono di sola lettura. Ogni cassaforte offre un calendario delle sue date ricorrenti, come i compleanni, e un elenco dei promemoria in attesa di risposta, per le app che supportano le liste di attività.

Configuralo con [CardDAV e CalDAV](/docs/carddav).

## I tuoi script: l’API

Usala quando scrivi un programma che legge o modifica le tue schede, per esempio per importare persone da un altro sistema. L’API risponde in JSON, e uno script accede con una chiave API che crei nelle tue impostazioni. Una chiave raggiunge i campi contrassegnati come sensibili solo se spunti **Permetti a questa chiave di leggere i valori dei campi contrassegnati come sensibili** quando la crei, come mostra @doc(security.api-keys).

Leggi il [riferimento dell’API](/docs/api).

## Un assistente IA: MCP

Usalo per lasciare che un assistente come Claude o ChatGPT cerchi persone, le aggiunga, o dia forma ai tuoi modelli in una conversazione. L’assistente si collega con una chiave API, oppure accedendo a Monica per tuo conto. Puoi scollegare un assistente dalle tue impostazioni in qualsiasi momento.

Su monicahq.com, Claude e ChatGPT hanno ciascuno un plugin ufficiale di Monica: apri [il plugin per Claude](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) o [il plugin per ChatGPT](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25), collegalo e accedi al tuo account Monica. Non serve nessuna chiave API. I plugin raggiungono solo monicahq.com. Su un’istanza che qualcuno gestisce sul proprio server, aggiungi Monica all’assistente come connettore personalizzato, come mostra la guida MCP.

Segui la [guida MCP](/docs/mcp).

## Cosa hanno in comune tutti e tre

- **Agiscono come te.** Qualsiasi cosa faccia un telefono, uno script o un assistente è fatta a tuo nome, con le stesse regole delle schermate che usi.
- **Raggiungono solo il tuo account.** Una chiave o un collegamento non raggiunge mai le schede di nessun altro.
- **Hanno limiti di richieste.** L’API e CardDAV insieme accettano 60 richieste al minuto per persona. Su monicahq.com, un assistente ha un proprio limite di 60 richieste al minuto. Un’istanza che qualcuno gestisce sul proprio server non impone nessun limite per gli assistenti.

## Quale scegliere

| Vuoi | Usa |
| --- | --- |
| Vedere i contatti di Monica sul telefono | CardDAV |
| Vedere i compleanni nella tua app di calendario | CalDAV |
| Importare una volta persone da un altro sistema | L’API |
| Fare domande sui tuoi contatti con parole semplici | MCP |
| Consegnare un contatto a qualcuno | Nessuno dei due: @doc(export.vcard, "esporta una vCard") o @doc(sharing.create-link, "condividi un link") |
