---
id: templates.change-many
title: Se, hvordan dine poster bruger skabeloner, og ændr mange på én gang
description: Tæl personer, dyr eller andre poster i en boks efter skabelon og version, se, hvilke felter der er udfyldt, og flyt mange poster over på en anden skabelon i ét hug.
slug: se-hvordan-dine-poster-bruger-skabeloner-og-aendr-mange-pa-en-gang
section: skabeloner-og-tilpasning
last_updated: 2026-11-25
---

# Se, hvordan dine poster bruger skabeloner, og ændr mange på én gang

Hver person, hvert dyr og hver anden post i en boks følger en skabelon og en bestemt version af den. Med tiden ender en boks med poster spredt ud over flere skabeloner og flere versioner. Siden **Statistik** viser dig den fordeling med et blik, fortæller dig, hvilke felter folk faktisk udfylder, og lader dig flytte mange poster over på en anden skabelon i én beslutning.

Hvis du ikke har mødt skabeloner endnu, forklarer @doc(templates.introduction), hvad de er, og @doc(templates.versions) forklarer, hvorfor en post bliver på den version, den blev lavet med.

## Åbn statistikken

Hver liste over poster har en knap **Statistik** ved siden af sin tilføjelsesknap: **Tilføj nogen** på listen over personer, **Tilføj Dyr** på listen over dyr og så videre for hver slags post, du har oprettet. På en smal skærm flytter knappen ind i menuen øverst på listen.

Siden tæller hver post af den slags i den boks, du er i. En søgning, et filter eller en side, du har valgt på listen, ændrer ikke tallene. Linjen under titlen, for eksempel **Familieboks · Ikke-arkiverede Dyr**, minder dig om, hvad der tælles.

## Hvad siden viser

### Overblik

Tallene øverst:

- **Antallet af poster**, for eksempel **Dyr 18**. Arkiverede poster er ikke med.
- **Skabeloner i brug**: hvor mange skabeloner mindst én af de poster følger.
- **På ældre versioner**: hvor mange poster der følger en anden version af deres skabelon end den, den udgiver nu. Tallet skjules, når det er nul.
- **Arkiveret**, for eksempel **Arkiverede Dyr 2**. Arkiverede poster tælles her og ingen andre steder.

For personer vises også et tal for **Ufuldstændige kontakter**. Ufuldstændige kontakter tæller med i totalen, vises for sig og er udeladt af felternes udfyldelse, da de ikke er udfyldt endnu.

### Skabeloner

Én række pr. skabelon af den slags:

- skabelonens navn, markeret **Standard**, når nye poster af den slags starter fra den i denne boks, og **Inaktiv**, når den er slået fra, men stadig følges af nogle poster,
- hvor mange poster der følger den, og deres andel af totalen, for eksempel **14 Dyr · 78 %**,
- de versioner, de poster er på, for eksempel **v3 · 11 poster** og **v2 · 3 poster**.

Vælg en version for at åbne listen filtreret på den skabelon og den version. Vælg **Vis 14 Dyr** for at åbne listen filtreret på skabelonen alene. Listen viser filtrene øverst, for eksempel **Skabelon: Kæledyr** og **Version: v2**. Fjern et ved at vælge det, eller vælg **Ryd filtre**.

En skabelon, ingen følger, har stadig sin række med **0**, så du kan se, at den er til rådighed.

### Felternes udfyldelse

Vælg en skabelon og, hvis du vil, en af dens versioner. Monica viser alle felter i den skabelon, grupperet efter afsnit, med hvor mange poster der udfylder dem, for eksempel **Mikrochipnummer: 5 af 11 · 45 %**.

- Det andet tal tæller de poster, der tilbydes feltet. Et felt, der er tilføjet i version 3, tilbydes kun til de poster, der er på version 3, og Monica skriver **Tilgængelig fra v3** under det.
- En post tæller én gang pr. felt, også når den har flere værdier i det.
- En værdi, der er lagt til side af et tidligere skift af skabelon, tæller ikke med.
- Vælg **Laveste udfyldelse først** for at se de felter, folk forsømmer, øverst, eller **Rækkefølge i formularen** for at læse dem, som formularen viser dem.

Når ingen følger den skabelon, du valgte, skriver Monica **Ingen poster bruger denne skabelon endnu.**

## Flyt mange poster over på en anden skabelon

Hvordan du skifter skabelon for én person, er forklaret i @doc(contacts.change-template). Når mange poster skal have samme ændring, gør du det i stedet fra statistikken.

::::steps
:::step title="Vælg den skabelon, der skal forlades"
På rækken under **Skabeloner** for den skabelon, dine poster forlader, for eksempel **Hest**, åbner du menuen og vælger **Skift skabelon…**. Menuen tilbyder det kun, når rækken har poster, og en anden skabelon kan overtage dem.
:::

:::step title="Kontrollér, hvilke poster der flyttes"
Monica viser puljen, for eksempel **Hest · 4 Dyr · Familieboks**. Den tager alle poster med den skabelon i denne boks, der ikke er arkiveret. For kun at tage de poster, der er på én version, vælger du den version over antallet. Vælg **Vis disse 4 Dyr** for at se dem i listen.
:::

:::step title="Vælg, hvor de skal hen"
Under **Flyt til** vælger du den skabelon, posterne skal følge. Alle andre skabeloner, der er slået til og har en udgivet version, tilbydes. Posterne går til den version, den udgiver nu. Vælg derefter **Vis ændringer på forhånd**.
:::

:::step title="Læs forhåndsvisningen"
Monica regner ud, hvad flytningen ville gøre, uden at ændre noget endnu, som beskrevet nedenfor. Vælg **Tilbage** for at ændre dit valg.
:::

:::step title="Bekræft"
Vælg **Flyt 4 Dyr**. Tallet er det antal poster, forhåndsvisningen siger kan flyttes.
:::
::::

Monica viser derefter resultatet. En stor pulje tager et øjeblik: siden viser, hvor langt den er nået, og opdaterer sig selv. Du kan forlade den og vende tilbage.

### Opdatér poster til den nyeste version af deres skabelon

Når nogle poster med en skabelon er på en ældre version, tilbyder dens række **Opdater til v3…** med navnet på den version, skabelonen udgiver nu. Det er de samme tre trin, med destinationen allerede sat og kun de poster, der er på ældre versioner, taget med. Selv en boks med kun én skabelon kan bruge det.

### Hvad forhåndsvisningen fortæller dig

Forhåndsvisningen navngiver flytningen, for eksempel **Hest → Kæledyr v3**, siger, hvor mange poster der kan flyttes, og tæller:

- **Poster klar til at blive flyttet**,
- **Poster uden feltværdier lagt til side eller genoprettet**: deres side skifter simpelthen form,
- **Poster med feltværdier lagt til side**: nogle af deres værdier har intet tilsvarende felt på den nye skabelon,
- **Poster med genoprettede feltværdier**: værdier, der blev lagt til side af et tidligere skift, kommer tilbage, fordi den nye skabelon igen har et felt til dem,
- **Påmindelser sat på pause** og **Påmindelser genoptaget**.

Vælg **Oplysninger pr. felt** for at se hvert berørt felt og hvor mange poster det vedrører, for eksempel **Staldnavn · 2 Dyr**.

**Lagt til side** betyder, at Monica beholder værdien, men ikke længere viser den, fordi siden ikke længere spørger om den. Intet slettes. En værdi, der er lagt til side, kommer tilbage af sig selv, så snart posten igen følger en skabelon med et tilsvarende felt. For en person kan du læse disse værdier under **Ubrugte svar**, som @doc(contacts.change-template) forklarer.

Hvis et andet skift af skabelon allerede er i gang med at flytte nogle af posterne, viser forhåndsvisningen dem og siger, hvor mange der er tilbage i denne pulje. Disse poster udelades.

### Hvad der sker under flytningen

Hver post flyttes præcis, som en enkelt kontakt flyttes: Monica gemmer først dens nuværende tilstand i dens versionshistorik, flytter derefter hver værdi til det tilsvarende felt, lægger det til side, som ikke har nogen plads, og sætter påmindelserne på det, den lagde til side, på pause. Du kan føre enhver post tilbage fra dens versionshistorik.

En post, der er ændret efter forhåndsvisningen, for eksempel fordi nogen flyttede den manuelt, springes over i stedet for at blive flyttet til noget, ingen har set på forhånd. Det samme gælder en post, der i mellemtiden er arkiveret eller slettet. De andre flyttes stadig.

### Resultatet

Resultatet siger, hvor mange poster der blev flyttet, sprunget over eller mislykkedes, for eksempel **3 Dyr flyttet · 1 sprunget over**, og giver årsagen for hver post, der ikke blev flyttet, for eksempel **Dette Dyrs skabelon blev ændret efter forhåndsvisningen.** Statistikken tæller kun de poster, der faktisk blev flyttet.

Vælg **Vis berørte Dyr** for at åbne listen, der kun viser de poster, denne ændring flyttede, eller **Tilbage til statistik**. Filteret vises over listen, og du kan fjerne det som ethvert andet.

## Hvad du ikke kan

- Flytte poster fra en boks til en anden eller gøre en person til et dyr. Et skift af skabelon lader posten blive, hvor den er, og være den slags, den er.
- Vælge poster én for én. En pulje er en skabelon, eller én version af den, i én boks. En slags post kan rumme tusindvis af poster, og at vælge blandt dem er, hvad den filtrerede liste er til.
- Flytte poster over på en ældre version af en anden skabelon. En pulje går altid til den version, skabelonen udgiver nu.
