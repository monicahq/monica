---
id: integrations.overview
title: Forbind Monica med andre værktøjer
description: Vælg mellem telefonsynkronisering, API’et og en AI-assistent for at give anden software adgang til dine poster.
slug: forbind-monica-med-andre-vaerktojer
section: deling-eksport-og-synkronisering
last_updated: 2026-12-18
---

# Forbind Monica med andre værktøjer

Monica tilbyder tre måder, hvorpå anden software kan nå det, du har registreret. De er forskellige i, hvem der bruger dem, og hvad de kan. Guiderne nedenfor rummer detaljerne; denne side hjælper dig med at vælge.

## Din telefon og computer: CardDAV og CalDAV

Brug dette til at se dine Monica-kontakter i de kontakt- og kalenderapps, du allerede bruger.

- **Kontakter** synkroniseres begge veje. Hver boks vises som en adressebog. En person, du tilføjer på din telefon, vises i Monica, og en ændring i Monica når din telefon.
- **Kalendere** er skrivebeskyttede. Hver boks tilbyder en kalender over sine tilbagevendende datoer, som fødselsdage, og en liste over de påmindelser, der venter på et svar, til apps der understøtter opgavelister.

Sæt det op med [CardDAV og CalDAV](/docs/carddav).

## Dine egne scripts: API’et

Brug dette, når du skriver et program, der læser eller ændrer dine poster, for eksempel for at importere personer fra et andet system. API’et svarer i JSON, og et script logger ind med en API-nøgle, du opretter i dine indstillinger. En nøgle når kun felter markeret som følsomme, hvis du sætter kryds ved **Lad denne nøgle læse værdierne i felter markeret som følsomme**, når du opretter den, som @doc(security.api-keys) viser.

Læs [API-referencen](/docs/api).

## En AI-assistent: MCP

Brug dette til at lade en assistent som Claude eller ChatGPT slå personer op, tilføje dem eller forme dine skabeloner i en samtale. Assistenten forbinder med en API-nøgle eller ved at logge ind på Monica på dine vegne. Du kan til enhver tid afbryde forbindelsen til en assistent fra dine indstillinger.

På monicahq.com har Claude og ChatGPT hver et officielt Monica-plugin: åbn [pluginet til Claude](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) eller [pluginet til ChatGPT](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25), forbind det, og log ind på din Monica-konto. Der skal ikke bruges nogen API-nøgle. Pluginsene når kun monicahq.com. På en instans, som nogen driver på sin egen server, tilføjer du Monica til assistenten som en brugerdefineret connector, som MCP-guiden viser.

Følg [MCP-guiden](/docs/mcp).

## Hvad alle tre har til fælles

- **De handler som dig.** Alt, en telefon, et script eller en assistent gør, sker i dit navn, med de samme regler som de skærme, du bruger.
- **De når kun din konto.** En nøgle eller en forbindelse når aldrig andres poster.
- **De har grænser for forespørgsler.** API’et og CardDAV tager tilsammen imod 60 forespørgsler i minuttet pr. person. På monicahq.com har en assistent sin egen grænse på 60 forespørgsler i minuttet. En instans, som nogen driver på sin egen server, sætter ingen grænse for assistenter.

## Hvilken du skal vælge

| Du vil | Brug |
| --- | --- |
| Se Monica-kontakter på din telefon | CardDAV |
| Se fødselsdage i din kalenderapp | CalDAV |
| Importere personer fra et andet system én gang | API’et |
| Stille spørgsmål om dine kontakter med almindelige ord | MCP |
| Give én kontakt til nogen | Ingen af dem: @doc(export.vcard, "eksportér et vCard") eller @doc(sharing.create-link, "del et link") |
