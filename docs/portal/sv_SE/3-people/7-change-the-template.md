---
id: contacts.change-template
title: Byt mall för en kontakt
description: Flytta någon till en annan mall, se i förväg vad som händer med allt du skrev om personen, och gå tillbaka om du ångrar dig.
slug: byt-mall-for-en-kontakt
section: personer
last_updated: 2026-11-25
---

# Byt mall för en kontakt

Varje kontakts sida formas av en mall. Mallen avgör vilka flikar, avsnitt och fält sidan visar. Du kan flytta någon till en annan mall när som helst. Det du skrev om personen raderas aldrig, och den här sidan förklarar exakt vart varje del tar vägen.

Om du ännu inte har träffat på mallar förklarar @doc(templates.introduction) vad de är och varför två personer kan ha olika sidor.

## När du ska byta mall

Byt en kontakts mall när sidan inte längre passar personen. Till exempel:

- Du lade till Rachel Green med **Enkel kontakt**. Nu arbetar hon med dig, och du byggde en mall **Kollega** med en flik **Jobb** för hennes skrivbord, hennes team och hennes chef. När du flyttar Rachel till **Kollega** får hon den fliken.
- Du skapade någon med fel mall av misstag, och sidan ställer fel frågor.
- Du vill radera en mall, och Monica vägrar så länge personer fortfarande använder den. Flytta dem först till en annan mall.

För att flytta många personer samtidigt, till exempel alla som fortfarande ligger på en gammal mall, använder du i stället sidan **Statistik** i listan över personer, som @doc(templates.change-many) förklarar.

Du behöver inte byta mall för att rätta ett enskilt svar eller lägga till ett fält hos en person. Redigera avsnittet i stället, som @doc(contacts.edit) förklarar. Och du behöver inte heller byta mall för att ge någon en nyare version av mallen som personen redan använder: kontaktsidan erbjuder det själv, som @doc(templates.apply-new-version) förklarar.

## Byt mall

Mallen väljs på skärmen **Redigera kontakt**, som innehåller det som mallen inte avgör om en person: personens foto, namn och själva mallen.

::::steps
:::step title="Öppna Redigera kontakt"
Öppna Rachels sida och välj **Redigera kontakt**.
:::

:::step title="Öppna listan över mallar"
I panelen **Mall** öppnar du listan under **Mall som används för Rachel**. Den visar varje mall du kan använda för kontakter. En mall med flera publicerade versioner listar var och en av dem, den nyaste markerad **Senaste**. Den som Rachel använder nu är ikryssad.
:::

:::step title="Välj mallen"
Välj **Kollega**. Monica ändrar ännu ingenting. I stället visas en ruta som frågar **Byta Rachel till mallen Kollega?** och listar exakt vad som kommer att hända med Rachels sida.
:::

:::step title="Läs vad som kommer att hända och bekräfta"
Läs listorna i rutan, som beskrivs nedan. När du är nöjd med dem väljer du **Byt mall**. För att lämna allt som det var väljer du **Avbryta**.
:::
::::

Monica tar dig tillbaka till Rachels sida, som nu visar flikarna och avsnitten i **Kollega**, och säger **Rachel använder nu mallen Kollega.**

Panelen **Mall** visas bara när det finns något annat att välja. Om du har en enda mall för kontakter, med en enda publicerad version, finns det inget att byta till, och panelen visas inte.

## Vad Monica berättar innan du bekräftar

Rutan som visas när du väljer en mall börjar med **Ingen data går förlorad.** Därefter listar den, bara för Rachel och den mallen:

- **Information som flyttas till Oanvända svar**. Varje fält anges med det avsnitt det hör till, till exempel **Allergier** i **Hälsa**. Det här är de svar som den nya mallen inte har någon plats för.
- **Information som kommer tillbaka**. Svar som lades åt sidan tidigare och som den nya mallen åter har en plats för.
- **Påminnelser som stoppas**, och **påminnelser som körs igen**.

En lista visas bara när den har något i sig. När rutan inte visar någon lista flyttas ingenting till Oanvända svar.

Innan du väljer en mall ger raden **Att byta mall får vissa följder.** samma regler i allmänna ordalag. Välj **Läs mer** för att veckla ut den.

## Vad som händer med varje sorts information

Att byta mall ändrar sidan, inte det du skrev ner. Här är vart allt tar vägen.

### Svar som har en plats på den nya mallen

Ett svar flyttas till motsvarande fält i den nya mallen. Ett fält motsvarar när det ställer samma fråga på samma sätt: samma fält, av samma typ, till exempel ett datum för ett datum. Monica tittar först i samma avsnitt och sedan var som helst på mallen.

Rachels födelsedag, skriven på **Enkel kontakt**, visas i födelsedagsfältet i **Kollega** om den mallen har ett. Dess påminnelse fortsätter att gälla, orörd.

### Svar utan plats på den nya mallen

Ett svar utan motsvarande fält hamnar i **Oanvända svar**. Det raderas inte. Det visas inte längre på sidan, eftersom sidan inte längre ställer den frågan, men Monica behåller det.

För att se de här svaren öppnar du menyn bredvid **Redigera kontakt**, väljer **Versionshistorik** och sedan **Oanvända svar**. Skärmen, **Svar på frågor som inte längre ställs**, listar varje svar och när det slutade användas.

Ett oanvänt svar kommer tillbaka av sig självt så snart kontakten åter använder en mall med ett motsvarande fält, oavsett om du flyttar tillbaka personen eller lägger till fältet på mallen.

En fil som sparats i ett sådant fält, till exempel ett inskannat kort, sparas tillsammans med sitt svar och kommer tillbaka med det.

### Påminnelser

En påminnelse på ett datum som hamnar i **Oanvända svar** stoppas, och säger varför. Den skickar ingenting medan den är stoppad. Den startar igen när datumet kommer tillbaka.

En påminnelse på ett datum som har en plats på den nya mallen fortsätter att gälla.

### Det som aldrig ändras

Vissa saker hör till personen, inte till mallen, och ett mallbyte rör dem aldrig:

- namnet, och hur det läses;
- fotot;
- relationer, aktiviteter och grupper;
- valvet som personen finns i.

### Versionshistoriken

Innan något ändras sparar Monica en kopia av Rachels sida som den var, i hennes **Versionshistorik**. Historiken visar vilken mall och vilken version hon använde, och från och till när.

## Gå tillbaka

Om den nya mallen var ett misstag finns två vägar tillbaka.

- **Välj den gamla mallen igen.** På **Redigera kontakt** väljer du den mall som Rachel använde tidigare. De svar som hamnade i **Oanvända svar** har sina fält igen, så de kommer tillbaka, och deras påminnelser körs igen.
- **Återgå via versionshistoriken.** Öppna **Versionshistorik** från menyn bredvid **Redigera kontakt**, hitta posten för den mall hon använde tidigare och välj **Återgå**. Då läggs hon tillbaka på exakt den versionen.

I båda fallen går ingenting förlorat på rundturen.

Du kan bara återgå till en version som fortfarande är publicerad, av en mall som fortfarande är påslagen. När så inte är fallet säger historiken varför bredvid posten.

## Via API:et eller en assistent

Skript och AI-assistenter kan göra samma sak, med samma regler och samma avslag.

- [API-referensen](/docs/api) beskriver hur du förhandsgranskar ett mallbyte och hur du genomför det, en kontakt i taget.
- En ansluten assistent förhandsgranskar ändringen, berättar vad som kommer att hända och frågar innan den ändrar något. [MCP-guiden](/docs/mcp) förklarar hur du ansluter en, och @doc(security.assistants) hur du hanterar den.

## Vad du ännu inte kan göra

- **Byta mall på något som inte är en person**, till exempel ett djur. Än så länge kan bara kontakter byta mall.
- **Ändra många personer samtidigt.** På skärmen ändrar du en person i taget.
- **Välja en mall som är avstängd.** En mall som är avstängd erbjuds inte. En person som redan använder den behåller den tills du flyttar personen.

## Nästa steg

- @doc(templates.build-your-own, "Bygg en egen mall") för att ge människor den sida som passar dem.
- @doc(templates.versions) för att förstå vad en version av en mall är.
- @doc(reminders.how-they-work) för att se hur påminnelser följer dina svar.
