---
id: reference.field-types
title: Fälttyper
description: Se varje sorts fält som en mall kan innehålla, från kort text till e-postadresser och telefonnummer, och vad var och en lagrar.
slug: falttyper
section: referens
last_updated: 2026-12-05
---

# Fälttyper

Varje sorts fält du kan lägga till i en mall, under det namn byggaren visar. @doc(templates.change) förklarar hur du lägger till ett.

## Fält som rymmer ett svar

| Typ | Vad den rymmer | Anmärkningar |
| --- | --- | --- |
| **Kort text** | En rad text, upp till en längd du anger | |
| **Lång text** | Flera rader, för allt som behöver ett stycke | |
| **Tal** | Ett tal, med eget minimum, maximum och decimaler | |
| **Längd** | En tidsrymd, skriven i minuter och visad i veckor, dagar, timmar och minuter | Från en minut till ett år. Något som återkommer, till exempel ett besök var tredje månad, är en påminnelse |
| **Ja eller nej** | En enda kryssruta | |
| **Webbadress** | En webbadress | Kontrolleras innan den sparas |
| **E-post** | En e-postadress, och vad den är till för, till exempel **Hem** eller **Jobb** | Kontrolleras innan den sparas. Kan identifiera någon, för att upptäcka dubbletter |
| **Telefon** | Ett telefonnummer, lagrat som det skrevs, och vad det är till för | Kan identifiera någon, för att upptäcka dubbletter |
| **Adress** | Gata, ort, postnummer och land i ett block, och vad det är till för | |
| **Rullgardinsmeny** | Ett alternativ från en värdelista, i en stängd meny | Kräver en värdelista |
| **Alternativknappar** | Ett alternativ från en värdelista, alla synliga på en gång | Kräver en värdelista. Bäst under fem alternativ |
| **Flerval** | Flera alternativ från samma värdelista | Kräver en värdelista |
| **Datum** | En exakt dag | Kan styra en påminnelse |
| **Återkommande datum** | En dag som återkommer varje år, till exempel en födelsedag | Året kan vara okänt. Kan styra en påminnelse |
| **Postrelation** | En pekare till en annan post, till exempel ett husdjurs vårdare | Du väljer vilken sorts post den får peka på |
| **Fil** | Valfri uppladdning, begränsad till de filtyper du tar emot | Räknas mot lagringsutrymmet |
| **Bild** | En uppladdning som visas som en bild på posten. Den sparas som den laddades upp, om inte den som driver din Monica har angett en storlek: ett JPEG-, PNG- eller WebP-foto som är större skalas då ned till den och sparas som WebP, utan EXIF-data | Räknas mot lagringsutrymmet |
| **Profilfoto** | Det enda fotot som visas överst på posten | Räknas mot lagringsutrymmet |

## Fält som grupperar eller lägger ut

| Typ | Vad den gör |
| --- | --- |
| **Upprepning** | En grupp fält som fylls i om och om igen, till exempel flera e-postadresser eller flera vårdare. En upprepning kan inte ligga inuti en annan upprepning |
| **Rubrik** | En titel inuti ett avsnitt |
| **Avdelare** | En linje mellan två grupper av fält |
| **Hjälptext** | En anteckning till den som fyller i avsnittet |

## Alternativ som varje fält har

- **Obligatoriskt**: avsnittet kan inte sparas utan det.
- **Känsligt**: dolt på skärmen tills det visas, och utelämnat från delningslänkar om det inte tas med. Se @doc(concepts.privacy).
- **Framhävd**: visas i postens sidhuvud, liksom i sitt avsnitt.
- **Hjälptext** och **Platshållare**: vägledning som visas för den som fyller i det.

Ett fälts typ är låst när det har lagts till. För att ändra den, ta bort fältet och lägg till ett annat.

## Inte tillgängliga ännu

Byggaren listar också typer märkta **Senare**, som ännu inte kan väljas: **Fria etiketter**, **Preciserad relation**, **Pengar**, **Fullständigt namn**, **Omdöme**, **Formaterad text**, **Färg**, **Geografisk plats** och **Beräknat värde**.
