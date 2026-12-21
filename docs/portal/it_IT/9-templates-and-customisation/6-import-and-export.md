---
id: templates.import-export
title: Condividi un modello come file
description: Esporta un modello o una sola sezione come file e importalo in un altro account o in un’altra istanza.
slug: condividi-un-modello-come-file
section: modelli-e-personalizzazione
last_updated: 2026-12-20
---

# Condividi un modello come file

Esporta un modello o una singola sezione come file, e importalo in un altro account, su monicahq.com o su qualsiasi altra istanza. Usalo per portare un modello che hai costruito in un nuovo account, per darlo a una persona, o per conservare una copia di una struttura che hai impiegato un po’ a mettere a punto.

## Cosa contiene un file

Un file contiene solo la struttura: ogni pagina, sezione e campo, nell’ordine in cui li hai disposti, e gli elenchi di valori tra cui i campi scelgono. Non contiene mai contatti, note, promemoria, file o foto. Un campo chiamato **Soprannome** viene esportato; i soprannomi che vi hai scritto no.

:::note
Le etichette viaggiano. Se hai dato a un campo il nome di qualcuno, rinominalo prima che il file parta.
:::

## Esporta un modello

Si può esportare solo un modello con una versione pubblicata.

::::steps
:::step title="Apri la schermata di condivisione"
Apri il modello nelle impostazioni, apri il menu di **Crea una nuova versione** e scegli **Condividi sul mercato**, che diventa **Esporta il modello** quando il mercato non è aperto sul tuo account. La schermata **Condividi Amici**, con il nome del tuo modello, offre due modi di condividere.
:::

:::step title="Apri il file"
In **Esporta un file**, scegli **Vedi cosa c’è dentro** per leggere prima il file, oppure **Esporta il modello** per passare direttamente a esso.

::screenshot{label="La schermata Condividi di Contatto essenziale, con Esporta un file, Pubblica sul mercato e Ciò che non esce mai, in entrambi i casi" src="1-settings.templateShare.index.webp"}
:::

:::step title="Conservalo"
Scegli **Scarica il file** per salvarlo, oppure **Copia negli appunti**.
:::
::::

Il file è un file JSON che prende il nome dal modello e dalla sua versione, come `amici-v1.json`.

## Esporta una sezione

Una sezione pubblicata può viaggiare da sola, per essere aggiunta a un modello che qualcuno ha già. Sulla sezione nel costruttore, scegli **Condividi questa sezione**, poi esportala nello stesso modo.

## Importa un modello

::::steps
:::step title="Apri la schermata di importazione"
In **Modelli**, scegli **Importa un file**.
:::

:::step title="Incolla il file"
Apri il file `.json` in un editor di testo, copialo per intero e incollalo in **Il file**, comprese le parentesi graffe esterne.

::screenshot{label="La schermata Importa un modello, con il riquadro per incollare il file e il pulsante Controlla questo file" src="2-settings.templateImport.new.webp"}
:::

:::step title="Controllalo"
Scegli **Controlla questo file**. Monica lo legge senza importare nulla, e dice **Questo file può essere importato**, con il nome che prenderà, la sua struttura e gli elenchi di valori che porta, oppure **Questo file non può essere importato**, con il motivo.
:::

:::step title="Importalo"
Scegli **Importalo come bozza**.
:::
::::

Monica dice **Il modello è importato**. Arriva come bozza, e niente viene proposto a un contatto finché non lo pubblichi, come mostra @doc(templates.change). L’importazione non tocca mai un contatto che hai già.

## Quando il file incontra ciò che hai già

- **Il nome** viene mantenuto così com’è, anche se hai già un modello con quel nome. Allo slug viene aggiunto un numero se è già occupato, come `amici-2`.
- **Un elenco di valori** che hai già, con la stessa chiave, viene riutilizzato invece di essere creato due volte.
- **Un tipo di profilo** che hai già viene riutilizzato. Uno mancante viene creato.
- **Sezioni.** Vengono sempre create come nuove.

## Importa una sezione

Una sezione viene importata nella pagina di una bozza. Apri la bozza nel costruttore, vai alla pagina a cui appartiene e scegli **Importa una sezione**. Il resto funziona come per un modello: incolla, controlla, poi **Mettila su questa pagina**. Finisce in fondo alla pagina.

## Passi successivi

- Leggi @doc(marketplace.overview) sulla condivisione con tutti.
