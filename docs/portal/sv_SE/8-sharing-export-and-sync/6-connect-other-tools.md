---
id: integrations.overview
title: Anslut Monica till andra verktyg
description: Välj mellan telefonsynkronisering, API:et och en AI-assistent för att låta annan programvara nå dina poster.
slug: anslut-monica-till-andra-verktyg
section: delning-export-och-synkronisering
last_updated: 2026-12-18
---

# Anslut Monica till andra verktyg

Monica erbjuder tre sätt för annan programvara att nå det du har registrerat. De skiljer sig i vem som använder dem och vad de kan göra. Guiderna som länkas nedan har detaljerna, och den här sidan hjälper dig att välja.

## Din telefon och dator: CardDAV och CalDAV

Använd det här för att se dina Monica-kontakter i kontakt- och kalenderapparna du redan använder.

- **Kontakter** synkroniseras åt båda hållen. Varje valv visas som en adressbok. En person du lägger till på telefonen visas i Monica, och en ändring i Monica når telefonen.
- **Kalendrar** är skrivskyddade. Varje valv erbjuder en kalender över sina återkommande datum, till exempel födelsedagar, och en lista över de påminnelser som väntar på svar, för appar som stöder uppgiftslistor.

Ställ in det med [CardDAV och CalDAV](/docs/carddav).

## Dina egna skript: API:et

Använd det här när du skriver ett program som läser eller ändrar dina poster, till exempel för att importera personer från ett annat system. API:et svarar i JSON, och ett skript loggar in med en API-nyckel du skapar i dina inställningar. En nyckel når fält som är märkta som känsliga bara om du markerar **Låt den här nyckeln läsa värdena i fält som är märkta som känsliga** när du skapar den, som @doc(security.api-keys) visar.

Läs [API-referensen](/docs/api).

## En AI-assistent: MCP

Använd det här för att låta en assistent som Claude eller ChatGPT slå upp personer, lägga till dem eller forma dina mallar i ett samtal. Assistenten ansluter med en API-nyckel, eller genom att logga in på Monica å dina vägnar. Du kan koppla bort en assistent från dina inställningar när som helst.

På monicahq.com har Claude och ChatGPT var sitt officiella Monica-tillägg: öppna [tillägget för Claude](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) eller [tillägget för ChatGPT](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25), anslut det och logga in på ditt Monica-konto. Ingen API-nyckel behövs. Tilläggen når bara monicahq.com. På en instans som någon driver på sin egen server lägger du till Monica i assistenten som en anpassad koppling, som MCP-guiden visar.

Följ [MCP-guiden](/docs/mcp).

## Vad alla tre har gemensamt

- **De agerar som du.** Allt en telefon, ett skript eller en assistent gör sker i ditt namn, med samma regler som skärmarna du använder.
- **De når bara ditt konto.** En nyckel eller en anslutning når aldrig någon annans poster.
- **De har gränser för anrop.** API:et och CardDAV tillsammans tar emot 60 anrop i minuten per person. På monicahq.com har en assistent en egen gräns på 60 anrop i minuten. En instans som någon driver på sin egen server sätter ingen gräns för assistenter.

## Vilken du ska välja

| Du vill | Använd |
| --- | --- |
| Se Monica-kontakter på din telefon | CardDAV |
| Se födelsedagar i din kalenderapp | CalDAV |
| Importera personer från ett annat system en gång | API:et |
| Ställa frågor om dina kontakter med vanliga ord | MCP |
| Lämna över en kontakt till någon | Inget av dem: @doc(export.vcard, "exportera ett vCard") eller @doc(sharing.create-link, "dela en länk") |
