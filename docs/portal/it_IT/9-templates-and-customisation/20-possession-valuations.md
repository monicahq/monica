---
id: customise.possession-valuations
title: Registra quanto vale un bene
description: Registra le stime di quanto vale un bene, ciascuna con la sua data, e leggi come il suo valore è cambiato negli anni.
slug: valutazioni-dei-beni
section: modelli-e-personalizzazione
last_updated: 2026-11-20
---

# Registra quanto vale un bene

Una valutazione dice quanto valeva uno dei tuoi @doc(customise.possessions, "beni") in un dato giorno, e da dove viene quella cifra: una tua stima, una perizia, una dichiarazione assicurativa, il risultato di un’asta, un annuncio comparabile o un’offerta che hai ricevuto. L’ultima valutazione per data è ciò che il bene vale adesso.

Monica Geller ha stimato l’anello di sua nonna 1.500 $ nel 2019, in base ad annunci di anelli simili. Nel marzo 2026 un gioielliere l’ha periziato 2.100 $. Registra entrambe, e la perizia diventa il valore attuale dell’anello.

Apri un bene e scegli **Stime** nell’elenco delle sue sezioni. Il numero accanto indica quante valutazioni contiene.

## Perché le valutazioni non si modificano

Ogni valutazione viene conservata esattamente come l’hai registrata, così l’elenco mostra come il valore è cambiato negli anni. Per correggere una cifra, registra una nuova valutazione invece di cambiare la vecchia. Una valutazione con data anteriore a quella attuale entra nella cronologia, e il valore attuale resta dov’è.

Usa una valutazione ogni volta che qualcuno attribuisce una cifra al bene. Il **Valore dichiarato** che indichi quando aggiungi un bene è ciò che costerebbe sostituirlo; una volta che il bene ha una valutazione, la valutazione prende il suo posto ovunque venga mostrato un valore attuale.

## Leggi quanto vale

La parte alta della sezione riporta il valore:

- **Valore attuale**: l’importo dell’ultima valutazione, con il suo tipo e la sua data.
- **Variazione rispetto alla precedente**: di quanto è salito o sceso rispetto alla valutazione precedente.
- **Assicurato per**: ciò che copre la sua @doc(customise.possession-insurance, "scheda assicurativa") attiva. Quando è meno del valore attuale, dice di quanto.

Due importi sono confrontati solo quando sono nella stessa valuta. Nulla viene mai convertito.

La **Panoramica** del bene mostra lo stesso valore attuale, da dove viene e come è cambiato, con un link per registrarne uno nuovo. Anche la sezione **Assicurazione** lo confronta con il valore assicurato.

## Registra una valutazione

::::steps
:::step title="Apri il modulo"
In **Stime**, scegli **Registra una valutazione**. Puoi anche scegliere **Registra una valutazione** nel menu accanto a **Modifica**, in cima alla pagina del bene.

::screenshot{label="La pagina Stime dell’Anello di fidanzamento, con il pulsante Registra una valutazione e la sua cronologia di tre valutazioni" src="1-possessions.valuations.index.webp"}
:::

:::step title="Indica da dove viene la cifra"
Scegli un **Tipo**, la **Data** a cui si riferisce la cifra, e un livello di **Affidabilità** se sai quanto è sicura: certa, probabile o incerta.
:::

:::step title="Inserisci l’importo"
Compila l’**Importo** e la sua **Valuta**. Una riga sotto indica che cosa cambia la valutazione: se diventa il valore attuale, e di quanto lo sposta.
:::

:::step title="Salvala"
Aggiungi chi ha fornito la cifra, come, un numero di riferimento, un link dove si può verificare, una nota, o un certificato o un annuncio, se vuoi, poi scegli **Aggiungi valutazione**.
:::
::::

Il tipo, la data, l’importo e la sua valuta sono obbligatori.

## Leggi la cronologia

Le valutazioni sono elencate con la più recente per prima, e quella che dà il valore attuale è contrassegnata **Valore attuale**. Ciascuna indica il suo tipo, la sua data, chi l’ha fornita, il suo importo e come è cambiato rispetto a quella precedente, poi la sua affidabilità, il suo metodo, il suo riferimento, il suo link all’origine, la sua nota e i documenti allegati.

## Eliminane una

Elimina una valutazione solo quando è stata registrata per errore, per esempio inserita due volte. Scegli **Elimina**, e l’avviso dice che cosa diventa il valore attuale una volta eliminata.

:::warning
Eliminare una valutazione non può essere annullato, e i documenti allegati se ne vanno con essa.
:::

Scegli di nuovo **Elimina** per confermare, oppure **Tienila** per lasciarla com’era. Eliminare un bene elimina anche le sue valutazioni.

## Dall’API o da un assistente

Le valutazioni si possono anche elencare, registrare ed eliminare tramite il [riferimento dell’API](/docs/api) e tramite un assistente collegato, come spiega la [guida MCP](/docs/mcp).
