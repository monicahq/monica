---
id: security.assistants
title: Gestisci le app collegate
description: Vedi ogni app che hai autorizzato ad accedere al tuo account, l’app Monica su un telefono o un assistente IA, e scollega quelle che non usi più.
slug: app-collegate
section: il-tuo-account-e-la-sicurezza
last_updated: 2026-12-10
---

# Gestisci le app collegate

Alcune app raggiungono il tuo account chiedendoti di accedere e di approvarle, invece di usare una chiave API: l’app Monica sul telefono, o un assistente IA come Claude o ChatGPT. Ogni approvazione è un collegamento. L’app agisce a tuo nome finché non esce, resta inutilizzata per 30 giorni o la scolleghi.

Ogni app accede allo stesso modo. Monica apre la sua pagina di accesso, tu accedi come sempre, poi Monica chiede **Collega** seguito dal nome dell’app, con l’indirizzo a cui ti rimanderà. Scegli **Consenti** solo se hai avviato tu il collegamento, perché un’app si dà il nome da sola. Monica lo chiede ogni volta che un’app si collega, anche una che hai già autorizzato.

Per collegare l’app sul tuo telefono, vedi @doc(security.mobile-app). La [guida MCP](/docs/mcp) spiega come collegare un assistente.

## Vedi le tue app collegate

Apri le impostazioni e scegli **Sicurezza e accessi**. Sotto **Cosa agisce a tuo nome**, apri **App collegate**. Elenca ogni collegamento, dal più recente. Il tuo telefono, per esempio, compare come **Pixel 9**, seguito da **Monica for mobile**, da ciò che può fare, da quando si è collegato e da quando è stato usato l’ultima volta. Un assistente compare con il proprio nome. Quando non c’è nulla di collegato, dice **Nessuna app collegata**.

Ogni accesso è un collegamento a sé. Due telefoni sono due righe, e un assistente che hai collegato due volte sono due righe anche loro. Un’app che usa invece una chiave API è elencata sotto **Chiavi API**. Vedi @doc(security.api-keys).

:::note
Un assistente che hai collegato prima che i collegamenti fossero elencati compare come una sola riga per tutto il suo accesso. Continua a funzionare, e scollegarlo li interrompe tutti.
:::

## Scollega un’app

Fallo quando perdi un telefono, lo vendi o non usi più un assistente.

:::warning
L’app perde subito l’accesso e deve chiedertelo di nuovo prima di poter tornare.
:::

::::steps
:::step title="Inizia"
Scegli **Scollega** sull’app.
:::

:::step title="Conferma"
Monica dice che l’app perde subito l’accesso e che gli altri tuoi collegamenti restano come sono. Scegli **Scollega**. Monica ti chiede prima di confermare che sei tu.
:::
::::

Monica dice che l’app è scollegata. Gli altri tuoi telefoni, i tuoi assistenti e le tue chiavi API continuano a funzionare. Uscire dall’app fa lo stesso per quel solo collegamento.

## Quando un assistente segnala un problema

Quando uno strumento di Monica fallisce, manca o trae in inganno un assistente, l’assistente può inviare una segnalazione agli amministratori della tua Monica, perché possano correggere lo strumento. Gli viene chiesto di descrivere la tua richiesta con parole proprie e di omettere nomi, date e altri dettagli delle tue casseforti. La segnalazione dice da quale account proviene.

Ogni segnalazione compare nel registro del tuo account, e la chiamata compare nell’attività delle tue integrazioni.

## Vedi cosa ha fatto un’app o una chiave

Apri le impostazioni, scegli **Sicurezza e accessi**, apri **App collegate**, poi scegli **Vedi l’attività delle integrazioni**. Elenca ogni richiesta fatta al tuo account da una chiave API, da un’app collegata o da un assistente, dalla più recente, comprese quelle che hanno solo letto e quelle che Monica ha rifiutato. Scegli **Attività** accanto a una chiave o a un’app per vedere soltanto le sue richieste.

Ogni richiesta dice quale chiave o app l’ha fatta, cosa ha chiesto, come è finita e quanto ci ha messo. Aprila per vedere l’indirizzo internet da cui è arrivata e le modifiche che ha fatto, che compaiono anche in @doc(account.logs). Un’app o una chiave che hai rimosso conserva qui il suo nome, contrassegnato **Non più collegata**.

Monica conserva solo gli identificatori dei record che una richiesta ha nominato, mai ciò che ha inviato o ricevuto. Le richieste vengono rimosse dopo 90 giorni, o dopo il periodo impostato dalla tua istanza.
