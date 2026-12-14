---
id: troubleshoot.cannot-sign-in
title: Non riesco ad accedere
description: Abbina il messaggio che Monica mostra quando l’accesso fallisce alla sua causa, e segui i passaggi per rientrare nel tuo account.
slug: non-riesco-ad-accedere
section: risoluzione-dei-problemi
last_updated: 2026-09-29
---

# Non riesco ad accedere

Trova qui sotto il messaggio che Monica mostra, o ciò che vedi.

## Queste credenziali non corrispondono ai nostri dati.

Monica lo mostra per una password sbagliata, per un indirizzo che non conosce e per un account che non si può usare. Dice la stessa cosa in ogni caso, in modo che nessuno possa scoprire quali indirizzi hanno un account.

1. Controlla che l’indirizzo non abbia un errore di battitura, e che sia quello con cui hai creato l’account.
2. Scrivi di nuovo la password, facendo attenzione al blocco maiuscole.
3. Se ancora non riesci a entrare, @doc(signin.magic-link, "chiedi un link di accesso") o @doc(signin.forgot-password, "scegli una nuova password").
4. Se nessuna delle due email arriva, il tuo account potrebbe essere stato disattivato da chi gestisce la tua istanza di Monica. Chiedi a quella persona. Su monicahq.com, contattaci.

## Troppi tentativi di accesso. Riprova fra … secondi.

Dopo cinque tentativi sbagliati per lo stesso indirizzo dallo stesso posto, Monica fa una pausa. Aspetta il tempo indicato, poi riprova, oppure chiedi invece un link di accesso.

## Quel collegamento non funziona più. Chiedine un altro.

Un link di accesso funziona una volta sola, per pochi minuti, e un link per la password per un’ora. Chiedine uno nuovo, e apri l’email più recente. Aprirne una più vecchia dopo aver chiesto di nuovo non funziona.

## Quel codice non è giusto.

Nella schermata **Ancora un passo**:

- Controlla di leggere il codice di Monica nella tua app di autenticazione, e che non sia appena cambiato.
- Controlla che l’orologio del telefono si imposti automaticamente. Un orologio sbagliato di un minuto dà codici errati.
- Se hai perso il telefono, scrivi invece uno dei tuoi codici di recupero. Vedi @doc(security.recovery-codes).

Se non hai né il telefono né un codice di recupero, chiedi aiuto a chi gestisce la tua istanza di Monica. Su monicahq.com, contattaci.

## Ci è voluto troppo tempo. Entra di nuovo.

Il passaggio del codice ha atteso troppo. Ricomincia dalla schermata di accesso.

## Manca il pulsante della passkey, oppure dice che le passkey richiedono una connessione sicura

Le passkey funzionano solo con una connessione sicura, un indirizzo che inizia con `https`, e in un browser che le supporta. Accedi in un altro modo, e chiedi a chi gestisce la tua istanza di Monica della connessione sicura.

## Il pulsante Continua con Google manca

Compaiono solo i servizi che la tua istanza di Monica offre. Se avevi creato l’account con uno e non c’è più, chi gestisce la tua istanza di Monica ha smesso di offrirlo. @doc(signin.forgot-password, "Scegli una password") con l’indirizzo email del tuo account, oppure chiedi un link di accesso.

## Un account usa già quell’indirizzo e-mail.

Hai provato ad accedere con un servizio il cui indirizzo ha già un account. Accedi nel modo in cui lo fai di solito, poi collega il servizio dalle impostazioni di sicurezza, come mostra @doc(signin.provider).

## La sessione si chiude subito

Se accedi e ti ritrovi subito alla schermata di accesso, il tuo account potrebbe essere stato disattivato. Chiedi a chi gestisce la tua istanza di Monica. Su monicahq.com, contattaci.
