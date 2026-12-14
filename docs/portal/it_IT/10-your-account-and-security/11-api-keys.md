---
id: security.api-keys
title: Crea una chiave API
description: Crea una chiave che permette a uno script, a un assistente IA o alla rubrica del telefono di agire a tuo nome, e scopri perché Monica la mostra una sola volta.
slug: chiavi-api
section: il-tuo-account-e-la-sicurezza
last_updated: 2026-11-20
---

# Crea una chiave API

Una chiave API permette a uno script, a un assistente IA o all’app dei contatti del telefono di agire a tuo nome, con esattamente il tuo stesso accesso. @doc(integrations.overview) spiega quale ti serve.

## Crea una chiave

::::steps
:::step title="Apri le impostazioni di sicurezza"
Apri le impostazioni, scegli **Sicurezza e accessi**, apri **Chiavi API** sotto **Cosa agisce a tuo nome**, e scegli **Crea la chiave**.

::screenshot{label="La sezione Chiavi API delle impostazioni di sicurezza, con un pulsante Crea la chiave e nessuna chiave ancora" src="1-settings.security.index.webp"}
:::

:::step title="Darle un nome"
In **Nome**, scrivi qualcosa che riconoscerai fra un anno, come `Rubrica del telefono` o il nome dello script.
:::

:::step title="Di’ cosa la userà"
In **Che cosa userà questa chiave**, scegli **Script personale** o **Assistente IA**. Serve solo a distinguere le tue chiavi nell’elenco e nei tuoi registri. Non cambia nulla di ciò a cui la chiave arriva.
:::

:::step title="Decidi sui campi riservati"
Lascia disattivata l’opzione **Permetti a questa chiave di leggere i valori dei campi contrassegnati come sensibili** a meno che un dispositivo ne abbia bisogno. Una rubrica sul telefono può essere letta dalle altre applicazioni che ci sono sopra.
:::

:::step title="Creala"
Scegli **Crea la chiave**. Monica ti chiede prima di confermare che sei tu.
:::
::::

:::warning
Copia subito la chiave, con **Copia negli appunti**. È l’unica volta in cui Monica può mostrarla: ne conserva solo una versione rimescolata. Se la perdi, revocala e creane un’altra.
:::

Una chiave non scade mai da sola. L’elenco mostra quando ogni chiave è stata creata e usata l’ultima volta.

## Usala sul telefono

Apri **Applicazioni dei contatti e del calendario**, dopo **Chiavi API**, per vedere l’indirizzo. Nell’app dei contatti del telefono o del computer, usa quell’indirizzo, il tuo indirizzo email e una chiave API come password. La password del tuo account lì non funziona. [CardDAV e CalDAV](/docs/carddav) guida passo passo ogni dispositivo.

Per gli script, il [riferimento dell’API](/docs/api) spiega come inviare la chiave.

## Revoca una chiave

Scegli **Revoca** sulla chiave, poi conferma. Tutto ciò che la usa ancora smette subito di funzionare, e la chiave non può essere recuperata.
