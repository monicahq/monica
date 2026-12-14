---
id: contacts.edit
title: Cambia ciò che sai di qualcuno
description: Modifica una sezione alla volta della pagina di un contatto, aggiungi un secondo numero di telefono o correggi un nome, e scopri come sono disposte le schede.
slug: cambia-cio-che-sai
section: persone
last_updated: 2026-11-25
---

# Cambia ciò che sai di qualcuno

Compila una sezione della pagina di un contatto, aggiungi un secondo numero di telefono o correggi un nome.

Poniamo che Chandler Bing abbia un nuovo telefono di lavoro, e che tu voglia tenerlo accanto al suo cellulare. Apri la sua pagina, modifichi una sezione e la salvi.

## Come è disposta la pagina di un contatto

La pagina di un contatto è divisa in schede, mostrate sotto il nome:

- **Panoramica** è sempre la prima. Mostra la sua cronologia, la sua famiglia stretta e i suoi promemoria.
- Le schede in mezzo vengono dal modello del contatto. Con **Contatto essenziale**, il modello con cui Monica ti fa partire, sono **Generale**, **Modi per farsi sentire** e **Informazioni**.
- **Relazioni** è sempre l’ultima. Elenca come il contatto è collegato ad altre persone.

Ogni scheda del modello contiene sezioni, come **Informazioni di contatto** o **Indirizzi**, e ogni sezione contiene campi. Il numero accanto a una scheda conta le voci scritte al suo interno. @doc(concepts.model) spiega i modelli, e perché due contatti possono mostrare schede diverse.

## Modifica una sezione

Modifichi una sezione alla volta. Salvare scrive solo quella sezione, quindi il resto della pagina resta esattamente com’era.

::::steps
:::step title="Apri la scheda"
Nella pagina di Chandler, scegli **Modi per farsi sentire**.
:::

:::step title="Modifica la sezione"
In **Informazioni di contatto**, scegli **Modifica**. La sezione passa in modalità di modifica e mostra **In modifica** nel suo angolo.
:::

:::step title="Aggiungi il secondo numero di telefono"
Sotto **Telefoni**, scegli **Aggiungine un altro**. Scegli **Lavoro** nell’elenco accanto alla nuova riga, poi digita il numero.

::screenshot{label="La sezione Informazioni di contatto di Chandler Bing in modalità di modifica, con il suo indirizzo email, il suo numero di cellulare, un pulsante Aggiungine un altro sotto ciascuno e Salva questa sezione" src="1-contacts.sections.edit.webp"}
:::

:::step title="Salva la sezione"
Scegli **Salva questa sezione**.
:::
::::

Monica dice **Salvato**, e **Informazioni di contatto** elenca ora entrambi i numeri. Per uscire dalla modalità di modifica senza salvare, scegli **Annulla**.

## Elenchi di valori

Alcuni campi contengono più valori, come **Email** e **Telefoni**. Ogni valore ha una riga propria, e la maggior parte ha un’etichetta che dice a cosa serve, come **Casa**, **Lavoro** o **Cellulare**.

- Scegli **Aggiungine un altro** per aggiungere una riga vuota.
- Scegli **Rimuovi** su una riga per toglierla. Monica dice **Questa se ne va quando salvi la sezione**, e **Tienila** riporta indietro la riga se cambi idea.

Un campo può fissare dei limiti propri, per esempio un numero minimo o massimo di righe. Quando ne superi uno, Monica lo dice e non salva nulla.

## Quando una sezione rifiuta di salvare

Monica conserva ciò che hai digitato e indica il campo che richiede attenzione:

- **… deve essere compilato.** Il modello segna questo campo come obbligatorio. Compilalo, oppure scegli **Annulla**.
- **Un’altra scheda di questa cassaforte contiene già questo ….** Il campo deve essere unico nella cassaforte, e un altro contatto ha già questo valore. Controlla se stai modificando la persona giusta, oppure cerca un duplicato.

## Cambia il nome

Il nome non fa parte di nessuna sezione, perché ogni contatto ne ha uno qualunque sia il suo modello.

::::steps
:::step title="Apri Modifica il contatto"
Nella pagina del contatto, scegli **Modifica il contatto**.
:::

:::step title="Correggi il nome"
Sotto **Cambia il nome**, correggi una qualsiasi sua parte: **Nome**, **Cognome**, **Soprannome**, e il resto. **Si legge come** decide se viene prima il nome o il cognome.

::screenshot{label="Il riquadro Cambia il nome di Modifica il contatto per Chandler Bing, con nome, cognome e soprannome compilati" src="2-contacts.edit.webp"}
:::

:::step title="Salva il nome"
Scegli **Salva il nome**.
:::
::::

Monica dice **Salvato**, poi **Adesso si chiama Chandler Bing**, con il nuovo nome.

L’indirizzo della pagina di un contatto è costruito a partire dal suo nome, quindi cambia con il nome. Un segnalibro al vecchio indirizzo smette di funzionare. Apri il contatto da **Persone** e salva invece un segnalibro al nuovo indirizzo.

## Risposte a domande non più poste

Un modello può cambiare. Se un campo scompare dalla versione del modello usata da un contatto, ciò che vi avevi scritto non viene eliminato. Monica lo nasconde e lo conserva.

Per vedere queste risposte, apri il menu accanto a **Modifica il contatto**, scegli **Storia delle versioni**, poi **Risposte non usate**. La schermata, **Risposte a domande che non vengono più poste**, elenca ogni risposta nascosta e quando ha smesso di essere usata. Rimetti il campo nel modello, e le risposte tornano da sole nella pagina del contatto. Anche spostare qualcuno su un altro modello mette da parte le risposte allo stesso modo, come spiega @doc(contacts.change-template).

## Quando è pronta una nuova versione del modello

Quando il modello usato da un contatto ha una versione più recente, la sua pagina mostra **La versione 2 del modello Contatto essenziale è pronta**, con il numero e il nome del tuo modello. Nella pagina non cambia nulla finché non scegli **Applica la versione 2**. Applicarla cambia le sezioni e i campi che il contatto mostra, e tutto ciò che è già scritto resta.

## Rendi qualcuno un contatto parziale

Un contatto parziale serve per qualcuno che ti interessa conoscere solo attraverso un’altra persona, come il partner di un collega o il figlio di un amico. Per rendere parziale un contatto completo:

1. Apri la sua pagina e scegli **Modifica il contatto**.
2. Sopra **Elimina il contatto**, scegli **Rendi un contatto parziale**.
3. Leggi cosa cambia, poi scegli di nuovo **Rendi un contatto parziale**.

La persona allora:

- esce dagli elenchi **Tutti** e **Preferiti**, e compare sotto **Contatti parziali**;
- non conta più ai fini del piano gratuito su monicahq.com;
- esce dalle rubriche e dal calendario dei compleanni che i tuoi telefoni sincronizzano, finché non torna un contatto completo;
- conserva tutto ciò che la riguarda, comprese le relazioni, le attività e i promemoria, e la ricerca continua a trovarla.

Quando nessuno è collegato a questa persona, la conferma dice che la troverai solo sotto **Contatti parziali** o tramite la ricerca.

Il contatto che rappresenta te è sempre un contatto completo, quindi il pulsante resta non disponibile su di esso. Per rendere di nuovo completo un contatto, usa la fascia in alto nella sua pagina. @doc(contacts.add) spiega i contatti parziali.

## Passi successivi

- @doc(contacts.photo, "Aggiungi una foto") al contatto.
- @doc(contacts.list, "Trova le persone in una cassaforte") quando il tuo elenco cresce.
