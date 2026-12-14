---
id: admin.moderation
title: Granska inskickade bidrag till marknadsplatsen
description: Läs vad någon skickade till marknadsplatsen, släpp in det i katalogen eller neka det med en anledning, och vet vad upphovspersonen får veta.
slug: granska-bidrag-till-marknadsplatsen
section: kora-din-egen-instans
last_updated: 2026-12-05
---

# Granska inskickade bidrag till marknadsplatsen

Ingenting når marknadsplatsen på din instans innan en administratör har läst det. Den här sidan visar var bidragen väntar, hur du godtar eller nekar ett och vad upphovspersonen får.

*För administratörer av en instans.*

@doc(marketplace.overview, "Marknadsplatsen") är den offentliga katalogen över mallar och avsnitt som människor har byggt och erbjuder alla andra på instansen.

## Kön är tom tills vidare

Människor kan inte skicka in något än. Skärmen där någon delar en mall säger **Att skriva en annons är inte öppet än**, och ingen inställning på instansen öppnar det tidigare. Tills publiceringen är byggd visar **Granskning av marknadsplats** **Ingenting väntar**, och allt nedan beskriver vad du kommer att göra när bidragen börjar komma.

Själva katalogen hålls tillbaka av flaggan `marketplace`. @doc(admin.flags) förklarar hur en flagga slås på.

## Var bidragen väntar

Välj **Granskning av marknadsplats** i administratörsytan, under **Att hantera**. **Översikt** anger också hur många bidrag som väntar, med en länk som heter **Öppna granskning**.

Listan innehåller varje version som väntar på ett beslut, den äldsta först. Varje upphovsperson skickar en version av en annons, så en annons som redan finns i katalogen kommer tillbaka hit varje gång dess upphovsperson skickar en ny version. En rad anger annonsens namn, dess upphovsperson, dess kategori, versionsnumret, dagen då den skickades och hur länge den har väntat.

## Läs ett bidrag

::::steps
:::step title="Öppna bidraget"
Välj **Läs den** på dess rad. Överst på skärmen upprepas upphovspersonen, kategorin, versionen och dagen då den skickades in.
:::

:::step title="Läs vad upphovspersonen säger"
**Vad upphovspersonen säger** innehåller **Sammanfattning** och **Beskrivning** som människor kommer att läsa i katalogen. När upphovspersonen förklarade en uppdatering visar **Vad som ändrats i den här versionen** den.
:::

:::step title="Läs vad människor kommer att installera"
**Vad folk kommer att installera** visar den struktur som den här versionen kopierar in i ett konto, precis som den skickades in. Den visas som strukturerad text (JSON), inte som en förhandsvisning av mallen. Kontrollera att den stämmer med beskrivningen och att inget fält innehåller något som inte bör vara offentligt.
:::

:::step title="Besluta"
**Ditt beslut** innehåller de två val som beskrivs nedan.
:::
::::

:::warning
Ett beslut är slutgiltigt. När en version har godkänts eller nekats säger skärmen bara vem som beslutade, och administratörsytan har inget sätt att ångra det.
:::

## Släpp in den i katalogen

Välj **Släpp in den i katalogen**. Monica bekräftar med **Den finns i katalogen.**

- Versionen blir den som människor installerar från katalogen, från och med det ögonblicket.
- Ingen som har en tidigare version flyttas. En kopia som någon redan har installerat förblir precis som den är.
- Upphovspersonen får ett e-postmeddelande med annonsens namn följt av **finns på marknadsplatsen** som rubrik. Det anger vilken version som godkändes och har en knapp, **Se den på marknadsplatsen**.

## Neka den

Skriv anledningen i **Varför den nekas** och välj sedan **Neka den här versionen**. Anledningen är obligatorisk, och upphovspersonen läser den ord för ord, så skriv vad de skulle behöva åtgärda.

Till exempel skickar Ross Geller in version 2 av en mall som heter Museikollegor, och ett fält ber om en hemadress som beskrivningen aldrig nämner. Du kan skriva: ”Fältet Hemadress nämns inte i beskrivningen. Ta bort det eller förklara vad det är till för och skicka sedan en ny version.”

- Versionen förblir utanför katalogen.
- När en tidigare version av samma annons redan finns i katalogen blir den tidigare versionen kvar där, och människor fortsätter att installera den.
- Upphovspersonen får ett e-postmeddelande som säger att versionen inte godkändes och visar din anledning. Det talar också om att inget som de byggt har rörts och att inget har tagits bort från deras konto.

Upphovspersonen svarar på ett nekande genom att skicka in en ny version, som kommer tillbaka till den här kön.

## Vad som sparas

Båda besluten skrivs i **Administratörslogg**, med ditt namn, versionsnumret och annonsens namn. Annonsen behåller också namnet på den administratör som beslutade, vilket är vad en annan administratör ser när de öppnar en version som redan är avgjord.

## Nästa steg

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
