---
id: troubleshoot.no-email
title: Non ricevo le email
description: Controlla la cartella dello spam, il tuo indirizzo e il registro Email inviate per scoprire perché non è arrivata un’email di accesso, di password o di promemoria.
slug: non-ricevo-le-email
section: risoluzione-dei-problemi
last_updated: 2026-12-20
---

# Non ricevo le email

Un’email che aspettavi da Monica non è arrivata: un link di accesso, un link per la password, una conferma, o un promemoria.

## Controlla dal tuo lato

1. **Aspetta un minuto.** Le email possono impiegare un momento.
2. **Guarda nella cartella dello spam**, e in qualsiasi altra cartella in cui il tuo programma di posta smista i messaggi.
3. **Controlla l’indirizzo.** Apri le tue impostazioni e scegli **Profilo**. Monica scrive all’indirizzo mostrato lì, e solo a quello.
4. **Chiedi di nuovo.** Un nuovo link sostituisce il vecchio, quindi apri l’email più recente.

## Controlla se Monica l’ha inviata

Se riesci ad accedere, apri le tue impostazioni, scegli **Registro**, e guarda **Email inviate**. @doc(account.logs) lo spiega.

- **L’email risulta Consegnata.** Il tuo provider di posta l’ha accettata. Guarda di nuovo nello spam, oppure chiedi al tuo provider di posta.
- **Risulta Respinta.** Non ha potuto essere consegnata. Controlla l’indirizzo nel tuo profilo.
- **Risulta In viaggio.** Monica l’ha inviata. Alcune istanze non vengono mai a sapere cosa è successo dopo, quindi può restare così anche per un’email arrivata.
- **Non risulta affatto.** Non è mai stata inviata. La sezione successiva è per chi gestisce la tua istanza di Monica.

## Per chi gestisce l’istanza

Quando non esce nessuna email, controlla questi punti, in ordine:

1. **Un queue worker è in esecuzione, e serve le code `high` e `low`.** Ogni email che Monica invia attende sulla coda `high`, tranne il messaggio di prova di un canale di notifica, che parte subito, e il riepilogo giornaliero e l’email Restare in contatto, che partono dalla coda `low`. Senza un worker che elabori quelle code, non viene inviato nulla.
2. **Un servizio di posta è configurato.** Controlla le impostazioni di posta dell’istanza, nell’ambiente o nella schermata di configurazione dell’amministratore.
3. **Il mailer non scrive nel registro.** Con il mailer `log`, le email vengono scritte nel registro dell’applicazione invece di essere inviate. È utile su una macchina di sviluppo, e non è mai ciò che vuoi quando l’istanza è in uso.

Anche un’email di promemoria richiede che lo scheduler giri ogni minuto, come spiega @doc(troubleshoot.reminder-not-received).

Su monicahq.com, contattaci se un’email che aspetti continua a non arrivare.
