---
id: security.suspicious-activity
title: Un’email dice che qualcuno ha effettuato l’accesso
description: Trova l’oggetto di un’email di sicurezza di Monica, scopri cosa significa e cosa fare se l’accesso non eri tu.
slug: quando-qualcosa-non-torna
section: il-tuo-account-e-la-sicurezza
last_updated: 2026-10-29
---

# Un’email dice che qualcuno ha effettuato l’accesso

Monica ti scrive quando succede qualcosa al modo di accedere al tuo account. Quasi sempre eri tu. Questa pagina ti aiuta a capirlo, e dice cosa fare quando non eri tu. Trova qui sotto l’oggetto dell’email che hai ricevuto.

## Tentativo di accesso fallito sul tuo account Monica

Qualcuno ha scritto il tuo indirizzo e la password sbagliata. Se eri tu, ignoralo. Altrimenti, qualcuno conosce il tuo indirizzo e sta tirando a indovinare: @doc(security.password, "cambia la password") con una che non usi da nessun’altra parte, e @doc(security.two-factor, "attiva l’autenticazione a due fattori").

## Sei entrato in Monica senza password

Qualcuno ha usato un link di accesso inviato al tuo indirizzo. Se non eri tu, chi l’ha fatto potrebbe avere accesso alla tua casella di posta. Metti prima in sicurezza il tuo account email, poi cambia la password di Monica.

## Sei entrato in Monica con una passkey

Una passkey ha effettuato l’accesso. Se non eri tu, rimuovi le passkey che non riconosci, come mostra @doc(security.passkeys), e cambia la password.

## Sei entrato in Monica con Google

Il nome del servizio varia: GitHub, Google, Apple, Microsoft, Facebook, o un altro servizio offerto dalla tua Monica. Se non eri tu, metti in sicurezza il tuo account presso quel servizio, poi scollegalo da Monica, come mostra @doc(signin.provider).

## Un accesso da un posto nuovo sul tuo account Monica

Nel tuo account si è entrati da un indirizzo internet che Monica non aveva visto per il tuo ultimo accesso. Monica confronta solo quell’indirizzo con il precedente: non sa nulla del dispositivo né del paese. Un viaggio, una VPN, un telefono nuovo o anche il tuo provider internet che cambia indirizzo possono causarlo, quindi spesso non è nulla. Se non riconosci l’ora, cambia la password.

## È stata aggiunta, o rimossa, una passkey dal tuo account Monica

Se non l’hai fatto tu, qualcun altro potrebbe aver raggiunto il tuo account. Cambia subito la password, e rimuovi ogni passkey che non riconosci.

## Una password è stata impostata, cambiata o rimossa

Gli oggetti sono **È stata impostata una password sul tuo account Monica**, **La tua password Monica è stata cambiata** e **La tua password Monica è stata rimossa**. Se non l’hai fatto tu, @doc(signin.forgot-password, "chiedi subito un link per scegliere una nuova password"), e controlla le tue passkey e i servizi collegati.

## Google è stato disconnesso dal tuo account Monica

Un servizio non ti fa più accedere. Nient’altro è cambiato. Se non l’hai fatto tu, collegalo di nuovo dalle impostazioni di sicurezza.

## Metti in sicurezza il tuo account

Se pensi che qualcun altro abbia raggiunto il tuo account:

1. @doc(security.password, "Cambia la password") con una che non usi da nessun’altra parte.
2. In **Sicurezza e accessi**, apri **Dispositivi** sotto **Dove hai effettuato l’accesso**, e rimuovi ogni dispositivo che non riconosci. Gli verrà chiesto di accedere di nuovo alla sua prossima richiesta. Per chiudere ogni sessione tranne quella che stai usando, scegli **Esci da tutti gli altri** e scrivi la tua password.
3. Rimuovi ogni passkey, chiave API o assistente collegato che non riconosci, nello stesso posto.
4. @doc(security.two-factor, "Attiva l’autenticazione a due fattori").
5. Leggi @doc(account.logs, "il registro delle tue attività") per vedere cosa è stato fatto.
