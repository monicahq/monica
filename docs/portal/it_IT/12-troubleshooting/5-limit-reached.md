---
id: troubleshoot.limit-reached
title: Ho raggiunto un limite
description: Trova il limite che Monica nomina quando rifiuta di aggiungere una cassaforte, un contatto o un file, e scopri cosa puoi fare.
slug: ho-raggiunto-un-limite
section: risoluzione-dei-problemi
last_updated: 2026-09-29
---

# Ho raggiunto un limite

Monica rifiuta di aggiungere qualcosa, e nomina un limite. La maggior parte dei limiti appartiene al piano gratuito su monicahq.com. Un’istanza che qualcuno gestisce sul proprio server non ne ha nessuno, tranne la dimensione di un singolo file e il ritmo delle richieste. @doc(reference.limits) elenca ogni numero.

Niente di ciò che è già nel tuo account viene rimosso quando raggiungi un limite. Monica rifiuta solo l’aggiunta successiva.

## Il piano gratuito comprende 1 cassaforte

Hai provato a creare una seconda cassaforte. Il piano gratuito su monicahq.com ne comprende una. Ottieni l’accesso completo da **Fatturazione** nelle tue impostazioni, oppure tieni tutti nella cassaforte che hai. @doc(vaults.introduction) spiega quando una seconda cassaforte aiuta.

## Il piano gratuito comprende 30 contatti su tutte le casseforti

Hai provato ad aggiungere un contatto oltre il piano gratuito. I contatti parziali e il contatto che rappresenta te non contano. Puoi:

- ottenere l’accesso completo da **Fatturazione** nelle tue impostazioni;
- aggiungere invece qualcuno come @doc(contacts.add, "contatto parziale"), quando ti basta un nome;
- unire le persone registrate due volte, come mostra @doc(duplicates.merge).

## This file would take the account past the storage it is allowed.

Foto e file contano nello spazio di archiviazione del tuo account: 100 MB nel piano gratuito, e di più con l’accesso completo. Rimuovi le foto o i file che non ti servono più, oppure ottieni l’accesso completo.

## Un file è troppo grande

Un singolo file può arrivare a 10 MB per impostazione predefinita, e la foto di una persona a 5 MB. Rendi il file più piccolo prima di caricarlo.

## Troppe richieste

Uno script, un telefono o un assistente ha inviato più di 60 richieste in un minuto per tuo conto. L’API e la sincronizzazione del telefono condividono questa quota. Aspetta un minuto, poi rallenta lo script. Il [riferimento dell’API](/docs/api) spiega come dosare le richieste.

## Quando i numeri sono diversi

Chi gestisce la tua istanza di Monica può impostare altri limiti. Quando lo fa, il messaggio che vedi indica il numero che vale per te.
