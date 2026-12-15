---
id: hosting.monitoring
title: Supervisa la teva instància amb Sentry
description: Connecta el teu Monica a Sentry per veure’n els errors, comptar què fa i trobar on triga el temps una pàgina lenta.
slug: supervisa-la-teva-instancia-amb-sentry
section: referencia
last_updated: 2026-12-04
---

# Supervisa la teva instància amb Sentry

Aquesta pàgina és per a qui executa el seu propi Monica. Si fas servir Monica a monicahq.com, aquí no hi ha res per configurar.

[Sentry](https://sentry.io) és un servei de supervisió. Quan el teu Monica coneix l’adreça d’un projecte de Sentry, hi envia tres menes d’informació:

- **Errors**, cadascun amb el que hi ha portat, de manera que t’assabentes d’un problema abans que te’l diguin les persones que fan servir la teva instància.
- **Mesures**, recomptes del que fa la instància: quantes persones han iniciat la sessió aquesta setmana, quants correus han sortit, quantes vegades un assistent ha cridat una eina.
- **Perfils**, que mostren on triga el temps una pàgina lenta o una tasca lenta en segon pla, funció per funció.

No necessites res d’això per executar Monica. Fes-ho servir quan vulguis saber que la teva instància està sana sense llegir-ne els registres, o quan alguna cosa va lenta i en vulguis saber el motiu.

## Connecta la teva instància

Crea un projecte a Sentry, del tipus Laravel, i copia l’adreça que li dona Sentry (comença per `https://` i acaba amb un número). Després indica-la a la configuració de la teva instància:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

A partir d’aleshores, els errors i les mesures arriben a Sentry. Deixa l’adreça buida i res no surt de la teva instància.

## La configuració

| Paràmetre | Què fa | Valor predeterminat |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | L’adreça del teu projecte de Sentry. No s’envia res mentre estigui buida. | Buit |
| `SENTRY_ENABLE_METRICS` | Envia les mesures de més avall. Defineix-lo com a `false` per conservar els errors i aturar els recomptes. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | La part de sol·licituds i tasques que Sentry segueix de principi a fi, de `0` a `1`. | Desactivat |
| `SENTRY_PROFILES_SAMPLE_RATE` | La part d’aquelles sol·licituds i tasques seguides que també es perfilen, de `0` a `1`. | Desactivat |

`0.1` vol dir una de cada deu. `1` vol dir totes, que és el correcte mentre ho proves i car en una instància molt activa.

## Què es mesura

Cada mesura és un recompte. Sentry mostra quantes vegades ha passat durant el període que triïs, i et deixa dividir el recompte pels seus atributs.

| Mesura | Es compta quan | Atributs |
| --- | --- | --- |
| `account.created` | Algú crea un compte | `method`: `password`, `passkey` o `provider` |
| `account.deleted` | S’esborra un compte | `requested_by`: `owner` o `administrator` |
| `sign_in` | Una persona inicia la sessió, o se li refusa l’accés | `method`: `password`, `email_link`, `passkey` o `provider`. `outcome`: `accepted` o `refused` |
| `email.sent` | Surt un correu | `type`: la mena de correu, com `login_failed` o `new_login`, o `other` per a un correu que Monica no conserva al registre del compte |
| `mcp.tool_called` | Un assistent connectat per MCP crida una eina | `tool`: el nom de l’eina, o `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` o `error` |
| `data.transferred` | Acaba una exportació de compte, una importació de compte o una exportació vCard | `kind`: `account_export`, `account_import` o `vcard_export`. `outcome`: `succeeded`, `failed` o `refused` |

Uns quants detalls faciliten la lectura dels recomptes:

- Un inici de sessió amb verificació en dos passos es compta una vegada, quan acaba el segon pas.
- Una aplicació o un assistent que fa servir la seva clau o la seva connexió no és un inici de sessió, així que no es compta.
- Exportar un grup com a vCards compta una per a cada targeta del fitxer.
- Alguna cosa que s’ha desfet abans d’acabar, per un error, no es compta com a feta.

Les sol·licituds, les consultes a la base de dades i les tasques no es mesuren aquí: les seves durades ja arriben a Sentry quan fixes una part de seguiment.

## Troba on triga el temps una pàgina lenta

El perfilatge necessita dues coses.

Primer, el seguiment ha d’estar activat, perquè Monica només perfila una sol·licitud o una tasca que Sentry ja segueix. Defineix totes dues parts:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Amb aquests valors, Sentry segueix una sol·licitud de cada deu, i perfila totes les que segueix. Una part de perfilatge sense una part de seguiment no perfila res.

Segon, PHP necessita l’extensió Excimer, que registra què fa el codi mentre s’executa. La imatge de Docker de Monica ja l’inclou. Si instal·les Monica al teu propi servidor, instal·la-la amb `pecl install excimer` i activa-la, i després reinicia PHP. Sense ella, totes les pàgines continuen funcionant, i Sentry simplement no rep cap perfil.

A Sentry, obre una sol·licitud lenta a **Traces**. El seu perfil hi és adjunt, i mostra quines funcions han trigat el temps.

:::note
La comprovació d’estat a `/up` no es segueix ni es perfila mai, de manera que un servei de supervisió que la comprovi cada minut no omple el teu projecte de Sentry.
:::

## Què surt de la teva instància

Monica no envia mai a Sentry el contingut d’una llibreta d’adreces. Una mesura només porta els valors llistats més amunt, tots triats d’una llista fixa: mai un compte, una persona, una caixa forta, una adreça de correu ni res del que algú ha escrit. Monica també manté desactivada la recollida d’informació personal de Sentry, com les adreces de les persones que fan les sol·licituds.

Un informe d’error sí que inclou el lloc del codi on ha passat, i un perfil inclou els noms de les funcions que s’han executat.

## Passos següents

- Consulta els números amb què treballa Monica a @doc(reference.limits).
- Mira quins correus envia la teva instància a @doc(reference.emails).
