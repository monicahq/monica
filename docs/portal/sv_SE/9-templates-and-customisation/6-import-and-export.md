---
id: templates.import-export
title: Dela en mall som en fil
description: Exportera en mall eller ett avsnitt som en fil och importera den till ett annat konto eller en annan instans.
slug: importera-och-exportera
section: mallar-och-anpassning
last_updated: 2026-12-20
---

# Dela en mall som en fil

Exportera en mall eller ett enskilt avsnitt som en fil och importera den till ett annat konto, på monicahq.com eller på en annan instans. Använd det för att flytta en mall du byggt till ett nytt konto, för att ge den till en person, eller för att spara en kopia av en struktur som tog tid att få rätt.

## Vad en fil innehåller

En fil innehåller bara strukturen: varje sida, avsnitt och fält, i den ordning du ordnade dem, och de värdelistor som fälten väljer från. Den innehåller aldrig kontakter, anteckningar, påminnelser, filer eller foton. Ett fält som heter **Smeknamn** exporteras, men smeknamnen du skrev i det gör det inte.

:::note
Etiketter följer med. Om du har döpt ett fält efter någon, byt namn på det innan filen lämnar dig.
:::

## Exportera en mall

Bara en mall med en publicerad version kan exporteras.

::::steps
:::step title="Öppna delningsskärmen"
Öppna mallen i dina inställningar, öppna menyn för **Skapa en ny version** och välj **Dela på marknadsplatsen**, som heter **Exportera mallen** när marknadsplatsen inte är öppen för ditt konto. Skärmen **Dela Vänner**, med namnet på din mall, erbjuder två sätt att dela.
:::

:::step title="Öppna filen"
Välj **Se vad som finns inuti** i **Exportera en fil** för att läsa filen först, eller **Exportera mallen** för att gå rakt till den.

::screenshot{label="Delningsskärmen för Enkel kontakt, med Exportera en fil, Publicera på marknadsplatsen och Vad som aldrig lämnar dig, hur du än gör" src="1-settings.templateShare.index.webp"}
:::

:::step title="Spara den"
Välj **Ladda ner filen** för att spara den, eller **Kopiera till urklipp**.
:::
::::

Filen är en JSON-fil som är uppkallad efter mallen och dess version, till exempel `vanner-v1.json`.

## Exportera ett avsnitt

Ett publicerat avsnitt kan resa på egen hand, för att läggas till i en mall som någon redan har. Välj **Dela det här avsnittet** på avsnittet i byggaren och exportera det sedan på samma sätt.

## Importera en mall

::::steps
:::step title="Öppna importskärmen"
Välj **Importera en fil** i **Mallar**.
:::

:::step title="Klistra in filen"
Öppna `.json`-filen i en textredigerare, kopiera allt i den och klistra in det i **Filen**, med de yttre klammerparenteserna.

::screenshot{label="Skärmen Importera en mall, med rutan för att klistra in filen och knappen Kontrollera filen" src="2-settings.templateImport.new.webp"}
:::

:::step title="Kontrollera den"
Välj **Kontrollera filen**. Monica läser den utan att importera något, och säger antingen **Den här filen går att importera**, med namnet den får, dess struktur och de värdelistor den för med sig, eller **Den här filen går inte att importera**, med orsaken.
:::

:::step title="Importera den"
Välj **Importera den som ett utkast**.
:::
::::

Monica säger **Mallen är importerad.** Den kommer som ett utkast, och inget erbjuds en kontakt förrän du publicerar den, som @doc(templates.change) visar. Importen rör aldrig en kontakt du redan har.

## När filen möter det du redan har

- **Namnet** behålls som det är, även om du redan har en mall med det namnet. Sluggen får ett nummer tillagt om den är upptagen, till exempel `vanner-2`.
- **En värdelista** som du redan har, under samma nyckel, återanvänds i stället för att skapas två gånger.
- **En sorts profil** som du redan har återanvänds. En som saknas skapas.
- **Avsnitt** skapas alltid nya.

## Importera ett avsnitt

Ett avsnitt importeras till sidan i ett utkast. Öppna utkastet i byggaren, gå till sidan det hör hemma på och välj **Importera ett avsnitt**. Resten fungerar som för en mall: klistra in, kontrollera och välj sedan **Lägg den på den här sidan**. Det hamnar sist på sidan.

## Nästa steg

- Läs @doc(marketplace.overview) om att dela med alla.
