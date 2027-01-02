---
id: tasks.overview
title: Hold styr på det, du skal gøre
description: Gem opgaver ved siden af de mennesker og ting, de handler om, via en assistent eller API’et, og lad en påmindelse oprette dem for dig.
slug: opgaver
section: bokse
last_updated: 2027-01-01
---

# Hold styr på det, du skal gøre

En opgave er én ting, du har tænkt dig at gøre: bestille bord til Monicas fødselsdag, sende Ross hans bog tilbage, ringe til dyrlægen om Marcel. Den ligger i en boks, ved siden af de mennesker og ting, den handler om.

:::note
Opgaver har ikke en skærm endnu. Du opretter og fuldfører dem via en assistent, der er forbundet med Monica, eller via [API’et](/docs/api). Siden **Bokse** tæller de opgaver, der mangler at blive gjort i hver boks, og påmindelserne om en opgave vises sammen med dine andre påmindelser.
:::

## Hvad en opgave rummer

- **En titel**, og en længere beskrivelse, hvis du vil.
- **En dag**, den skal være gjort senest, eller ingen. Den har ikke noget klokkeslæt.
- **Hvad den handler om**: mennesker, profiler, grupper, aktiviteter, ejendele, noter eller lister i samme boks. Én opgave kan handle om flere af dem.
- **Hvem der gør den.** Det er dig, medmindre du beder om en opgave, der ikke er tildelt nogen.
- **Andre opgaver.** En opgave kan komme før en anden eller bare have en relation til den. Monica siger til, når en opgave venter på en anden, og lader dig stadig fuldføre den.

## Spørg en assistent

Når en assistent er forbundet, som @doc(integrations.overview) viser, så sig med almindelige ord, hvad du vil:

- »Tilføj en opgave om at bestille bord til Monicas fødselsdag inden fredag, om Monica.«
- »Hvad skal jeg gøre i denne uge i min boks Venner?«
- »Jeg har bestilt bordet. Markér det som klaret.«

## Fuldfør, annullér eller slet

**Fuldfør** en opgave, når den er klaret. **Annullér** den, når du har opgivet den og vil beholde et spor af den. Begge dele kan genåbnes.

:::warning
En slettet opgave går ikke i papirkurven. Den er væk for altid, sammen med sine påmindelser. Det, den handlede om, bliver.
:::

## Bliv mindet om en opgave

En opgave kan have lige så mange påmindelser, du vil, hver på sin egen dag. De når dig på dine sædvanlige kanaler, som @doc(reminders.how-they-work) forklarer. Når du fuldfører eller annullerer opgaven, tier de. Når du genåbner den, kommer de datoer, der stadig mangler, tilbage.

## Lad en påmindelse oprette opgaven

Nogle påmindelser beder dig om at gøre noget, hver gang de kommer. Lad os sige, at Chandlers husleje forfalder den første i hver måned: bed en assistent om at få påmindelsen til at oprette en opgave, så finder du hver måned en ny, opkaldt efter påmindelsen, med frist den dag og knyttet til Chandler.

Kun de datoer, der stadig mangler, opretter en opgave, og aldrig to for samme dag. Hvis du ændrer eller sletter påmindelsen, forbliver de opgaver, der allerede er oprettet, som de er.

Påmindelsens dato og dens opgave lukkes hver for sig. Når du fuldfører opgaven, besvarer du ikke datoen, og @doc(reminders.answer, "et svar på datoen") fuldfører ikke opgaven.

En påmindelse, der læser et felt, der er markeret som følsomt, opretter opgaver, der siger lige så meget, som feltet gør. En assistent ser dem aldrig, og et script ser dem kun med en API-nøgle, der må læse følsomme felter.

## Opgaver i en eksport

Når du eksporterer din konto, kommer dens opgaver med: deres status, deres historik, hvad de handler om, deres rækkefølge og deres påmindelser. Når du importerer filen, kommer de tilbage, med nogle få undtagelser, som importen viser dig:

- Tilknytningerne til ejendele, noter og lister udelades, fordi en eksport endnu ikke har dem med.
- Andre, som en opgave var tildelt, udelades. Det, der var tildelt dig, forbliver dit.
- En påmindelse sat til én bestemt dag, der allerede er passeret, udelades.

## Næste skridt

- @doc(integrations.overview, "Forbind en assistent eller et script").
- @doc(reminders.create) om en person.
