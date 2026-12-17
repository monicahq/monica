---
id: customise.value-lists
title: Endre valgene en liste tilbyr
description: Legg til, gi nytt navn til eller trekk tilbake valgene et felt tilbyr, for eksempel kontaktkategorier og telefonetiketter.
slug: verdilister
section: maler-og-tilpasning
last_updated: 2026-12-14
---

# Endre valgene en liste tilbyr

En verdiliste rommer valgene et felt tilbyr. **Kategori** for en kontakt velger fra **Kontaktkategorier**, etiketten til et telefonnummer fra **Telefonetiketter**, og så videre. Gi verdiene nytt navn med ordene du faktisk bruker, legg til dine egne, og sett dem i den rekkefølgen du vil se dem.

Åpne innstillingene dine, og velg **Verdilister** under **Kontakter og typer**.

::screenshot{label="Skjermen Verdilister, med de medfølgende listene som Kjønn, Kontaktkategorier og Telefonetiketter, hver med sine verdier" src="1-settings.valueLists.index.webp"}

## Legg til en verdi

La oss si at du vil ha en kategori for folk du kjenner fra Central Perk. I **Kontaktkategorier** velger du **Legg til en verdi**, skriver `Faste gjester på Central Perk` i **Navnet på verdien**, og velger **Legg til**. Monica sier **Verdien er lagt til**, på slutten av listen. Dra den dit du vil ha den: verdiene tilbys i den rekkefølgen du setter dem i.

## Gi en verdi nytt navn

Velg **Endre** på verdien, og skriv det nye navnet. Alt som tilbyr den, og hver kontakt som allerede har den, viser det nye navnet med en gang.

## Velg favorittlandene dine

Landet i en adresse velges fra en liste over alle land i verden, hver med navn på ditt språk. Listen din **Land** avgjør hvilke som kommer først: dette er favorittene dine, så landene du bruker mest, alltid er ett tastetrykk unna. Å skrive i boksen snevrer inn listen, så `jap` finner Japan enten det er en favoritt eller ikke.

For å legge til en favoritt velger du **Legg til en verdi** i **Land**, velger landet i **Land**, og velger **Legg til**. Det får navn på språket til den som leser, så Monica viser Litauen for deg og Lituanie for noen som leser på fransk. Et land som allerede står i listen, kan ikke legges til to ganger.

Monica bruker også landet til å sette opp adressen slik landet skriver den: postnummeret før byen i Frankrike, byen, delstaten og postnummeret på én linje i USA.

For et sted som ikke er et land, for eksempel en region du vil behandle som et, skriver du navnet i **Land** og velger **Legg til** etterfulgt av det navnet, på slutten av listen. Det vises akkurat slik du skrev det, og en adresse der beholder delene i den rekkefølgen du skrev dem. Landet i en adresse fungerer på samme måte: et navn som ikke svarer til noe land, kan likevel registreres, slik det er skrevet.

:::note
En adresse som ble lagret før du kunne velge blant alle land, beholder landet den har, vist slik det ble skrevet, til du velger et annet.
:::

## Velg valutaene du regner i

Hvert beløp du registrerer på en @doc(customise.possessions, "eiendel"), fra den oppgitte verdien til et lånedepositum, regnes i en valuta. Listen din **Valutaer** avgjør hvilke du får tilbud om, i den rekkefølgen, så valutaene du bruker hver dag, står øverst og de du aldri bruker, holder seg unna.

La oss si at Ross kjøpte en maske i rupiah på en utgraving i Indonesia. I **Valutaer** velger du **Legg til en verdi**, begynner å skrive `rupiah` i **Valuta**, velger **Indonesisk rupiah**, og velger **Legg til**. Fra da av kan hvert beløp på en eiendel regnes i den. Enhver valuta som er i bruk i dag, kan legges til, og hver bare én gang.

En valuta velges i stedet for å skrives, fordi Monica må vite hvilken valuta en verdi står for: den navngir den på språket til den som leser, og skriver beløp slik den valutaen skrives. En verdi du skrev som et navn før du kunne velge en valuta, sier fra om det når du endrer den, og spør hvilken valuta den står for. Til du velger en, kan eiendeler ikke regnes i den.

Å velge **Slutt å tilby** på en valuta holder den utenfor nye beløp. Hvert beløp som allerede er regnet i den, beholder den, og å endre den posten tilbyr den fortsatt.

:::note
Beløp blir aldri omregnet. Et hvelv med euro og dollar viser én sum i hver.
:::

## Trekk tilbake en verdi

Hva du kan gjøre, avhenger av om noe bruker verdien. Hver verdi sier **ikke brukt ennå**, **brukt én gang**, eller hvor mange ganger den er brukt.

- **En verdi ingenting bruker**, kan slettes. Velg **Slett**, og så **Slett verdien**.
- **En verdi i bruk** kan ikke slettes, så ingenting som allerede er skrevet, mister svaret sitt. Velg **Slutt å tilby** i stedet. Den tilbys ikke lenger i nye svar, og hver kontakt som allerede har den, beholder den. **Tilby igjen** setter den tilbake der den var.

## Dine egne lister

Velg **Legg til en liste** for å lage en egen liste, for eksempel hvordan du møtte noen. Et felt i en mal kan da hente valgene sine fra den, slik @doc(templates.change) viser.

En liste du har laget, kan gis nytt navn eller slettes, og sletter du den, slettes verdiene med. Før du sletter en, sjekk at ingen felt i malene dine henter fra den: Monica sjekker ikke dette for deg. Listene som fulgte med kontoen din, kan ikke slettes, fordi Monica selv leser fra dem.

## Neste steg

- @doc(templates.change, "Legg til et felt") som henter fra listen din.
