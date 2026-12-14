---
id: hosting.introduction
title: Köra din egen instans
description: Lär dig vad en instans av Monica består av, vad som ändras när du kör en egen och vilken sida du ska läsa för varje uppgift.
slug: kora-din-egen-instans
section: kora-din-egen-instans
last_updated: 2026-12-06
---

# Köra din egen instans

Monica är öppen källkod, och du kan köra en kopia av den på din egen server. Den kopian kallas en instans. De här sidorna är till för den som driver en.

*För dig som driver en egen instans.*

## Samma produkt, utan gränserna

En instans som du driver är samma Monica som monicahq.com. Ingen funktion är förbehållen den värdbaserade versionen, och hela den här guiden gäller för dem som använder din instans.

Det som ändras är gränserna. När en instans har deklarerats som självhostad har ett konto på den inga gränser för valv, kontakter eller lagring, ingenting erbjuds till försäljning och AI-assistenter bromsas inte. @doc(reference.limits) listar varje siffra och säger vilka du kan ändra.

:::note
En instans är inte självhostad förrän du säger det, genom att sätta `MONICA_SELF_HOSTED` till `true`. Utan det gäller gränserna för den gratisplanen på monicahq.com för varje konto. Se @doc(hosting.configuration).
:::

## Två roller

De här sidorna riktar sig till två personer, som ofta är samma person.

- **Operatören** driver servern: installerar Monica, ställer in dess miljö och håller den igång och säkerhetskopierad.
- **Administratören** har ett konto på instansen och har administratörsåtkomst. Hen arbetar i administratörsytan inne i Monica och behöver aldrig en terminal.

Varje sida anger under sitt första stycke vilken av de två den är skriven för.

## Vad en instans består av

- **Webbapplikationen.** Själva Monica, skriven i PHP, som svarar i webbläsaren, till API:et och till telefonerna som synkroniseras med den.
- **En databas.** SQLite, MySQL, MariaDB eller PostgreSQL. Den innehåller allt som människor registrerar.
- **En köprocess.** En process som utför arbete i bakgrunden, till exempel att skicka ett e-postmeddelande, så att ingen behöver vänta på det vid en skärm.
- **En schemaläggare.** En process som startar arbete vid bestämda tider. Den levererar de notiser som är aktuella var femte minut och städar upp varje natt.
- **Utgående e-post.** Monica skickar inloggningslänkar, säkerhetsmeddelanden och påminnelser. Tills du har konfigurerat en e-posttjänst skriver den alla e-postmeddelanden till sin logg och skickar ingenting.
- **Fillagring.** Filerna och fotona som människor bifogar, som standard på serverns disk, eller i en lagringsbucket som är kompatibel med S3.
- **En sökmotor.** Valfri. Utan en söker Monica i sin egen databas.

## Licensen

Monica publiceras under GNU Affero General Public License, version 3 eller senare (`AGPL-3.0-or-later`). Du får köra den, studera den och ändra den. Om du låter andra använda en version som du har ändrat kräver licensen att du erbjuder dem källkoden till dina ändringar. Hela texten finns i filen `LICENSE.md` i kodförvaret.

## Ställ in din instans

1. @doc(hosting.configuration). Varje inställning som du ger Monica via dess miljö.
2. @doc(hosting.install). Installera en instans med Docker Compose eller från källkoden.

## Administrera din instans

3. @doc(admin.first-administrator). Ingen är administratör förrän du utser en.
4. @doc(admin.overview). Vad en administratör kan göra och vad hen aldrig kan göra.
5. @doc(admin.configuration). Ändra en inställning utan att röra servern.
6. @doc(admin.accounts). Lagring, åtkomst, inaktivering och radering.
7. @doc(admin.moderation). Granska det som människor skickar in till marknadsplatsen.
8. @doc(admin.flags). Bestäm vem som ser en funktion som fortfarande byggs.
9. @doc(admin.other-areas). Supportärenden, agentrapporter, återkoppling på ändringsloggen och fakturering.

:::note
Det här avsnittet skrivs fortfarande. Det täcker ännu inte e-post, fillagring, inloggningsalternativ, sökning, säkerhetskopior, uppgraderingar och övervakning.
:::
