---
id: relationships.add
title: Länka två personer
description: Registrera hur två personer hänger ihop så att varje sida visar den andra, även när du ännu inte vet den andra personens namn.
slug: lanka-tva-personer
section: relationer-och-aktiviteter
last_updated: 2026-12-20
---

# Länka två personer

Registrera hur två personer hänger ihop, så att var och ens sida visar den andra.

Säg att du vill notera att Ross är förälder till Emma. Du lägger till relationen en gång, från vilken sida som helst, och Monica visar den på båda: Ross visas som Emmas **förälder** och Emma som Ross **barn**.

## Innan du börjar

Du behöver minst en av de två personerna i Monica. Den andra kan redan finnas där, eller så kan du skriva ner hen direkt i relationsformuläret. @doc(contacts.add) förklarar hur du lägger till någon.

## Lägg till en relation

::::steps
:::step title="Öppna formuläret"
På Ross sida väljer du fliken **Relationer** och sedan **Lägg till en relation**. På fliken **Översikt** öppnar **Lägg till** under **Närmaste familj** samma formulär.
:::

:::step title="Välj typ"
Under **Relationstyp** väljer du **Förälder ↔ Barn**. Typerna är grupperade efter slag, till exempel familj, kärlek och vänskap.
:::

:::step title="Kontrollera vem som har vilken roll"
Formuläret sätter Ross i den första rollen, **Förälder**, och frågar vem som har den andra, **Barn**. Om det är tvärtom väljer du **Byt plats på de två rollerna**. Typer som läses likadant från båda håll, till exempel **Syskon** eller **Vän**, har inget att byta.

::screenshot{label="Formuläret Lägg till en relation för Ross Geller, med Förälder ↔ Barn valt, Ross som förälder, Byt plats på de två rollerna och tre sätt att ange vem barnet är" src="1-contacts.relationships.new.webp"}
:::

:::step title="Ange vem den andra personen är"
Välj ett av de tre alternativen nedan och fyll sedan i det som efterfrågas.
:::

:::step title="Lägg till relationen"
Läs meningen som Monica visar under formuläret, till exempel **Ross Geller är förälder till Emma Geller Green**, och välj sedan **Lägg till relationen**.
:::
::::

Monica säger **Relationen är sparad** och visar den på fliken **Relationer**. Du behöver inte lägga till den igen från Emmas sida: en relation läses från båda sidorna samtidigt.

## Tre sätt att ange den andra personen

- **Välj någon som redan är nedskriven.** Sök i valvet efter namn och välj personen. Använd det här så fort den andra personen redan finns i Monica.
- **Jag vet namnet.** Skriv ett förnamn, och ett efternamn om du känner till det. Monica skriver ner personen åt dig.
- **Jag vet inte namnet.** Monica registrerar bara rollen, till exempel ”en namnlös förälder”. Använd det när du vet att någon finns men inte vem det är, till exempel Chandlers mormor.

Med de två sista alternativen erbjuder formuläret också **Skapa en kontakt för den här personen**:

- Ikryssad blir den nya personen en del av din lista över personer som alla andra.
- Avstängd blir den nya personen en ofullständig kontakt. Hen får en egen sida men hålls utanför din lista över personer, och utanför räkningen för gratisplanen på monicahq.com. @doc(contacts.add) förklarar ofullständiga kontakter.

## Familjerelationer och släktträdet

Föräldrar, barn och partner syns också utanför fliken **Relationer**. Fliken **Översikt** visar **Närmaste familj**, med föräldrar, barn och nuvarande partner, och fliken **Relationer** ritar ett **Släktträd** över föräldrar, partner och barn. Vänner, kollegor och andra relationer syns bara i listan.

## Om formuläret vägrar

- **Det finns ingen relationstyp att välja.** Ditt konto har inga relationstyper. Lägg först till en i dina kontoinställningar.
- **Båda personerna måste finnas i samma valv.** En relation länkar två personer i ett och samma valv. Monica kan inte länka personer över valvgränser.
- **Ingen kan ha en relation med sig själv.** Du valde personen vars sida du befinner dig på.
- **De här två personerna är redan länkade på det här sättet.** De två personerna har redan en pågående relation av den här typen, kanske tillagd från den andra personens sida. Öppna den på fliken **Relationer** för att ändra den. En relation som har upphört räknas inte, så du kan länka två personer igen efter ett uppehåll.

## Från API:et eller en assistent

Allt på den här skärmen kan också göras via [API-referensen](/docs/api) och av en assistent som är ansluten så som [MCP-guiden](/docs/mcp) förklarar. Be den lägga till Kevins fru, eller ett barn vars namn du inte känner till, så registrerar den dem som ofullständiga kontakter om du inte ber om en egen post för dem.

## Nästa steg

- @doc(relationships.edit, "Registrera när en relation upphörde"), eller byt dess typ.
- @doc(life-events.record, "Registrera något som hände") för båda personerna.
