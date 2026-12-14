---
id: customise.possession-valuations
title: Registrer, hvad en ejendel er værd
description: Registrer skøn over, hvad en ejendel er værd, hver med sin dato, og læs, hvordan dens værdi har ændret sig gennem årene.
slug: registrer-hvad-en-ejendel-er-vaerd
section: skabeloner-og-tilpasning
last_updated: 2026-11-20
---

# Registrer, hvad en ejendel er værd

En vurdering siger, hvad en af dine @doc(customise.possessions, "ejendele") var værd på en given dag, og hvor tallet kommer fra: dit eget skøn, en taksation, en forsikringserklæring, et auktionsresultat, en tilsvarende annonce eller et tilbud, du fik. Den seneste vurdering efter dato er det, ejendelen er værd nu.

Monica Geller vurderede i 2019 sin bedstemors ring til 1.500 $ ud fra annoncer for lignende ringe. I marts 2026 takserede en juveler den til 2.100 $. Hun registrerer begge, og taksationen bliver ringens nuværende værdi.

Åbn en ejendel, og vælg **Vurderinger** i listen over dens afsnit. Tallet ved siden af viser, hvor mange vurderinger den indeholder.

## Hvorfor vurderinger aldrig redigeres

Hver vurdering gemmes præcis, som du registrerede den, så listen viser, hvordan værdien har ændret sig gennem årene. For at rette et tal registrerer du en ny vurdering i stedet for at ændre den gamle. En vurdering med en dato før den nuværende kommer med i historien, og den nuværende værdi bliver, hvor den er.

Brug en vurdering, hver gang nogen sætter et tal på ejendelen. Det, du skriver i **Angivet værdi**, når du tilføjer en ejendel, er det, det ville koste at erstatte den. Når ejendelen har en vurdering, træder vurderingen i dens sted overalt, hvor en nuværende værdi vises.

## Læs, hvad den er værd

Øverst i afsnittet læses værdien tilbage:

- **Nuværende værdi**: beløbet i den seneste vurdering med dens type og dato.
- **Ændring fra den forrige**: hvor meget den er gået op eller ned siden vurderingen før den.
- **Forsikret for**: hvad dens aktive @doc(customise.possession-insurance, "forsikringspost") dækker. Når det er mindre end den nuværende værdi, siger den, hvor meget.

To beløb sammenlignes kun, når de er i samme valuta. Der bliver aldrig omregnet.

Ejendelens **Overblik** viser den samme nuværende værdi, hvor den kommer fra, og hvordan den har ændret sig, med et link til at registrere en ny. Afsnittet **Forsikring** sammenligner også forsikringssummen med den.

## Registrer en vurdering

::::steps
:::step title="Åbn formularen"
Vælg **Registrer en vurdering** i **Vurderinger**. Du kan også vælge **Registrer en vurdering** i menuen ved siden af **Redigér** øverst på ejendelen.

::screenshot{label="Siden Vurderinger for forlovelsesringen med knappen Registrer en vurdering og dens historie med tre vurderinger" src="1-possessions.valuations.index.webp"}
:::

:::step title="Angiv, hvor tallet kommer fra"
Vælg en **Type**, den **Dato**, tallet gælder for, og en **Sikkerhed**, hvis du ved, hvor sikkert det er: sikkert, sandsynligt eller usikkert.
:::

:::step title="Indtast beløbet"
Udfyld **Beløb** og dets **Valuta**. En linje under dem siger, hvad vurderingen ændrer: om den bliver den nuværende værdi, og med hvor meget den flytter den.
:::

:::step title="Gem den"
Tilføj, hvis du vil, hvem der gav tallet, hvordan, et referencenummer, et link, hvor det kan kontrolleres, en note eller et certifikat eller en annonce, og vælg derefter **Tilføj vurdering**.
:::
::::

Typen, datoen, beløbet og dets valuta er påkrævet.

## Læs historien

Vurderinger vises med den nyeste først, og den, der giver den nuværende værdi, er markeret **Nuværende værdi**. Hver giver sin type, sin dato, hvem der gav den, sit beløb og hvordan det ændrede sig fra den før, derefter sin sikkerhed, sin metode, sin reference, sit kildelink, sin note og de dokumenter, der er vedhæftet den.

## Slet en

Slet kun en vurdering, når den er registreret ved en fejl, for eksempel en, der er indtastet to gange. Vælg **Slet**, og advarslen siger, hvad den nuværende værdi bliver, når den er væk.

:::warning
Sletning af en vurdering kan ikke fortrydes, og de dokumenter, der er vedhæftet den, forsvinder med den.
:::

Vælg **Slet** igen for at bekræfte, eller **Behold den** for at lade den være, som den var. Når du sletter en ejendel, slettes dens vurderinger med den.

## Fra API’et eller en assistent

Vurderinger kan også vises i en liste, registreres og slettes gennem [API-referencen](/docs/api) og af en assistent, der er tilsluttet, som [MCP-vejledningen](/docs/mcp) forklarer.
