---
id: security.passkeys
title: Aggiungi e rimuovi passkey
description: Aggiungi una passkey al tuo account, dalle un nome che riconosci e rimuovila quando non usi più quel dispositivo.
slug: passkey
section: il-tuo-account-e-la-sicurezza
last_updated: 2026-11-01
---

# Aggiungi e rimuovi passkey

Una passkey è conservata sul telefono, sul computer o su una chiave di sicurezza, e sbloccata dalla tua impronta, dal tuo volto o dal PIN del dispositivo. Non c’è nulla da scrivere, quindi nulla può essere carpito con il phishing. Dopo averne aggiunta una, puoi @doc(signin.passkey, "accedere con essa").

Le passkey richiedono una connessione sicura, cioè un indirizzo che inizia con `https`. Senza, la riga **Passkey** delle tue impostazioni di sicurezza dice **Non disponibile**, e una volta aperta ne spiega il motivo e non offre altro.

## Aggiungi una passkey

::::steps
:::step title="Apri le impostazioni di sicurezza"
Apri le impostazioni e scegli **Sicurezza e accessi**.
:::

:::step title="Aggiungila"
Apri **Passkey**, sotto **Accesso**, e scegli **Aggiungi una passkey**. Monica ti chiede prima di confermare che sei tu.
:::

:::step title="Conferma sul dispositivo"
Il browser o il dispositivo ti chiede di creare la passkey, con la tua impronta, il tuo volto o il suo blocco.
:::
::::

La passkey compare in elenco con il nome del dispositivo su cui si trova, e con quando è stata aggiunta e usata l’ultima volta. Monica ti scrive con l’oggetto **È stata aggiunta una passkey al tuo account Monica**.

Se chiudi la richiesta del dispositivo, Monica dice **Nessuna passkey è stata aggiunta. La richiesta è stata annullata.** Se questo dispositivo ne ha già una, dice **Questo dispositivo ha già una passkey qui.**

## Rinomina una passkey

Scegli **Rinomina** sulla passkey, scrivi un nome che riconoscerai, come `Portatile di lavoro`, e scegli **Salva**.

## Rimuovi una passkey

Scegli **Rimuovi** sulla passkey, poi di nuovo **Rimuovi** per confermare. Quel dispositivo non ti fa più accedere. Monica ti scrive con l’oggetto **È stata rimossa una passkey dal tuo account Monica**.

:::warning
Se è la tua ultima passkey e il tuo account non ha una password, un link inviato al tuo indirizzo email diventa l’unico modo per accedere. Monica ti avvisa prima di rimuoverla. Imposta prima una password, come mostra @doc(security.password), se vuoi un altro modo per entrare.
:::

## Accedi solo con le passkey

Con una passkey su un dispositivo che hai con te, puoi rimuovere del tutto la password, così non resta nulla da carpire. Vedi @doc(security.password).
