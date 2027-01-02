---
id: customise.possession-types
title: Descrivi le cose che possiedi
description: Imposta i tipi di cose che possiedi e i dettagli che ciascun tipo porta, condivisi da ogni cassaforte del tuo account.
slug: tipi-di-bene
section: modelli-e-personalizzazione
last_updated: 2026-12-20
---

# Descrivi le cose che possiedi

Un tipo di bene è un genere di cosa che possiedi, come **Libri**, **Auto** o **Strumenti musicali**. Dice quali dettagli porta una cosa di quel genere: un autore, un numero di targa, un’accordatura. I tipi appartengono al tuo account, quindi ogni cassaforte vede gli stessi.

Apri le impostazioni e, sotto **Beni**, scegli **Tipi di bene**.

## I tipi con cui parti

Il tuo account arriva con 25 tipi già scritti, ciascuno con campi adatti e un’icona del suo genere: **Libri**, **Fumetti**, **Dischi in vinile**, **Monete**, **Vino**, **Auto**, **Biciclette**, **Elettrodomestici**, **Elettronica e informatica**, **Mobili**, **Gioielli**, **Strumenti musicali**, **Abitazioni** e altri. **Altro** non ha alcun campo, per tutto ciò che non rientra altrove.

Sono scritti nella lingua che hai scelto quando hai creato l’account. Sono tuoi come qualsiasi tipo che crei: rinominali, cambia i loro campi, o elimina quelli che non ti servono. Un tipo che elimini non torna.

Un tipo descrive un genere di cosa. Dove le cose sono riposte è l’elenco separato dei @doc(customise.locations, "luoghi"), e le cose stesse sono i tuoi @doc(customise.possessions, "beni").

## Aggiungi un tipo

::::steps
:::step title="Crealo"
Scegli **Nuovo tipo**. Si apre un tipo chiamato **Tipo senza nome**.
:::

:::step title="Dagli un nome"
In **Nome**, scrivi `Attrezzatura da ufficio`, poi esci dal campo. Scegli un colore sotto **Colore** e un’icona sotto **Icona**. Un tipo senza icona mostra una pagina vuota.
:::

:::step title="Aggiungi i suoi campi"
Scegli **Aggiungi un campo**. Compare un campo di testo; chiamalo `Numero di serie`. Scegli di nuovo **Aggiungi un campo** per `Condizione`, imposta il suo **Tipo** su **Scelta da un elenco**, e aggiungi le scelte `Nuovo`, `Usato` e `Rotto`.

::screenshot{label="Il tipo di bene Elettronica e informatica, con il suo nome, colore e icona, e i suoi gruppi di campi con i loro campi e tipi" src="1-settings.possessionTypes.edit.webp"}
:::
::::

Ogni modifica viene salvata appena esci da un campo. Non c’è alcun pulsante da premere.

## Raggruppa i campi

Quando un tipo ha molti campi, riuniscili sotto un nome. Scegli **Aggiungi un gruppo**, chiamalo `Acquisto`, poi usa il pulsante più sul gruppo per aggiungere `Prezzo` e `Negozio` al suo interno.

Sposta un gruppo o un campo con i suoi pulsanti su e giù. Un campo si sposta tra i campi del suo gruppo, o tra i campi senza gruppo.

Rimuovere un gruppo ne conserva i campi. Diventano campi senza gruppo, dopo quelli già presenti.

## Tipi di campo

| Tipo | Contiene |
| --- | --- |
| Testo | Poche parole, come un numero di serie |
| Numero | Una quantità, come una potenza nominale |
| Anno | Un anno, come un’annata |
| Data | Un giorno, come la fine di una garanzia |
| Sì o no | Una di due risposte |
| Scelta da un elenco | Una delle scelte che hai scritto |
| Valutazione da uno a cinque | Un punteggio |

## Condividi o salva un tipo

Scegli **Esporta come JSON** su un tipo per vedere il suo file. Copialo o scaricalo. Il file contiene il nome, il colore, l’icona, i gruppi e i campi, e niente di ciò che hai scritto su una cosa che possiedi.

Per importare un file, scegli **Importa JSON** nell’elenco dei tipi, incolla il file e scegli **Controlla questo file**. Monica elenca ogni problema che trova prima che venga creato qualcosa. Un file che si può importare arriva come un nuovo tipo, e i tipi che hai già restano come sono.

## Elimina un tipo

In fondo a un tipo, scegli **Elimina questo tipo**. I suoi gruppi e campi se ne vanno con esso, e così ogni bene di quel tipo, con i dettagli che conteneva. Non si può annullare.
