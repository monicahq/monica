---
id: customise.possession-valuations
title: Registrer hva en eiendel er verdt
description: Registrer anslag på hva en eiendel er verdt, hvert med sin dato, og se hvordan verdien har utviklet seg gjennom årene.
slug: registrer-hva-en-eiendel-er-verdt
section: maler-og-tilpasning
last_updated: 2026-11-20
---

# Registrer hva en eiendel er verdt

En verdivurdering sier hva en av @doc(customise.possessions, "eiendelene") dine var verdt en gitt dag, og hvor tallet kommer fra: ditt eget anslag, en takst, en forsikringserklæring, et auksjonsresultat, en sammenlignbar annonse eller et bud du fikk. Den siste verdivurderingen etter dato er det eiendelen er verdt nå.

Monica Geller anslo bestemorens ring til 1 500 dollar i 2019, ut fra annonser for lignende ringer. I mars 2026 taksterte en gullsmed den til 2 100 dollar. Hun registrerer begge, og taksten blir ringens nåværende verdi.

Åpne en eiendel og velg **Verdivurderinger** i listen over delene. Tallet ved siden av sier hvor mange verdivurderinger den har.

## Hvorfor verdivurderinger aldri endres

Hver verdivurdering beholdes nøyaktig slik du registrerte den, så listen viser hvordan verdien har utviklet seg gjennom årene. For å rette et tall registrerer du en ny verdivurdering i stedet for å endre den gamle. En verdivurdering datert før den nåværende havner i historikken, og den nåværende verdien blir stående.

Bruk en verdivurdering hver gang noen setter et tall på eiendelen. **Oppgitt verdi**, som du gir når du legger til en eiendel, er hva det ville koste å erstatte den. Så snart eiendelen har en verdivurdering, tar den plassen overalt der en nåværende verdi vises.

## Les hva den er verdt

Øverst i delen leses verdien tilbake:

- **Nåværende verdi**: beløpet i den siste verdivurderingen, med type og dato.
- **Endring fra forrige**: hvor mye den gikk opp eller ned siden verdivurderingen før.
- **Forsikret for**: hva den aktive @doc(customise.possession-insurance, "forsikringsoppføringen") dekker. Når det er mindre enn den nåværende verdien, sier den hvor mye.

To beløp sammenlignes bare når de er i samme valuta. Ingenting regnes noen gang om.

**Oversikt** for eiendelen viser den samme nåværende verdien, hvor den kommer fra og hvordan den har endret seg, med en lenke for å registrere en ny. Delen **Forsikring** sammenligner også forsikringssummen med den.

## Registrer en verdivurdering

::::steps
:::step title="Åpne skjemaet"
I **Verdivurderinger** velger du **Registrer en verdivurdering**. Du kan også velge **Registrer en verdivurdering** i menyen ved siden av **Endre**, øverst på eiendelen.

::screenshot{label="Siden Verdivurderinger for forlovelsesringen, med knappen Registrer en verdivurdering og historikken med tre verdivurderinger" src="1-possessions.valuations.index.webp"}
:::

:::step title="Si hvor tallet kommer fra"
Velg en **Type**, den **Dato** tallet gjelder for, og en **Sikkerhet** hvis du vet hvor sikkert det er: sikkert, sannsynlig eller usikkert.
:::

:::step title="Skriv inn beløpet"
Fyll ut **Beløp** og **Valuta**. En linje under sier hva verdivurderingen endrer: om den blir den nåværende verdien, og med hvor mye den endrer den.
:::

:::step title="Lagre den"
Legg til hvem som oppga tallet, hvordan, et referansenummer, en lenke der det kan kontrolleres, et notat, eller et sertifikat eller en annonse hvis du vil, og velg deretter **Legg til verdivurdering**.
:::
::::

Typen, datoen, beløpet og valutaen er påkrevd.

## Les historikken

Verdivurderingene listes med den nyeste først, og den som gir den nåværende verdien, er merket **Nåværende verdi**. Hver gir typen, datoen, hvem som oppga den, beløpet og hvordan det endret seg fra den før, deretter sikkerheten, metoden, referansen, kildelenken, notatet og dokumentene som er lagt ved.

## Slett en

Slett en verdivurdering bare når den ble registrert ved en feil, for eksempel én som er skrevet inn to ganger. Velg **Slett**, så sier advarselen hva den nåværende verdien blir når den er borte.

:::warning
Å slette en verdivurdering kan ikke angres, og dokumentene som er lagt ved den, forsvinner sammen med den.
:::

Velg **Slett** igjen for å bekrefte, eller **Behold den** for å la den stå som den var. Når du sletter en eiendel, slettes verdivurderingene sammen med den.

## Fra API-et eller en assistent

Verdivurderinger kan også listes, registreres og slettes gjennom [API-referansen](/docs/api) og av en assistent som er koblet til slik [MCP-veiledningen](/docs/mcp) forklarer.
