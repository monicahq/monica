---
id: signin.password
title: Accedi con la password
description: Accedi con il tuo indirizzo email e la password, scegli se mantenere l’accesso e capisci cosa dice Monica quando rifiuta l’accesso.
slug: accedi-con-la-password
section: il-tuo-account-e-la-sicurezza
last_updated: 2026-12-20
---

# Accedi con la password

Accedi con l’indirizzo email e la password che hai scelto quando hai creato il tuo account.

::::steps
:::step title="Apri la schermata di accesso"
Vai alla tua Monica, per esempio monicahq.com. Si apre la schermata **Bentornato**.

::screenshot{label="Il modulo di accesso, con Indirizzo email, Password, Ricordami per 30 giorni, Password dimenticata? e Continua" src="1-auth.login.new.webp"}
:::

:::step title="Inserisci i tuoi dati"
Scrivi il tuo **Indirizzo email** e la tua **Password**.
:::

:::step title="Scegli se mantenere l’accesso"
**Ricordami per … giorni** è già spuntata. Indica il numero di giorni per cui la tua Monica mantiene il tuo accesso, 400 a meno che chi la gestisce non abbia scelto un altro numero. Lasciala spuntata su un computer che usi solo tu, e toglila su un computer condiviso o pubblico.
:::

:::step title="Continua"
Scegli **Continua**. Se hai attivato l’autenticazione a due fattori, Monica chiede poi un codice, come spiega @doc(security.two-factor).
:::
::::

## Quando Monica rifiuta l’accesso

Monica dice **Queste credenziali non corrispondono ai nostri dati.** Lo dice sia quando l’indirizzo è sconosciuto, sia quando la password è sbagliata, sia quando l’account non può essere usato. È voluto: un messaggio diverso direbbe a un estraneo quali indirizzi hanno un account.

Ogni volta che qualcuno sbaglia la password su un account esistente, Monica scrive al suo titolare con l’oggetto **Tentativo di accesso fallito sul tuo account Monica**. Se eri tu, puoi ignorarlo. Altrimenti, vedi @doc(security.suspicious-activity).

Dopo cinque tentativi falliti dallo stesso posto per lo stesso indirizzo, Monica smette per un momento di accettare tentativi e dice **Troppi tentativi di accesso. Riprova fra … secondi.** Aspetta, poi riprova.

## Altri modi per entrare

- @doc(signin.magic-link) se preferisci non scrivere una password.
- @doc(signin.passkey) se ne hai aggiunta una.
- @doc(signin.forgot-password) se non te la ricordi più.
