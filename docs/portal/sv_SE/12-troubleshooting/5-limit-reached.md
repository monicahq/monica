---
id: troubleshoot.limit-reached
title: Jag nådde en gräns
description: Hitta gränsen Monica nämner när den vägrar lägga till ett valv, en kontakt eller en fil, och se vad du kan göra åt den.
slug: jag-nadde-en-grans
section: felsokning
last_updated: 2026-09-29
---

# Jag nådde en gräns

Monica vägrar lägga till något och nämner en gräns. De flesta gränser hör till gratisplanen på monicahq.com. En instans som någon driver på sin egen server har inga av dem, förutom storleken på en fil och takten på anrop. @doc(reference.limits) listar varje siffra.

Ingenting som redan finns i ditt konto tas bort när du når en gräns. Monica vägrar bara nästa tillägg.

## Gratisplanen rymmer 1 valv

Du försökte skapa ett andra valv. Gratisplanen på monicahq.com rymmer ett. Skaffa full åtkomst från **Betalning** i dina inställningar, eller behåll alla i valvet du har. @doc(vaults.introduction) förklarar när ett andra valv hjälper.

## Gratisplanen rymmer 30 kontakter i alla valv tillsammans

Du försökte lägga till en kontakt utöver gratisplanen. Partiella kontakter och kontakten som står för dig räknas inte. Du kan:

- skaffa full åtkomst från **Betalning** i dina inställningar;
- lägga till någon som en @doc(contacts.add, "partiell kontakt") i stället, när ett namn är allt du behöver;
- slå samman personer som är registrerade två gånger, som @doc(duplicates.merge) visar.

## Den här filen skulle ta kontot förbi det lagringsutrymme det får ha.

Foton och filer räknas mot ditt kontos lagringsutrymme: 100 MB på gratisplanen, och mer med full åtkomst. Ta bort foton eller filer du inte längre behöver, eller skaffa full åtkomst.

## En fil är för stor

En enskild fil kan vara upp till 10 MB som standard, och ett foto av en person upp till 5 MB. Gör filen mindre innan du laddar upp den.

## För många anrop

Ett skript, en telefon eller en assistent skickade fler än 60 anrop på en minut å dina vägnar. API:et och telefonsynkroniseringen delar den här kvoten. Vänta en minut och sänk sedan takten i skriptet. [API-referensen](/docs/api) förklarar hur du håller takten.

## När siffrorna är andra

Den som driver din Monica kan sätta andra gränser. När de gör det anger meddelandet du ser siffran som gäller dig.
