---
id: templates.versions
title: Perché i modelli hanno delle versioni
description: Scopri perché pubblicare una nuova versione di un modello lascia i tuoi contatti come sono, e come si aggiornano quando lo decidi tu.
slug: perche-i-modelli-hanno-delle-versioni
section: modelli-e-personalizzazione
last_updated: 2026-09-29
---

# Perché i modelli hanno delle versioni

Perché modificare un modello non cambia i tuoi contatti, e come si aggiornano quando vuoi tu.

## Un modello viene pubblicato per versioni

Un modello è la forma della pagina di un contatto: le sue schede, le sezioni di ogni scheda e i campi di ogni sezione. @doc(concepts.model) spiega l’idea.

Non modifichi mai un modello direttamente. Lavori su una **bozza**, che nessun contatto usa, e quando è pronta la **pubblichi**. La pubblicazione fissa quella versione esattamente com’è. La modifica successiva avvia una nuova bozza accanto a quella, che diventa la versione seguente quando la pubblichi.

Un modello ha al massimo una bozza alla volta. La sua **Storia delle versioni** elenca ogni versione, quando è stata pubblicata, cosa contiene e cosa è cambiato rispetto alla precedente.

## I contatti restano sulla loro versione

Ogni contatto punta a una versione di un modello. Quando pubblichi la versione 2, i contatti sulla versione 1 restano sulla versione 1. Le loro pagine appaiono esattamente come prima e niente di ciò che hai scritto si sposta.

Un nuovo contatto parte dalla versione che la sua cassaforte indica come predefinita, e questa non cambia dopo la pubblicazione di una versione più recente. Per far partire i nuovi contatti dalla versione 2, sceglila nelle impostazioni della cassaforte, come mostra @doc(vaults.settings). I contatti già scritti si aggiornano solo quando li sposti, uno per uno, con **Applica la versione 2** sulla loro pagina. @doc(templates.apply-new-version) mostra come.

Ammettiamo che tu pubblichi una versione 2 del tuo modello Amici, con una nuova sezione **Come ci siamo conosciuti**. Rachel, registrata l’anno scorso, mostra ancora la versione 1 finché non le applichi la versione 2. Dopo aver scelto la versione 2 nelle impostazioni della cassaforte, le persone che aggiungi da quel momento partono da essa.

## Perché funziona così

Pensiamo che niente debba cambiare sotto i tuoi occhi. Un modello è condiviso da molti contatti, e una sua modifica altrimenti riorganizzerebbe tutte le loro pagine in un colpo solo, magari nascondendo qualcosa su cui contavi. Le versioni rendono ogni modifica deliberata e ti lasciano vederne l’effetto su una persona prima di spostare le altre.

## Niente di ciò che hai scritto va perso

Spostare un contatto su un’altra versione non elimina mai una risposta:

- **Prima dello spostamento**, Monica scatta un’istantanea del contatto, così la **Storia delle versioni** del contatto può mostrare quali versioni ha usato e riportarlo a una precedente.
- **Una risposta a un campo che la nuova versione non ha più** viene messa da parte, non eliminata. Resta in attesa sotto **Risposte a domande che non vengono più poste** e torna da sola se il campo ricompare. @doc(contacts.edit) mostra dove trovare queste risposte.

## Passi successivi

- @doc(templates.build-your-own, "Costruisci un modello di contatto tutto tuo").
- @doc(templates.apply-new-version, "Sposta un contatto su una nuova versione").
