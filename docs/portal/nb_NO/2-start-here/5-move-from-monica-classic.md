---
id: import.monica-classic
title: Flytt fra Monica Classic
description: Eksporter dataene dine fra Monica Classic som en JSON-fil, les den i Monica, velg hvelvet den skal til, og kontroller hva som ble flyttet med.
slug: flytt-fra-monica-classic
section: kom-i-gang
last_updated: 2026-12-11
---

# Flytt fra Monica Classic

Ta med menneskene du registrerte i Monica Classic, den tidligere versjonen av Monica, over til denne.

Monica Classic kalles også Monica 4, og det er navnet importskjermene bruker. Flyttingen tar to steg: du eksporterer dataene dine fra Monica Classic som én fil, og så importerer du den filen hit. Ingenting skrives inn i Monica før du har sett hva filen inneholder og valgt hvor den skal, så du kan lese filen først og bestemme deg etterpå.

## Før du begynner

- **En Monica-konto.** Hvis du ikke har en ennå, følg @doc(start.create-account) først.
- **Tilgang til Monica Classic-kontoen din.** Du må logge inn på den en gang til for å be om eksporten.
- **Et hvelv til dataene, eller plass til et nytt.** Importen skriver alt inn i ett enkelt @doc(concepts.model, "hvelv"), enten et du allerede har eller et nytt den oppretter. Gratisplanen begrenser hvor mange kontakter og hvelv en konto kan ha, slik @doc(reference.limits) viser. Hvis filen inneholder flere kontakter enn planen tillater, eller et nytt hvelv ville gå over grensen, nekter Monica å starte og sier hvilken grense som står i veien.

## Eksporter dataene dine fra Monica Classic

Monica Classic tilbyr to eksporter. Velg **Eksporter til Json**. SQL-eksporten er ment for folk som driver Monica Classic på sin egen server, og Monica kan ikke lese den.

::::steps
:::step title="Åpne eksportskjermen"
Logg inn på Monica Classic, åpne **Innstillinger**, og velg deretter **Eksporter data**.
:::

:::step title="Be om JSON-eksporten"
Under **Eksporter til Json**, velg **Eksporter til Json**. Monica Classic sier **Eksporten din er sendt inn**, og eksporten vises under **Siste eksporter** som **Sendt inn**.

::screenshot{label="Skjermen Eksporter data i Monica Classic, med knappene Eksporter til SQL og Eksporter til Json, og en JSON-eksport oppført som Sendt inn under Siste eksporter" src="1-classic.settings.export.webp"}
:::

:::step title="Vent på e-posten"
Det tar noen minutter å gjøre filen klar. Monica Classic sender deg en e-post når den er det.

::screenshot{label="E-posten fra Monica Classic som sier at dataeksporten er klar til nedlasting, med en knapp Last ned eksport" src="2-classic.email--export-ready.webp"}
:::

:::step title="Last ned filen"
Velg **Last ned eksport** i e-posten, eller **Last ned** ved siden av eksporten på skjermen **Eksporter data**. Du får en fil som slutter på `.json`. Legg den et sted du finner den igjen.
:::
::::

:::warning
Filen er ikke kryptert. Den inneholder alt i Monica Classic-kontoen din, så alle som får tak i den, kan lese alt. Slett den når importen er ferdig.
:::

## Les filen i Monica

Monica leser hele filen først og forteller deg hva den inneholder. Dette trinnet skriver ingenting.

::::steps
:::step title="Åpne Importer"
Åpne innstillingene dine i Monica og velg **Importer**.
:::

:::step title="Velg filen"
Velg `.json`-filen du lastet ned i **Filen som skal importeres**, og velg deretter **Les denne filen**. Monica ber først om passordet eller passnøkkelen din, fordi filen inneholder en hel konto. Filen kan være opptil 512 MB.
:::

:::step title="Kontroller hva filen inneholder"
Skjermen **Importer fra Monica 4** åpnes. Under **Hva filen inneholder** teller Monica hver type ting i filen: kontakter, påminnelser, notater, aktiviteter, relasjoner og så videre. Der noe ikke blir flyttet med, sier tellingen det ved siden av.

::screenshot{label="Skjermen Importer fra Monica 4, som sier at filen er lest, med Hva filen inneholder som viser antall kontakter, påminnelser, samtaler, aktiviteter, adresser, notater og andre typer" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Hvis Monica ikke kan lese filen, sier den hvorfor, og ingenting skrives. Den vanligste årsaken er en fil som ikke er en JSON-eksport fra Monica Classic, for eksempel SQL-eksporten. Eksporter på nytt som JSON og last opp den nye filen.

## Hvorfor noen ting ikke flyttes med

Under **Hvorfor noen ting ikke flyttes med** oppgir Monica årsaken og antall ting hver årsak dekker. De to du oftest vil se, er disse:

- **Den samme relasjonen, sett fra den andre siden, ble flyttet med én gang.** Monica Classic registrerte hver relasjon to ganger, én gang fra hver person. Ross er Emmas forelder, og Emma er Ross’ barn: Monica registrerer det én gang, og det vises på begge sider.
- **Ingenting av denne typen lagres i et hvelv.** Noen ting hørte til Monica Classic-kontoen i stedet for menneskene i den, som de andre brukerne, endringshistorikken og påminnelsesreglene. Monica har ikke noe sted for dem i et hvelv.

Les denne listen før du starter. Hvis noe du bryr deg om står der, kan du fortsatt beholde filen og bestemme deg senere.

## Velg hvor det skal

::::steps
:::step title="Velg et hvelv"
Under **Hvor filen skal**, i **Hvelv**, behold **Et nytt hvelv** for å legge alt i et hvelv for seg, og gi det et navn i **Navn på det nye hvelvet**. Eller velg et hvelv du allerede har, for å legge menneskene til i det.

::screenshot{label="Panelet Hvor filen skal, med Et nytt hvelv valgt, navnet Monica 4 på det nye hvelvet, Ingen av dem er meg valgt under Hvilken av disse kontaktene som er deg, gjenværende lagringsplass og knappen Start importen" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Si hvilken kontakt som er deg"
I **Hvilken av disse kontaktene som er deg**, velg kontakten som står for deg i Monica Classic, hvis det finnes en. Den kontakten blir med deg i hvelvet, og ingenting du allerede har registrert om deg selv, blir overskrevet. Ellers velger du **Ingen av dem er meg**.
:::

:::step title="Start importen"
Velg **Start importen**. Monica viser fremdriften og skriver filen inn i hvelvet. Du kan forlate skjermen: Monica sender deg en e-post når den er ferdig.
:::
::::

Når planen din tillater et hvelv til, er et nytt hvelv det tryggeste valget første gang. Alt fra Monica Classic holdes samlet, og hvis resultatet ikke ble som du ville, kan du slette det hvelvet uten å røre noe annet, slik @doc(vaults.delete) forklarer.

Hvis du ikke vil fortsette, velg **Forkast denne importen** nederst på skjermen. Den opplastede filen slettes, og ingenting er skrevet til noe hvelv. En fil du verken starter eller forkaster, forkastes etter syv dager.

:::note
Hvis du importerer den samme filen to ganger, advarer Monica deg om at den er importert før. Å importere den på nytt legger til en ny kopi av alt den inneholder.
:::

## Kontroller hva som ble flyttet med

Når importen er ferdig, sier skjermen **Importen er ferdig.** og viser **Det som ble flyttet med**, type for type, med hva som ble flyttet med og hva som ble utelatt.

::screenshot{label="Den ferdige skjermen Importer fra Monica 4, med tabellen Det som ble flyttet med som viser for hver type hvor mange som ble flyttet med og hvor mange som ble utelatt" src="5-settings.accountImports.show--finished.webp"}

Under **Utelatt, og hvorfor** lister Monica tingene som ikke ble flyttet med, hver med sin årsak. For eksempel utelates en påminnelse for en enkeltstående dato som allerede er forbi, og det samme gjelder bilder og dokumenter når denne Monica ikke lagrer filer.

Velg **Åpne hvelvet** for å se menneskene dine. Du kan finne importen igjen når som helst under **Tidligere importer** på skjermen **Importer**.

Hvis du stopper en import mens den pågår, med **Stopp importen**, fjerner Monica alt den hadde skrevet så langt, og kontoen din er som før den startet.

## Hva du kan gjøre videre

- Se gjennom menneskene dine i hvelvet, slik @doc(contacts.list) viser.
- Hvis samme person allerede fantes i Monica, finner @doc(duplicates.review) dem for deg.
- Les @doc(concepts.model) for å se hvordan menneskene du tok med deg, er organisert.
