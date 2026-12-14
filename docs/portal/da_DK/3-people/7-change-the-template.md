---
id: contacts.change-template
title: Skift skabelon for en kontakt
description: Flyt nogen til en anden skabelon, se på forhånd, hvad der sker med alt, du skrev om vedkommende, og gå tilbage, hvis du ombestemmer dig.
slug: skift-skabelon
section: mennesker
last_updated: 2026-11-25
---

# Skift skabelon for en kontakt

Hver kontakts side er formet af en skabelon. Skabelonen bestemmer, hvilke faner, afsnit og felter siden viser. Du kan flytte nogen til en anden skabelon når som helst. Det, du skrev om vedkommende, slettes aldrig, og denne side forklarer præcis, hvor hver del af det havner.

Hvis du ikke har mødt skabeloner endnu, forklarer @doc(templates.introduction), hvad de er, og hvorfor to personer kan have forskellige sider.

## Hvornår du skal skifte skabelon

Skift en kontakts skabelon, når siden ikke længere passer til personen. For eksempel:

- Du tilføjede Rachel Green med **Enkel kontakt**. Nu arbejder hun sammen med dig, og du byggede en skabelon **Kollega** med en fane **Arbejde** til hendes skrivebord, hendes team og hendes chef. Når du flytter Rachel til **Kollega**, får hun den fane.
- Du oprettede nogen med den forkerte skabelon ved en fejl, og siden stiller de forkerte spørgsmål.
- Du vil slette en skabelon, og Monica nægter, så længe der stadig er nogen, der bruger den. Flyt dem først til en anden skabelon.

For at flytte mange personer på én gang, som alle, der stadig er på en gammel skabelon, skal du bruge siden **Statistik** i listen over personer i stedet, som @doc(templates.change-many) forklarer.

Du behøver ikke skifte skabelon for at rette et enkelt svar eller tilføje et felt til én person. Redigér afsnittet i stedet, som @doc(contacts.edit) forklarer. Og du behøver det ikke for at give nogen en nyere version af den skabelon, vedkommende allerede bruger: kontaktens side tilbyder det af sig selv, som @doc(templates.apply-new-version) forklarer.

## Skift skabelonen

Skabelonen vælges på skærmen **Rediger kontakt**, som rummer det, skabelonen ikke bestemmer om en person: vedkommendes foto, navn og selve skabelonen.

::::steps
:::step title="Åbn Rediger kontakt"
Åbn Rachels side, og vælg **Rediger kontakt**.
:::

:::step title="Åbn listen over skabeloner"
Åbn listen under **Skabelon brugt for Rachel** i panelet **Skabelon**. Den viser hver skabelon, du kan bruge til kontakter. En skabelon med flere udgivne versioner viser hver af dem, og den nyeste er markeret **Seneste**. Den, Rachel bruger nu, er markeret med et flueben.
:::

:::step title="Vælg skabelonen"
Vælg **Kollega**. Monica ændrer ikke noget endnu. I stedet vises en boks, der spørger **Skifte Rachel til skabelonen Kollega?**, og som viser præcis, hvad der vil ske med Rachels side.
:::

:::step title="Læs, hvad der vil ske, og bekræft"
Læs listerne i boksen, som er beskrevet nedenfor. Når du er tilfreds med dem, skal du vælge **Skift skabelon**. For at lade alt være, som det var, skal du vælge **Annuller**.
:::
::::

Monica fører dig tilbage til Rachels side, som nu viser fanerne og afsnittene fra **Kollega**, og siger **Rachel bruger nu skabelonen Kollega.**

Panelet **Skabelon** vises kun, når der er noget andet at vælge. Hvis du har én enkelt skabelon til kontakter med én enkelt udgivet version, er der intet at skifte til, og panelet vises ikke.

## Hvad Monica fortæller dig, før du bekræfter

Boksen, der vises, når du vælger en skabelon, begynder med **Ingen data går tabt.** Derefter viser den, kun for Rachel og den skabelon:

- **Oplysninger, der flyttes til Ubrugte svar.** Hvert felt er nævnt sammen med det afsnit, det hører til, som **Allergier** i **Sundhed**. Det er de svar, den nye skabelon ikke har plads til.
- **Oplysninger, der kommer tilbage.** Svar, der tidligere blev sat til side, og som den nye skabelon igen har plads til.
- **Påmindelser, der stopper** og **påmindelser, der kører igen**.

En liste vises kun, når der er noget i den. Når boksen ikke viser nogen liste, flyttes intet til Ubrugte svar.

Før du vælger en skabelon, giver linjen **Hvis du skifter skabelon, får det nogle konsekvenser.** de samme regler i generelle vendinger. Vælg **Læs mere** for at folde den ud.

## Hvad der sker med hver slags oplysning

Når du skifter skabelon, ændres siden, ikke det, du skrev ned. Her er, hvor alting havner.

### Svar, der har en plads på den nye skabelon

Et svar flyttes til det tilsvarende felt i den nye skabelon. Et felt passer, når det stiller det samme spørgsmål på samme måde: det samme felt af samme type, som en dato til en dato. Monica kigger først i det samme afsnit og derefter andre steder på skabelonen.

Rachels fødselsdag, skrevet på **Enkel kontakt**, vises i fødselsdagsfeltet i **Kollega**, hvis den skabelon har et. Dens påmindelse bliver ved med at køre, urørt.

### Svar uden plads på den nye skabelon

Et svar uden et tilsvarende felt går til **Ubrugte svar**. Det slettes ikke. Det vises ikke længere på siden, fordi siden ikke længere stiller det spørgsmål, men Monica beholder det.

For at se disse svar skal du åbne menuen ved siden af **Rediger kontakt**, vælge **Versionshistorik** og derefter **Ubrugte svar**. Skærmen, **Svar på spørgsmål, der ikke længere stilles**, viser hvert svar og hvornår det holdt op med at blive brugt.

Et ubrugt svar kommer af sig selv tilbage, så snart kontakten igen bruger en skabelon med et tilsvarende felt, hvad enten du flytter personen tilbage eller tilføjer feltet til skabelonen.

En fil, der er gemt i sådan et felt, som et scannet kort, bliver gemt sammen med sit svar og kommer tilbage med det.

### Påmindelser

En påmindelse på en dato, der går til **Ubrugte svar**, stopper og siger hvorfor. Den sender intet, mens den er stoppet. Den starter igen, når datoen kommer tilbage.

En påmindelse på en dato, der har en plads på den nye skabelon, bliver ved med at køre.

### Hvad der aldrig ændrer sig

Nogle ting hører til personen, ikke til skabelonen, og et skift af skabelon rører dem aldrig:

- navnet og den måde, det læses på;
- fotoet;
- relationer, aktiviteter og grupper;
- den boks, personen ligger i.

### Versionshistorikken

Før noget ændres, gemmer Monica en kopi af Rachels side, som den var, i hendes **Versionshistorik**. Historikken viser, hvilken skabelon og hvilken version hun brugte, og fra hvornår til hvornår.

## Gå tilbage

Hvis den nye skabelon var en fejl, har du to veje tilbage.

- **Vælg den gamle skabelon igen.** Vælg på **Rediger kontakt** den skabelon, Rachel brugte før. De svar, der gik til **Ubrugte svar**, har deres felter igen, så de kommer tilbage, og deres påmindelser kører igen.
- **Gå tilbage fra versionshistorikken.** Åbn **Versionshistorik** fra menuen ved siden af **Rediger kontakt**, find posten for den skabelon, hun brugte før, og vælg **Gå tilbage**. Det sætter hende tilbage på præcis den version.

Uanset hvad går intet tabt på turen frem og tilbage.

Du kan kun gå tilbage til en version, der stadig er udgivet, af en skabelon, der stadig er slået til. Når det ikke er tilfældet, siger historikken hvorfor ved siden af posten.

## Gennem API’et eller en assistent

Scripts og AI-assistenter kan gøre det samme med de samme regler og de samme afvisninger.

- [API-referencen](/docs/api) beskriver, hvordan du får vist en forhåndsvisning af et skift af skabelon og udfører det, én kontakt ad gangen.
- En tilsluttet assistent viser ændringen på forhånd, fortæller dig, hvad der vil ske, og spørger, før den ændrer noget. [MCP-guiden](/docs/mcp) forklarer, hvordan du tilslutter en, og @doc(security.assistants), hvordan du administrerer den.

## Hvad du endnu ikke kan

- **Skifte skabelon for noget, der ikke er et menneske**, som et dyr. Indtil videre kan kun kontakter skifte skabelon.
- **Ændre mange personer på én gang.** På skærmen ændrer du én person ad gangen.
- **Vælge en skabelon, der er slået fra.** En skabelon, der er slået fra, tilbydes ikke. En person, der allerede bruger den, beholder den, indtil du flytter vedkommende.

## Næste skridt

- @doc(templates.build-your-own, "Byg din egen skabelon"), så folk får den side, der passer dem.
- @doc(templates.versions), så du forstår, hvad en version af en skabelon er.
- @doc(reminders.how-they-work), så du ser, hvordan påmindelser følger dine svar.
