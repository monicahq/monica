---
id: admin.moderation
title: Gennemgå indsendelser til markedspladsen
description: Læs, hvad nogen har sendt til markedspladsen, luk det ind i kataloget eller afvis det med en begrundelse, og vid, hvad ophavspersonen får at vide.
slug: gennemga-indsendelser-til-markedspladsen
section: kor-din-egen-instans
last_updated: 2026-12-05
---

# Gennemgå indsendelser til markedspladsen

Intet når din instans’ markedsplads, før en administrator har læst det. Denne side viser, hvor indsendelser venter, hvordan du accepterer eller afviser en, og hvad ophavspersonen modtager.

*Til administratorer af en instans.*

@doc(marketplace.overview, "Markedspladsen") er det offentlige katalog over skabeloner og afsnit, som folk har bygget og tilbyder alle andre på instansen.

## Køen er tom for nu

Folk kan endnu ikke indsende noget. Skærmen, hvor nogen deler en skabelon, siger **Det er ikke muligt at skrive en annonce endnu**, og ingen indstilling på instansen åbner det tidligere. Indtil udgivelse er bygget, viser **Gennemgang af markedsplads** **Intet venter**, og alt nedenfor beskriver, hvad du kommer til at gøre, når indsendelser ankommer.

Selve kataloget holdes tilbage af flaget `marketplace`. @doc(admin.flags) forklarer, hvordan et flag slås til.

## Hvor indsendelser venter

Vælg **Gennemgang af markedsplads** under **At håndtere** i administratorområdet. **Overblik** siger også, hvor mange indsendelser der venter, med et link, der hedder **Åbn gennemgang**.

Listen rummer hver version, der venter på en beslutning, den ældste først. Hver ophavsperson sender en version af en annonce, så en annonce, der allerede er i kataloget, kommer tilbage hertil, hver gang dens ophavsperson sender en ny version. En linje angiver annoncens navn, dens ophavsperson, dens kategori, versionsnummeret, den dag den blev sendt, og hvor længe den har ventet.

## Læs en indsendelse

::::steps
:::step title="Åbn indsendelsen"
Vælg **Læs den** på dens linje. Øverst på skærmen gentages ophavspersonen, kategorien, versionen og den dag, den blev indsendt.
:::

:::step title="Læs, hvad ophavspersonen siger"
**Hvad ophavspersonen siger** rummer **Sammendrag** og **Beskrivelse**, som folk læser i kataloget. Når ophavspersonen har forklaret en opdatering, viser **Hvad der er ændret i denne version** den.
:::

:::step title="Læs, hvad folk kommer til at installere"
**Hvad folk kommer til at installere** viser den struktur, denne version kopierer ind i en konto, præcis som den blev indsendt. Den vises som struktureret tekst (JSON), ikke som en forhåndsvisning af skabelonen. Kontrollér, at den svarer til beskrivelsen, og at intet felt rummer noget, der ikke bør være offentligt.
:::

:::step title="Afgør"
**Din afgørelse** rummer de to valg, der er beskrevet nedenfor.
:::
::::

:::warning
En afgørelse er endelig. Når en version er accepteret eller afvist, siger skærmen kun, hvem der afgjorde det, og administratorområdet har ingen måde at ændre det på.
:::

## Luk den ind i kataloget

Vælg **Luk den ind i kataloget**. Monica bekræfter med **Den er i kataloget.**

- Versionen bliver den, folk installerer fra kataloget, fra det øjeblik.
- Ingen, der har en tidligere version, flyttes. En kopi, nogen allerede har installeret, forbliver præcis, som den er.
- Ophavspersonen modtager en e-mail med annoncens navn efterfulgt af **findes på markedspladsen** som titel. Den nævner den version, der blev godkendt, og har en knap, **Se den på markedspladsen**.

## Afvis den

Skriv begrundelsen i **Hvorfor den afvises**, og vælg derefter **Afvis denne version**. Begrundelsen er påkrævet, og ophavspersonen læser den ord for ord, så skriv, hvad de skal rette.

For eksempel indsender Ross Geller version 2 af en skabelon med navnet Museumskolleger, og ét felt beder om en hjemmeadresse, som beskrivelsen aldrig nævner. Du kunne skrive: »Feltet Hjemmeadresse er ikke nævnt i beskrivelsen. Fjern det, eller forklar, hvad det er til, og send derefter en ny version.«

- Versionen bliver uden for kataloget.
- Når en tidligere version af den samme annonce allerede er i kataloget, bliver den tidligere version dér, og folk bliver ved med at installere den.
- Ophavspersonen modtager en e-mail, der siger, at versionen ikke blev accepteret, og viser din begrundelse. Den fortæller også, at intet, de byggede, blev rørt, og intet blev fjernet fra deres konto.

Ophavspersonen svarer på en afvisning ved at indsende en ny version, som kommer tilbage til denne kø.

## Hvad der gemmes

Begge afgørelser skrives i **Administratorlog** med dit navn, versionsnummeret og annoncens navn. Annoncen beholder også navnet på den administrator, der afgjorde det, og det er det, en anden administrator ser, når de åbner en version, der allerede er afgjort.

## Næste skridt

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
