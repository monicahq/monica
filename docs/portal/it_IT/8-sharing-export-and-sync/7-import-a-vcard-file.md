---
id: import.vcard
title: Importa un file vCard
description: Porta i contatti di un file .vcf in una cassaforte, guarda prima cosa contiene il file, e scegli cosa succede alle persone che la cassaforte ha già.
slug: importa-un-file-vcard
section: condivisione-esportazione-e-sincronizzazione
last_updated: 2026-12-20
---

# Importa un file vCard

Un file vCard, con estensione `.vcf`, è ciò che esporta un telefono, un provider di posta o un’altra applicazione di contatti. Contiene un contatto o molti. Monica lo legge, mostra cosa contiene, e aggiunge i contatti a una cassaforte una volta che confermi.

Puoi avviare l’importazione in due posti:

- **Dalla pagina Persone di una cassaforte.** I contatti vanno in quella cassaforte, e nessuno ti chiede dove.
- **Dalla schermata Importa delle tue impostazioni.** Scegli la cassaforte, o ne indichi una nuova, una volta letto il file.

## Prima di iniziare

- **Un modo per confermare che sei tu.** Quando scegli **Leggi questo file**, Monica ti chiede di confermare che sei tu, con la tua password, una passkey o un link inviato al tuo indirizzo email.
- **Una cassaforte per i contatti, o spazio per una nuova.** Il piano gratuito limita quanti contatti e quante casseforti può contenere un account, come elenca @doc(reference.limits). Se il file supererebbe un limite, Monica rifiuta di iniziare e dice quale.

## Importa il file in una cassaforte

::::steps
:::step title="Apri l’importazione dalla cassaforte"
Apri la cassaforte, poi **Persone**. Nel menu accanto a **Aggiungi qualcuno**, scegli **Importa un file vCard**. La schermata indica la cassaforte in cui andranno i contatti.
:::

:::step title="Scegli il file"
Scegli il tuo file `.vcf` e seleziona **Leggi questo file**. Non viene ancora scritto niente. Monica elenca quanti contatti contiene il file e quante email, numeri di telefono, indirizzi e foto portano con sé.
:::

:::step title="Avvia l’importazione"
La cassaforte è mostrata, e non si può cambiare. Seleziona **Avvia l’importazione**. Quando finisce, ricevi un’email e la schermata mostra quanti contatti sono arrivati e quali schede sono state lasciate fuori.
:::
::::

Questo modo accetta solo un file vCard. Un’esportazione di Monica inviata da una cassaforte viene rifiutata dopo la lettura, e il motivo ti rimanda alla schermata Importa delle tue impostazioni.

## Importa il file dalle impostazioni

::::steps
:::step title="Apri la schermata di importazione"
Apri **Impostazioni**, poi **Importa**. La schermata elenca ogni tipo di file che accetta: un’esportazione di Monica 4 e un’esportazione di Monica, entrambe con estensione `.json`, e un file vCard, con estensione `.vcf`.
:::

:::step title="Scegli il file"
Scegli il tuo file `.vcf` e seleziona **Leggi questo file**. Non viene ancora scritto niente, e Monica elenca cosa contiene il file.
:::

:::step title="Scegli la cassaforte"
Scegli una cassaforte esistente, oppure indicane una nuova. Un file vCard non chiede mai quale contatto sia tu, perché non nomina nessuno.
:::

:::step title="Avvia l’importazione"
Seleziona **Avvia l’importazione**. Quando finisce, ricevi un’email e la schermata mostra quanti contatti sono arrivati e quali schede sono state lasciate fuori.
:::
::::

## Quando le persone sono già nella cassaforte

Ogni contatto importato ricorda l’identificativo della scheda da cui proviene. Quando la cassaforte contiene già contatti creati da schede di questo file, Monica dice quanti sono e chiede una volta sola per tutti:

- **Lasciali fuori**. È la scelta già selezionata.
- **Aggiungili di nuovo come nuovi contatti**. Ogni coppia compare allora nella schermata dei duplicati, dove puoi unirli.

Un’importazione si limita ad aggiungere contatti. Non cambia mai, non unisce e non sostituisce un contatto che la cassaforte contiene già.

## Cosa viene trasferito

Ogni nome, indirizzo email, numero di telefono, indirizzo postale, compleanno e foto incorporata viene trasferito. Ciò per cui il modello del contatto non ha un campo resta sulla scheda del contatto, e il rapporto lo conta. Una foto indicata come indirizzo web non viene scaricata, e il rapporto la conta come non trasferita.

Alcune schede vengono lasciate fuori, e il rapporto elenca ognuna con la sua posizione nel file e il nome che portava:

- una scheda danneggiata o troncata;
- una scheda senza nome, organizzazione, soprannome, indirizzo email né numero di telefono;
- una scheda di gruppo, che elenca altre schede come membri.

Ogni scheda del file è o importata o elencata, quindi nessuna sparisce in silenzio.

## Annulla un’importazione

Mentre l’importazione scrive, seleziona **Ferma l’importazione**, poi **Fermala e annullala**, per rimuovere tutto ciò che ha scritto. Il tuo account resta com’era prima dell’inizio.

## Passi successivi

- @doc(export.vcard) per portare un contatto fuori come file.
- @doc(import.monica-classic) per passare da Monica Classic.
