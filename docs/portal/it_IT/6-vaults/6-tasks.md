---
id: tasks.overview
title: Tieni traccia di ciò che devi fare
description: Tieni i compiti accanto alle persone e alle cose di cui si tratta, tramite un assistente o l’API, e lascia che un promemoria li crei per te.
slug: compiti
section: casseforti
last_updated: 2027-01-01
---

# Tieni traccia di ciò che devi fare

Un compito è una cosa che intendi fare: prenotare un tavolo per il compleanno di Monica, restituire a Ross il suo libro, chiamare il veterinario per Marcel. Si trova in una cassaforte, accanto alle persone e alle cose di cui si tratta.

:::note
I compiti non hanno ancora una schermata. Li crei e li completi tramite un assistente collegato a Monica, oppure tramite l’[API](/docs/api). La pagina **Archivi** conta i compiti ancora da fare in ogni cassaforte, e i promemoria su un compito compaiono insieme agli altri tuoi promemoria.
:::

## Cosa contiene un compito

- **Un titolo**, e se vuoi una descrizione più lunga.
- **Un giorno** entro cui va fatto, oppure nessuno. Non ha un’ora.
- **Di cosa si tratta**: persone, profili, gruppi, attività, beni, note o liste della stessa cassaforte. Un compito può riguardarne più di uno.
- **Chi lo fa.** Sei tu, a meno che tu non chieda un compito non assegnato a nessuno.
- **Altri compiti.** Un compito può venire prima di un altro, o essere semplicemente in relazione con esso. Monica ti avvisa quando un compito ne aspetta un altro, e ti lascia comunque completarlo.

## Chiedi a un assistente

Una volta collegato un assistente, come mostra @doc(integrations.overview), digli cosa vuoi con parole semplici:

- «Aggiungi un compito per prenotare entro venerdì un tavolo per il compleanno di Monica, su Monica.»
- «Cosa devo fare questa settimana nella mia cassaforte Amici?»
- «Ho prenotato il tavolo. Segna il compito come fatto.»

## Completare, annullare o eliminare

**Completa** un compito quando è fatto. **Annullalo** quando ci hai rinunciato e vuoi conservarne traccia. In entrambi i casi si può riaprire.

:::warning
Un compito eliminato non va nel cestino. Sparisce per sempre, con i suoi promemoria. Ciò di cui si trattava resta.
:::

## Ricevere un promemoria per un compito

Un compito può avere tutti i promemoria che vuoi, ognuno in un giorno proprio. Ti raggiungono sui tuoi canali abituali, come spiega @doc(reminders.how-they-work). Completare o annullare il compito li fa tacere. Riaprirlo fa tornare le date ancora da venire.

## Lascia che un promemoria crei il compito

Alcuni promemoria ti chiedono di fare qualcosa ogni volta che cadono. Supponiamo che l’affitto di Chandler scada il primo di ogni mese: chiedi a un assistente di far creare un compito dal promemoria, e ogni mese ne trovi uno nuovo, che porta il nome del promemoria, da fare quel giorno e riguardante Chandler.

Solo le date ancora da venire creano un compito, e mai due per lo stesso giorno. Modificare o eliminare il promemoria lascia i compiti già creati così come sono.

La data del promemoria e il suo compito si chiudono separatamente. Completare il compito non risponde alla data, e @doc(reminders.answer, "rispondere alla data") non completa il compito.

Un promemoria che legge un campo contrassegnato come riservato crea compiti che dicono quanto dice il campo. Un assistente non li vede mai, e uno script li vede solo con una chiave API autorizzata a leggere i campi riservati.

## I compiti in un’esportazione

Quando esporti il tuo account, i suoi compiti lo seguono: il loro stato, la loro storia, di cosa si tratta, il loro ordine e i loro promemoria. Importare il file li riporta indietro, con alcune eccezioni che l’importazione ti elenca:

- I collegamenti a beni, note e liste sono esclusi, perché un’esportazione non li contiene ancora.
- Un’altra persona a cui era assegnato un compito è esclusa. Ciò che era assegnato a te resta tuo.
- Un promemoria fissato per un solo giorno già passato è escluso.

## Passi successivi

- @doc(integrations.overview, "Collega un assistente o uno script").
- @doc(reminders.create) su una persona.
