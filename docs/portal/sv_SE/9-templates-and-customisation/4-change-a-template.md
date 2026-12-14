---
id: templates.change
title: Ändra en mall
description: Lägg till, flytta, byt namn på eller ta bort sidor, avsnitt och fält i ett utkast och publicera sedan resultatet som en ny version.
slug: andra-en-mall
section: mallar-och-anpassning
last_updated: 2026-11-25
---

# Ändra en mall

Lägg till, flytta, byt namn på eller ta bort sidorna, avsnitten och fälten i en mall och publicera sedan resultatet som en ny version. Kontakter som redan använder mallen behåller det de visar tills du flyttar dem, som @doc(templates.versions) förklarar.

Öppna dina inställningar, välj **Mallar** och sedan **Öppen** på mallen, eller **Fortsätt med utkastet** om ett utkast redan pågår.

## Starta ett utkast

En publicerad version går inte att ändra. Byggaren säger **Den här versionen är publicerad, så den går inte att ändra**, och dess kontroller är otillgängliga.

::screenshot{label="Byggaren för Enkel kontakt, publicerad som v1, med meddelandet att den inte går att ändra och knappen Skapa en ny version" src="1-settings.templateBuilder.index.webp"}

Välj **Skapa en ny version**. Monica säger **Ett utkast har påbörjats.** och kopierar den publicerade versionen till det. Den publicerade versionen är oförändrad, och varje kontakt på den fungerar som förut. En mall har högst ett utkast: om det finns ett öppnar **Fortsätt med utkastet** det.

För att överge ett utkast väljer du **Radera utkastet** och sedan **Radera den**. Det som var publicerat är oförändrat.

## Sidor

En sida är en flik på kontaktens sida.

- **Lägg till en sida** och ge den ett namn på ett eller två ord, till exempel `Jobb`.
- I **Den här sidan** väljer du **Byt namn**, **Ändra ordning** för att flytta flikar åt vänster och höger, eller **Ta bort**.

En sida kan bara tas bort när den inte innehåller något avsnitt, och en mall behåller alltid minst en sida.

## Avsnitt

- **Lägg till ett avsnitt i Allmänt**, med namnet på fliken du är på, lägger till ett avsnitt. Välj dess märke, ge det ett namn och välj **Lägg till den**.
- **Byt namn** ändrar dess rubrik på den här mallen.
- **Flytta till** lägger det på en annan sida.
- Dra det i dess handtag för att ändra dess plats på sidan.
- **Ta bort** tar bort det från den här mallen. Själva avsnittet är orört, och varje annan mall som innehåller det är oförändrad.

Ett avsnitt kan ingå i fler än en mall. När du ändrar ett fält i ett delat eller publicerat avsnitt ger Monica avsnittet en ny version, och de andra mallarna förblir precis som de är.

## Fält

- **Lägg till ett fält** öppnar en sida som frågar **Vad heter det?** och **Och vad är det för sorts sak?** Skriv en **Etikett**, välj en typ och välj **Lägg till fältet**. En typ som erbjuder val frågar också vilken värdelista valen kommer från, som @doc(customise.value-lists) förklarar.
- Välj ett fält för att öppna dess inställningar: dess **Etikett**, **Hjälptext** och **Platshållare**, och om det är **Obligatoriskt**, **Känsligt** eller **Framhävd**. Välj **Spara fältet**.
- Dra ett fält i dess handtag för att flytta det inom sitt avsnitt.
- För att radera ett fält öppnar du det och väljer **Radera fältet** och bekräftar sedan. Det tas bara bort från utkastet. Den publicerade versionen behåller det.

Ett fälts typ ligger fast när det har lagts till. För att ändra den tar du bort fältet och lägger till det du vill ha.

### Fält i ett upprepat block

En **Upprepning** innehåller fält som efterfrågas på nytt för varje post, som personen och rollen för var och en av ett husdjurs vårdare. Öppna upprepningen och välj **Lägg till ett fält inuti**. En upprepning kan inte ligga inuti en annan upprepning.

### Känsliga och framhävda fält

- **Känsligt** döljer värdet på skärmen tills du visar det, och utelämnar det från en delningslänk om du inte tar med känsliga fält. Det är inget lås: alla som är inloggade på ditt konto kan visa det.
- **Framhävd** visar värdet i huvudet på kontaktens sida, förutom i dess avsnitt.

Monica använder också vissa fält för att hitta dubbletter, till exempel fälten för e-post och telefon i **Enkel kontakt**. Den här inställningen går inte att ändra från byggaren i dag.

## Publicera utkastet

Välj **Publicera den här versionen**. Monica säger att versionen är publicerad, och den går inte att ändra därefter.

:::note
När en mall har flera sidor måste varje sida innehålla minst ett avsnitt innan du publicerar. Ta först bort en tom sida, eller lägg till ett avsnitt i den.
:::

Publiceringen ändrar ingen kontakt. För att flytta kontakter till den nya versionen, se @doc(templates.apply-new-version). För att nya kontakter ska utgå från den väljer du den som standardmall i @doc(vaults.settings, "valvets inställningar").

## Vad en mall beskriver

När du skapar en mall säger **Vad den beskriver** om den är till för kontakter eller för en sorts post som du skapat, till exempel **Djur**. Det avgör var mallen erbjuds: en mall för kontakter visas bara när någon lägger till en kontakt, och en mall för djur bara när någon lägger till ett djur.

Det här valet går inte att ändra senare, eftersom varje post som gjorts med mallen då skulle visa fält som är avsedda för något annat. Om du valde fel skapar du en annan mall och raderar den här medan ingenting använder den.

## Byt namn på en mall eller radera den

Välj **Redigera** på mallen för att ändra dess **Namn** och **Beskrivning**. Dess slugg, det korta namnet i adressen, ändras aldrig, så gamla länkar fortsätter fungera.

För att radera en mall väljer du **Radera mallen** på samma skärm och bekräftar sedan. Monica vägrar så länge någon kontakt fortfarande använder en av dess versioner, och säger **Mallen visar fortfarande poster och blir kvar.** Flytta först de kontakterna till en annan mall, en i taget som @doc(contacts.change-template) förklarar, eller alla på en gång från listans statistik, som @doc(templates.change-many) förklarar. En raderad malls slugg förblir upptagen, så en gammal länk kan aldrig nå något annat.

Din sista mall för kontakter kan inte raderas, eftersom ett nytt valv startar din egen kontakt från den. Skärmen säger det i stället för knappen. När du raderar en mall som ett valv startar sina nya poster från flyttas det valvet till **Enkel kontakt**, eller till nästa mall som Monica har levererat när Enkel kontakt är borta, och sedan till en av dina egna.

Skärmarna nämner att stänga av en mall i stället för att radera den. Det finns ingen kontroll för det på webben än.

## Levererade mallar

De mallar som Monica levererar, till exempel **Enkel kontakt**, **Enkelt djur** och **Djur**, finns under **Följer med Monica**. De fungerar som de är, och listan föreslår att du kopierar en innan du ändrar den. Följ @doc(templates.build-your-own) för att göra en egen kopia.

## Nästa steg

- @doc(templates.apply-new-version, "Flytta kontakter till den nya versionen").
- @doc(templates.import-export, "Dela mallen som en fil").
