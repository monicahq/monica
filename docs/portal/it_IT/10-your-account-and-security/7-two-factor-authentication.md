---
id: security.two-factor
title: Attiva l’autenticazione a due fattori
description: Aggiungi all’accesso un codice a sei cifre di un’app di autenticazione, così una password rubata da sola non può aprire il tuo account.
slug: autenticazione-a-due-fattori
section: il-tuo-account-e-la-sicurezza
last_updated: 2026-12-20
---

# Attiva l’autenticazione a due fattori

Una password può essere indovinata, riusata o rubata. Con l’autenticazione a due fattori attiva, Monica chiede anche un codice a sei cifre di un’app sul telefono, un codice che cambia ogni trenta secondi e non si può sottrarre a distanza. Chi scopre la tua password non può comunque accedere senza il tuo telefono.

Ti serve un’app di autenticazione sul telefono, e va bene qualsiasi app. Una chiave di sicurezza fa lo stesso lavoro senza codice, come spiegato più sotto.

## Attivala

::::steps
:::step title="Apri le impostazioni di sicurezza"
Apri le impostazioni e scegli **Sicurezza e accessi**. Sotto **Accesso**, apri **Autenticazione a due fattori**, e accanto a **App di autenticazione** scegli **Accendilo**. Monica ti chiede prima di confermare che sei tu.

::screenshot{label="La sezione Autenticazione a due fattori delle impostazioni di sicurezza, con una riga App di autenticazione e il suo pulsante Accendilo" src="1-settings.security.index.webp"}
:::

:::step title="Abbina la tua app"
Nella tua app di autenticazione, aggiungi un account e inquadra il quadrato che mostra Monica. Senza fotocamera, scrivi la chiave mostrata sotto **Niente fotocamera? Scrivi invece questo nell’app.**
:::

:::step title="Dimostra che ha funzionato"
Scrivi le sei cifre che mostra la tua app in **Codice a sei cifre**, poi scegli **Accendilo**.
:::

:::step title="Salva i codici di recupero"
Monica mostra otto codici di recupero. Salvali adesso: vengono mostrati una sola volta. @doc(security.recovery-codes) li spiega.
:::
::::

Sul tuo account non cambia nulla finché il codice non viene accettato, quindi non rischi di perdere l’accesso mentre lo configuri. Se Monica dice **Quel codice non è giusto.**, controlla che l’app mostri il codice attuale, e riprova.

## Accedi con l’autenticazione attiva

Dopo la password, un link di accesso o un servizio esterno, Monica mostra **Ancora un passo**. Scrivi il codice che mostra la tua app in **Codice a sei cifre**, e scegli **Verifica**.

Monica non chiede un codice dopo una passkey, perché una passkey dimostra già sia che hai il dispositivo sia che puoi sbloccarlo.

Se hai perso il telefono, scrivi invece uno dei tuoi codici di recupero nello stesso campo. Ognuno funziona una sola volta.

## Usa una chiave di sicurezza al posto di un codice

Una chiave di sicurezza è qualcosa che tocchi invece di un codice che scrivi: una piccola chiave USB o NFC, oppure il lettore di impronte o il blocco schermo del computer o del telefono. È un secondo passaggio dopo la password, esattamente come l’app, e puoi usarne una, l’altra, o entrambe.

In **Sicurezza e accessi**, apri **Autenticazione a due fattori**, e accanto a **Chiavi di sicurezza** scegli **Aggiungi una chiave di sicurezza**, poi segui quello che chiede il browser. La prima chiave che aggiungi attiva l’autenticazione a due fattori e ti dà i codici di recupero, come fa l’app.

Quando accedi, **Ancora un passo** offre **Usa una chiave di sicurezza o una passkey**. Tocca la chiave, o sblocca il dispositivo, quando lo chiede il browser.

Se rimuovi l’ultima chiave e nessuna app è abbinata, l’autenticazione a due fattori si disattiva e i tuoi codici di recupero smettono di funzionare.

Una chiave di sicurezza aggiunge solo un passaggio dopo la password. Una passkey sostituisce la password e ti fa accedere da sola: @doc(security.passkeys) la spiega.

## Disattivala

In **Sicurezza e accessi**, apri **Autenticazione a due fattori**, scegli **Spegnilo**, poi conferma.

:::warning
Disattivarla cancella l’abbinamento con la tua app e i tuoi codici di recupero. Torna a bastare la sola password per accedere, a meno che tu abbia aggiunto una chiave di sicurezza: continua a essere richiesta, e i tuoi codici di recupero continuano a funzionare. Per riattivarla, devi abbinare di nuovo la tua app da capo.
:::

Monica non invia nessuna email quando attivi o disattivi l’autenticazione a due fattori.
