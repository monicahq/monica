---
id: troubleshoot.reminder-not-received
title: Un promemoria non è arrivato
description: Segui i controlli in ordine, dalla data e dal fuso orario del promemoria ai tuoi canali, per scoprire perché non è arrivato.
slug: un-promemoria-non-e-arrivato
section: risoluzione-dei-problemi
last_updated: 2026-09-29
---

# Un promemoria non è arrivato

Segui questi controlli in ordine. Ognuno dice dove guardare. @doc(reminders.how-they-work) spiega l’intero percorso da un promemoria alla tua casella di posta.

## 1. Il promemoria c’è, ed è attivo?

Apri la pagina del contatto, poi **Tutti i promemoria su …** in fondo al riquadro **Promemoria**. Apri il promemoria.

- **La sua pagina dice che è fermo**, per esempio **Non viene inviato nulla finché la scheda è eliminata** o **Questo promemoria non ha nessuna data da seguire**. Il suo contatto è stato eliminato, oppure la data che leggeva è stata cancellata o tolta dal modello. @doc(reminders.answer) elenca ogni caso e cosa fare.
- **La data non è ancora elencata.** Monica pianifica ogni notte le date dei mesi successivi. Un promemoria che hai appena aggiunto per un giorno lontano potrebbe non mostrare ancora la sua data.

## 2. La data ha già avuto risposta?

Quando una data è segnata come **Me ne sono ricordato** o **L’ho dimenticato**, per essa non viene inviato più nulla. Guarda nella **Storia** del promemoria.

## 3. Era il giorno e l’ora giusti?

Un promemoria arriva nel suo giorno, alla sua ora locale, nel suo fuso orario, e mai prima. Un promemoria impostato per le 9:00 a New York arriva alle 15:00 a Parigi. Apri il promemoria con **Modifica** per vedere il suo **Fuso orario**, come spiega @doc(reminders.create).

## 4. Un canale è attivo e funziona?

Apri le tue impostazioni e scegli **Notifiche**.

- **Ogni canale è disattivato.** Monica registra il promemoria ma non invia nulla. Attiva un canale.
- **Un canale dice di essere stato disattivato.** Su di esso non è passato nulla per diverse volte di fila, quindi Monica ha smesso di usarlo e ti ha scritto un’email. Risolvi la causa e riattivalo. Vedi @doc(notifications.channels).
- **Scegli Invia una prova** su un canale. Se la prova arriva, il canale funziona.

## 5. È partito?

Nelle tue impostazioni, scegli **Registro**, poi **Email inviate**. Un’email di promemoria è elencata con il testo del promemoria. Se c’è, il problema sta tra Monica e la tua casella di posta: vedi @doc(troubleshoot.no-email).

Puoi anche inviarti una copia adesso: in **Promemoria** della cassaforte, scegli **Altro** sul promemoria, poi **Inviami una prova**.

## 6. Ore di silenzio e riepilogo giornaliero

Se hai impostato ore di silenzio o un riepilogo giornaliero tramite l’API, un promemoria può attendere la fine delle ore di silenzio, oppure arrivare dentro il riepilogo all’ora che hai scelto.

## Per chi gestisce l’istanza

I promemoria richiedono che due cose girino sempre:

- **Lo scheduler**, ogni minuto. Pianifica le date ogni notte, e invia ciò che è in scadenza ogni cinque minuti.
- **Un queue worker** che serva le code `high` e `low`.

Se lo scheduler non gira, nessun promemoria viene mai inviato, e i messaggi di prova funzionano ancora, il che rende facile non accorgersene.
