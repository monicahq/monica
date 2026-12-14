---
id: admin.other-areas
title: Altre aree dello spazio di amministrazione
description: Scopri a cosa servono le aree di assistenza, segnalazioni degli agenti, feedback sul registro delle modifiche e fatturazione, cosa attiva ciascuna e cosa puoi fare lì.
slug: altre-aree-di-amministrazione
section: gestisci-la-tua-istanza
last_updated: 2026-12-06
---

# Altre aree dello spazio di amministrazione

Quattro aree dello spazio di amministrazione contano solo su alcune istanze. Per ciascuna, questa pagina dice a cosa serve, cosa la attiva e cosa puoi fare lì.

*Per gli amministratori di un’istanza.*

@doc(admin.overview) presenta lo spazio di amministrazione nel suo insieme. Ogni modifica che fai nelle aree qui sotto viene scritta nel **Registro degli amministratori**.

## Richieste di assistenza

**A cosa serve:** leggere e rispondere a ciò che le persone inviano da **Aiuto e assistenza**, nel menu sotto la loro immagine. Utile su qualsiasi istanza in cui l’amministratore non è l’unica persona che la usa.

**Cosa la attiva:** `MONICA_SUPPORT_ENABLED=true` nell’ambiente. È disattivata per impostazione predefinita e non può essere cambiata da **Impostazioni dell’istanza**. Finché è disattivata, quest’area e ogni schermata di assistenza sono assenti, e le richieste già scritte vengono conservate. Le persone vedono la voce solo quando l’istanza ha almeno un amministratore attivo, in modo che una richiesta non attenda mai nessuno.

**Cosa puoi fare:**

- **Leggere la coda.** Le viste sono **Da gestire**, **In attesa dell’utente**, **Risolta** e **Tutti**. Le nuove richieste, e le risposte di persone che stavi aspettando, finiscono in **Da gestire**. Puoi cercare e filtrare per **Categoria**, **GitHub** e **Anzianità**.
- **Rispondere.** Apri una richiesta e scrivi sotto **Rispondi**. La risposta viene inviata per email alla persona e mostrata nelle sue richieste, firmata con il tuo nome. **Poi spostala in** sceglie lo stato che la richiesta assume quando scegli **Invia risposta**.
- **Lasciare una nota interna.** Scegli **Nota interna**, scrivi, poi **Aggiungi nota**. Solo gli amministratori la vedono, e la persona non viene mai avvisata che esiste.
- **Cambiare lo stato.** Scegline uno sotto **Stato** e scegli **Trasloco**. **Cronologia degli stati** conserva chi l’ha spostata e quando.
- **Collegare un’issue GitHub.** Sotto **Issue GitHub collegate**, scrivi l’issue come `owner/repository#number` oppure incolla il suo indirizzo, poi scegli **Link**. Non richiede alcun account GitHub né token: Monica memorizza il riferimento e non contatta mai GitHub. La persona vede le issue collegate sulla sua richiesta. **Scollega** ne toglie una.
- **Leggere gli allegati.** I file che la persona ha inviato compaiono sotto il suo messaggio e puoi scaricarli. Una risposta non può contenere un file.

**Informazioni su questa richiesta** mostra l’account, il suo accesso, la sua lingua, la versione di Monica, quanto contiene l’account e quando è stato creato, con **Apri questo account**.

## Segnalazioni degli agenti

**A cosa serve:** leggere i problemi che un assistente IA ha incontrato lavorando nell’account di qualcuno. Quando uno strumento di Monica fallisce, manca o è descritto male, l’assistente può inviare una segnalazione con lo strumento `submit-feedback`.

**Cosa la attiva:** nulla. L’area c’è sempre e resta vuota finché un assistente non invia una segnalazione. Le segnalazioni restano sulla tua istanza e non vengono inviate altrove, quindi l’area è utile ovunque le persone colleghino un assistente.

**Cosa contiene una segnalazione:** un tipo (**Bug**, **Strumento mancante**, **Descrizione poco chiara** o **Miglioramento**), una gravità (**Blocca l’attività**, **Richiede una soluzione alternativa** o **Minore**), **Cosa ha chiesto la persona** (parafrasato dall’assistente, senza nomi né dettagli della cassaforte), **Cosa ha provato l’agente**, **Cosa è andato storto** e una **Correzione proposta** che nessuno ha verificato. La persona per cui l’assistente lavorava vede una riga al riguardo nel proprio registro.

**Cosa puoi fare:** filtrare per stato, **Tipo** e **Gravità**. Una segnalazione **Nuovo** può essere spostata con **Accettare** o **Ignora**, una accettata con **Segna come risolta** o **Ignora**, e una risolta o ignorata con **Riapri**. **Aggiungi nota** lascia una nota per gli altri amministratori. **Copia come Markdown** copia l’intera segnalazione, ad esempio per incollarla in un’issue.

## Feedback sul registro delle modifiche

**A cosa serve:** leggere i commenti e i voti che le persone lasciano su Novità, l’elenco delle modifiche apportate a Monica.

**Cosa la attiva:** `MONICA_CHANGELOG_ENABLED=true`, disattivata per impostazione predefinita, oppure la stessa impostazione sotto **Novità** in **Impostazioni dell’istanza** (vedi @doc(admin.configuration)). Finché è disattivata, Novità, il suo link e quest’area sono assenti. Commenti e voti vengono conservati. Restano sulla tua istanza, quindi attivarla ha senso solo se vuoi sentire le persone che la usano.

**Cosa puoi fare:**

- **Rivedere.** I nuovi commenti attendono sotto **Da rivedere** finché non scegli **Segna come rivisto**. Le altre viste sono **Privato**, **Nascosto** e **Tutti i commenti**.
- **Rispondere.** Una risposta a un commento pubblico viene mostrata sotto di esso per tutti, firmata con il tuo nome e un’etichetta **Amministratore**. Una risposta a un commento privato viene inviata per email al suo autore, e nessun altro la vede. Rispondere segna anche il commento come rivisto.
- **Nascondi.** **Nascondi da Novità** toglie un commento pubblico dalla pagina per tutti tranne il suo autore. **Mostralo di nuovo** lo rimette. Nascondere un commento lo segna anche come rivisto. Un commento privato non può essere nascosto, perché nessun altro lo vede.
- **Leggere i voti.** **Voti** elenca le modifiche pubblicate negli ultimi 30 giorni con quante persone apprezzano o non apprezzano ciascuna.

## Fatturazione

**A cosa serve:** verificare che un’istanza che vende l’accesso possa incassare un pagamento tramite Stripe. Ha senso su monicahq.com e su nessuna ordinaria istanza self hosted.

**Cosa la attiva:** l’area è sempre mostrata. Quando `MONICA_SELF_HOSTED` è true, che è ciò che imposta il file di ambiente di esempio, la schermata dice solo **Questa istanza non accetta pagamenti, quindi non c’è nulla da mostrare su Stripe.** Quel valore è impostato nell’ambiente ed è in sola lettura in **Impostazioni dell’istanza**. Senza la variabile, Monica si comporta come un’istanza che vende l’accesso.

**Cosa mostra altrimenti:**

- **Cosa è in vendita.** Ogni offerta e il suo importo in ogni valuta, letti da Stripe. L’istanza rilegge questo catalogo una volta all’ora. **Rileggi il catalogo** lo rilegge subito, così un prezzo cambiato in Stripe raggiunge ogni schermata dei prezzi senza attendere.
- **Conferme da Stripe.** Se Stripe ha un endpoint attivo per questa istanza, quali conferme non invia e quante ne sono arrivate negli ultimi 7 e 30 giorni.
- **Cosa porta la fatturazione.** Quanti account hanno l’accesso completo e tramite cosa, lo stato di abbonamenti, rimborsi e contestazioni degli ultimi 30 giorni e i pagamenti per mese.

**Controlla di nuovo** esegue di nuovo l’intero controllo.

## Passi successivi

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)
