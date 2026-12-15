---
id: reminders.how-they-work
title: Come ti raggiungono i promemoria
description: Scopri quando viene inviato un promemoria, perché conserva il proprio fuso orario e cosa può trattenerlo.
slug: come-ti-raggiungono-i-promemoria
section: promemoria-e-notifiche
last_updated: 2026-09-29
---

# Come ti raggiungono i promemoria

Quando esattamente ricevi l’avviso, su quale canale, e cosa può trattenere un promemoria.

## Un promemoria e le sue date

Un promemoria è una regola: «Il compleanno di Chandler, ogni anno l’8 aprile, alle 9:00 ora di New York». Ogni giorno in cui cade la regola è una data a sé, a cui rispondi separatamente. Un promemoria che si ripete ha molte date, e un promemoria che avviene una volta sola ne ha una.

Monica non conserva tutte le date future insieme. Ogni notte pianifica le date che cadono nei mesi a venire, 90 giorni per impostazione predefinita, e ne aggiunge altre con il passare del tempo. Per questo i **Promemoria** della cassaforte mostrano i prossimi mesi e non i prossimi dieci anni.

Quando cambi il programma di un promemoria, Monica annulla le date che aveva pianificato e ne pianifica di nuove dalla nuova regola. Le date a cui hai già risposto restano come erano.

## Il giorno stesso

Una data scade alla sua ora locale, nel fuso orario del promemoria. Ogni pochi minuti, Monica invia ciò che è scaduto, una volta su ogni canale che hai attivato. Un promemoria per le 9:00 arriva quindi alle 9:00, o pochi minuti dopo.

Non viene inviato nulla prima del giorno. Monica non ti avverte mai una settimana prima di un compleanno: se vuoi il tempo di comprare un regalo, aggiungi un secondo promemoria una settimana prima.

## Perché un promemoria conserva il proprio fuso orario

Ogni promemoria è impostato nel fuso orario che hai scelto quando l’hai aggiunto, e lo conserva. Se ti trasferisci da New York a Londra, il promemoria del compleanno di Chandler arriva comunque alle 9:00 ora di New York, cioè alle 14:00 a Londra. Monica fa così affinché una data legata a un luogo non slitti mai perché hai viaggiato o cambiato un’impostazione. Modifica il promemoria per dargli un altro fuso.

## Quando un canale non funziona

Se un canale non accetta una notifica, Monica riprova, fino a tre tentativi in tutto per impostazione predefinita. Se su quel canale non passa nulla per diverse volte di fila, cinque per impostazione predefinita, Monica disattiva il canale e ti manda un’email con l’oggetto **Telegram è stato disattivato**, o il nome del canale che ha smesso di funzionare, e riporta la risposta ricevuta. Non si perde nulla: sistema le impostazioni, riattiva il canale, e torna a recapitare le notifiche. @doc(notifications.channels) mostra dove.

I numeri di questa pagina sono valori predefiniti. Chi gestisce il Monica che usi può cambiarli.

## Ore silenziose e riepilogo giornaliero

Monica può trattenere le notifiche durante le ore silenziose, come la notte, e inviarle quando quelle ore finiscono. Può anche riunire le notifiche di un giorno in un unico riepilogo, inviato all’ora che scegli, invece di un messaggio ciascuna.

Per ora entrambe si impostano tramite l’[API](/docs/api). Nessuna schermata dell’app le modifica ancora.

## Cosa ferma un promemoria

- **Rispondi alla data.** Tutto ciò che era ancora in attesa di essere inviato per quella data viene scartato. @doc(reminders.answer) spiega le risposte.
- **Elimini il promemoria.** Non viene inviato più nulla.
- **Il contatto è eliminato.** I suoi promemoria si fermano insieme al contatto.
- **La data che leggeva sparisce.** Un promemoria di compleanno si ferma quando il compleanno viene cancellato, e se ne può costruire uno nuovo quando scrivi di nuovo la data. Si ferma anche quando il campo lascia il modello del contatto, e riparte da solo quando il campo torna.
- **Nessun canale è attivo.** Monica continua a registrare i tuoi promemoria, e li vedi solo quando apri l’app.

## Passi successivi

- @doc(notifications.channels, "Scegli come ricevere le notifiche").
- @doc(reminders.create, "Imposta un promemoria").
