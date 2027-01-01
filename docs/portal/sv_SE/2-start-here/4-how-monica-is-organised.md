---
id: concepts.model
title: Så är Monica organiserat
description: Förstå hur konton, valv, kontakter, profiler och mallar hänger ihop och vad som hör till vad i Monica.
slug: sa-ar-monica-organiserat
section: borja-har
last_updated: 2027-01-01
---

# Så är Monica organiserat

Var allt du registrerar finns, och vad som hör till vad.

Du behöver inte den här sidan för att använda Monica. Läs den när du vill veta varför saker är ordnade som de är, eller innan du skapar ett andra valv.

## Hela bilden

Allt du registrerar ligger i ett konto, så här:

- **Ditt konto**, som tillhör bara dig.
  - **Valv**, ett eller flera. Monica ger dig från början **Privat**.
    - **Kontakter**: de personer du registrerar, till exempel Rachel Green och Ross Geller.
    - **Profiler**: poster för sådant som inte är personer, till exempel ett husdjur.
    - **Ägodelar**: saker du äger, till exempel en cykel, med deras reparationshistorik.
    - **Kunskap**: mappar med anteckningar och listor. Se @doc(knowledge.introduction).
  - **Platser**: ställen du kan använda i flera valv, till exempel ditt garage.
  - **Mallar**, som ger varje kontakt och varje profil dess flikar, avsnitt och fält.

Två cyklar i olika valv kan till exempel dela samma garage. Varje cykels historik stannar i sitt eget valv.

## Ditt konto är bara ditt

Ett konto rymmer exakt en person. Det finns inga medlemmar, inga inbjudningar och inga roller: ingen annan loggar in på ditt konto, och ingen annan ser dina valv. Om någon annan vill använda Monica skapar den personen ett eget konto.

Monica är en förteckning över *din* bild av människorna omkring dig. Rachel Green finns i ditt konto för att du skrev ner henne. Hon får inget veta, och hon har ingen åtkomst till det du skrev.

Detsamma gäller den som driver den Monica du använder. En instans har en administratör, som sköter själva instansen: dess konton, dess lagring och dess inställningar. Administratörens skärmar visar aldrig vad som finns i dina valv.

## Valv är fack

Ett valv samlar personerna från en del av ditt liv. Du kanske har dina vänner och din familj i **Privat**, och de personer du möter genom jobbet i ett andra valv.

Ett valv är ett sätt att organisera, inte ett lås. Det håller ingen utanför, eftersom ingen annan finns i ditt konto från första början. Använd ett andra valv när du vill hålla två delar av ditt liv isär på skärmen: varje valv har sin egen lista över personer, sina egna påminnelser och sina egna inställningar.

Varje kontakt finns i exakt ett valv. Monica har ännu inget sätt att flytta en kontakt från ett valv till ett annat, så välj valv innan du lägger till någon.

## Kontakter och profiler

En **kontakt** är en person. Varje kontakt har en egen sida, och på den sidan hamnar allt du vet om personen: födelsedagen, e-postadressen, hur personen är länkad till andra och vad som har hänt.

En **profil** är en post för något som inte är en person, till exempel ett husdjur. Monica förbereder en sorts profil åt dig, **Djur**, och du kan skapa andra sorter, till exempel för företag eller platser du vill komma ihåg.

Skillnaden spelar roll för relationer. Ross kan vara Rachels **vän**, eftersom båda är personer. Relationer länkar bara ihop kontakter, så en profil visas aldrig på en kontakts flik **Relationer**.

## Mallar formar sidorna för kontakter och profiler

En mall avgör vad en sida innehåller: vilka flikar den har, vilka avsnitt varje flik visar och vilka fält varje avsnitt erbjuder. Varje nytt valv använder **Enkel kontakt** för personer och **Enkelt djur** för husdjur. Monica ger dig också **Det viktigaste**, **Vänner och familj**, **Professionellt nätverk** och **Fullständigt porträtt** för personer, och **Djur** för husdjur, som du kan välja i stället.

När du öppnade Rachels sida i @doc(start.first-contact) kom flikarna **Allmänt** och **Sätt att nå varandra** från **Enkel kontakt**. Flikarna **Översikt** och **Relationer** finns alltid, oavsett mall.

Du kan ändra en mall, eller bygga en egen, så att den rymmer det som är viktigt för dig. En ändring påverkar aldrig de sidor som redan använder mallen förrän du väljer att tillämpa den. Monica sparar varje publicerad version av en mall som den var, och varje kontakt ligger kvar på sin version tills du flyttar den till en nyare. Därför kan du formge om dina mallar utan att någonsin förlora, eller i tysthet omorganisera, det du redan har skrivit.

## Det som är fast, och det du kan ändra

Vissa begrepp i Monica är fasta, eftersom resten av produkten förlitar sig på dem: kontot, valvet, kontakten, relationen, aktiviteten och påminnelsen. En kontakt har till exempel alltid ett namn som består av sina vanliga delar.

För en kontakt eller profil väljer du fälten genom mallar. Till exempel tillhandahåller **Enkel kontakt** fält för födelsedag och kön. Du kan ta bort dem eller lägga till egna fält. För en ägodel bestämmer dess ägodelstyp fälten. I en lista i Kunskap väljer du kolumnerna.

## Kontakten som står för dig

Varje valv innehåller en kontakt som representerar dig, kallad Jag-kontakten. Monica skapar den tillsammans med valvet, under ditt namn, och dess sida är märkt **Du**. Den räknas inte mot gratisplanen på monicahq.com.

## Nästa steg

- Om du inte redan har gjort det, @doc(start.first-contact, "registrera din första person").
- Gå tillbaka till @doc(portal.introduction, "guidens början") för att välja vart du vill gå härnäst.
