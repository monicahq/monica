---
id: customise.possession-maintenance
title: Registrer det arbejde, der er udført på en ejendel
description: Registrer det arbejde, der er udført på en ejendel, én post pr. opgave, og se, hvornår den næste skal udføres.
slug: registrer-det-arbejde-der-er-udfort-pa-en-ejendel
section: skabeloner-og-tilpasning
last_updated: 2026-11-20
---

# Registrer det arbejde, der er udført på en ejendel

En vedligeholdelsespost siger, hvilket arbejde der er udført på en af dine @doc(customise.possessions, "ejendele"), af hvem, og hvornår det skal gøres igen. Hver post er én opgave på ét eksemplar: et eftersyn, en rengøring, en reparation, en restaurering. Listen over poster er historien om, hvordan ejendelen er blevet passet.

Rachel Green får sin bedstemors ur serviceret af en urmager den 12. marts 2026 for 40 $. Det kom ind som **Slidt** og kom tilbage som **Som ny**, og urmageren beder om at se det igen om et år. Rachel tilføjer én vedligeholdelsespost for den opgave. Når uret kommer tilbage næste år, tilføjer hun en til.

Åbn en ejendel, og vælg **Vedligeholdelse** i listen over dens afsnit, mellem **Proveniens** og **Udlån**. Tallet ved siden af viser, hvor mange poster den indeholder.

## Hvad en post indeholder

- **Type**: hvilken slags opgave det var. Vælg en af **Inspektion**, **Rengøring**, **Service**, **Reparation**, **Restaurering**, **Udskiftning af del**, **Konservering** eller **Andet**. Hver type har sin egen farve i listen.
- **Titel**: hvad der blev gjort, med nogle få ord, for eksempel `Årligt eftersyn` eller `Ny rem`.
- **Udført af**: den person eller det værksted, der udførte opgaven, skrevet som tekst.
- **Udført**: den dag, opgaven blev udført. Den kan ikke ligge i fremtiden.
- **Omkostning** og **Valuta**: hvad opgaven kostede. En omkostning skal have sin valuta, og den kan ikke være under nul.
- **Stand før** og **Stand efter**: den stand, ejendelen var i før og efter opgaven. Sammen viser de, hvad opgaven ændrede.
- **Næste forfald**: den dag, opgaven skal udføres igen. Den kan ikke ligge før den dag, opgaven blev udført.
- **Beskrivelse**: hvad der blev fundet, og hvad der blev gjort, så detaljeret, du vil.

Standene er dem på din konto, vist i den rækkefølge, du gav dem i @doc(customise.possession-conditions, "Ejendelsstande"). Omdøb en stand dér, og alle poster viser det nye navn. Slet en, og de poster, der nævnte den, viser **Ikke registreret** på den side.

Omkostningen gemmes kun på posten. Den tæller ikke med i ejendelens @doc(customise.possession-transactions, "transaktioner") eller i dens angivne værdi, og den bliver aldrig omregnet til en anden valuta. Hvis du vil have pengene med blandt transaktionerne, så registrer også en transaktion.

## Tilføj en post

::::steps
:::step title="Åbn formularen"
Vælg **Vedligeholdelsespost** i **Vedligeholdelse**. Formularen **Ny vedligeholdelsespost** åbner over listen.

::screenshot{label="Siden Vedligeholdelse for forlovelsesringen med knappen Vedligeholdelsespost og rengøringen og kontrollen af holderne i listen" src="1-possessions.maintenanceRecords.index.webp"}
:::

:::step title="Angiv, hvad der blev gjort"
Vælg en **Type**, skriv en **Titel**, og indtast den dag, den blev **Udført**.
:::

:::step title="Tilføj de oplysninger, du har"
Udfyld **Udført af**, **Omkostning** og dens **Valuta**, **Stand før** og **Stand efter**, den dag, opgaven har **Næste forfald**, og en **Beskrivelse**, hvis du kender dem.

::screenshot{label="Formularen til vedligeholdelsesposten udfyldt med rengøringen og kontrollen af holderne på forlovelsesringen, med omkostning, stande og dato for næste forfald" src="2-possessions.maintenanceRecords.edit.webp"}
:::

:::step title="Gem den"
Vælg **Tilføj post**. Posten kommer med i listen, og tallet ved siden af **Vedligeholdelse** følger med.
:::
::::

Typen, titlen og den dag, den blev udført, er påkrævet. Alt andet kan lades tomt og tilføjes senere.

## Læs listen

Den seneste opgave kommer først. Når to opgaver blev udført samme dag, kommer den, du tilføjede sidst, først.

Hver post giver sin type, sin titel, sin omkostning (eller **Ingen omkostning**), hvem der udførte den, den dag, den blev udført, standen før og efter (for eksempel **Slidt → Som ny**), den dag, den har næste forfald (eller **Ikke planlagt**), og sin beskrivelse.

## Når en opgave er forsinket

Den seneste post har et mærke med **Forsinket**, når datoen for næste forfald er passeret. En dato for næste forfald, der er i dag, er først forsinket i morgen.

Kun den seneste post kan være forsinket. En senere opgave erstatter en tidligere opgaves plan: hvis uret skulle til service i februar, og Rachel fik det serviceret i marts, betyder februardatoen ikke længere noget, og kun den dato, der blev sat i marts, tæller.

## Ret eller slet en

Hver opgave er sin egen post. Når arbejdet udføres igen, tilføjer du en ny post i stedet for at redigere den gamle, så historien forbliver hel.

For at rette en fejl vælger du **Redigér** på posten. Formularen **Redigér vedligeholdelsespost** åbner udfyldt. Ændr det, du skal ændre, og vælg **Gem ændringer**. Listens rækkefølge og mærket **Forsinket** følger ændringen.

:::warning
Sletning af en post kan ikke fortrydes, og vedligeholdelseshistorien mister den opgave.
:::

Vælg **Slet**, læs advarslen, og vælg derefter **Slet** igen, eller **Behold den** for at lade den være, som den var. Når du sletter en ejendel, slettes dens vedligeholdelsesposter med den.

## Hvad der ikke er der endnu

Dokumenter, for eksempel en faktura eller et certifikat fra værkstedet, kan ikke vedhæftes en vedligeholdelsespost endnu. Skriv indtil videre det vigtigste fra dem i beskrivelsen.

## Fra API’et eller en assistent

Vedligeholdelsesposter kan også vises i en liste, tilføjes, ændres og slettes gennem [API-referencen](/docs/api) og af en assistent, der er tilsluttet, som [MCP-vejledningen](/docs/mcp) forklarer.
