---
id: reference.limits
title: Limiti e valori predefiniti
description: Consulta ogni numero con cui lavora Monica, come la lunghezza della password, la durata dei link e lo spazio di archiviazione, e chi può cambiarlo.
slug: limiti
section: riferimento
last_updated: 2026-12-20
---

# Limiti e valori predefiniti

Ogni numero con cui lavora Monica. **Chi può cambiarlo** dice se è lo stesso ovunque, oppure impostato da chi gestisce la tua Monica, nella schermata di configurazione dell’amministratore o nella configurazione dell’istanza. Quando una schermata o un’email indica un numero, quel numero è quello che vale per te.

## Accesso

| Cosa | Predefinito | Chi può cambiarlo |
| --- | --- | --- |
| Password | Almeno 12 caratteri, con lettere maiuscole e minuscole, un numero e un simbolo, e non una nota da una fuga di dati. Almeno 8 caratteri su un’istanza che non gira in produzione | Fisso |
| Ricordami | 400 giorni | Amministratore |
| Link di accesso | Funziona una volta, per 5 minuti | Amministratore, che può anche disattivare i link |
| Link per scegliere una nuova password | Funziona per 60 minuti, un nuovo link al minuto | Fisso |
| Link per confermare il tuo indirizzo email | Funziona per 60 minuti | Fisso |
| Password sbagliate prima di una pausa | 5 per lo stesso indirizzo dallo stesso posto | Fisso |
| Richieste di un link, di una nuova password, di una conferma o di un codice a due fattori | 6 al minuto | Fisso |
| Codici di recupero | 8 codici di 10 caratteri, ciascuno una volta | Fisso |
| Confermare che sei tu, prima di una modifica sensibile | Dura 3 ore | Configurazione dell’istanza |

## Il piano gratuito su monicahq.com

| Cosa | Predefinito | Chi può cambiarlo |
| --- | --- | --- |
| Casseforti | 1 | Amministratore |
| Contatti, in tutte le casseforti | 30, esclusi i contatti parziali e il contatto che rappresenta te | Amministratore |
| Spazio di archiviazione | 100 MB | Amministratore |
| Spazio di archiviazione con accesso completo | 10 GB | Amministratore |

Un’istanza che qualcuno gestisce sul proprio server non ha nessuno di questi limiti.

## File e foto

| Cosa | Predefinito | Chi può cambiarlo |
| --- | --- | --- |
| Un file | Fino a 10 MB | Amministratore |
| La foto di una persona, o la tua | JPEG, PNG o WebP, fino a 5 MB | Fisso |
| Una foto aggiunta a un campo immagine | Conservata come caricata. Può essere ridotta a una dimensione stabilita e salvata come WebP | Configurazione dell’istanza |
| Un file staccato dalla sua scheda | Conservato 30 giorni prima di essere rimosso | Amministratore |

## Promemoria e notifiche

| Cosa | Predefinito | Chi può cambiarlo |
| --- | --- | --- |
| Date pianificate in anticipo | 90 giorni | Amministratore |
| Controllo di ciò che è in scadenza | Ogni 5 minuti | Fisso |
| Tentativi di consegnare una notifica | 3 | Amministratore |
| Errori prima che un canale venga disattivato | 5 di fila | Amministratore |
| Codice per dimostrare un numero di telefono | 6 cifre, dura 10 minuti, 5 tentativi, 3 invii | Configurazione dell’istanza |
| Notifiche conservate nell’app | 12 mesi | Amministratore |
| L’intervallo di un promemoria ripetuto | Fino a 99 settimane, mesi o anni | Fisso |

## Condivisione

| Cosa | Predefinito | Chi può cambiarlo |
| --- | --- | --- |
| Quando un link di condivisione smette di funzionare | Fra 7 giorni, fra 30 giorni, fra 3 mesi, o mai | Fisso |
| Visite di un link di condivisione | Conservate per sempre | Configurazione dell’istanza |

## Script, telefoni e assistenti

| Cosa | Predefinito | Chi può cambiarlo |
| --- | --- | --- |
| Richieste all’API e di sincronizzazione del telefono | 60 al minuto per persona, condivise | Fisso |
| Richieste degli assistenti IA | 60 al minuto per ogni chiave API o assistente collegato su monicahq.com, nessuna su un’istanza gestita da qualcun altro | Configurazione dell’istanza |
| Elementi per pagina nell’API | 25, e al massimo 100 | Amministratore |
| Chiavi API | Non scadono mai | Fisso |

## Lingue

Monica è disponibile in 33 lingue. Vedi @doc(account.preferences).
