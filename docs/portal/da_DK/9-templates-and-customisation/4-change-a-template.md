---
id: templates.change
title: Ændr en skabelon
description: Tilføj, flyt, omdøb eller fjern sider, afsnit og felter i en kladde, og udgiv derefter resultatet som en ny version.
slug: aendr-en-skabelon
section: skabeloner-og-tilpasning
last_updated: 2026-11-25
---

# Ændr en skabelon

Tilføj, flyt, omdøb eller fjern en skabelons sider, afsnit og felter, og udgiv derefter resultatet som en ny version. Kontakter, der allerede er på skabelonen, beholder det, de viser, indtil du flytter dem, som @doc(templates.versions) forklarer.

Åbn dine indstillinger, vælg **Skabeloner**, og vælg derefter **Åben** på skabelonen, eller **Fortsæt kladden**, hvis en kladde allerede er i gang.

## Start en kladde

En udgivet version kan ikke ændres. Byggeren siger **Denne version er udgivet, så den kan ikke ændres**, og dens knapper kan ikke bruges.

::screenshot{label="Byggeren for Enkel kontakt, udgivet som v1, med beskeden om, at den ikke kan ændres, og knappen Opret en ny version" src="1-settings.templateBuilder.index.webp"}

Vælg **Opret en ny version**. Monica siger **En kladde er påbegyndt.** og kopierer den udgivne version over i den. Den udgivne version er uændret, og alle kontakter på den fungerer som før. En skabelon har højst én kladde: hvis der findes en, åbner **Fortsæt kladden** den.

For at opgive en kladde vælger du **Slet kladden** og derefter **Slet den**. Det, der var udgivet, er uændret.

## Sider

En side er en fane på kontaktens side.

- **Tilføj en side**, og giv den et navn på et eller to ord, såsom `Arbejde`.
- Under **Denne side** vælger du **Omdøb**, **Skift rækkefølge** for at flytte faner til venstre og højre, eller **Fjern**.

En side kan kun fjernes, når den ikke indeholder noget afsnit, og en skabelon beholder altid mindst én side.

## Afsnit

- **Tilføj et afsnit til Generelt**, med navnet på den fane, du er på, tilføjer et afsnit. Vælg dets mærke, giv det et navn, og vælg **Tilføj den**.
- **Omdøb** ændrer dets overskrift på denne skabelon.
- **Flyt til** lægger det på en anden side.
- Træk det i dets håndtag for at ændre dets plads på siden.
- **Fjern** tager det af denne skabelon. Selve afsnittet er urørt, og alle andre skabeloner, der har det, er uændrede.

Et afsnit kan indgå i mere end én skabelon. Når du ændrer et felt i et delt eller udgivet afsnit, giver Monica afsnittet en ny version, og de andre skabeloner forbliver præcis, som de er.

## Felter

- **Tilføj et felt** åbner en side, der spørger **Hvad hedder det?** og **Og hvad er det for en slags ting?** Skriv en **Etiket**, vælg en type, og vælg **Tilføj feltet**. En type, der tilbyder valg, spørger også, hvilken værdiliste valgene kommer fra, som @doc(customise.value-lists) forklarer.
- Vælg et felt for at åbne dets indstillinger: dets **Etiket**, **Hjælpetekst** og **Pladsholder**, og om det er **Påkrævet**, **Følsomt** eller **Fremhævet**. Vælg **Gem feltet**.
- Træk et felt i dets håndtag for at flytte det inden for dets afsnit.
- For at slette et felt åbner du det og vælger **Slet feltet** og bekræfter derefter. Det fjernes kun fra kladden. Den udgivne version beholder det.

Et felts type er fast, når det først er tilføjet. For at ændre den fjerner du feltet og tilføjer det, du vil have.

### Felter i en gentaget blok

En **Gentagelse** rummer felter, der spørges om igen for hver post, som personen og rollen for hver af et kæledyrs omsorgspersoner. Åbn gentagelsen, og vælg **Tilføj et felt indeni**. En gentagelse kan ikke ligge inde i en anden gentagelse.

### Følsomme og fremhævede felter

- **Følsomt** skjuler værdien på skærmen, indtil du viser den, og udelader den fra et delingslink, medmindre du tager følsomme felter med. Det er ikke en lås: enhver, der er logget ind på din konto, kan vise den.
- **Fremhævet** viser værdien i toppen af kontaktens side, ud over i dens afsnit.

Monica bruger også nogle felter til at finde dubletter, såsom e-mail- og telefonfelterne i **Enkel kontakt**. Denne indstilling kan i dag ikke ændres fra byggeren.

## Udgiv kladden

Vælg **Udgiv denne version**. Monica siger, at versionen er udgivet, og den kan ikke ændres fra da af.

:::note
Når en skabelon har flere sider, skal hver side rumme mindst ét afsnit, før du udgiver. Fjern en tom side, eller tilføj først et afsnit til den.
:::

Udgivelsen ændrer ingen kontakt. For at flytte kontakter til den nye version, se @doc(templates.apply-new-version). For at lade nye kontakter starte fra den vælger du den som standardskabelon i @doc(vaults.settings, "boksens indstillinger").

## Hvad en skabelon beskriver

Når du opretter en skabelon, siger **Hvad den beskriver**, om den er til kontakter eller til én slags post, du har oprettet, såsom **Dyr**. Det afgør, hvor skabelonen tilbydes: en skabelon til kontakter vises kun, når nogen tilføjer en kontakt, og en skabelon til dyr kun, når nogen tilføjer et dyr.

Dette valg kan ikke ændres senere, fordi hver post, der er lavet med skabelonen, ellers ville vise felter, der er beregnet til noget andet. Hvis du valgte forkert, opretter du en anden skabelon og sletter denne, mens ingenting bruger den.

## Omdøb en skabelon eller slet den

Vælg **Redigér** på skabelonen for at ændre dens **Navn** og **Beskrivelse**. Dens slug, det korte navn i dens adresse, ændrer sig aldrig, så gamle links bliver ved med at virke.

For at slette en skabelon vælger du **Slet skabelonen** på samme skærm og bekræfter derefter. Monica afviser det, så længe en kontakt stadig bruger en af dens versioner, og siger **Skabelonen viser stadig poster og bliver.** Flyt først de kontakter til en anden skabelon, én ad gangen, som @doc(contacts.change-template) forklarer, eller alle på én gang fra listens statistik, som @doc(templates.change-many) forklarer. En slettet skabelons slug forbliver optaget, så et gammelt link aldrig kan nå noget andet.

Din sidste skabelon til kontakter kan ikke slettes, fordi en ny boks starter din egen kontakt fra den. Skærmen siger det i stedet for knappen. Når du sletter en skabelon, som en boks starter sine nye poster fra, flyttes den boks til **Enkel kontakt**, eller til den næste skabelon, Monica har leveret, når Enkel kontakt er væk, og derefter til en af dine egne.

Skærmene nævner at slå en skabelon fra i stedet for at slette den. Der er endnu ingen knap til det på nettet.

## Medfølgende skabeloner

De skabeloner, Monica leverer, såsom **Enkel kontakt**, **Enkelt dyr** og **Dyr**, står under **Følger med Monica**. De fungerer, som de er, og listen foreslår at kopiere en, før du ændrer den. Følg @doc(templates.build-your-own) for at lave en kopi til dig selv.

## Næste skridt

- @doc(templates.apply-new-version, "Flyt kontakter til den nye version").
- @doc(templates.import-export, "Del skabelonen som en fil").
