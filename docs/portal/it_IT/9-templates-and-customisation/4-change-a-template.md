---
id: templates.change
title: Modifica un modello
description: Aggiungi, sposta, rinomina o rimuovi pagine, sezioni e campi in una bozza, poi pubblica il risultato come nuova versione.
slug: modifica-un-modello
section: modelli-e-personalizzazione
last_updated: 2026-11-25
---

# Modifica un modello

Aggiungi, sposta, rinomina o rimuovi le pagine, le sezioni e i campi di un modello, poi pubblica il risultato come nuova versione. I contatti già sul modello mantengono ciò che mostrano finché non li sposti, come spiega @doc(templates.versions).

Apri le impostazioni, scegli **Modelli**, poi **Aprire** sul modello, oppure **Continua la bozza** se una bozza è già in corso.

## Avvia una bozza

Una versione pubblicata non si può cambiare. Il costruttore dice **Questa versione è pubblicata, quindi non si può cambiare** e i suoi controlli non sono disponibili.

::screenshot{label="Il costruttore di Contatto essenziale, pubblicato come v1, con l’avviso che non si può cambiare e il pulsante Crea una nuova versione" src="1-settings.templateBuilder.index.webp"}

Scegli **Crea una nuova versione**. Monica dice **Una bozza è iniziata** e vi copia la versione pubblicata. La versione pubblicata resta invariata e ogni contatto che la usa continua a funzionare come prima. Un modello ha al massimo una bozza: se ne esiste una, **Continua la bozza** la apre.

Per abbandonare una bozza, scegli **Elimina la bozza**, poi **Eliminala**. Ciò che era pubblicato resta invariato.

## Pagine

Una pagina è una scheda della pagina del contatto.

- **Aggiungi una pagina** e dalle un nome di una o due parole, come `Lavoro`.
- In **Questa pagina**, scegli **Rinomina**, **Riordina** per spostare le schede a sinistra e a destra, oppure **Rimuovi**.

Una pagina si può rimuovere solo quando non contiene alcuna sezione, e un modello conserva sempre almeno una pagina.

## Sezioni

- **Aggiungi una sezione a Generale**, con il nome della scheda in cui ti trovi, aggiunge una sezione. Scegli il suo simbolo, dalle un nome e scegli **Aggiungilo**.
- **Rinomina** cambia il suo titolo su questo modello.
- **Sposta su** la mette su un’altra pagina.
- Trascinala dalla sua maniglia per cambiarne la posizione nella pagina.
- **Rimuovi** la toglie da questo modello. La sezione in sé resta intatta e ogni altro modello che la contiene resta invariato.

Una sezione può essere usata da più di un modello. Quando cambi un campo in una sezione condivisa o pubblicata, Monica dà alla sezione una nuova versione, e gli altri modelli restano esattamente come sono.

## Campi

- **Aggiungi un campo** apre una pagina che chiede **Come si chiama?** e **E che genere di cosa è?** Scrivi l’**Etichetta**, scegli un tipo e scegli **Aggiungi il campo**. Un tipo che offre delle scelte chiede anche da quale elenco di valori provengono, come spiega @doc(customise.value-lists).
- Scegli un campo per aprirne le impostazioni: la sua **Etichetta**, il **Testo di aiuto** e il **Segnaposto**, e se è **Obbligatorio**, **Riservato** o **In evidenza**. Scegli **Salva il campo**.
- Trascina un campo dalla sua maniglia per spostarlo all’interno della sezione.
- Per eliminare un campo, aprilo e scegli **Elimina il campo**, poi conferma. Viene tolto solo dalla bozza. La versione pubblicata lo conserva.

Il tipo di un campo è fisso una volta aggiunto. Per cambiarlo, rimuovi il campo e aggiungi quello che vuoi.

### Campi dentro un blocco ripetuto

Un **Ripetitore** contiene campi che vengono chiesti di nuovo per ogni voce, come la persona e il ruolo di ciascuno di coloro che si prendono cura di un animale. Apri il ripetitore e scegli **Aggiungi un campo all’interno**. Un ripetitore non può stare dentro un altro ripetitore.

### Campi riservati e in evidenza

- **Riservato** nasconde il valore sullo schermo finché non lo mostri, e lo esclude da un link di condivisione a meno che tu non includa i campi riservati. Non è un lucchetto: chiunque abbia effettuato l’accesso al tuo account può mostrarlo.
- **In evidenza** mostra il valore nell’intestazione della pagina del contatto, oltre che nella sua sezione.

Monica usa anche alcuni campi per individuare i duplicati, come i campi email e telefono di **Contatto essenziale**. Questa impostazione oggi non si può cambiare dal costruttore.

## Pubblica la bozza

Scegli **Pubblica questa versione**. Monica dice che la versione è pubblicata, e da quel momento non si può più cambiare.

:::note
Quando un modello ha più pagine, ogni pagina deve contenere almeno una sezione prima della pubblicazione. Rimuovi prima una pagina vuota, oppure aggiungile una sezione.
:::

La pubblicazione non cambia alcun contatto. Per spostare i contatti sulla nuova versione, vedi @doc(templates.apply-new-version). Per far partire da essa i nuovi contatti, scegli la versione come modello predefinito nelle @doc(vaults.settings, "impostazioni della cassaforte").

## Cosa descrive un modello

Quando crei un modello, **Cosa descrive** indica se è per i contatti o per un tipo di scheda che hai creato, come gli **Animali**. Decide dove il modello viene proposto: un modello per i contatti compare solo quando qualcuno aggiunge un contatto, e un modello per gli animali solo quando qualcuno aggiunge un animale.

Questa scelta non si può cambiare in seguito, perché ogni scheda creata con il modello mostrerebbe allora campi pensati per qualcos’altro. Se hai scelto quella sbagliata, crea un altro modello ed elimina questo finché niente lo usa.

## Rinomina un modello o eliminalo

Sul modello, scegli **Modifica** per cambiare il suo **Nome** e la sua **Descrizione**. Il suo slug, il nome breve nel suo indirizzo, non cambia mai, quindi i vecchi link continuano a funzionare.

Per eliminare un modello, scegli **Elimina il modello** nella stessa schermata, poi conferma. Monica rifiuta finché un contatto usa ancora una delle sue versioni, e dice **Il modello mostra ancora delle schede e resta**. Sposta prima quei contatti su un altro modello, uno per uno come spiega @doc(contacts.change-template), oppure tutti insieme dalle statistiche dell’elenco, come spiega @doc(templates.change-many). Lo slug di un modello eliminato resta occupato, così un vecchio link non può mai portare a qualcos’altro.

Il tuo ultimo modello per i contatti non si può eliminare, perché una nuova cassaforte fa partire da esso il tuo contatto. La schermata lo dice al posto del pulsante. Quando elimini un modello da cui una cassaforte fa partire le sue nuove schede, quella cassaforte passa a **Contatto essenziale**, oppure al modello successivo fornito da Monica quando Contatto essenziale non c’è più, poi a uno dei tuoi.

Le schermate parlano di disattivare un modello invece di eliminarlo. Sul web non c’è ancora un controllo per farlo.

## Modelli forniti

I modelli forniti da Monica, come **Contatto essenziale**, **Animale essenziale** e **Animale**, sono elencati sotto **Fornito con Monica**. Funzionano così come sono, e l’elenco suggerisce di copiarne uno prima di modificarlo. Segui @doc(templates.build-your-own) per farne una copia tutta tua.

## Passi successivi

- @doc(templates.apply-new-version, "Sposta i contatti sulla nuova versione").
- @doc(templates.import-export, "Condividi il modello come file").
