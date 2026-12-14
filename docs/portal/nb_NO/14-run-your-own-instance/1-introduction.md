---
id: hosting.introduction
title: Kjør din egen instans
description: Lær hva en Monica-instans består av, hva som endrer seg når du kjører din egen, og hvilken side du bør lese for hver oppgave.
slug: kjor-din-egen-instans
section: kjor-din-egen-instans
last_updated: 2026-12-06
---

# Kjør din egen instans

Monica har åpen kildekode, og du kan kjøre en kopi av den på din egen server. Den kopien kalles en instans. Disse sidene er for den som kjører en.

*For driftsansvarlige for en selvhostet instans.*

## Det samme produktet, uten grensene

En instans du kjører er den samme Monica som monicahq.com. Ingen funksjon er forbeholdt den hostede versjonen, og hele denne guiden gjelder for dem som bruker instansen din.

Det som endrer seg, er grensene. Når en instans er erklært som selvhostet, har en konto på den ingen grense for hvelv, kontakter eller lagring, ingenting er til salgs, og KI-assistenter bremses ikke. @doc(reference.limits) lister alle tall og sier hvilke du kan endre.

:::note
En instans er ikke selvhostet før du sier det, ved å sette `MONICA_SELF_HOSTED` til `true`. Uten det gjelder grensene for den gratis planen på monicahq.com for alle kontoer. Se @doc(hosting.configuration).
:::

## To roller

Disse sidene henvender seg til to personer, som ofte er samme person.

- **Den driftsansvarlige** kjører serveren: installerer Monica, setter opp miljøet, holder den i gang og tar sikkerhetskopier.
- **Administratoren** har en konto på instansen og administratortilgang. De arbeider i administrasjonsområdet, inne i Monica, og trenger aldri et skall.

Hver side sier under det første avsnittet hvem av de to den er skrevet for.

## Hva en instans består av

- **Nettapplikasjonen.** Monica selv, skrevet i PHP, som svarer i nettleseren, til API-et og til telefonene som synkroniserer med den.
- **En database.** SQLite, MySQL, MariaDB eller PostgreSQL. Den rommer alt folk registrerer.
- **En køarbeider.** En prosess som gjør arbeid i bakgrunnen, for eksempel å sende en e-post, slik at ingen venter på det på en skjerm.
- **En planlegger.** En prosess som starter arbeid til faste tider. Den leverer varslene som skal ut hvert femte minutt, og rydder opp hver natt.
- **Utgående e-post.** Monica sender innloggingslenker, sikkerhetsmeldinger og påminnelser på e-post. Til du setter opp en e-posttjeneste, skriver den hver e-post til loggen sin og sender ingenting.
- **Fillagring.** Filene og bildene folk legger ved, på serverens disk som standard, eller i en bøtte som er kompatibel med S3.
- **En søkemotor.** Valgfri. Uten en søker Monica i sin egen database.

## Lisensen

Monica er utgitt under GNU Affero General Public License, versjon 3 eller senere (`AGPL-3.0-or-later`). Du kan kjøre den, studere den og endre den. Hvis du lar andre bruke en versjon du har endret, krever lisensen at du tilbyr dem kildekoden til endringene dine. Hele teksten ligger i filen `LICENSE.md` i depotet.

## Sett opp instansen din

1. @doc(hosting.configuration). Alle innstillinger du gir Monica gjennom miljøet.
2. @doc(hosting.install). Installer en instans med Docker Compose eller fra kildekoden.

## Administrer instansen din

3. @doc(admin.first-administrator). Ingen er administrator før du utpeker en.
4. @doc(admin.overview). Hva en administrator kan gjøre, og hva de aldri kan.
5. @doc(admin.configuration). Endre en innstilling uten å røre serveren.
6. @doc(admin.accounts). Lagring, tilgang, deaktivering og sletting.
7. @doc(admin.moderation). Gå gjennom det folk sender inn til markedsplassen.
8. @doc(admin.flags). Bestem hvem som ser en funksjon som fortsatt er under bygging.
9. @doc(admin.other-areas). Støtteforespørsler, agentrapporter, tilbakemeldinger på endringsloggen og fakturering.

:::note
Denne delen skrives fortsatt. Den dekker ennå ikke e-post, fillagring, innloggingsalternativer, søk, sikkerhetskopier, oppgraderinger og overvåking.
:::
