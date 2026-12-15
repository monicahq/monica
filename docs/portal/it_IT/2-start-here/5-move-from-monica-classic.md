---
id: import.monica-classic
title: Passa da Monica Classic
description: Esporta i tuoi dati da Monica Classic come file JSON, leggilo in Monica, scegli la cassaforte in cui va e controlla cosa è stato importato.
slug: passa-da-monica-classic
section: inizia-da-qui
last_updated: 2026-12-11
---

# Passa da Monica Classic

Porta in questa versione le persone che avevi registrato in Monica Classic, la versione precedente di Monica.

Monica Classic si chiama anche Monica 4, ed è il nome che usano le schermate di importazione. Il passaggio richiede due fasi: esporti i tuoi dati da Monica Classic in un unico file, poi importi quel file qui. Non viene scritto nulla in Monica finché non hai visto cosa contiene il file e scelto dove va, quindi puoi leggere il file prima e decidere dopo.

## Prima di iniziare

- **Un account Monica.** Se non ne hai ancora uno, segui prima @doc(start.create-account).
- **L’accesso al tuo account Monica Classic.** Devi accedervi ancora una volta, per chiedere l’esportazione.
- **Una cassaforte per i dati, oppure lo spazio per una nuova.** L’importazione scrive tutto in una sola @doc(concepts.model, "cassaforte"), una che hai già oppure una nuova che viene creata. Il piano gratuito limita quanti contatti e quante casseforti contiene un account, come elenca @doc(reference.limits). Se il file contiene più contatti di quanti il piano ne consenta, o se una nuova cassaforte supererebbe il limite, Monica rifiuta di iniziare e dice quale limite è di ostacolo.

## Esporta i tuoi dati da Monica Classic

Monica Classic offre due esportazioni. Scegli **Esporta in JSON**. L’esportazione SQL è pensata per chi gestisce Monica Classic sul proprio server, e Monica non sa leggerla.

::::steps
:::step title="Apri la schermata di esportazione"
Accedi a Monica Classic, apri **Impostazioni**, poi scegli **Esporta i dati**.
:::

:::step title="Chiedi l’esportazione JSON"
Sotto **Esporta in JSON**, scegli **Esporta in JSON**. Monica Classic dice **La tua esportazione è stata inviata**, e l’esportazione compare sotto **Ultime esportazioni** come **Inviata**.

::screenshot{label="La schermata Esporta i dati di Monica Classic, con i pulsanti Esporta in SQL ed Esporta in JSON, e un’esportazione JSON elencata come Inviata sotto Ultime esportazioni" src="1-classic.settings.export.webp"}
:::

:::step title="Aspetta l’email"
Preparare il file richiede alcuni minuti. Monica Classic ti invia un’email quando è pronto.

::screenshot{label="L’email di Monica Classic che dice che l’esportazione dei dati è pronta da scaricare, con un pulsante Scarica l’esportazione" src="2-classic.email--export-ready.webp"}
:::

:::step title="Scarica il file"
Scegli **Scarica l’esportazione** nell’email, oppure **Scarica** accanto all’esportazione nella schermata **Esporta i dati**. Ottieni un file che termina con `.json`. Conservalo in un posto dove lo ritroverai.
:::
::::

:::warning
Il file non è cifrato. Contiene tutto ciò che c’è nel tuo account Monica Classic, quindi chiunque ne entri in possesso può leggerlo tutto. Eliminalo quando l’importazione è terminata.
:::

## Leggi il file in Monica

Monica legge prima tutto il file e ti dice cosa contiene. Questo passaggio non scrive nulla.

::::steps
:::step title="Apri Importa"
In Monica, apri le tue impostazioni e scegli **Importa**.
:::

:::step title="Scegli il file"
Scegli il file `.json` che hai scaricato in **Il file da importare**, poi scegli **Leggi questo file**. Monica chiede prima la tua password o la tua passkey, perché il file contiene un intero account. Il file può pesare fino a 512 MB.
:::

:::step title="Controlla cosa contiene il file"
Si apre la schermata **Importa da Monica 4**. Sotto **Cosa contiene il file**, Monica conta ogni tipo di elemento nel file: contatti, promemoria, note, attività, relazioni e così via. Dove qualcosa non verrà importato, il conteggio lo dice accanto.

::screenshot{label="La schermata Importa da Monica 4, che dice che il file è letto, con Cosa contiene il file che elenca il numero di contatti, promemoria, chiamate, attività, indirizzi, note e altri tipi" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Se Monica non riesce a leggere il file, dice perché, e non viene scritto nulla. Il motivo più comune è un file che non è un’esportazione JSON di Monica Classic, come l’esportazione SQL. Esporta di nuovo in JSON e carica il nuovo file.

## Perché alcuni elementi non verranno importati

Sotto **Perché alcuni elementi non verranno importati**, Monica indica il motivo e il numero di elementi che ogni motivo riguarda. I due che vedrai più spesso sono questi:

- **La stessa relazione, vista dall’altro lato, è stata importata una volta.** Monica Classic registrava ogni relazione due volte, una da ciascuna persona. Ross è il genitore di Emma, ed Emma è la figlia di Ross: Monica lo registra una volta sola, e compare su entrambe le pagine.
- **Nulla di questo tipo viene conservato in una cassaforte.** Alcune cose appartenevano all’account Monica Classic piuttosto che alle persone al suo interno, come i suoi altri utenti, la sua cronologia delle modifiche e le sue regole dei promemoria. Monica non ha un posto per loro in una cassaforte.

Leggi questo elenco prima di iniziare. Se è elencato qualcosa a cui tieni, puoi comunque conservare il file e decidere più tardi.

## Scegli dove va

::::steps
:::step title="Scegli una cassaforte"
Sotto **Dove va il file**, in **Cassaforte**, lascia **Una nuova cassaforte** per mettere tutto in una cassaforte a sé, e dalle un nome in **Nome della nuova cassaforte**. Oppure scegli una cassaforte che hai già per aggiungervi le persone.

::screenshot{label="Il riquadro Dove va il file, con Una nuova cassaforte scelta, il nome Monica 4 per la nuova cassaforte, Non sono nessuno di questi scelto sotto Quale di questi contatti sei tu, lo spazio rimasto e il pulsante Avvia l’importazione" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Indica quale contatto sei tu"
In **Quale di questi contatti sei tu**, scegli il contatto che ti rappresenta in Monica Classic, se ce n’è uno. Quel contatto si unisce a te nella cassaforte, e nulla di ciò che avevi già registrato su di te viene sovrascritto. Altrimenti scegli **Non sono nessuno di questi**.
:::

:::step title="Avvia l’importazione"
Scegli **Avvia l’importazione**. Monica mostra i progressi e scrive il file nella cassaforte. Puoi lasciare la schermata: Monica ti invia un’email quando ha finito.
:::
::::

Quando il tuo piano consente un’altra cassaforte, una nuova è la scelta più sicura la prima volta. Tutto ciò che viene da Monica Classic resta insieme, e se il risultato non è quello che volevi, puoi eliminare quella cassaforte senza toccare nient’altro, come spiega @doc(vaults.delete).

Se non vuoi proseguire, scegli **Scarta questa importazione** in fondo alla schermata. Il file caricato viene eliminato, e non è stato scritto nulla in nessuna cassaforte. Un file che non avvii né scarti viene scartato dopo sette giorni.

:::note
Se importi due volte lo stesso file, Monica ti avverte che è già stato importato. Importarlo di nuovo aggiunge una seconda copia di tutto ciò che contiene.
:::

## Controlla cosa è stato importato

Quando l’importazione è terminata, la schermata dice **L’importazione è terminata** e mostra **Cosa è stato importato**, tipo per tipo, con ciò che è stato importato e ciò che è stato escluso.

::screenshot{label="La schermata Importa da Monica 4 a importazione terminata, con la tabella Cosa è stato importato che elenca per ogni tipo quanti elementi sono stati importati e quanti esclusi" src="5-settings.accountImports.show--finished.webp"}

Sotto **Esclusi, e perché**, Monica elenca le cose che non sono state importate, ognuna con il suo motivo. Per esempio, un promemoria per una singola data già passata viene escluso, e lo sono anche le foto e i documenti quando questo Monica non conserva file.

Scegli **Apri la cassaforte** per vedere le tue persone. Puoi ritrovare l’importazione in qualsiasi momento sotto **Importazioni precedenti**, nella schermata **Importa**.

Se fermi un’importazione mentre è in corso, con **Ferma l’importazione**, Monica rimuove tutto ciò che aveva scritto fino a quel momento, e il tuo account torna com’era prima che iniziasse.

## Cosa fare dopo

- Dai un’occhiata alle tue persone nella cassaforte, come mostra @doc(contacts.list).
- Se la stessa persona era già in Monica, @doc(duplicates.review) la trova per te.
- Leggi @doc(concepts.model) per vedere come sono organizzate le persone che hai portato.
