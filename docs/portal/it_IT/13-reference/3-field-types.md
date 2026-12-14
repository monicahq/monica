---
id: reference.field-types
title: Tipi di campo
description: Vedi ogni genere di campo che un modello può contenere, dal testo breve alle email e ai numeri di telefono, e cosa conserva ciascuno.
slug: tipi-di-campo
section: riferimento
last_updated: 2026-12-05
---

# Tipi di campo

Ogni genere di campo che puoi aggiungere a un modello, con il nome che mostra il costruttore. @doc(templates.change) spiega come aggiungerne uno.

## Campi che contengono una risposta

| Tipo | Cosa contiene | Note |
| --- | --- | --- |
| **Testo breve** | Una riga di testo, fino a una lunghezza che imposti | |
| **Testo lungo** | Più righe, per tutto ciò che richiede un paragrafo | |
| **Numero** | Un numero, con il proprio minimo, massimo e decimali | |
| **Durata** | Un intervallo di tempo, scritto in minuti e mostrato in settimane, giorni, ore e minuti | Da un minuto a un anno. Qualcosa che ritorna, come una visita ogni tre mesi, è un promemoria |
| **Sì o no** | Una sola casella da spuntare | |
| **URL** | Un indirizzo web | Controllato prima di essere salvato |
| **Email** | Un indirizzo email, e a cosa serve, come **Casa** o **Lavoro** | Controllato prima di essere salvato. Può identificare qualcuno, per individuare i duplicati |
| **Telefono** | Un numero di telefono, conservato come scritto, e a cosa serve | Può identificare qualcuno, per individuare i duplicati |
| **Indirizzo** | Via, città, codice postale e paese in un solo blocco, e a cosa serve | |
| **Menu a tendina** | Un’opzione di un elenco di valori, in un menu chiuso | Richiede un elenco di valori |
| **Pulsanti di scelta** | Un’opzione di un elenco di valori, tutte visibili insieme | Richiede un elenco di valori. Meglio sotto le cinque opzioni |
| **Scelta multipla** | Più opzioni dallo stesso elenco di valori | Richiede un elenco di valori |
| **Data** | Un giorno preciso | Può far partire un promemoria |
| **Data ricorrente** | Un giorno che ritorna ogni anno, come un compleanno | L’anno può essere sconosciuto. Può far partire un promemoria |
| **Relazione con una scheda** | Un riferimento a un’altra scheda, come la persona che si occupa di un animale domestico | Scegli a che genere di scheda può puntare |
| **File** | Qualsiasi caricamento, limitato ai tipi di file che accetti | Conta nello spazio di archiviazione |
| **Immagine** | Un caricamento mostrato come immagine sulla scheda. Viene conservato come caricato, a meno che chi gestisce la tua Monica abbia impostato una dimensione: una foto JPEG, PNG o WebP più grande viene allora ridotta a quella dimensione e salvata come WebP, senza i suoi dati EXIF | Conta nello spazio di archiviazione |
| **Foto del profilo** | La singola foto mostrata in cima alla scheda | Conta nello spazio di archiviazione |

## Campi che raggruppano o impaginano

| Tipo | Cosa fa |
| --- | --- |
| **Ripetitore** | Un gruppo di campi compilato più e più volte, come più email o più persone che si occupano di qualcosa. Un ripetitore non può stare dentro un altro ripetitore |
| **Intestazione** | Un titolo dentro una sezione |
| **Divisore** | Una linea fra due gruppi di campi |
| **Testo di aiuto** | Una nota per chi compila la sezione |

## Opzioni che ha ogni campo

- **Obbligatorio**: la sezione non può essere salvata senza.
- **Riservato**: nascosto sullo schermo finché non viene mostrato, ed escluso dai link di condivisione a meno che sia incluso. Vedi @doc(concepts.privacy).
- **In evidenza**: mostrato nell’intestazione della scheda, oltre che nella sua sezione.
- **Testo di aiuto** e **Segnaposto**: indicazioni mostrate a chi lo compila.

Il tipo di un campo è fisso una volta aggiunto. Per cambiarlo, rimuovi il campo e aggiungine un altro.

## Non ancora disponibili

Il costruttore elenca anche tipi contrassegnati **Più tardi**, che non si possono ancora scegliere: **Etichette libere**, **Relazione qualificata**, **Denaro**, **Nome completo**, **Valutazione**, **Testo formattato**, **Colore**, **Posizione geografica** e **Valore calcolato**.
