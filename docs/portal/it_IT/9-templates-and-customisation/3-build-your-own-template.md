---
id: templates.build-your-own
title: Costruisci un modello di contatto tutto tuo
description: Copia Contatto essenziale, aggiungi una sezione Come ci siamo conosciuti, pubblica il tuo modello e aggiungi un amico con esso, passo dopo passo.
slug: costruisci-un-modello-di-contatto-tutto-tuo
section: modelli-e-personalizzazione
last_updated: 2026-11-20
---

# Costruisci un modello di contatto tutto tuo

Crea un modello tutto tuo per i tuoi amici, con una sezione **Come ci siamo conosciuti**, pubblicalo e aggiungi qualcuno con questo modello.

**Contatto essenziale**, il modello da cui Monica ti fa partire, copre ciò che la maggior parte delle persone vuole conservare. In questo tutorial lo copi, aggiungi una sezione su come hai conosciuto ogni amico, con una riga di testo e una data, e lo usi per Mike Hannigan.

## Cosa imparerai

Come si copia un modello, lo si modifica come bozza, lo si pubblica e poi lo si usa per un nuovo contatto. @doc(templates.versions) spiega perché i modelli funzionano per versioni, e conviene leggerlo prima.

## Prima di iniziare

Ti serve solo il tuo account. Niente in questo tutorial cambia un contatto che hai già.

## Passo 1: copia Contatto essenziale e dagli un nome

Lavori su una copia, quindi **Contatto essenziale** e ogni contatto che lo usa restano come sono. Dai un nome alla copia prima di crearla, perché il suo slug, il nome breve nell’indirizzo, non si può cambiare in seguito.

::::steps
:::step title="Apri i tuoi modelli"
Apri le impostazioni e, sotto **Personalizzazione**, scegli **Modelli**. **Contatto essenziale** è elencato sotto **Fornito con Monica**.
:::

:::step title="Copialo"
Su **Contatto essenziale**, scegli **Copia**.

::screenshot{label="La schermata Modelli, con Contatto essenziale e Animale essenziale sotto Fornito con Monica, ciascuno con Copia e Aprire" src="1-settings.templates.index.webp"}
:::

:::step title="Dai un nome alla copia"
In **Nome**, sostituisci **Copia di Contatto essenziale** con `Amici`. Lo **Slug** si aggiorna mentre scrivi e diventa `amici`. Scegli **Crea la copia**.

::screenshot{label="Il modulo per copiare Contatto essenziale, con Copia di Contatto essenziale come nome e copia-di-contatto-essenziale come slug" src="2-settings.templateCopy.new.webp"}
:::
::::

**Controlla il risultato.** Monica dice **Il modello è copiato** e apre il costruttore di **Amici**, contrassegnato come **Bozza**, con `amici` nell’indirizzo. La copia è elencata sotto **I tuoi modelli**.

## Passo 2: aggiungi la sezione Come ci siamo conosciuti

::::steps
:::step title="Apri la scheda Generale"
Nel costruttore, scegli la scheda **Generale**.
:::

:::step title="Aggiungi una sezione"
Scegli **Aggiungi una sezione a Generale**. Scegli un simbolo, scrivi `Come ci siamo conosciuti` in **Nome della sezione**, poi scegli **Aggiungilo**.
:::

:::step title="Aggiungi una riga di testo"
In **Come ci siamo conosciuti**, scegli **Aggiungi un campo**. Scrivi `Dove` in **Etichetta**, scegli **Testo breve**, poi scegli **Aggiungi il campo**.
:::

:::step title="Aggiungi una data"
Scegli di nuovo **Aggiungi un campo**. Scrivi `Quando` in **Etichetta**, scegli **Data**, poi scegli **Aggiungi il campo**.

::screenshot{label="La sezione Come ci siamo conosciuti nel costruttore della bozza Amici, con un campo Dove di testo breve e un campo Quando di data" src="3-settings.templateBuilder.index--draft.webp"}
:::
::::

**Controlla il risultato.** **Come ci siamo conosciuti** si trova nella scheda **Generale** della bozza, con i suoi due campi. Scegli un campo per vederne le impostazioni nel pannello accanto, come **Obbligatorio** o **Riservato**.

## Passo 3: pubblicalo

Una bozza è invisibile ai tuoi contatti. La pubblicazione la trasforma in una versione che possono usare.

::::steps
:::step title="Pubblica"
Scegli **Pubblica questa versione**.
:::
::::

**Controlla il risultato.** Monica dice **La versione 1 è pubblicata**. Il costruttore ora dice **Questa versione è pubblicata, quindi non si può cambiare**: una modifica successiva avvia una nuova versione accanto a questa.

::screenshot{label="L’intestazione del modello Amici dopo la pubblicazione, con la versione 1 contrassegnata come Pubblicata e un pulsante per creare una nuova versione" src="4-settings.templateBuilder.index--published.webp"}

## Passo 4: aggiungi Mike con questo modello

::::steps
:::step title="Apri il modulo per una nuova persona"
Nella tua cassaforte **Personale**, scegli **Persone**, poi **Aggiungi qualcuno**.
:::

:::step title="Scegli il modello"
Sotto **Da cosa parte questo contatto**, scegli **Amici** in **Modello**. L’elenco compare perché il tuo account ha ora più di un modello di contatto.
:::

:::step title="Inserisci il nome"
Scrivi `Mike` in **Nome** e `Hannigan` in **Cognome**, poi scegli **Crea il contatto**.
:::
::::

**Controlla il risultato.** Si apre la pagina di Mike. Nella scheda **Generale**, **Come ci siamo conosciuti** aspetta di essere compilata. Scegli **Modifica** al suo interno, scrivi `Central Perk` e la data, e scegli **Salva questa sezione**.

::screenshot{label="La sezione Come ci siamo conosciuti nella scheda Generale di Mike Hannigan, con Central Perk come luogo e 6 marzo 2003 come data" src="5-contacts.show.webp"}

## Cosa hai fatto

Hai copiato un modello, lo hai modificato come bozza, lo hai pubblicato e hai dato la sua forma a un nuovo contatto. **Contatto essenziale**, e ogni contatto che lo usa, non è cambiato.

Se un passo non corrisponde a ciò che vedi:

- **Nessun elenco Modello nel modulo del nuovo contatto.** Compare solo quando hai più di un modello di contatto pubblicato. Controlla di aver pubblicato **Amici** nel Passo 3.
- **Aggiungi un campo viene rifiutato.** Il costruttore sta mostrando una versione pubblicata. Scegli **Crea una nuova versione** per avviare prima una bozza.

## Passi successivi

- @doc(templates.change, "Modifica il modello") di nuovo: la tua prossima modifica diventerà la versione 2.
- @doc(templates.apply-new-version, "Sposta un contatto sulla versione 2") una volta che l’avrai pubblicata.
- Per usare **Amici** per ogni nuovo contatto di una cassaforte, sceglilo come modello predefinito nelle @doc(vaults.settings, "impostazioni della cassaforte").
