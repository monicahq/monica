---
id: notifications.channels
title: Scegli come ricevere le notifiche
description: Attiva o disattiva i canali nell’app, email, Telegram e messaggio di testo, e invia una prova per vedere cosa arriva.
slug: canali-di-notifica
section: promemoria-e-notifiche
last_updated: 2026-10-29
---

# Scegli come ricevere le notifiche

Un canale è un modo in cui Monica ti raggiunge. Ogni promemoria in scadenza parte una volta su ogni canale che hai attivato, quindi scegli i tuoi canali una volta sola, non per ogni promemoria.

Per vederli, apri le tue impostazioni e scegli **Notifiche**.

::screenshot{label="La schermata delle impostazioni Notifiche, con Nell’app ed Email entrambe attive, ognuna con un pulsante Invia una prova e un’anteprima di ciò che arriva" src="1-settings.notifications.index.webp"}

## I canali

- **Nell’app.** Una scheda scorre in basso a destra su qualsiasi pagina ti trovi, e resta finché non la chiudi. Ti raggiunge solo mentre usi Monica. È attivo fin dall’inizio.
- **Email.** Un’email per ogni notifica, inviata all’indirizzo con cui accedi. È attivo fin dall’inizio.
- **Telegram.** Un messaggio in una conversazione con il bot di Monica.
- **Messaggio di testo.** Un breve messaggio di testo a un numero di telefono che indichi.

Telegram e i messaggi di testo compaiono solo quando chi gestisce il tuo Monica li ha configurati. Se non li vedi, la tua istanza non li offre.

Ogni canale recapita i promemoria in scadenza, e il riepilogo giornaliero se ne hai chiesto uno.

## Attiva o disattiva un canale

Usa l’interruttore accanto al nome del canale. Monica salva la modifica subito.

Quando un canale è l’unico ancora funzionante, una nota sotto lo dice, perché disattivarlo significa che non ti raggiunge più nulla. Puoi comunque disattivarlo: Monica continua a registrare i tuoi promemoria, e li vedi quando apri l’app.

## Cosa non ferma la disattivazione dell’email

Il canale Email recapita solo i promemoria e il riepilogo giornaliero. Le email sul tuo account vanno sempre all’indirizzo con cui accedi, qualunque cosa dica questa schermata: link di accesso, cambi di password, avvisi di sicurezza, e l’email che dice che Monica ha disattivato un canale.

## Controlla che un canale funzioni

Scegli **Invia una prova** sul canale. Monica dice **Un messaggio di prova è in arrivo.** e ne invia uno solo su quel canale. Se il canale lo rifiuta, Monica mostra la risposta ricevuta.

## Connetti Telegram

::::steps
:::step title="Avvia la connessione"
In **Telegram**, scegli **Connetti Telegram**. Telegram apre una conversazione con il bot di Monica.
:::

:::step title="Avvia la conversazione"
In Telegram, avvia la conversazione con il bot. Il bot dice a Monica dove inviare, quindi non c’è nulla da scrivere.
:::

:::step title="Controlla la connessione"
Tornando in **Notifiche**, Telegram dice **Connesso** ed è attivo per te. Scegli **Invia una prova**.
:::
::::

Per inviare a un’altra conversazione Telegram più tardi, scegli **Connetti un’altra conversazione**.

## Collega un telefono per i messaggi di testo

Un provider di messaggi di testo accetta qualsiasi numero, anche sbagliato, quindi Monica ti chiede di dimostrare che il numero è tuo prima di inviare qualsiasi cosa.

::::steps
:::step title="Inserisci il numero"
In **Messaggio di testo**, scrivi il tuo numero in **Numero di telefono**, con il prefisso internazionale, come `+1 212 555 0120`.
:::

:::step title="Chiedi un codice"
Scegli **Mandami un codice**. Monica invia al numero un codice di sei cifre con un messaggio di testo.
:::

:::step title="Scrivi il codice"
In **Il codice**, scrivi il codice, poi scegli **Conferma**. Per impostazione predefinita, il codice vale 10 minuti e hai cinque tentativi. Se è scaduto o hai esaurito i tentativi, scegli **Invia un altro codice**: il nuovo codice sostituisce il vecchio. Puoi chiederne uno al minuto, e tre codici in tutto per un numero.
:::

:::step title="Attivalo"
Attiva il canale, poi scegli **Invia una prova**.
:::
::::

:::warning
Usa un numero che sia solo tuo. Chiunque possa leggere i messaggi su di esso leggerà tutto ciò che Monica ti dice.
:::

## Rimuovi un numero o una conversazione Telegram

Quando cambi telefono, o smetti di usare Telegram, scegli **Rimuovi la configurazione** sotto il canale. Monica ti chiede di confermare, poi cancella il numero o dimentica la conversazione e disattiva il canale. Lì non viene inviato più nulla, nemmeno una notifica che era in attesa. Per usare di nuovo il canale, configuralo da capo.

Se i messaggi di testo non sono più offerti sul tuo account, l’avviso che dice che il tuo numero è conservato offre **Rimuovi il numero**.

## Quando Monica disattiva un canale

Se su un canale non passa nulla per diverse volte di fila, Monica lo disattiva e ti manda un’email per dirlo. Il canale dice allora **Disattivato dopo aver smesso di funzionare**, con la risposta ricevuta. Sistema la causa, come un numero di telefono cambiato, poi riattivalo. @doc(reminders.how-they-work) spiega i nuovi tentativi.

## Ore silenziose e riepilogo giornaliero

Trattenere le notifiche di notte, o riunire le notifiche di un giorno in un unico riepilogo, per ora si imposta tramite l’[API](/docs/api). Questa schermata non le modifica ancora.

## Passi successivi

- @doc(notifications.inbox, "Leggi le notifiche nell’app").
- @doc(reminders.create, "Imposta un promemoria") per provare i tuoi canali.
