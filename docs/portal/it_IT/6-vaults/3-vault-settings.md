---
id: vaults.settings
title: Cambia nome, colore, modello predefinito e sezioni di una cassaforte
description: Rinomina una cassaforte, cambia il suo colore e la sua descrizione, scegli il modello da cui partono i nuovi contatti e scegli quali sezioni mostra.
slug: impostazioni-della-cassaforte
section: casseforti
last_updated: 2026-11-25
---

# Cambia nome, colore, modello predefinito e sezioni di una cassaforte

Ogni cassaforte ha le proprie impostazioni: come si chiama, il suo colore, il modello da cui partono i nuovi contatti e quali sezioni mostra.

Queste impostazioni stanno nella scheda **Generale**. La scheda **Cestino** accanto contiene ciò che hai eliminato dalla cassaforte: @doc(vaults.trash) la spiega.

Per aprirle, vai alla cassaforte e scegli **Impostazioni della cassaforte** nella sua barra laterale.

::screenshot{label="La schermata Impostazioni della cassaforte della cassaforte Personale, con Come si chiama questa cassaforte, Da cosa parte un nuovo contatto, Cosa mostra questa cassaforte ed Elimina questa cassaforte" src="1-vaults.settings.index.webp"}

## Rinominala o cambiane il colore

::::steps
:::step title="Cambia i dettagli"
In **Come si chiama questa cassaforte**, cambia il **Nome**, la **Descrizione** o il **Colore**.
:::

:::step title="Salva"
Scegli **Salva le modifiche** sotto quel riquadro.
:::
::::

Monica dice **La cassaforte è salvata.** Il nuovo nome e il nuovo colore compaiono subito nel selettore delle casseforti e in **Le tue casseforti**. Nulla cambia dentro la cassaforte.

## Scegli da cosa parte un nuovo contatto

Un modello decide quali schede, sezioni e campi contiene la pagina di un contatto. Ogni cassaforte ha un modello predefinito per i nuovi contatti, e **Aggiungi qualcuno** lo usa a meno che tu non ne scelga un altro nel modulo. @doc(concepts.model) spiega i modelli.

::::steps
:::step title="Scegli il modello"
In **Da cosa parte un nuovo contatto**, apri **Modello predefinito**. L’elenco raggruppa le versioni pubblicate di ciascuno dei tuoi modelli di contatto, e segna la più recente con **(ultima)**.
:::

:::step title="Salva"
Scegli **Salva le modifiche** sotto quel riquadro.
:::
::::

Monica dice **Il modello è salvato.** Solo i contatti che aggiungi da ora in poi partono da esso: i contatti già nella cassaforte mantengono il modello su cui sono stati scritti. Per spostarne uno su un’altra versione, vedi @doc(contacts.edit).

Nell’elenco compaiono solo le versioni pubblicate. Una bozza a cui stai ancora lavorando non viene offerta finché non la pubblichi.

Se elimini un modello che una cassaforte usa come predefinito, la cassaforte resta senza. Il modulo per un nuovo contatto dice allora **Questa cassaforte non ha un modello da cui far partire i nuovi contatti** finché non scegli qui un altro modello predefinito.

## Scegli quali sezioni mostra la cassaforte

La barra laterale di una cassaforte ha tre sezioni sotto **Pannello**, **Promemoria** e **Impostazioni della cassaforte**:

| Sezione | Cosa contiene |
| --- | --- |
| **Persone** | I contatti della cassaforte, i tipi di record che hai inventato e i suoi gruppi |
| **Oggetti** | I beni della cassaforte. Compare solo quando il tuo account ha un tipo di bene |
| **Conoscenze** | Le note e le liste della cassaforte |

Se in questa cassaforte non usi mai una di esse, puoi nasconderla.

::::steps
:::step title="Aziona gli interruttori"
In **Cosa mostra questa cassaforte**, disattiva ogni sezione che non usi. La parola accanto a ogni interruttore dice **Mostrato** o **Nascosto**.
:::

:::step title="Salva"
Scegli **Salva le modifiche** sotto quel riquadro.
:::
::::

Monica dice **La cassaforte è salvata.** Le sezioni nascoste escono dalla barra laterale di questa cassaforte, e una sezione **Persone** nascosta esce anche dalla ricerca: le persone di questa cassaforte non vengono trovate dalla sua ricerca, né quando cerchi in tutte le casseforti. Le barre laterali delle altre tue casseforti non sono toccate.

Nascondere una sezione non elimina nulla, e non è mai un modo per tenere qualcosa privato:

- Un contatto, un bene o una nota si aprono comunque da un link, da un promemoria o da un segnalibro.
- L’API e gli assistenti che colleghi leggono e modificano comunque tutto ciò che c’è nella sezione.
- Riattivare l’interruttore e salvare riporta la sezione com’era.

## Passi successivi

- @doc(vaults.delete, "Elimina una cassaforte") di cui non hai più bisogno.
- @doc(contacts.add, "Aggiungi una persona") con il nuovo modello predefinito.
