---
id: customise.profile-types
title: Skapa en sorts profil
description: Skapa en sorts profil för saker som inte är människor, till exempel växter eller företag, vid sidan av de inbyggda Djuren.
slug: profiltyper
section: mallar-och-anpassning
last_updated: 2026-12-20
---

# Skapa en sorts profil

En profil är en post över något som inte är en person. Monica ger dig en sort från början, **Djur**, och du kan skapa andra, till exempel **Växter** eller **Företag**. @doc(profiles.add) förklarar profiler, och @doc(concepts.model) hur de passar ihop med kontakter.

Öppna dina inställningar och välj **Kontakter med mera** under **Kontakter och typer**. **Kontakter** står först, markerad **Inbyggd**: det är den sort som varje valv har, och den kan inte raderas.

## Skapa en sorts profil

::::steps
:::step title="Öppna formuläret"
Välj **Skapa en profiltyp**.
:::

:::step title="Ge den ett namn"
Skriv `Växt` i **Namn, singular** och `Växter` i **Namn, plural**. **Slugg** görs av namnet om du lämnar den tom.

::screenshot{label="Formuläret Skapa en sorts post, med namnen i singular och plural, sluggen, väljarna för ikon och färg och kryssrutan för tillgänglighet" src="1-settings.entityTypes.new.webp"}
:::

:::step title="Välj hur den ser ut"
Välj en **Ikon** och en **Färg**. De markerar den här sortens profil i valvets sidofält.
:::

:::step title="Skapa den"
Låt **Nya poster av den här typen kan skapas** vara på och välj **Skapa typ**.
:::
::::

Monica säger **Typen är skapad.**

:::note
En ny sorts profil visas i sidofältet i varje valv så snart en av dess mallar är publicerad. Fram till dess finns inget som en ny profil kan utgå från, så sorten förblir osynlig.
:::

När en profil är sparad visas den i sin lista och öppnas på en egen sida, där du kan läsa och rätta den. @doc(profiles.add) visar hur.

## Ändra ordning, stäng av eller radera

- **Ändra ordning.** Dra en rad för att ändra i vilken ordning sorterna visas i valvets sidofält.
- **Stäng av.** Stäng av **Nya poster av den här typen kan skapas** på sorten. Ingen kan lägga till nya, och de befintliga profilerna blir kvar.
- **Radera.** Välj **Radera den här typen** och sedan **Radera typen**. Det fungerar bara så länge ingen profil av den sorten finns. Annars säger Monica **Typen innehåller fortfarande poster och blir kvar.** och föreslår att du stänger av den i stället.

## Nästa steg

- @doc(profiles.add, "Spara en post om ett husdjur").
