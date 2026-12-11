---
id: hosting.monitoring
title: Je instantie monitoren met Sentry
description: Koppel je eigen Monica aan Sentry om de fouten te zien, te tellen wat de instantie doet en te vinden waar een trage pagina zijn tijd aan besteedt.
slug: monitoren-met-sentry
section: naslag
last_updated: 2026-12-04
---

# Je instantie monitoren met Sentry

Deze pagina is voor wie zijn eigen Monica draait. Gebruik je Monica op monicahq.com, dan hoef je hier niets in te stellen.

[Sentry](https://sentry.io) is een monitoringdienst. Zodra jouw Monica het adres van een Sentry-project kent, stuurt het drie soorten informatie daarheen:

- **Fouten**, elk met wat eraan voorafging, zodat je van een probleem hoort voordat de gebruikers van je instantie het je vertellen.
- **Metingen**, tellingen van wat de instantie doet: hoeveel personen zich deze week hebben aangemeld, hoeveel e-mails zijn verstuurd, hoe vaak een assistent een tool heeft aangeroepen.
- **Profielen**, die laten zien waar een trage pagina of een trage achtergrondtaak zijn tijd aan besteedt, functie voor functie.

Je hebt niets hiervan nodig om Monica te draaien. Gebruik het als je wilt weten dat je instantie gezond is zonder de logboeken te lezen, of als iets traag is en je wilt weten waarom.

## Je instantie koppelen

Maak in Sentry een project van het type Laravel aan en kopieer het adres dat Sentry eraan geeft (het begint met `https://` en eindigt op een getal). Stel het daarna in de configuratie van je instantie in:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

Vanaf dan bereiken fouten en metingen Sentry. Laat je het adres leeg, dan verlaat er niets je instantie.

## De instellingen

| Instelling | Wat het doet | Standaardwaarde |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | Het adres van je Sentry-project. Zolang het leeg is, wordt er niets verstuurd. | Leeg |
| `SENTRY_ENABLE_METRICS` | Verstuurt de metingen hieronder. Zet het op `false` om fouten te blijven versturen en de tellingen te stoppen. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | Het deel van de verzoeken en taken dat Sentry van begin tot eind volgt, van `0` tot `1`. | Uit |
| `SENTRY_PROFILES_SAMPLE_RATE` | Het deel van die gevolgde verzoeken en taken dat ook wordt geprofileerd, van `0` tot `1`. | Uit |

`0.1` betekent één op de tien. `1` betekent alle, wat goed is zolang je het uitprobeert en duur is op een drukke instantie.

## Wat wordt gemeten

Elke meting is een telling. Sentry toont hoe vaak iets is gebeurd in de periode die je kiest, en laat je de telling splitsen op de bijbehorende kenmerken.

| Meting | Geteld wanneer | Kenmerken |
| --- | --- | --- |
| `account.created` | Iemand maakt een account aan | `method`: `password`, `passkey` of `provider` |
| `account.deleted` | Een account wordt verwijderd | `requested_by`: `owner` of `administrator` |
| `sign_in` | Een persoon meldt zich aan, of wordt geweigerd | `method`: `password`, `email_link`, `passkey` of `provider`. `outcome`: `accepted` of `refused` |
| `email.sent` | Een e-mail wordt verstuurd | `type`: het soort e-mail, zoals `login_failed` of `new_login`, of `other` voor een e-mail die Monica niet in het logboek van het account bewaart |
| `mcp.tool_called` | Een assistent die via MCP is verbonden, roept een tool aan | `tool`: de naam van de tool, of `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` of `error` |
| `data.transferred` | Een export van een account, een import van een account of een vCard-export is klaar | `kind`: `account_export`, `account_import` of `vcard_export`. `outcome`: `succeeded`, `failed` of `refused` |

Een paar details maken de tellingen makkelijker te lezen:

- Een aanmelding met tweestapsverificatie telt één keer, wanneer de tweede stap eindigt.
- Een app of een assistent die zijn sleutel of zijn verbinding gebruikt, meldt zich niet aan en wordt dus niet geteld.
- Een groep exporteren als vCards telt één per kaart in het bestand.
- Iets wat vanwege een fout is teruggedraaid voordat het klaar was, telt niet als gedaan.

Verzoeken, databasequery’s en taken worden hier niet gemeten: hun duur bereikt Sentry al zodra je een tracing-aandeel instelt.

## Zoeken waar een trage pagina zijn tijd aan besteedt

Voor profilering heb je twee dingen nodig.

Ten eerste moet tracing aan staan, want Monica profileert alleen een verzoek of een taak die Sentry al volgt. Stel beide aandelen in:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Met deze waarden volgt Sentry één verzoek op de tien en profileert het elk verzoek dat het volgt. Een profileringsaandeel zonder tracing-aandeel profileert niets.

Ten tweede heeft PHP de Excimer-extensie nodig, die vastlegt wat de code doet terwijl hij draait. De Docker-image van Monica bevat die al. Installeer je Monica op een eigen server, installeer de extensie dan met `pecl install excimer`, schakel hem in en start PHP opnieuw. Zonder de extensie werkt elke pagina nog steeds, en ontvangt Sentry gewoon geen profiel.

Open in Sentry een traag verzoek onder **Traces**. Het profiel zit eraan vast en laat zien welke functies de tijd kostten.

:::note
De gezondheidscontrole op `/up` wordt nooit gevolgd of geprofileerd, zodat een monitoringdienst die haar elke minuut controleert je Sentry-project niet volstopt.
:::

## Wat je instantie verlaat

Monica stuurt nooit de inhoud van een adresboek naar Sentry. Een meting bevat alleen de hierboven genoemde waarden, allemaal gekozen uit een vaste lijst: nooit een account, een persoon, een kluis, een e-mailadres of iets wat iemand heeft geschreven. Monica houdt ook de verzameling van persoonsgegevens door Sentry uitgeschakeld, zoals de adressen van de personen die verzoeken doen.

Een foutmelding bevat wel de plek in de code waar de fout optrad, en een profiel bevat de namen van de functies die zijn uitgevoerd.

## Volgende stappen

- Bekijk de getallen waarmee Monica werkt in @doc(reference.limits).
- Zie welke e-mails je instantie verstuurt in @doc(reference.emails).
