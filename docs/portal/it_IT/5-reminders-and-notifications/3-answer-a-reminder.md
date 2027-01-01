---
id: reminders.answer
title: Rispondi a un promemoria
description: Di’ a Monica se te ne sei ricordato o l’hai dimenticato quando arriva il giorno di un promemoria, e trova ciò che è in ritardo o in arrivo.
slug: rispondi-a-un-promemoria
section: promemoria-e-notifiche
last_updated: 2027-01-01
---

# Rispondi a un promemoria

Quando arriva il giorno di un promemoria, di’ a Monica se hai fatto ciò di cui si trattava. La tua risposta chiude quella data, ferma tutto ciò che era ancora in attesa di essere inviato per essa, e viene conservata, così col tempo puoi vedere con chi resti in contatto.

## Dove aspettano i promemoria

Ogni data in cui cade un promemoria aspetta la tua risposta in tre posti:

- **Sulla pagina del contatto.** Il riquadro **Promemoria** della scheda **Panoramica** elenca le sue date, sotto **Tutti**, **In ritardo**, **Oggi** e **In arrivo**.
- **Sulla pagina dei promemoria del contatto.** Scegli **Tutti i promemoria di Chandler** in fondo a quel riquadro. Aggiunge una **Storia** delle date a cui hai già risposto, e mostra quante di esse ricordavi e quante hai dimenticato negli ultimi 12 mesi.
- **Nella cassaforte.** Nella barra laterale della cassaforte, scegli **Promemoria**. **In arrivo** elenca ogni data ancora da venire nella cassaforte, con quelle in ritardo per prime. Sotto **Raggruppato per**, scegli **Quando viene inviato** o **Contatto**.

::screenshot{label="La schermata Promemoria della cassaforte nella scheda In arrivo, con un promemoria in ritardo su Chandler Bing che mostra Me ne sono ricordato e L’ho dimenticato, poi i promemoria in arrivo" src="1-reminders.index.webp"}

I **Promemoria** della cassaforte hanno anche altre due schede. **Inviati** elenca i promemoria già consegnati, e su quale canale. **Storia** elenca le risposte che hai dato.

## Chiedi a un assistente cosa sta per arrivare

Un assistente collegato a Monica può rispondere in un colpo solo alla stessa domanda del pannello della cassaforte: «Cosa devo ricordare oggi e questa settimana nella mia cassaforte Amici?» Elenca ciò che è in ritardo, ciò che cade oggi e ciò che arriva nei prossimi sette giorni, per ogni contatto e gruppo della cassaforte. Chiedi un periodo più lungo, fino a un anno, e l’assistente guarda più avanti.

Per chiedere solo dei compleanni, dillo: «Di chi è il compleanno oggi, e di chi sta per arrivare?» L’assistente allora trova anche i compleanni per cui nessuno ha chiesto un promemoria, e ti dice quanti anni compie ogni persona quando l’anno di nascita è noto. Un compleanno scritto in un campo segnato come sensibile resta nascosto a un assistente.

Leggi @doc(integrations.overview) per collegare un assistente. Uno script può chiedere la stessa cosa tramite l’[API](/docs/api).

## Rispondi a una data

Nella data, scegli una delle due risposte:

- **Me ne sono ricordato**, se hai fatto ciò di cui si trattava. Puoi sceglierla dal giorno stesso.
- **L’ho dimenticato**, se il giorno è passato. Puoi sceglierla dal giorno dopo.

Monica dice **Salvato come ricordato.** oppure **Salvato come dimenticato.**, e sposta la data nella storia.

Una risposta è definitiva. Una volta risposto a una data, non puoi cambiare la risposta, e nulla di ciò che era ancora in attesa di essere inviato per quella data parte. Il promemoria in sé prosegue: un compleanno annuale torna l’anno dopo, con una nuova data a cui rispondere.

Una data a cui non rispondi resta sotto **In ritardo**. Non impedisce alle date successive di arrivare.

Un promemoria può anche creare un compito ogni volta che cade, come spiega @doc(tasks.overview). La data e il compito si chiudono separatamente: rispondere alla data non completa il compito, e completare il compito non risponde alla data.

## Quando un promemoria si ferma

Un promemoria può fermarsi da solo, e la sua pagina dice allora perché:

- **Non viene inviato nulla finché la scheda è eliminata**: il contatto di cui si tratta è stato eliminato.
- **Questo promemoria non ha nessuna data da seguire**: leggeva una data da un campo, e la data è stata cancellata. Scrivi di nuovo la data sul contatto, con **Ricordami questa data** selezionato, per costruire un nuovo promemoria.
- **Questo promemoria non ha nessun campo da leggere**: il campo che leggeva è stato tolto dal modello del contatto. Rimetti il campo, e il promemoria riparte da solo.
- **Non viene inviato nulla finché il compito è chiuso**: il compito di cui si tratta è completato o annullato. Riapri il compito, e le date ancora da venire tornano.

## Passi successivi

- Leggi @doc(reminders.how-they-work) per sapere esattamente quando ti raggiunge un promemoria.
- @doc(reminders.create, "Imposta un altro promemoria").
