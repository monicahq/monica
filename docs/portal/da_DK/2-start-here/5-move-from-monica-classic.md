---
id: import.monica-classic
title: Flyt fra Monica Classic
description: Eksportér dine data fra Monica Classic som en JSON-fil, læs den ind i Monica, vælg boksen, den skal ind i, og tjek, hvad der flyttede med.
slug: flyt-fra-monica-classic
section: kom-godt-i-gang
last_updated: 2026-12-11
---

# Flyt fra Monica Classic

Hent de mennesker, du registrerede i Monica Classic, den tidligere version af Monica, over i denne.

Monica Classic kaldes også Monica 4, og det er det navn, importskærmene bruger. Flytningen tager to trin: du eksporterer dine data fra Monica Classic som én fil, og så importerer du den fil her. Der skrives intet i Monica, før du har set, hvad filen indeholder, og valgt, hvor den skal hen, så du kan læse filen først og beslutte bagefter.

## Før du begynder

- **En Monica-konto.** Hvis du ikke har en endnu, så følg først @doc(start.create-account).
- **Adgang til din Monica Classic-konto.** Du skal logge ind på den en gang til for at bede om eksporten.
- **En boks til dataene, eller plads til en ny.** Importen skriver alt ind i én @doc(concepts.model, "boks"), enten en, du allerede har, eller en ny, den opretter. Den gratis plan begrænser, hvor mange kontakter og bokse en konto rummer, som @doc(reference.limits) opregner. Hvis filen indeholder flere kontakter, end planen tillader, eller en ny boks ville overskride grænsen, nægter Monica at starte og siger, hvilken grænse der står i vejen.

## Eksportér dine data fra Monica Classic

Monica Classic tilbyder to eksporter. Vælg **Eksportér til JSON**. SQL-eksporten er beregnet til folk, der driver Monica Classic på deres egen server, og Monica kan ikke læse den.

::::steps
:::step title="Åbn eksportskærmen"
Log ind på Monica Classic, åbn **Indstillinger**, og vælg derefter **Eksportér data**.
:::

:::step title="Bed om JSON-eksporten"
Vælg **Eksportér til JSON** under **Eksportér til JSON**. Monica Classic siger **Din eksport er sendt**, og eksporten vises under **Seneste eksporter** som **Indsendt**.

::screenshot{label="Skærmen Eksportér data i Monica Classic, med knapperne Eksportér til SQL og Eksportér til JSON og en JSON-eksport vist som Indsendt under Seneste eksporter" src="1-classic.settings.export.webp"}
:::

:::step title="Vent på e-mailen"
Det tager et par minutter at gøre filen klar. Monica Classic sender dig en e-mail, når den er klar.

::screenshot{label="E-mailen fra Monica Classic, der siger, at dataeksporten er klar til at blive hentet, med en knap Hent eksport" src="2-classic.email--export-ready.webp"}
:::

:::step title="Hent filen"
Vælg **Hent eksport** i e-mailen, eller **Hent** ved siden af eksporten på skærmen **Eksportér data**. Du får en fil, der slutter på `.json`. Gem den et sted, hvor du kan finde den.
:::
::::

:::warning
Filen er ikke krypteret. Den indeholder alt i din Monica Classic-konto, så enhver, der får fat i den, kan læse det hele. Slet den, når importen er færdig.
:::

## Læs filen ind i Monica

Monica læser først hele filen og fortæller dig, hvad den indeholder. Dette trin skriver intet.

::::steps
:::step title="Åbn Importere"
Åbn dine indstillinger i Monica, og vælg **Importere**.
:::

:::step title="Vælg filen"
Vælg den `.json`-fil, du hentede, i **Filen, der skal importeres**, og vælg derefter **Læs denne fil**. Monica beder først om din adgangskode eller din adgangsnøgle, fordi filen rummer en hel konto. Filen kan være op til 512 MB.
:::

:::step title="Tjek, hvad filen indeholder"
Skærmen **Import from Monica 4** åbner. Under **Hvad filen indeholder** tæller Monica hver slags ting i filen: kontakter, påmindelser, noter, aktiviteter, relationer og så videre. Hvor noget ikke flytter med, siger tallet det ved siden af.

::screenshot{label="Skærmen Import from Monica 4, der siger, at filen er læst, med Hvad filen indeholder, som viser antallet af kontakter, påmindelser, opkald, aktiviteter, adresser, noter og andre slags" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Hvis Monica ikke kan læse filen, siger den hvorfor, og der skrives intet. Den mest almindelige årsag er en fil, der ikke er en JSON-eksport fra Monica Classic, som SQL-eksporten. Eksportér igen som JSON, og upload den nye fil.

## Hvorfor nogle ting ikke flytter med

Under **Hvorfor nogle ting ikke flytter med** giver Monica årsagen og antallet af ting, hver årsag dækker. De to, du oftest ser, er disse:

- **Den samme relation, set fra den anden side, flyttede med én gang.** Monica Classic registrerede hver relation to gange, én fra hver person. Ross er Emmas forælder, og Emma er Ross’ barn: Monica registrerer det én gang, og det vises på begge sider.
- **Intet af denne slags gemmes i en boks.** Nogle ting hørte til Monica Classic-kontoen frem for til menneskerne i den, som dens andre brugere, dens ændringshistorik og dens påmindelsesregler. Monica har ikke noget sted til dem i en boks.

Læs denne liste, før du begynder. Hvis noget, du holder af, står på den, kan du stadig beholde filen og beslutte senere.

## Vælg, hvor den skal hen

::::steps
:::step title="Vælg en boks"
Under **Hvor filen skal hen**, i **Boks**, kan du beholde **En ny boks** for at lægge alt i en boks for sig og give den et navn i **Navn på den nye boks**. Eller vælg en boks, du allerede har, for at føje menneskerne til den.

::screenshot{label="Panelet Hvor filen skal hen, med En ny boks valgt, navnet Monica 4 til den nye boks, Ingen af dem er mig valgt under Hvilken af disse kontakter der er dig, den resterende lagerplads og knappen Start importen" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Sig, hvilken kontakt der er dig"
I **Hvilken af disse kontakter der er dig** kan du vælge den kontakt, der står for dig i Monica Classic, hvis der er en. Den kontakt slutter sig til dig i boksen, og intet, du allerede har registreret om dig selv, bliver overskrevet. Vælg ellers **Ingen af dem er mig**.
:::

:::step title="Start importen"
Vælg **Start importen**. Monica viser fremdriften og skriver filen ind i boksen. Du kan forlade skærmen: Monica sender dig en e-mail, når den er færdig.
:::
::::

Når din plan tillader endnu en boks, er en ny det sikreste valg første gang. Alt fra Monica Classic bliver samlet, og hvis resultatet ikke er det, du ønskede, kan du slette den boks uden at røre noget andet, som @doc(vaults.delete) forklarer.

Hvis du ikke vil fortsætte, så vælg **Kassér denne import** nederst på skærmen. Den uploadede fil slettes, og intet blev skrevet i nogen boks. En fil, du hverken starter eller kasserer, kasseres efter syv dage.

:::note
Hvis du importerer den samme fil to gange, advarer Monica dig om, at den er importeret før. Importerer du den igen, tilføjes en ekstra kopi af alt, hvad den indeholder.
:::

## Tjek, hvad der flyttede med

Når importen er færdig, siger skærmen **Importen er færdig** og viser **Det, der flyttede med**, sort for sort, med det, der flyttede med, og det, der blev udeladt.

::screenshot{label="Den færdige skærm Import from Monica 4, med tabellen Det, der flyttede med, som for hver slags viser, hvor mange der flyttede med, og hvor mange der blev udeladt" src="5-settings.accountImports.show--finished.webp"}

Under **Udeladt, og hvorfor** viser Monica de ting, der ikke flyttede med, hver med sin årsag. For eksempel udelades en påmindelse for en enkelt dato, der allerede er passeret, og det samme gælder fotos og dokumenter, når denne Monica ikke gemmer filer.

Vælg **Åbn boksen** for at se dine mennesker. Du kan til enhver tid finde importen igen under **Tidligere importer** på skærmen **Importere**.

Hvis du stopper en import, mens den kører, med **Stop importen**, fjerner Monica alt, den havde skrevet indtil da, og din konto er, som den var, før den begyndte.

## Hvad du kan gøre næste gang

- Se dine mennesker igennem i boksen, som @doc(contacts.list) viser.
- Hvis den samme person allerede var i Monica, finder @doc(duplicates.review) vedkommende for dig.
- Læs @doc(concepts.model) for at se, hvordan de mennesker, du hentede over, er organiseret.
