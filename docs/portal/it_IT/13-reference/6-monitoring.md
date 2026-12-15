---
id: hosting.monitoring
title: Monitora la tua istanza con Sentry
description: Collega la tua Monica a Sentry per vederne gli errori, contare ciò che fa e trovare dove una pagina lenta passa il suo tempo.
slug: monitoraggio
section: riferimento
last_updated: 2026-12-04
---

# Monitora la tua istanza con Sentry

Questa pagina è per chi gestisce una propria Monica. Se usi Monica su monicahq.com, qui non c’è nulla da configurare.

[Sentry](https://sentry.io) è un servizio di monitoraggio. Quando la tua Monica conosce l’indirizzo di un progetto Sentry, vi invia tre tipi di informazioni:

- **Errori**, ciascuno con ciò che lo ha preceduto, così sai di un problema prima che te lo dicano le persone che usano la tua istanza.
- **Misurazioni**, conteggi di ciò che fa l’istanza: quante persone hanno effettuato l’accesso questa settimana, quante email sono partite, quante volte un assistente ha chiamato uno strumento.
- **Profili**, che mostrano dove una pagina lenta o un lavoro lento in background passa il suo tempo, funzione per funzione.

Non ti serve nulla di tutto questo per far funzionare Monica. Usalo quando vuoi sapere che la tua istanza sta bene senza leggerne i registri, o quando qualcosa è lento e vuoi sapere perché.

## Collega la tua istanza

Crea un progetto in Sentry, di tipo Laravel, e copia l’indirizzo che Sentry gli assegna (inizia con `https://` e finisce con un numero). Poi impostalo nella configurazione della tua istanza:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

Da quel momento, errori e misurazioni arrivano a Sentry. Lascia l’indirizzo vuoto e dalla tua istanza non esce nulla.

## Le impostazioni

| Impostazione | Cosa fa | Predefinito |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | L’indirizzo del tuo progetto Sentry. Non viene inviato nulla finché è vuoto. | Vuoto |
| `SENTRY_ENABLE_METRICS` | Invia le misurazioni qui sotto. Impostala su `false` per tenere gli errori e fermare i conteggi. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | La quota di richieste e lavori che Sentry segue dall’inizio alla fine, da `0` a `1`. | Disattivata |
| `SENTRY_PROFILES_SAMPLE_RATE` | La quota di quelle richieste e lavori seguiti che vengono anche profilate, da `0` a `1`. | Disattivata |

`0.1` significa una su dieci. `1` significa tutte, che va bene mentre provi e costa su un’istanza trafficata.

## Cosa viene misurato

Ogni misurazione è un conteggio. Sentry mostra quante volte è successa nel periodo che scegli, e ti permette di suddividere il conteggio per i suoi attributi.

| Misurazione | Contata quando | Attributi |
| --- | --- | --- |
| `account.created` | Qualcuno crea un account | `method`: `password`, `passkey` o `provider` |
| `account.deleted` | Un account viene eliminato | `requested_by`: `owner` o `administrator` |
| `sign_in` | Una persona accede, o viene rifiutata | `method`: `password`, `email_link`, `passkey` o `provider`. `outcome`: `accepted` o `refused` |
| `email.sent` | Parte un’email | `type`: il genere di email, come `login_failed` o `new_login`, oppure `other` per un’email che Monica non conserva nel registro dell’account |
| `mcp.tool_called` | Un assistente collegato via MCP chiama uno strumento | `tool`: il nome dello strumento, oppure `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` o `error` |
| `data.transferred` | Finisce un’esportazione dell’account, un’importazione dell’account o un’esportazione vCard | `kind`: `account_export`, `account_import` o `vcard_export`. `outcome`: `succeeded`, `failed` o `refused` |

Alcuni dettagli rendono i conteggi più facili da leggere:

- Un accesso con l’autenticazione a due fattori conta una sola volta, quando finisce il secondo passaggio.
- Un’app o un assistente che usa la sua chiave o il suo collegamento non è un accesso, quindi non viene contato.
- Esportare un gruppo come vCard conta uno per ogni scheda nel file.
- Qualcosa che è stato annullato prima di finire, a causa di un errore, non viene contato come fatto.

Richieste, query del database e lavori in background non vengono misurate qui: le loro durate arrivano già a Sentry quando imposti una quota di tracciamento.

## Trova dove una pagina lenta passa il suo tempo

La profilazione richiede due cose.

Primo, il tracciamento deve essere attivo, perché Monica profila solo una richiesta o un lavoro che Sentry sta già seguendo. Imposta entrambe le quote:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Con questi valori, Sentry segue una richiesta su dieci, e profila ognuna di quelle che segue. Una quota di profilazione senza una quota di tracciamento non profila nulla.

Secondo, PHP ha bisogno dell’estensione Excimer, che registra cosa sta facendo il codice mentre gira. L’immagine Docker di Monica la include già. Se installi Monica sul tuo server, installala con `pecl install excimer` e abilitala, poi riavvia PHP. Senza, ogni pagina funziona comunque, e Sentry semplicemente non riceve nessun profilo.

In Sentry, apri una richiesta lenta sotto **Tracce**. Il suo profilo è allegato, e mostra quali funzioni hanno impiegato il tempo.

:::note
Il controllo di salute su `/up` non viene mai seguito né profilato, quindi un servizio di monitoraggio che lo controlla ogni minuto non riempie il tuo progetto Sentry.
:::

## Cosa lascia la tua istanza

Monica non invia mai a Sentry il contenuto di una rubrica. Una misurazione porta solo i valori elencati sopra, tutti scelti da un elenco fisso: mai un account, una persona, una cassaforte, un indirizzo email, o qualcosa che qualcuno ha scritto. Monica tiene inoltre disattivata la raccolta di informazioni personali di Sentry, come gli indirizzi delle persone che fanno le richieste.

Un rapporto di errore include invece il punto del codice in cui è successo, e un profilo include i nomi delle funzioni che sono state eseguite.

## Passi successivi

- Consulta i numeri con cui lavora Monica in @doc(reference.limits).
- Vedi quali email invia la tua istanza in @doc(reference.emails).
