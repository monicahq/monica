---
id: export.vcard
title: Esporta un contatto come vCard
description: Scarica un contatto come file .vcf che qualsiasi rubrica può importare, per consegnarlo una sola volta.
slug: esporta-un-contatto-come-vcard
section: condivisione-esportazione-e-sincronizzazione
last_updated: 2026-11-20
---

# Esporta un contatto come vCard

Una vCard è un piccolo file con estensione `.vcf` che qualsiasi rubrica sa leggere: l’app dei contatti di un telefono, un programma di posta, o un’altra copia di Monica. Esportane una quando vuoi consegnare un contatto una sola volta, o conservare una copia di qualcuno prima di eliminarlo.

## Esporta un contatto

::::steps
:::step title="Apri il contatto"
Apri la pagina della persona che vuoi esportare, come Joey Tribbiani.
:::

:::step title="Esporta"
Apri il menu accanto a **Modifica il contatto** e scegli **Esporta come vCard**. Il tuo browser scarica un file che prende il nome dal contatto, come `joey-tribbiani.vcf`.

::screenshot{label="La parte alta della pagina di Joey Tribbiani, con il pulsante Modifica il contatto e il pulsante del menu accanto" src="1-contacts.show.webp"}
:::

:::step title="Aprilo altrove"
Apri il file sul dispositivo o nel programma che deve ricevere il contatto. La maggior parte delle rubriche lo importa subito.
:::
::::

## Cosa contiene il file

Il file contiene ciò che una rubrica capisce: il nome, il soprannome, il compleanno, gli indirizzi email, i numeri di telefono, gli indirizzi postali, il sito web e la foto. Tutto il resto che hai scritto in Monica, come note, relazioni e attività, resta in Monica.

:::warning
Il file include i campi che hai contrassegnato come sensibili. Chiunque lo riceva può leggerli. Per condividere solo alcuni dettagli, usa invece @doc(sharing.create-link, "un link di condivisione").
:::

## Cosa non è disponibile

- **Un contatto alla volta.** Per ora non c’è modo di esportare dal web un’intera cassaforte o l’intero account.

Per importare un file di contatti, segui @doc(import.vcard). Per portare dentro i contatti da un telefono, o tenere sempre allineati un telefono e una cassaforte, configura [CardDAV e CalDAV](/docs/carddav). Funziona in entrambe le direzioni.

## Passi successivi

- @doc(integrations.overview, "Collega Monica ad altri strumenti") per la sincronizzazione continua.
