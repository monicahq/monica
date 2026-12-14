---
id: customise.possession-locations
title: Registrer, hvor en ejendel opbevares
description: Registrer, hvor en ejendel opbevares nu, flyt den et andet sted hen, og hold styr på alle de steder, den har været.
slug: registrer-hvor-en-ejendel-opbevares
section: skabeloner-og-tilpasning
last_updated: 2026-11-20
---

# Registrer, hvor en ejendel opbevares

Ting flytter sig. Et ur er en uge hos juvelereren, et maleri flytter fra gangen ind i arbejdsværelset, en kasse med breve kommer på lager, mens du er væk. Afsnittet **Placeringer** for en af dine @doc(customise.possessions, "ejendele") svarer på to spørgsmål: hvor er den nu, og hvor har den været?

Chandler og Joeys bordfodboldbord stod i deres stue fra 1996, kom i lagerrummet i 2004, da de flyttede ud, og kom tilbage til Joeys nye sted i 2005. Det er tre ophold: ét i stuen, ét i lagerrummet og ét hos Joey, hvor bordet er nu.

Åbn en ejendel, og vælg **Placeringer** i listen over dens afsnit. Tallet ved siden af viser, hvor mange ophold den har.

## Ophold og placeringer

Et ophold er ét sted og de dage, ejendelen tilbragte der. Stedet er en af dine @doc(customise.locations, "placeringer"), som sættes op én gang i indstillingerne og deles af alle ejendele. **Administrer placeringer** øverst i afsnittet åbner dem.

Opholdet uden en dag, hvor den forlod stedet, er det åbne ophold: der, hvor ejendelen er nu. En ejendel har højst ét. Det er også den placering, der vises i **Alle ejendele** og på ejendelens side, så de to aldrig er uenige.

## Læs, hvor den er, og hvor den har været

Når ejendelen har et åbent ophold, viser **Opbevares nu i** placeringen sammen med stederne omkring den, for eksempel `Central Perk › Bagrum`, og adressen på det nærmeste sted, der har en. Under den giver **Siden** den dag, den ankom, **Tid der** hvor længe den har været der, og **Hvorfor den er der** den årsag, du gav.

Når intet ophold er åbent, siger afsnittet, at ejendelen ikke opbevares nogen steder lige nu.

**Alle ophold** følger, de nyeste først, med hvor mange ophold der er, og på hvor mange placeringer. Hvert ophold giver sin placering, sin periode, hvor længe det varede, sin årsag og sin note. Det åbne står som **Her nu**. Når intet blev registreret mellem to ophold, siger en linje imellem dem, hvor længe.

## Flyt den et andet sted hen

Når du flytter en ejendel, lukkes det ophold, hvor den er nu, og det næste åbnes, samme dag.

::::steps
:::step title="Åbn formularen"
Vælg **Flyt et andet sted hen** i **Placeringer**.

::screenshot{label="Siden Placeringer for forlovelsesringen med knappen Flyt et andet sted hen og dens ophold i soveværelset i Mit hus" src="1-possessions.locationStays.index.webp"}
:::

:::step title="Vælg, hvor den skal hen"
Vælg en placering under **Flyt til**. Hver vises sammen med de steder, den ligger inden i, så to hylder med samme navn kan kendes fra hinanden.
:::

:::step title="Angiv hvornår og hvorfor"
**Flyttet** starter på i dag. Ændr den, hvis flytningen skete tidligere. Tilføj en **Årsag** og en **Note**, hvis de er værd at huske. En linje under formularen siger, hvilket ophold der lukkes, og hvilket der åbnes.
:::

:::step title="Gem flytningen"
Vælg **Flyt den**.
:::
::::

En flytning afvises, når ejendelen allerede er på den placering, og når dens dag ligger før den dag, det åbne ophold begyndte. I det andet tilfælde skal du i stedet rette det åbne ophold.

Når du vælger en placering, mens du @doc(customise.possessions, "tilføjer en ejendel"), åbnes dens første ophold på den dag, du tilføjer den. At ændre placeringen i ejendelens redigeringsformular er en flytning med den dags dato, og at fjerne den lukker det åbne ophold den dag.

## Ret et ophold

Hukommelsen har ikke altid ret. Vælg **Ret** på et ophold for at ændre dets placering, den dag, den ankom, den dag, den forlod stedet, dets årsag eller dets note. Lad **Ankom** stå tom, når du ikke kender dagen.

At rette et ophold ændrer kun det ophold. Opholdene før og efter beholder deres datoer, så ret dem også, hvis de er ændret. Et tidligere ophold har altid en dag, hvor den forlod stedet. Det åbne har ingen: flyt ejendelen for at lukke det.

## Slet et ophold

Vælg **Slet** på et ophold, der er registreret ved en fejl. Dets periode vises så som ikke registreret, og selve placeringen bliver i dine placeringer. Hvis du sletter det åbne ophold, har ejendelen ingen nuværende placering, før du flytter den.

:::warning
Sletning af et ophold kan ikke fortrydes.
:::

Vælg **Slet** igen for at bekræfte, eller **Behold den** for at lade den være, som den var. Når du sletter en ejendel, slettes dens ophold med den.

## En placering med en historie kan ikke slettes

En placering, som et ophold henviser til, den nuværende eller en tidligere, kan ikke slettes fra dine placeringer, så dine ejendeles historie aldrig går tabt ved et uheld. Indstillingerne siger, hvor mange ophold der er. Ret eller slet først de ophold.

## Fra API’et eller en assistent

Ophold kan også vises i en liste, flyttes, rettes og slettes gennem [API-referencen](/docs/api) og af en assistent, der er tilsluttet, som [MCP-vejledningen](/docs/mcp) forklarer.
