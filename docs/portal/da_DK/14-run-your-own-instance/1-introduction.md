---
id: hosting.introduction
title: Kør din egen instans
description: Lær, hvad en instans af Monica består af, hvad der ændrer sig, når du kører din egen, og hvilken side du skal læse til hver opgave.
slug: kor-din-egen-instans
section: kor-din-egen-instans
last_updated: 2026-12-06
---

# Kør din egen instans

Monica er open source, og du kan køre en kopi af den på din egen server. Den kopi kaldes en instans. Disse sider er til den, der kører en.

*Til driftsansvarlige for en selvhostet instans.*

## Det samme produkt, uden grænserne

En instans, du kører selv, er den samme Monica som monicahq.com. Ingen funktion er forbeholdt den hostede version, og hele denne guide gælder for de personer, der bruger din instans.

Det, der ændrer sig, er grænserne. Når en instans er erklæret selvhostet, har en konto på den ingen grænse for bokse, kontakter eller lagerplads, intet bliver udbudt til salg, og AI-assistenter bliver ikke bremset. @doc(reference.limits) viser alle tallene og siger, hvilke du kan ændre.

:::note
En instans er ikke selvhostet, før du siger det ved at sætte `MONICA_SELF_HOSTED` til `true`. Uden det gælder den gratis plans grænser på monicahq.com for hver konto. Se @doc(hosting.configuration).
:::

## To roller

Disse sider taler til to personer, som ofte er den samme.

- **Den driftsansvarlige** kører serveren: installerer Monica, sætter dens miljø op, holder den kørende og sikkerhedskopieret.
- **Administratoren** har en konto på instansen og har administratoradgang. De arbejder i administrationsområdet inde i Monica og har aldrig brug for en shell.

Hver side siger under sit første afsnit, hvem af de to den er skrevet til.

## Hvad en instans består af

- **Webapplikationen.** Selve Monica, skrevet i PHP, som svarer i browseren, til API’et og til de telefoner, der synkroniserer med den.
- **En database.** SQLite, MySQL, MariaDB eller PostgreSQL. Den rummer alt, hvad folk registrerer.
- **En kø-worker.** En proces, der udfører arbejde i baggrunden, for eksempel at sende en e-mail, så ingen skal vente på det foran en skærm.
- **En planlægger.** En proces, der starter arbejde på bestemte tidspunkter. Den leverer de notifikationer, der skal sendes, hvert femte minut, og rydder op hver nat.
- **Udgående e-mail.** Monica sender login-links, sikkerhedsmeddelelser og påmindelser på e-mail. Indtil du konfigurerer en mailtjeneste, skriver den hver e-mail i sin log og sender ingenting.
- **Fillagring.** De filer og fotos, folk vedhæfter. De ligger som standard på serverens disk eller i en bucket, der er kompatibel med S3.
- **En søgemaskine.** Valgfri. Uden en søger Monica i sin egen database.

## Licensen

Monica er udgivet under GNU Affero General Public License, version 3 eller senere (`AGPL-3.0-or-later`). Du må køre den, studere den og ændre den. Hvis du lader andre bruge en version, du har ændret, kræver licensen, at du tilbyder dem kildekoden til dine ændringer. Den fulde tekst står i filen `LICENSE.md` i repositoriet.

## Sæt din instans op

1. @doc(hosting.configuration). Alle indstillinger, du giver Monica gennem dens miljø.
2. @doc(hosting.install). Installér en instans med Docker Compose eller fra kildekoden.

## Administrér din instans

3. @doc(admin.first-administrator). Ingen er administrator, før du udpeger en.
4. @doc(admin.overview). Hvad en administrator kan, og hvad de aldrig kan.
5. @doc(admin.configuration). Skift en indstilling uden at røre serveren.
6. @doc(admin.accounts). Lagerplads, adgang, deaktivering og sletning.
7. @doc(admin.moderation). Gennemgå det, folk indsender til markedspladsen.
8. @doc(admin.flags). Bestem, hvem der ser en funktion, som stadig er under udvikling.
9. @doc(admin.other-areas). Supporthenvendelser, agentrapporter, feedback på nyheder og fakturering.

:::note
Dette afsnit er stadig under udarbejdelse. Det dækker endnu ikke e-mail, fillagring, loginmuligheder, søgning, sikkerhedskopier, opgraderinger og overvågning.
:::
