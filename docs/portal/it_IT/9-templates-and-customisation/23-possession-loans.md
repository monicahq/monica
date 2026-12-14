---
id: customise.possession-loans
title: Registra chi ha un bene
description: Registra un bene prestato a qualcuno o preso in prestito da lui, vedi chi lo ha adesso e segnalo come restituito.
slug: prestiti-dei-beni
section: modelli-e-personalizzazione
last_updated: 2026-11-20
---

# Registra chi ha un bene

Le cose escono dalle tue mani senza cambiare proprietario. Una macchina fotografica va a un amico per una vacanza, un quadro va in un museo per una mostra, un trapano arriva dal vicino per un fine settimana. La sezione **Prestiti** di uno dei tuoi @doc(customise.possessions, "beni") risponde a due domande: chi lo ha adesso, e quando deve tornare?

Ross ha prestato la sua tastiera a Phoebe il 2 maggio, per un concerto, e lei ha promesso di restituirla entro il 10. È un prestito: prestato a Phoebe, attivo, da restituire il 10 maggio.

Apri un bene e scegli **Prestiti** nell’elenco delle sue sezioni. Il numero accanto indica quanti prestiti ha.

## Prestiti e proprietà

Un prestito non cambia mai chi possiede il bene, quindi non aggiunge nulla alle sue @doc(customise.possession-transactions, "transazioni"). Registra una persona, un verso e dei giorni.

- **Prestato** significa che il bene è uscito dalle tue mani. **Preso in prestito** significa che è entrato nelle tue da qualcun altro.
- Un prestito è **Previsto**, **Attiva** o **Restituito**. Un bene ha al massimo un prestito attivo, perché non può essere in due posti contemporaneamente.
- La persona è uno dei tuoi contatti nella stessa cassaforte, quindi il prestito compare anche nella sua pagina.

## Vedi chi lo ha

Quando un prestito è attivo, un pannello in alto nella sezione dice chi ha il bene da quando, e quando deve tornare. Passato il giorno previsto, dice quanti giorni fa è stato. Senza un prestito attivo, la sezione dice che al momento non è prestato a nessuno.

Seguono **Tutti i prestiti**, il più recente per primo, con quanti prestiti ci sono e quanti di questi sono stati dati in prestito. Ogni prestito indica la persona, uno stato, il suo periodo, il suo motivo, e la condizione in cui è partito, la condizione in cui è tornato o il suo giorno previsto, e un’eventuale cauzione. Lo stato si legge **Ora presso questa persona** per un prestito attivo, **In ritardo** una volta passato il giorno previsto, **Previsto** o **Restituito**.

## Prestalo a qualcuno

::::steps
:::step title="Apri il modulo"
In **Prestiti**, scegli **Aggiungi un prestito**.

::screenshot{label="La pagina Prestiti dell’Anello di fidanzamento, con il pulsante Aggiungi un prestito e il prestito a Rachel Green in elenco come restituito" src="1-possessions.loans.index.webp"}
:::

:::step title="Indica in che verso va"
Scegli **Prestato** o **Preso in prestito** sotto **Verso**, e lo **Stato**. Un nuovo prestito parte come attivo.
:::

:::step title="Scegli la persona"
Scrivi un nome sotto **Contatto** e scegli la persona tra i tuoi contatti in questa cassaforte. Quando nessuno corrisponde, scegli **Crea** per annotare un nuovo contatto insieme al prestito. Serve solo un nome; il resto della sua pagina si può compilare più tardi.
:::

:::step title="Aggiungi i dettagli"
**Iniziata il** parte da oggi. Aggiungi il giorno della **Restituzione prevista**, la condizione in cui è partito, una cauzione e la sua valuta, e un **Motivo** se vale la pena ricordarli. Una riga sotto il modulo riassume ciò che il prestito registra.

::screenshot{label="Il modulo del prestito, compilato con il prestito dell’anello di fidanzamento a Rachel Green, con le sue date, le condizioni e il motivo" src="2-possessions.loans.edit.webp"}
:::

:::step title="Salva il prestito"
Scegli **Aggiungi prestito**.
:::
::::

Un prestito viene rifiutato quando un altro prestito dello stesso bene è già attivo. Segna prima quello come restituito.

## Contrassegnalo come restituito

Quando il bene torna, scegli **Segna come restituito** sul pannello o sul prestito. Il modulo si apre con lo stato impostato su **Restituito** e **Restituito il** impostato su oggi. Aggiungi la condizione in cui è tornato, poi scegli **Salva le modifiche**.

## Conservalo nella provenienza

Alcuni prestiti appartengono alla storia di un bene: un quadro esposto in una mostra, un orologio fotografato per un libro. Spunta **Aggiungi alla provenienza** e il prestito registra un cambio di custodia nella @doc(customise.possession-provenance, "provenienza") quando inizia e un altro quando finisce. Modificare il prestito tiene allineati entrambi, e deselezionare la casella li rimuove. I prestiti personali si possono lasciare fuori.

## Modifica o elimina un prestito

Scegli **Modifica** su un prestito per cambiarne qualsiasi parte. Scegli **Elimina** su un prestito registrato per errore.

:::warning
Eliminare un prestito non può essere annullato. I suoi eventi di provenienza vengono eliminati con esso.
:::

Scegli di nuovo **Elimina** per confermare, oppure **Tienila** per lasciarlo com’era. La persona resta tra i tuoi contatti. Eliminare un bene elimina anche i suoi prestiti.

## Nella pagina della persona

Chi ha avuto o prestato uno dei tuoi beni mostra nella sua pagina un pannello **Prestiti**, ogni prestito con un collegamento al bene. Eliminare quel contatto conserva il prestito, che nomina allora un contatto eliminato. Unire due contatti riunisce i loro prestiti, e annullare l’unione li restituisce.

## Dall’API o da un assistente

I prestiti si possono anche elencare, registrare, modificare ed eliminare tramite il [riferimento dell’API](/docs/api) e tramite un assistente collegato, come spiega la [guida MCP](/docs/mcp).
